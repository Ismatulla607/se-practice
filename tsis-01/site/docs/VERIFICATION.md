# Verification

Automated checks executed during delivery:
- PHP syntax checks on app, public and tools, and local router.
- CSS build (dependency-free Node copy).
- Translation dictionaries: 112 identical keys in all three languages (additional keys may be added in future).
- 40 HTTP checks: 21 normal pages return 200; six explicit/unknown localized 404 routes return 404; root language negotiation; admin login accessible, protected inbox/logout redirect; private files denied by local router; CSS/JS accessible; contact CSRF, validation/preservation and honeypot checks.

Not verified in this environment: actual MySQL writes, transactions, login with a valid password, message deletion, session logout after a successful login, live hosting and SSL. PHP CLI lacks `pdo_mysql` and no MySQL server is available. Do not interpret the HTTP checks as an end-to-end database test.

## Owner acceptance checklist
- [ ] Confirm personal content and translations, photo and external URLs.
- [ ] Import schema, configure the admin, verify HTTPS and protected paths.
- [ ] Submit a valid message; verify success after redirect and no duplicate on refresh.
- [ ] Submit three messages from one IP; fourth within an hour should get 429. Deleting a message must not reset limit.
- [ ] Invalid name/email/message and honeypot are rejected; form values are preserved on validation error.
- [ ] Wrong email/password gets a generic response; sixth attempt within an hour is blocked. Test with a separate IP or wait for expiry before further login tests.
- [ ] Correct credentials sign in; admin inbox lists newest first; message HTML is rendered as text.
- [ ] Delete via POST with CSRF; forged or missing token is rejected.
- [ ] Logout via POST destroys session, then direct inbox URL redirects to login.
- [ ] Check mobile menu, keyboard navigation, focus, reduced motion, light/dark persistence, and same-page switcher on a real phone and desktop.
- [ ] Test direct config paths and unknown URLs on InfinityFree (Apache behavior differs from local PHP router).
