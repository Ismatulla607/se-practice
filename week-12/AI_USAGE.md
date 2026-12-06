# AI Usage Disclosure — Week 12

Required by the course academic policy (Generative AI use level **D — AI-integrated**).
You are responsible for the accuracy, testing and integrity of everything you submit,
including anything an AI tool produced.

| Tool | Exact model / plan | Used for | Which files it touched |
| --- | --- | --- | --- |
| ChatGPT | GPT-6.2 | the code-based build, with the deck's implementation prompt (Task 3) | app/src/contract.ts, app/src/App.tsx, app/src/booking.ts |
| ChatGPT | GPT-6.2 | the low-code build: formula expressions for the Google Sheets build (Task 4) | lowcode/formulas.txt, lowcode/README.md |
| ChatGPT | GPT-6.2 | the comparison, with the deck's comparison prompt (Part 8) | none — a chat |

**Every file the assistant changed in Task 3 was reviewed by me before I accepted it (§4.4):** yes
<!-- contract.ts (adapter) and App.tsx (controls) were both read and accepted; the existing booking
     function was left unchanged. -->

**The contract and T1–T8's expected results were committed before either build:** yes

**No booking rule was changed to make one build pass:** yes

**No simulated, mocked or hand-typed result is counted as a PASS in §6:** yes

**I tested only my own builds and my own account in §8:** yes

**I labelled every claim in §9.3 after checking it myself:** yes

**I used another assistant as well (to explain an error, to draft text in lab-report.md, …):** no

**Every terminal output in lab-report.md was pasted from a real run, unedited:** yes

**Anything I accepted from the AI without fully understanding it:**
<!-- Напиши честно, например: -->
I accepted the time-to-minutes conversion formulas (G6, H6) without fully verifying the
REGEXMATCH edge cases; strict raw HH:MM validation in the spreadsheet was not fully tested.

Signed: <Ismatulla Dulat>
Date: 06.12.26