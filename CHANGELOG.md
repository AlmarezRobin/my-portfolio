# Changelog

All notable changes to the portfolio website. Newest first.
Live site: https://portfolio.capstoneokuls.net/

## 2026-12-24

### Removed
- LinkedIn link from the Contact section. Contact now shows email and GitHub only.
- TESDA CSS NC II trainer role from the headline, page description, About, Experience and Credentials (only TM I COC 1 was passed).
- Computer Systems Servicing NC II credential card.
- Separate Attendance Management System project card (merged into QRatt).
- GitHub Pages deployment workflow: the site is hosted on a PHP host instead.

### Added
- **QRatt: QR Attendance Management System** as a live, featured project (https://qratt.capstoneokuls.net/). React, Vite, Node.js and Express.
- **City College of Calapan Official Website** as a live project (https://dlc.edu.ph/). PHP, Bootstrap and jQuery.
- **Programming (Java) NC III** TESDA certificate (full qualification, BCRV Tech-Voc, 2023), with the ULI number and QR code blurred.
- Java in the Backend skills.
- Profile photo in the hero section, replacing the "RA" monogram.
- `CLAUDE.md` with project rules and decisions, and this changelog.

### Changed
- Experience section: "Two roles, one purpose" (Lecturer II and PHP/MySQL developer).
- TM I credential now reads "Certificate of Competency 1 (COC 1) — passed".
- Certificates show in a 2 × 2 grid.
- Computer Security Incident Handling Level I certificate: ULI number and QR code blurred.
- Contact form falls back to the visitor's email app on static hosting (GitHub Pages or a file opened directly).

### Security
- `.htaccess` also blocks Markdown files and the `.git` and `.github` folders.
- Repository history rewritten so the unblurred TESDA certificate is no longer in the repo.

### Deployment
- Site live on a PHP host at https://portfolio.capstoneokuls.net/, deployed automatically from the `main` branch.
- Contact form configured with Gmail SMTP and tested end to end.

## 2026-12-17

### Added
- First version of the portfolio: Home, About, Experience, Skills, Projects (with filters), Credentials, Teaching, Research, Services and Contact sections.
- Tailwind CSS v3.4 compiled build (replacing the Play CDN).
- Contact form handled by `contact.php` with PHPMailer over SMTP: validation, honeypot and timing spam checks, per-visitor rate limit, and HTML and plain-text emails.
- Credentials with a full-size certificate viewer: Cisco CCST Networking, TESDA Computer Security Incident Handling Level I, and Microsoft "Get Certified as an Excel Pro!".
- Bachelor of Science in Information Technology, Mindoro State University.
- `.htaccess` blocking web access to config, dependency and build files.
- `README.md` with setup and deployment steps.
