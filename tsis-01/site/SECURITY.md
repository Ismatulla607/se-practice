# Security and privacy

Assets: contact messages (names, email addresses, message text), admin credentials and session, database configuration and rate-limiting key.

| Threat | Mitigation |
| --- | --- |
| Brute-force login | password_hash/password_verify, generic invalid-credential response, 5 attempts per IP per rolling hour, constant-time email comparison; no default password |
| CSRF | unpredictable session token checked with hash_equals on contact/login/delete/logout; deletion and logout require POST |
| XSS | context-appropriate HTML escaping for text and attributes, strict same-origin CSP, no inline scripts, no raw message HTML |
| SQL injection | PDO native prepared statements and fixed allowlisted table names; numeric pagination bound as integer |
| Session hijacking/fixation | cookie-only strict sessions, HttpOnly, SameSite=Lax, Secure on HTTPS, ID rotation after login, 30-minute admin idle timeout, session destruction at logout, no-store private responses |
| Spam | hidden honeypot, server validation and length limits, 3 valid messages per IP per rolling hour; transactional rate limit independent of deletion |
| Secret leakage | ignored config.php, outside local web root, Apache deny rules for hosting fallback, generic errors, no plaintext admin password; verify protections before production |

IP handling: a keyed HMAC-SHA256 of REMOTE_ADDR, never a client-controlled forwarding header. Raw addresses are not persisted by application code. Attempts and lock rows become eligible for bounded cleanup after an hour; old rows may remain until further requests. Hosting provider logs are outside application control. The form also uses a session cookie for CSRF; the privacy statement discloses this. Theme preference uses localStorage. No analytics/tracking scripts are present. Messages persist until deleted by the admin.

Limitations: shared hosting and its logs/administrators are trusted; no 2FA, distributed brute-force prevention, CAPTCHA or automated retention job. Per-IP limits can affect people behind shared NAT and do not prevent distributed abuse. The optional public-email obfuscation is only basic deterrence, not protection against sophisticated scrapers. HTTPS must be enabled and independently verified; do not rely on a proxy header to claim a secure request. Admin should use a unique password and access the site only via HTTPS. Database credentials and server configuration are owner responsibilities. This is a student implementation, not an audited production system.
