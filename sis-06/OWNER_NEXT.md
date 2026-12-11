# Student completion checklist

The assistant has prepared the source, formula workbook, actual test output, and report. To satisfy the student-owned requirements:

1. Run `python3 tests/run_code.py` and try `python3 code/app.py` (Tk required for GUI; CLI works without Tk). Verify T8 and T9, inspect `code/validation.py` and both `evidence/fix-*.diff` files.
2. Import `lowcode/stockcheck.xlsx` in your free Google Sheets account. Confirm the 12 computed results, then take a screenshot of the actual editor. Save it as `evidence/lowcode-sheets.png` and record the actual result and platform in the report. Never count an untested editor as tested.
3. Ask your own read-only AI review, naming correctness, security, maintainability, testing and failure handling, and explicitly forbidding file changes. To review the original version, run `git show <initial-code-commit>:sis-06/code/validation.py` and include the original source and baseline tests. Save the exact prompt and response in report §6.1, and the second exchange in §11.2. Verify and approve each finding yourself.
4. Write your 150–200 word reflection in report §10, without AI. Discuss T8, T9, the fixes, your own checks and your selection. Review and approve the acceptance criteria, labels, verdicts, threat model and release decision; correct anything you disagree with. Sign AI_USAGE.md only after verification.
5. Confirm timetable group. The student ID is intentionally blank by default. If this is a private course repository, fill `student.student_id` in `submission.yml`; do not publish it to a public repo. Ask the instructor how to handle a public repo.
6. Run `python3 tests/sync_submission.py` to update actual checker counts, failing IDs and measured values, then commit and push. Do not edit the supplied checkers.
7. Open PR sis-06 → main. The supplied ZIP does not contain SETUP.md, so consult the course repository for its exact §4 PR-description template. `PR_DESCRIPTION.md` is a provisional five-section description, not a verified copy of that template.
