# CLAUDE.md

Personal portfolio for Robin M. Almarez (Lecturer II, IT educator, PHP/MySQL developer, TESDA CSS NC II trainer). A single static page with a PHP contact form. Repo: https://github.com/AlmarezRobin/my-portfolio (public).

## Stack

- `index.html`: all page content, one long page with sections `#home`, `#about`, `#experience`, `#skills`, `#projects`, `#credentials`, `#teaching`, `#research`, `#services`, `#contact`.
- Tailwind CSS **v3.4** (pinned on purpose: the config and `@apply` rules use v3 syntax). Source: `src/input.css` + `tailwind.config.js`, compiled to `css/style.css`.
- `js/main.js`: vanilla JS for the nav, scroll reveal, project filters, certificate `<dialog>` viewer, and contact form `fetch`.
- `contact.php`: PHPMailer over SMTP, settings from `config.php` (git-ignored; template `config.example.php`).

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

## Content accuracy

The content comes from Robin's professional profile. Don't invent achievements, dates, metrics, employers or project results. Several projects are concepts or still in progress; keep their status badges honest. Unknown details stay as `<!-- TODO -->` comments rather than guesses.

Still to fill in:
- Graduation year (BS Information Technology, Mindoro State University).
- The exact completion date of the Microsoft Excel certificate. It reads "10/6/2026", which could be October 6 or June 10.
- Dates and proof for TESDA TM I and CSS NC II.
- The real email, GitHub and LinkedIn links (placeholders in `#contact`).
- Project screenshots and links.

## Privacy

The repo is public. On the TESDA certificates (`assets/certificates/tesda-*.png`) the ULI number and the QR code are blurred on purpose: keep them hidden if an image is ever replaced. Personal ID numbers (ULI, government IDs, student numbers) must be blurred or cropped out before any image goes into the repo. Ask before adding images or documents that carry them.

## Deployment

- **GitHub Pages** (live at https://almarezrobin.github.io/my-portfolio/): every push to `main` runs `.github/workflows/pages.yml`, which builds the CSS and publishes only `index.html`, `css/`, `js/` and `assets/`. When adding a new top-level folder the page needs, add it to the workflow's copy step. Pages can't run PHP, so on `github.io` (and `file://`) `js/main.js` skips `contact.php` and opens the visitor's email app, addressed to the `mailto:` link in `#contact`.
- **PHP host** (for the real contact form, PHP 8.1+): upload `index.html`, `contact.php`, `config.php`, `.htaccess`, `css/`, `js/`, `assets/` and `vendor/` (from `composer install --no-dev`).
