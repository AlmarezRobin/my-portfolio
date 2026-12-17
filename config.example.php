<?php
/**
 * Copy this file to config.php and fill in your real values.
 * config.php holds your SMTP password: never commit or share it.
 *
 * Gmail: turn on 2-Step Verification, then create an App Password at
 * https://myaccount.google.com/apppasswords and use it as the password below
 * (your normal Gmail password will not work).
 * Hosting email (cPanel, Hostinger, etc.): use the SMTP host, port and
 * mailbox password your host gives you.
 */

return [
    'smtp' => [
        'host'       => 'smtp.gmail.com',
        'port'       => 587,           // 587 for 'tls', 465 for 'ssl'
        'encryption' => 'tls',         // 'tls' (STARTTLS) or 'ssl'; '' only for a local test server
        'username'   => 'your.email@example.com',
        'password'   => 'your-app-password',
    ],

    // The address messages are sent from. With Gmail, use the same address as 'username'.
    'from_email' => 'your.email@example.com',
    'from_name'  => 'Portfolio Contact Form',

    // Where you want to receive messages.
    'to_email'   => 'your.email@example.com',
    'to_name'    => 'Robin M. Almarez',

    // Timezone used for the "Sent" time in the email.
    'timezone' => 'Asia/Manila',

    // Minimum seconds between two messages from the same visitor.
    'rate_limit_seconds' => 60,
];
