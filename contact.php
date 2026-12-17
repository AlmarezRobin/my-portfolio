<?php
/**
 * Contact form handler for the portfolio.
 * Receives a POST from js/main.js and sends the message through SMTP with PHPMailer.
 * Always answers with JSON: { "ok": bool, "message": string }.
 */

declare(strict_types=1);

use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/vendor/autoload.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function respond(int $status, bool $ok, string $message): never
{
    http_response_code($status);
    echo json_encode(['ok' => $ok, 'message' => $message]);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, false, 'Method not allowed.');
}

$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    error_log('contact.php: config.php is missing. Copy config.example.php to config.php.');
    respond(500, false, 'The contact form is not set up yet. Please email me directly.');
}
$config = require $configFile;
date_default_timezone_set($config['timezone'] ?? 'Asia/Manila');

// ---- Spam protection -------------------------------------------------------

// Honeypot: real visitors never see or fill this field. Pretend success for bots.
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    respond(200, true, 'Thank you! Your message has been sent.');
}

// Too-fast submissions (form filled in under 3 seconds) are almost always bots.
$startedAt = (int) ($_POST['started_at'] ?? 0);
if ($startedAt > 0 && (time() * 1000 - $startedAt) < 3000) {
    respond(400, false, 'Please take a moment before sending your message.');
}

// Simple per-visitor rate limit.
session_start();
$cooldown = (int) ($config['rate_limit_seconds'] ?? 60);
$last = (int) ($_SESSION['contact_last_sent'] ?? 0);
if ($last && time() - $last < $cooldown) {
    respond(429, false, 'You just sent a message. Please wait a minute before sending another.');
}

// ---- Validation ------------------------------------------------------------

$clean = static fn(string $key, int $max): string =>
    mb_substr(trim(str_replace(["\r", "\0"], '', (string) ($_POST[$key] ?? ''))), 0, $max);

$name    = preg_replace('/[\n\t]+/', ' ', $clean('name', 100));
$email   = $clean('email', 254);
$subject = preg_replace('/[\n\t]+/', ' ', $clean('subject', 100));
$message = mb_substr(trim(str_replace("\0", '', (string) ($_POST['message'] ?? ''))), 0, 5000);

$allowedSubjects = [
    'System / Website Development',
    'IT Support or Training',
    'Research Collaboration',
    'Other Inquiry',
];

$errors = [];
if ($name === '') {
    $errors[] = 'your name';
}
if (!PHPMailer::validateAddress($email)) {
    $errors[] = 'a valid email address';
}
if (mb_strlen($message) < 10) {
    $errors[] = 'a message of at least 10 characters';
}
if ($errors) {
    respond(422, false, 'Please enter ' . implode(', ', $errors) . '.');
}
if (!in_array($subject, $allowedSubjects, true)) {
    $subject = 'Other Inquiry';
}

// ---- Send ------------------------------------------------------------------

$smtp = $config['smtp'];
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = $smtp['host'];
    $mail->Port       = (int) $smtp['port'];
    $mail->SMTPAuth   = ($smtp['username'] ?? '') !== '';
    $mail->Username   = $smtp['username'] ?? '';
    $mail->Password   = $smtp['password'] ?? '';
    $encryption = $smtp['encryption'] ?? 'tls';
    if ($encryption === 'ssl') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } elseif ($encryption === 'tls') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    } else {
        // '' = no encryption: only for a local test mail server.
        $mail->SMTPSecure  = '';
        $mail->SMTPAutoTLS = false;
    }
    $mail->Timeout    = 15;
    $mail->CharSet    = PHPMailer::CHARSET_UTF8;

    // Send from your own account (so it isn't flagged as spoofed); replies go to the visitor.
    $mail->setFrom($config['from_email'], $config['from_name']);
    $mail->addAddress($config['to_email'], $config['to_name']);
    $mail->addReplyTo($email, $name);

    $mail->Subject = "[Portfolio] {$subject} — {$name}";

    $sentAt = date('F j, Y g:i A');
    $mail->AltBody = "New message from your portfolio website\n\n"
        . "Name:    {$name}\nEmail:   {$email}\nSubject: {$subject}\nSent:    {$sentAt}\n\n"
        . "{$message}\n";

    $e = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    $mail->isHTML(true);
    $mail->Body = '<div style="font-family:Arial,sans-serif;color:#1e293b;max-width:600px">'
        . '<h2 style="color:#0b1f3f;margin:0 0 16px">New message from your portfolio</h2>'
        . '<table style="border-collapse:collapse;font-size:14px;margin-bottom:16px">'
        . '<tr><td style="padding:4px 12px 4px 0;color:#64748b">Name</td><td><strong>' . $e($name) . '</strong></td></tr>'
        . '<tr><td style="padding:4px 12px 4px 0;color:#64748b">Email</td><td><a href="mailto:' . $e($email) . '">' . $e($email) . '</a></td></tr>'
        . '<tr><td style="padding:4px 12px 4px 0;color:#64748b">Subject</td><td>' . $e($subject) . '</td></tr>'
        . '<tr><td style="padding:4px 12px 4px 0;color:#64748b">Sent</td><td>' . $e($sentAt) . '</td></tr>'
        . '</table>'
        . '<div style="background:#f2f7ff;border-left:4px solid #3b82e6;padding:12px 16px;font-size:14px">'
        . nl2br($e($message)) . '</div>'
        . '<p style="font-size:12px;color:#94a3b8">Reply to this email to answer ' . $e($name) . ' directly.</p>'
        . '</div>';

    $mail->send();
} catch (MailException $ex) {
    error_log('contact.php mail error: ' . $mail->ErrorInfo);
    respond(500, false, 'Sorry, your message could not be sent right now. Please try again later or email me directly.');
}

$_SESSION['contact_last_sent'] = time();
respond(200, true, 'Thank you! Your message has been sent. I will get back to you soon.');
