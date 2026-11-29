# AI Usage Disclosure — Week 11

| Tool | Exact model / plan | Used for | Which files it touched |
| --- | --- | --- | --- |
| ChatGPT Codex | GPT-6, exact version not displayed | Implementation, tests, fixes and report | booking.ts, explain.ts, App.tsx, explain.test.ts, lab-report.md, submission.yml |
| Three isolated Codex chats | GPT-6, exact version not displayed | Outputs for instructions A, B and C | none |
| Separate Codex reviewer | GPT-6, exact version not displayed | Read-only assessment of the diff | none |

- Codex reviewed all implementation files; each finding was verified by the student before being accepted or rejected.
- No API key, token or provider call is present in `app/src/`.
- The reviewer was instructed to work read-only and the working tree was clean before and after.
- Vitest output was copied from real terminal logs after the final fixes.
- Every AI-proposed change was decided by the student: accept, modify or reject.
- The final suite was rerun after the two fixes and is green.
- Model versions were not displayed by the tools; this is stated rather than guessed.
- The three prompt-comparison chats were isolated from each other and from the build session.

## Student attestation

I confirm that I tested, verified, and can defend everything submitted. AI was used as a tool under Level D, and all AI use is disclosed in this file.