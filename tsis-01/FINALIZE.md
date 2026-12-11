# Finalization — actions on your Mac / InfinityFree

The source and locally verifiable evidence are ready. The course checker and validator are unchanged. Do not use the archived first output as the deployed release. The report accurately identifies documentation prepared retrospectively and missing independent evidence.

## 1. Publish the current source

Use the companion `tsis-01-infinityfree-ready.zip` (contents of `public/` plus protected `app/`). Create a free InfinityFree account/subdomain, set up HTTPS, extract/upload its contents into `htdocs/`. Ensure `.htaccess` files are uploaded. Create a MySQL database in the control panel and import `site/database/schema.sql` in phpMyAdmin. Generate the admin password hash and IP key on your Mac:

```sh
cd tsis-01/site
php tools/make_hash.php
php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
```

Copy `app/config.example.php` to `app/config.php`, edit it locally using the exact assigned database host/name/user/password, admin email/password hash and generated IP key. Upload it to `htdocs/app/config.php` only; never commit it. Verify that direct requests to `/app/config.php`, `/app/config.example.php` and `/admin/_layout.php` are forbidden or not found. See `site/README.md` and `site/docs/VERIFICATION.md`.

Open the public HTTPS URL. Check all three languages, navigation, desktop and mobile layout, assets, valid form submission, rate limit, correct/wrong login, delete and logout. Ask a second person to try the project navigation, language switch and phone menu; write their real observations and any fixes in report §7.4. Use actual browser screenshots of the live site with the address bar visible, named `evidence/launch-desktop.png`, `launch-mobile.png`, `lang-kk.png`, `lang-ru.png`, `lang-en.png`. Run Lighthouse or axe on the real site and save the actual report. Do not add fabricated screenshots.

## 2. Git and PR

Use the existing `se-practice` repository, not a new project repo. If the branch does not exist, create it from an up-to-date main (`git switch main`, `git pull --ff-only`, `git switch -c tsis-01`). If it exists, `git switch tsis-01`. Copy the supplied folder into the repository root. Do not overwrite unrelated changes or commit private config. `git status` first.

The course requires real CP1–CP5 checkpoint commits. The initial development preceded the current repository evidence, so make the record retrospective rather than claiming that requirements/wireframes were originally committed first. If reconstructing the checkpoint sequence now, stage CP1 report/requirements, CP2 design, CP3 unchanged original source from `evidence/local/first-output.zip`, then CP4 current site + tests and evidence; preserve the current source outside the working tree during the CP3 step. Open the PR as early as possible and push each actual checkpoint. Record the real hashes/dates in §2.5 and the actual first-output commit in §5.1. Never backdate commits. If this reconstruction is not done, a single CP4 retrospective documentation/quality commit is more honest than inventing the history.

```sh
git status
git add tsis-01
git diff --cached --stat
git commit -m "tsis-01: CP4 retrospective documentation and verified local QA"
git push -u origin tsis-01
```

Create an open PR `tsis-01 -> main` titled `TSIS 01 - Personal Website`. Put the public HTTPS URL on the first line once it exists. Do not merge or close the PR. If GitHub CLI is configured, use `gh pr create --base main --head tsis-01 --title "TSIS 01 - Personal Website"` and provide the real URL and description.

## 3. Fill actual remaining evidence

- Confirm group and enter the student ID only in the allowed private declaration context (never on the site or in the public URL). Do not commit it publicly if repository visibility or instructor policy conflicts; ask the lecturer about the approved private submission channel.
- Fill `report.md` §9 and `submission.yml` using the actual public URL, launch date and source commit. Add actual public test observations and screenshots, not local screenshots labelled as live.
- Export complete real AI exchanges and add personal evaluations in `ai-evidence.md`; the current transcriptions are partial. Confirm declarations in `AI_USAGE.md` and `submission.yml`. Write your own 400–600 word reflection using `REFLECTION_GUIDE.md`.
- Run the unchanged official checker and validator from `tsis-01/`:

```sh
python3 tests/check_tsis.py
python3 tests/validate_submission.py
```

Update the counts, checker commit (actual `git rev-parse --short HEAD`), known fails and report §9.3 from that exact run. Save the real output. Commit and push CP5 only once the release has been checked, and tag the final released source with `git tag tsis-01-release` and `git push origin tsis-01-release`. Paste the PR URL, not just the website URL, into Teams.

## 4. One-command public HTTP check and report synchronization

After uploading the site and committing the actual release source, run from `tsis-01/`:

```sh
python3 tests/finalize.py --url 'https://YOUR-ACTUAL-SUBDOMAIN' --source-commit "$(git rev-parse --short HEAD)" --launch-date 2026-12-11
```

Use the real launch date. The command verifies live HTTP responses and writes `evidence/local/public-http.json`, adds the observed deployed-site test to the report and synchronizes the official checker numbers with the declaration. It does not verify database storage, visual mobile layout, user testing, translation quality or Git checkpoint chronology. For those, add real evidence and the owner reflection. After editing the report or submission declaration, run `python3 tests/finalize.py --sync-only` to regenerate the official logs and counts. Do not include a student ID in a publicly visible repository. The two official test scripts remain unchanged.
