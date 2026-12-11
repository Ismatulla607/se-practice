# Ismatulla Dulat — personal portfolio

KBTU Software Engineering · TSIS #01. A three-language personal website for an Information Systems student focused on backend development. PHP 8+, MySQL/MariaDB (InnoDB), Apache, semantic HTML, custom CSS and vanilla JavaScript. No external runtime libraries, analytics, or CDN assets. The prebuilt CSS is included. The site can run on shared PHP hosting without Node.js.

## Features
- English, Russian, Kazakh: Home, About, Projects, Activities, Plans, Contact, Privacy, and HTTP 404. Same-page language switcher, browser language negotiation, hreflang.
- Warm editorial portfolio with olive and paper tones, accessible responsive navigation, dark/light mode, reduced-motion support, CSS/JS animation, and the supplied portrait (JPEG/WebP). Football, computer games, street workout and American hip-hop appear on Home and Activities.
- Contact form: database storage (no PHP mail), validation, CSRF, honeypot, per-IP limit of three valid submissions/hour, success redirect.
- Private admin login and message inbox, password hash, session authentication, login throttling, POST deletion and logout.

## Structure
```text
app/
  bootstrap.php     Shared database, security and configuration helpers
  page.php          Public page controller (dispatches selected page)
  contact.php       Contact form processing and validation
  projects.php      Project links, order and technology data
  config.example.php
  lang/             All page text: en.php, ru.php, kk.php
  views/
    pages/          home, about, projects, activities, plans, contact, privacy, 404
    partials/       Shared header, footer, page heading and project cards
public/             Web root; only these files are public locally
  en/ ru/ kk/       Thin entry points for each language; no duplicate page templates
  admin/            Login, inbox, logout and admin layout
  assets/
    css/site.css    Generated production CSS (included)
    js/             Theme and interaction scripts
    img/            Profile JPEG/WebP and favicon
  .htaccess         Apache security and HTTPS rules
src/site.css        Editable stylesheet (single source of truth)
database/schema.sql MySQL schema
tools/              Build, translation check, photo optimization, smoke test
router.php          Local PHP router
docs/               Architecture and verification
SECURITY.md         Threat model
```

### Where to make changes

| Change | File or folder |
|---|---|
| Personal details, hobbies and wording | `app/lang/` (all three dictionaries) |
| Home layout | `app/views/pages/home.php` |
| Activities layout | `app/views/pages/activities.php` |
| Header or navigation | `app/views/partials/header.php` |
| Projects, links and technology labels | `app/projects.php` |
| Colors, typography, mobile styling | `src/site.css` then `npm run build` |
| Photo | `public/assets/img/profile.jpg` and `profile.webp` |
| Database configuration | `app/config.php` (private, git-ignored) |

The `public/en`, `public/ru` and `public/kk` folders contain only small route entry points; change the shared template once, not three times.

## Run locally (macOS)

With PHP 8+, Python 3 for the smoke test, and optionally Node.js to rebuild CSS:

```sh
cd tsis-01/site
php -S localhost:8000 -t public router.php
```

Open `http://localhost:8000`. Public pages work without database credentials. For MySQL features, install/enable PHP `pdo_mysql`, create a database and import `database/schema.sql` using your preferred client (e.g. DataGrip or phpMyAdmin). Use MySQL or MariaDB, not PostgreSQL.

```sh
cp app/config.example.php app/config.php
php tools/make_hash.php
php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
```

Edit the ignored `app/config.php`: database host/name/user/password, your chosen admin login email, the generated password hash and IP key. Optionally specify a separate public email. Never commit this file. Use a unique password (12–72 bytes). Restart the server if necessary. Admin: `http://localhost:8000/admin/login.php`.

## CSS, photo, translations

```sh
npm run build
php tools/check-translations.php
```

The CSS build copies the dependency-free source stylesheet to the public asset folder. No Tailwind installation is required. All three translation dictionaries have identical keys. Names, GitHub, technology names, and the ID branding are shared. Private admin UI is English. Review the Kazakh and Russian wording before submission.

The supplied photo is already included at `public/assets/img/profile.jpg` and `profile.webp`, resized to fit within 960×1280 and stripped of metadata. To replace it, update `profile.jpg` and regenerate `profile.webp` (otherwise browsers may keep showing the old WebP). For WebP optimization, install ImageMagick (`brew install imagemagick` on macOS) and run `sh tools/optimize-photo.sh`. The website selects WebP via `<picture>` when available. A vertical 3:4 portrait works best with the new layout. Without a photo, the original ID monogram is displayed; no artificial likeness is used.

## Deploy to InfinityFree

1. Create a free hosting account and choose a subdomain. Enable a valid free SSL certificate in the hosting control panel before enabling the HTTPS redirect. Control-panel labels may vary.
2. Create a MySQL database from the hosting control panel. Copy the exact assigned database name, hostname, username and password. Do not assume the MySQL host is `localhost` on shared hosting. Import `database/schema.sql` via phpMyAdmin.
3. Create `app/config.php` as above with hosting values, your admin credentials and IP key. Keep `base_path` empty for a site deployed at the domain root.
4. Using File Manager or FTP, upload **the contents** of `public/` into `htdocs/` (not a nested public directory). Upload `app/` into `htdocs/app/`, including its `.htaccess`, and place your config there. The loader supports this layout. Do not upload `.git`, `tools`, `database`, `docs`, `src` or other development files. Ensure hidden `.htaccess` files were uploaded.
5. Verify `https://YOUR-SUBDOMAIN/` and confirm HTTP redirects to HTTPS. `public/.htaccess` uses a temporary 302 redirect; change to 301 only after confirming SSL works. If the platform reports a 500 error, check Apache directive support; do not weaken the protection of `app/`. Verify that `/app/config.php`, `/app/config.example.php`, `/app/lang/en.php`, `/admin/_layout.php` return 403 or 404 over HTTPS **before** using the form. If direct access is possible, take the site offline and fix server protection.
6. Open `/admin/login.php`, sign in using your configured email/password, and test the complete contact-message workflow. The free hosting environment does not require PHP mail(). See `docs/VERIFICATION.md`.

## Test

```sh
find app public tools -name '*.php' -exec php -l {} \;
php -l router.php
php tools/check-translations.php
npm run build
# In another terminal, while the server is running:
python3 tools/smoke-test.py
```

The smoke test expects the supplied local router, a root deployment, and a server on port 8000. Pass another port as its first argument. The HTTP 404 pages intentionally return 404, not 200. Database-dependent checks must be completed after configuring MySQL. See `docs/VERIFICATION.md`.

## TODO(owner)
- Review spelling of your name in Russian and Kazakh and all content before publishing.
- Review the supplied photo and confirm you are comfortable publishing it.
- Optionally add your previous school; no school was invented.
- Confirm Strike Zone and Kaspi Marketplace repository URLs and permission to share team work; verify the English Battle deployment link and Smart Campus repository link.
- Confirm publication of project descriptions, skills, interests and proposed career goals; add any confirmed extracurricular activities or achievements if desired.
- Configure database and admin email/password hash/IP key; choose whether to publish a separate email.
- Choose a free hosting subdomain, enable SSL, deploy, and complete MySQL and browser acceptance checks.
- AGENTS.md was added during the documentation stage; review it before changes.

## License
MIT for the original website code. No third-party fonts, icons or scripts are bundled. The supplied profile photograph is separate from the MIT license for the code. The SVG mark and CSS graphics were created for the site; the system font stack uses the visitor's installed fonts. Project names and university name are descriptive references, not endorsements.
