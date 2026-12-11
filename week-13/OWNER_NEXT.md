# Remaining owner steps — Week 13

The application change belongs only on `fix/duration-feedback`. The worksheet and evidence belong on `week-13`. No merge is performed automatically. The initial status is NO MERGE until the five gates are verified.

## GitHub and screenshots

1. On your repository, Settings → Collaborators → Add people: invite a real classmate. Ask them to accept and review the feature PR printed by the script. If you did not enter the username, fill report §1 and §7.1 and request review on the PR.
2. Open Issues; capture both linked issues with labels and save as `week-13/evidence/issues.png`. If browser capture failed, use the baseline and feature branches to open the app (`npm ci`, `npm run dev`), enter 11:30 / 121 / 09:00 / unblocked, click Check availability, and save genuine `before.png` and `after.png`. Install dependencies in a temporary copy, or remove generated dependencies before running the official checker. Attach the two screenshots to the feature PR.
3. Your classmate must write two substantive comments, you answer each and they approve/request changes/reject with justification. Review their PR yourself with two substantive comments and a justified decision. Copy real conversations into report §7.1 and §7.2; save `evidence/pr-review.png`. Do not let the reviewer commit, push or merge.

## AI review (Part 7)

Attach `evidence/fix.diff` to a chat and send this actual prompt:

```text
Review this pull request diff in read-only mode: do not rewrite or modify any file. Review it three times, as three reviewers: a security reviewer (permissions, secrets, input risks), a performance reviewer (unnecessary work, regressions) and a test reviewer (missing cases, weak assertions). For each finding give the file and line, a severity (high, medium or low) and the evidence.
```

Paste the actual answer and prompt into §8.1. Classify each finding yourself, using the source and test logs, in §8.2.

## Background-agent design (Part 8)

Send the following paragraph exactly, then the file list and test command. This is a design, not a request to execute the agent.

```text
Draft a bounded background-agent task for a 121-minute validation test. Use an isolated feature branch and fictional test data only. Allow only repository inspection, focused edits and local tests. Return a diff, test output and a reviewable PR description. Require human approval before merge; do not deploy.

Files: week-13/app/src/contract.ts, week-13/app/src/booking.ts, week-13/app/src/week13-duration.test.ts. Test command: cd week-13/app && npm test.
```

Paste the actual prompt and answer in §9.1 and inspect the proposed specification in §9.2.

## Merge and submission

Only if all five gates are yes after real human review: merge the feature PR into week-13, pull that branch, close the two issues with a comment naming the PR. Update §9.3 and §9.4 with the merge hash and Git log. Otherwise leave the feature PR open with NO MERGE and record the blocker. Never merge the week-13 → main submission PR.

Write your own reflection of 80–150 words in §10. Check group and date. Fill the AI disclosure according to what you personally reviewed. Student ID belongs in the declaration only if the course's repository access is private/appropriate; do not publish it on a public repository.

From repository root, after editing:

```bash
cd ~/Desktop/se-practice
# Check this prints week-13, not the feature branch:
git branch --show-current
cd week-13
python3 tests/sync_submission.py
cd ..
git add -- week-13
git commit -m "week-13: finalize review and verification evidence"
git push origin week-13
```

Create the submission PR with base `main`, compare `week-13`, title `Week 13 - Team Workflow`. Copy the five-section draft in `PR_DESCRIPTION.md`, adapting to the actual review/merge decision and SETUP.md section 4 if it differs. Submit the PR URL in Teams; leave it open.
