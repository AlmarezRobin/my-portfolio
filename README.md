# Robin M. Almarez — Portfolio

Personal portfolio website: Lecturer II, IT Educator, PHP/MySQL Developer, and TESDA CSS NC II Trainer.

Built with HTML, Tailwind CSS (compiled), vanilla JavaScript, and a PHP contact form using PHPMailer.

## Project structure

```
index.html            Page content
css/style.css         Compiled Tailwind CSS (generated: do not edit)
src/input.css         Tailwind source and custom component styles
tailwind.config.js    Colours, fonts, and files Tailwind scans
js/main.js            Menu, scroll effects, project filters, certificate viewer, contact form
contact.php           Contact form handler (PHPMailer over SMTP)
config.example.php    Template for the mail settings
assets/certificates/  Certificate images
```

## Development

```bash
npm install          # Tailwind
composer install     # PHPMailer
npm run dev          # rebuild CSS on every save
npm run build        # minified CSS for production
```

Run the site with XAMPP/Apache or `php -S localhost:8000` so the contact form works.

## Contact form setup

1. Copy `config.example.php` to `config.php`.
2. Fill in your SMTP details. For Gmail, use an App Password (https://myaccount.google.com/apppasswords).

`config.php` is git-ignored: never commit it.

## Deploying

Live at https://portfolio.capstoneokuls.net/. The site needs a PHP host for the contact form.
Run `npm run build` and `composer install --no-dev`, then upload:
`index.html`, `contact.php`, `config.php`, `.htaccess`, `css/`, `js/`, `assets/`, and `vendor/`.
The host needs PHP 8.1 or newer.
