# Project instructions

## Scope
Maintain the KBTU personal portfolio in English, Russian and Kazakh. Use PHP 8, MySQL, custom CSS and vanilla JavaScript. Deploy only to a free InfinityFree subdomain over HTTPS. Keep all personal content truthful and owner-approved. No student ID, grades, phone, address, credentials or invented claims in the site. This file documents the existing project after the prototype; it was not supplied before the initial generation.

## Commands
- Local server: `php -S localhost:8000 -t public router.php`
- PHP lint: `find app public tools -name '*.php' -exec php -l {} \;` and `php -l router.php`
- CSS build: `npm run build`
- Translation check: `php tools/check-translations.php`
- HTTP tests: `python3 tools/smoke-test.py` (server running)
- Database: import `database/schema.sql`, copy `app/config.example.php` to ignored `app/config.php`, fill credentials locally only.

## Conventions
Use shared templates in app/views, translations in app/lang with identical keys, thin public language routes, and src/site.css as stylesheet source. Use escaping, prepared statements, CSRF tokens, throttling, session access control and no secrets in Git. Upload public contents plus protected app directory to htdocs; never upload development tools. Verify HTTP access to app files is denied. Maintain semantic HTML, focus indicators and reduced motion. Do not edit course checker or fabricate results.

## Acceptance criteria
All seven main pages return 200 in each of kk/ru/en with correct lang, UTF-8, translated title and same-page language switching; unknown routes return 404. Navigation and layout must be usable at phone and desktop widths. Image has translated alt; styles and scripts load. Invalid forms are rejected, valid forms persist to MySQL, throttling works, and inbox access requires a valid session. Verify logout and message deletion, and no public access to configuration. Test the deployed HTTPS site, preserve actual results, and document any failures.
