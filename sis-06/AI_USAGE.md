# AI Usage Disclosure — SIS #06

Level D (AI-integrated). This is an assistant-prepared project for student inspection and approval, not a claim that the student independently performed the work.

| Tool | Exact model / plan | Used for | Which files it touched |
| --- | --- | --- | --- |
| ChatGPT | GPT-6.2; plan not used to make hosting or builder purchases | Contract, source, tests, spreadsheet formulas, security analysis, documentation | code/, lowcode/, evidence/, tests/run_code.py, tests/cases.json, tests/contract.md, report.md, submission.yml |
| ChatGPT | GPT-6.2 | Read-only self-review of initial code and tests, followed by separate fixes | None during code inspection; later fixes recorded separately in evidence/fix-*.diff |

**The low-code platform's built-in AI:** not used. Formula cells were generated with ChatGPT and executed by the local spreadsheet engine.

**Review mode:** read-only source inspection in the assistant session; not a separate student-authored review conversation. No independent student review is asserted.

**Findings verified personally by the student:** no, pending. The assistant reproduced two failing cases and inspected the remaining findings.

**Tests written before implementation:** yes, in the assistant's temporary Git history. The staged import preserves the order of actual development changes.

**No simulated or mocked result counted as PASS:** yes. Both runtimes calculated the observed outputs. Cloud spreadsheet import is not verified.

**Only own application tested:** yes, local fictional app and workbook only.

**Acceptance criteria, labels, verdicts, threat model, selection, decision and reflection are student-authored:** no. The assistant proposed criteria and engineering judgments; student approval and own reflection remain required.

**Outputs from real runs:** yes, the test logs and diffs are captured from actual commands, not manufactured. The workbook evidence is a formula-engine render, not an account screenshot.

**No real credentials or customer/student records in application:** yes. Student metadata belongs only in submission declaration; keep the ID private if the repository is public.

**Anything accepted without fully understanding it:** student to assess after reading validation.py and the nested spreadsheet IF formulas.

Prepared for Dulat Ismatulla; student signature pending.
Date: 2026-12-12.
