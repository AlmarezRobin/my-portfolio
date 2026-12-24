# CLAUDE.md

Personal portfolio for Robin M. Almarez (Lecturer II, IT educator, PHP/MySQL developer). A single static page with a PHP contact form. Live at https://portfolio.capstoneokuls.net/ (PHP host). Repo: https://github.com/AlmarezRobin/my-portfolio (public).

## Stack

- `index.html`: all page content, one long page with sections `#home`, `#about`, `#experience`, `#skills`, `#projects`, `#credentials`, `#teaching`, `#research`, `#services`, `#contact`.
- Tailwind CSS **v3.4** (pinned on purpose: the config and `@apply` rules use v3 syntax). Source: `src/input.css` + `tailwind.config.js`, compiled to `css/style.css`.
- `js/main.js`: vanilla JS for the nav, scroll reveal, project filters, certificate `<dialog>` viewer, and contact form `fetch`.
- `contact.php`: PHPMailer over SMTP, settings from `config.php` (git-ignored; template `config.example.php`).
- `assets/images/robin-almarez.jpg`: hero portrait (cropped from a banner, no text). `assets/certificates/`: certificate images shown in `#credentials`.
- `CHANGELOG.md`: history of changes, newest first.

## Commands

```bash
npm run dev       # watch and rebuild css/style.css
npm run build     # minified build: run before every commit that touches classes
php -S 127.0.0.1:8000   # local server; the contact form needs PHP, not file://
```

## Rules

- **Rebuild the CSS after changing classes** in `index.html` or `js/main.js`, and commit `css/style.css`: it's the file that gets deployed. The build only includes classes it finds, so classes added from JS must be written as full literal strings (no `'bg-' + color`).
- Custom colours: `navy-600…950` and an overridden `sky` scale (`50, 100, 200, 400, 500` only). Shared components (`.card`, `.chip`, `.badge`, `.btn-primary`, `.eyebrow`, `.h2`, `.reveal`, …) live in `src/input.css`; reuse them instead of repeating long class lists.
- **Never commit `config.php`**, `vendor/` or `node_modules/`. `.htaccess` blocks web access to config, vendor, src and build files.
- The contact form's `<select>` options must match `$allowedSubjects` in `contact.php`; any other value is replaced with "Other Inquiry". `contact.php` always answers with JSON `{ ok, message }`, and `main.js` relies on that.
- Composer on this machine has no zip support: install with `composer install --prefer-source`.
- **Add an entry to `CHANGELOG.md`** (under today's date, newest first) for every change that affects the site or its setup.
- New credential cards with images go in the certificate grid in `#credentials` (2 columns, `.cert-open` button + `<dl>` details); they open in the shared `#cert-dialog` viewer automatically.

## Content accuracy

The content comes from Robin's professional profile. Don't invent achievements, dates, metrics, employers or project results. Robin is not a TESDA/CSS NC II trainer: Robin passed TM I COC 1 only, so never describe Robin as a trainer. Several projects are concepts or still in progress; keep their status badges honest. Unknown details stay as `<!-- TODO -->` comments rather than guesses.

Decisions already made (don't undo them):
- Experience shows two roles only: Lecturer II (City College of Calapan) and PHP/MySQL developer.
- Live projects come first in `#projects`: **QRatt** (https://qratt.capstoneokuls.net/, Featured + Live) and the **City College of Calapan official website** (https://dlc.edu.ph/, Live). QRatt *is* the Attendance Management System: don't add a separate attendance card. Don't use the college's logo on the site.
- Node.js stays labelled "exploring" in Skills, even though QRatt runs on Node.js/Express.
- Contact shows email and GitHub only; LinkedIn was removed on purpose.

Still to fill in:
- Graduation year (BS Information Technology, Mindoro State University).
- The exact completion date of the Microsoft Excel certificate. It reads "10/6/2026", which could be October 6 or June 10.
- Date and proof for TESDA TM I (COC 1 passed).
- Screenshots for projects, and links for the ones not yet live.

## Privacy

The repo is public. On the TESDA certificates (`assets/certificates/tesda-*.png`) the ULI number and the QR code are blurred on purpose: keep them hidden if an image is ever replaced. Personal ID numbers (ULI, government IDs, student numbers) must be blurred or cropped out before any image goes into the repo. Ask before adding images or documents that carry them.

## Deployment

- Live on a PHP host at https://portfolio.capstoneokuls.net/. **Pushing to `main` deploys automatically** (the host pulls from GitHub within about 30 seconds), so a push publishes the site: ask before pushing.
- `config.php` exists only on the server (Gmail SMTP with an App Password); never recreate, overwrite or commit it.
- The host needs `index.html`, `contact.php`, `config.php`, `.htaccess`, `css/`, `js/`, `assets/` and `vendor/` (from `composer install --no-dev`). `.htaccess` blocks the rest; when adding new non-public files, block them there too.
- GitHub Pages is not used (the workflow was removed). On `github.io` and `file://`, `js/main.js` still skips `contact.php` and opens the visitor's email app, addressed to the `mailto:` link in `#contact`.
