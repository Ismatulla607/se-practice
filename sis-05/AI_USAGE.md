# AI Usage Disclosure — SIS #05

| Tool | Exact model / plan | Used for | Which files it touched |
| --- | --- | --- | --- |
| ChatGPT | GPT-6.2 / ChatGPT Plus | Source inspection, risk suggestions, pattern decision and agent-readiness guidance | Read baseline project/src, project/package.json, project/AGENTS.md |
| ChatGPT | GPT-6.2 / ChatGPT Plus | Regression test design, focused validation patches and agent instructions | project/src/booking.ts, project/checks/, project/scripts/, project/AGENTS.md, project/README.md |
| ChatGPT | GPT-6.2 / ChatGPT Plus | Diagnosing X4's old expectation and explaining verification commands | Suggested a change to project/src/booking.test.ts; student edited the test |
| ChatGPT | GPT-6.2 / ChatGPT Plus | Drafting and reconciling documentation, checker output and Git guidance | report.md, submission.yml, AI_USAGE.md, evidence/ |

**The risk review ran in a mode where the assistant could not modify files, and git status showed no change afterwards:** no — the initial inspection was part of an AI-assisted implementation workflow. A later chat exchange was read-only in practice (the student supplied baseline source and audit output and the assistant returned findings), but no separately restricted session or post-review status log was captured.

**Every finding in report.md §5.2 was labelled after I opened the file or ran the command myself:** no — the student personally reproduced R1/R2, printed baseline AGENTS.md, inspected the package scripts through npm, and ran npm audit. The unused explanation-module finding was based on assistant inspection and remains plausible. The assistant helped interpret findings and propose labels.

**Every change to project/ was reviewed by me as a diff before I accepted it:** no — the assistant prepared and reviewed candidate patches; the student integrated them, manually corrected X4's expectation, and independently executed the test commands. Full personal diff review has not been confirmed.

**AGENTS.md:** the baseline file was explicitly inspected and pasted into chat by the student; the assistant helped improve it. Automatic loading of the revised file in a separate coding-agent session is not claimed.

**The weaknesses, the labels, the scores, the decisions and the reflection are my own judgement, written by me:** no — risk analysis, proposed scores, pattern and release decisions, and report drafting received AI assistance. The student's own reflection is still outstanding.

**Every output in report.md was pasted from a real run, unedited:** yes — the initial sandbox core logs and the selected verbatim student terminal lines are from actual runs, with their origin indicated. Separate local log files from the earlier worktree are not present in the latest supplied archive; excerpts are retained in the report. Review summaries and risk scores are not presented as command output.

**No real credentials, confidential data or personal data are anywhere in sis-05/:** yes — except the course-required student identification in the report/declaration and identifying local paths in terminal logs; the application uses fictional data and no real credentials are included.

**Anything I accepted from the AI without fully understanding it:** full understanding of every proposed change has not been independently established. The student personally reproduced the baseline failures, ran npm ci, npm audit, Vitest and the production build, manually updated X4, reran the 32-test Vitest suite and seven core checks, and committed the project. Dependency upgrades were not applied; remaining advisories and full diff approval are outstanding.

Name: Dulat Ismatulla
Date: 06.12.2026
Signature: ____________________ (student to confirm after reading this disclosure).
