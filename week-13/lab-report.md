# Week 13 — Lab report

**Name:** Dulat Ismatulla
**Group:** MON 16:00–19:00 (confirm)
**Date:** 2026-12-12

Fill in every section. **Do not delete, rename or renumber the headings.** The checker and the
grader find your answers by them. You can add rows to any table, but never remove its header.
Write GitHub's real issue and pull request numbers (`#4`, not "Issue 1") wherever a number is asked.

---

## 1. Setup

| | |
| --- | --- |
| Starting point (`week-12`, `week-11` or `new`) | week-12 |
| Baseline commit — Part 1, step 5 | 10b3299 |
| Stack (language, framework, test runner) | TypeScript, React, Vite, Vitest |
| Test command | npm test |
| My GitHub username | Ismatulla607 |
| My reviewer's GitHub username (reviews my PR) | Serdarishe |
| The classmate whose PR I review (GitHub username) | Serdarishe |
| AI chat for Parts 7–8 (tool) | ChatGPT |
| Its exact model (with its version, or `not displayed`) | GPT-6.2 |

---

## 2. Task 1 — the repository baseline

### 2.1 README and .gitignore

| | |
| --- | --- |
| Setup command in `app/README.md` | npm ci |
| Test command in `app/README.md` | npm test |
| What `app/.gitignore` excludes | .env, .env.local, node_modules/, dist/, coverage/, .DS_Store |

The output of `git check-ignore -v week-13/app/.env week-13/app/<your generated folder>`, from the
repository root:

```text
week-13/app/.gitignore:4:.env	week-13/app/.env
```

### 2.2 The baseline tests

The test command and its **real** output on the baseline, before any change:

```text
npm test

> smart-campus-availability@0.0.0 test
> vitest run


 RUN  v2.1.9 /private/var/folders/mg/z7sltzdj39337_72shkdy94m0000gn/T/week13-runtime-x0unl0sy/app

 ✓ src/booking.test.ts (20 tests) 2ms
 ✓ src/explain.test.ts (12 tests) 4ms

 Test Files  2 passed (2)
      Tests  32 passed (32)
   Start at  00:33:46
   Duration  172ms (transform 25ms, setup 0ms, collect 30ms, tests 6ms, environment 0ms, prepare 72ms)
```

---

## 3. Task 2 — the issues

### 3.1 Two issues

| | Issue #1 — the message | Issue #2 — the regression test |
| --- | --- | --- |
| GitHub number | #15 | #16 |
| Title | Improve feedback for invalid duration > 120 | Add a regression test for 121 minutes |
| Current behaviour | Maximum duration is 120 minutes. | No dedicated test for the improved message |
| Expected behaviour | 121 minutes is too long. The limit is 120 minutes. Choose 120 minutes or less. | Regression test checks too_long, 121 and 120 |
| Acceptance criteria | AC2 duration is > 0 and <= 120 minutes; AC6 invalid inputs show understandable feedback. | C3 checks reason and message; C2 remains available; C7 bookings unchanged. |
| Owner (assignee) | Ismatulla607 | Ismatulla607 |
| Labels | enhancement | enhancement |
| Status (board column or open / closed) | open | open |
| Linked to | #16 | #15 |

### 3.2 The board

Both linked issues are open and labelled enhancement. Capture the actual GitHub issue list as evidence/issues.png; no screenshot yet.

## 4. Task 3 — the branch and the change

### 4.1 The branch

| | |
| --- | --- |
| Branch name | fix/duration-feedback |
| Created from | week-13 10b3299 |

### 4.2 Its commits

| Commit (short hash) | Message | Issue |
| --- | --- | --- |
| b370512 | Explain the 120-minute limit for long requests (#15) | #15 |
| af1c753 | Add C3 duration feedback regression test (#16) | #16 |

### 4.3 The changed files

| File in `app/` | What changed | Issue |
| --- | --- | --- |
| app/src/contract.ts | Dynamic duration feedback only | #15 |
| app/src/week13-duration.test.ts | C3, C2, C7 regression tests | #16 |

### 4.4 The message, before and after

| | Message for 11:30, 121 min |
| --- | --- |
| Before (baseline) | Maximum duration is 120 minutes. |
| After (branch) | 121 minutes is too long. The limit is 120 minutes. Choose 120 minutes or less. |

---

## 5. Task 4 — the tests

### 5.1 C1–C7, before and after

**Input** and **Expected** come from README §3.4. **Observed:** the reason code, then the message.
**Verdict** (for the branch): `PASS`, `FAIL` or `NOT RUN`.

| ID | Input | Expected | Before: observed | After: observed | Verdict |
| --- | --- | --- | --- | --- | --- |
| C1 | 11:30, 0 min | invalid_time | invalid_time — Enter a valid time and positive whole duration within the day. | invalid_time — Enter a valid time and positive whole duration within the day. | PASS |
| C2 | 11:30, 120 min | available | available — Room is available. | available — Room is available. | PASS |
| C3 | 11:30, 121 min | too_long | too_long — Maximum duration is 120 minutes. | too_long — 121 minutes is too long. The limit is 120 minutes. Choose 120 minutes or less. | PASS |
| C4 | 10:30, 60 min | overlap | overlap — Requested time overlaps a booking. | overlap — Requested time overlaps a booking. | PASS |
| C5 | 11:30, 60 min, blocked=yes | room_blocked | room_blocked — Room is blocked. | room_blocked — Room is blocked. | PASS |
| C6 | 13:00, 60 min | available | available — Room is available. | available — Room is available. | PASS |
| C7 | After C1–C6 | unchanged | unchanged — Bookings [{"start":600,"end":660},{"start":840,"end":900}] | unchanged — Bookings [{"start":600,"end":660},{"start":840,"end":900}] | PASS |

### 5.2 The suite on the branch

The regression test is app/src/week13-duration.test.ts, "C3: 121 minutes is too_long and says the limit".

```text
npm test

> smart-campus-availability@0.0.0 test
> vitest run


 RUN  v2.1.9 /private/var/folders/mg/z7sltzdj39337_72shkdy94m0000gn/T/week13-runtime-x0unl0sy/app

 ✓ src/explain.test.ts (12 tests) 5ms
 ✓ src/booking.test.ts (20 tests) 3ms
 ✓ src/week13-duration.test.ts (3 tests) 1ms

 Test Files  3 passed (3)
      Tests  35 passed (35)
   Start at  00:34:01
   Duration  177ms (transform 34ms, setup 0ms, collect 45ms, tests 9ms, environment 0ms, prepare 94ms)
```

### 5.3 Before and after

Actual Chrome screenshots show C3 with the old and new message.

## 6. Task 5 — the pull request

| | |
| --- | --- |
| Pull request URL | https://github.com/Ismatulla607/se-practice/pull/17 |
| Base ← compare | week-13 ← fix/duration-feedback |
| Title | Improve 121-minute duration feedback |
| Issues linked | #15, #16 |

```text
## Problem
Related to #15 and #16. The old message did not name the entered duration or corrective action.

## Changed files
- `week-13/app/src/contract.ts`: only the too_long message.
- `week-13/app/src/week13-duration.test.ts`: C3, C2 and C7 regression tests.

## Test evidence
C1–C7: 7/7 before and after; identical reason codes. Both complete npm test suites passed. Feature build succeeded. Actual logs and screenshots (if captured) are recorded on week-13 under evidence/.

## Risks
Display text only; no booking rule or fixture changes. Human review required before merge.
```

---

## 7. Task 6 — the human code review

### 7.1 The review I received

| | |
| --- | --- |
| Reviewer (GitHub username) | Serdarishe |

| # | The reviewer's comment | My answer | Changed |
| --- | --- | --- | --- |
| 1 | toContain('120') is weak, it pass if 120 is anywhere in text. Why not check the full message? | The test checks the reason code, entered duration, limit and corrective advice. Exact string matching would make it more sensitive to minor wording changes. The current assertions cover the required behaviour. | no — explanation supplied; reviewed head unchanged |
| 2 | bookings is Object.freeze in contract.ts, so it can never change. What does this C7 test really catch? | Object.freeze protects the current implementation, while C7 protects the expected behaviour against future refactoring. The test verifies that availability checks preserve the existing bookings. | no — explanation supplied; reviewed head unchanged |

**Decision:** approve

Only the too_long message changed, reason code is same and C2/C3 tests pass, so I approve.

### 7.2 The review I gave

| | |
| --- | --- |
| The pull request I reviewed (URL) | https://github.com/Serdarishe/se-practice/pull/22 |

| # | My comment | The author's answer | Changed |
| --- | --- | --- | --- |
| 1 | Does splitting the request into two bookings guarantee that both time slots will be available? The advice could be misleading without separate availability checks. | You are right, splitting does not guarantee both slots are free. I removed the split advice in 4ad4d09, now the message only says "Choose 120 minutes or less." and the C3 test checks there is no "split". | Current head differs from comment commit; inspect subsequent diff. |
| 2 | The C2 and C3 tests look correct. Is there an existing C7 test confirming that bookings remain unchanged after availability checks? | Yes, T8 in availability.test.js runs T1-T7 (T5 is 121 min) and then checks bookings are still exactly B1 and B2. So C7 is covered, no change. | no — explanation supplied; reviewed head unchanged |

**Decision:** approve

Both review comments have been addressed. The misleading splitting advice was removed, and the change preserves the booking rules.

---

## 8. Task 7 — the simulated AI-agent review

### 8.1 The prompt and the answer

Combined user prompt (the previously supplied PR #17 diff was the review input):

```text
Review my previously supplied diff in read-only mode as a security, performance and test reviewer. Provide findings with files, line numbers, severity and evidence. Do not edit files.

Draft a bounded background-agent task for a 121-minute validation test. Use an isolated feature branch and fictional test data only. Allow only repository inspection, focused edits and local tests. Return a diff, test output and a reviewable PR description. Require human approval before merge; do not deploy.

Files: app/src/contract.ts, app/src/booking.ts, app/src/week13-duration.test.ts. Test command: npm test.
```

AI review portion of the answer, unchanged:

```text
**Scope:** PR #17, issues #15 and #16. The supplied diff was reviewed without modifying any source files.

| Reviewer | File and line | Finding | Severity |
|---|---|---|---|
| Security | `contract.ts:10` | No credentials or sensitive information introduced. The message includes the requested duration only. | Low |
| Security | `contract.ts:10` | HTML injection protection cannot be fully verified without inspecting the rendering component. | Low |
| Performance | `contract.ts:10` | The change introduces only string interpolation, without additional loops, network requests or database operations. | Low |
| Tests | `week13-duration.test.ts:6–11` | C3 checks the reason code, rejected availability, entered duration, limit and corrective advice. | Low |
| Tests | `week13-duration.test.ts:14–16` | C2 verifies that exactly 120 minutes remains available. | Low |
| Tests | `week13-duration.test.ts:18–22` | C7 verifies that existing bookings remain unchanged after the tested request. | Low |

**Review conclusion:** The change is focused on presentation and regression testing. No booking decision changes are visible in the diff. The supplied runtime evidence confirms 35/35 passing tests, unchanged C1–C7 results and a successful production build. Rendering security remains unverified because the rendering component was outside the supplied diff.
```

### 8.2 The findings, classified

Classifications are bounded to local source/diff checks and recorded test logs; the student should inspect and approve the observations personally.

| Reviewer | Finding | File and line | Severity | Classification | What I checked |
| --- | --- | --- | --- | --- | --- |
| security | No secrets introduced in the changed message | app/src/contract.ts:10 | low | confirmed | Compared removed and added message in evidence/fix.diff and current contract; only the duration and fixed advice are included. |
| security | HTML injection protection in renderer not established | app/src/contract.ts:10 | low | unverified | The supplied diff does not include the rendering component; no XSS test was performed. |
| performance | Only message interpolation added | app/src/contract.ts:10 | low | confirmed | Compared message expressions in the diff; no additional loops or external operations in the changed expression. |
| tests | C3 checks reason, availability, duration and advice | app/src/week13-duration.test.ts:6 | low | confirmed | Checked assertions in the source and the recorded 35 passing tests. |
| tests | C2 accepts the exact 120-minute boundary | app/src/week13-duration.test.ts:14 | low | confirmed | Checked boundary assertions and the recorded feature suite output. |
| tests | C7 protects the tested request against booking mutation | app/src/week13-duration.test.ts:18 | low | confirmed | Checked JSON snapshot assertion and the recorded feature suite output. |

---

## 9. Tasks 8–9 — the background-agent task, the merge, the evidence

### 9.1 The agent-task prompt and the answer

Combined user prompt, including the exact deck wording:

```text
Review my previously supplied diff in read-only mode as a security, performance and test reviewer. Provide findings with files, line numbers, severity and evidence. Do not edit files.

Draft a bounded background-agent task for a 121-minute validation test. Use an isolated feature branch and fictional test data only. Allow only repository inspection, focused edits and local tests. Return a diff, test output and a reviewable PR description. Require human approval before merge; do not deploy.

Files: app/src/contract.ts, app/src/booking.ts, app/src/week13-duration.test.ts. Test command: npm test.
```

Agent-task portion of the answer, unchanged:

```text
| Field | Specification |
|---|---|
| Goal | Validate issue #16 and the 121-minute feedback from issue #15. |
| Branch | `validation/121-minute-test` |
| Allowed files | `app/src/contract.ts`, `app/src/booking.ts` (read-only), `app/src/week13-duration.test.ts` |
| Allowed commands | `git status`, `git diff`, `git log`, `npm test`, `npm run build` |
| Runtime limit | 15 minutes |
| Sandbox | Isolated local branch with fictional booking data |
| Forbidden | Credentials, production access, unrelated edits, remote writes, direct merge and deployment |
| Must return | Branch name, focused diff, exact test output and PR description |
| Approval | Independent human reviewer before merge |
| Rollback | Discard the isolated validation branch after preserving any required evidence. |

The agent must verify that 121 minutes returns `too_long`, the feedback identifies the 120-minute limit, exactly 120 minutes remains available, and existing bookings are unchanged. It must stop when verification is complete or when the runtime limit is reached and report any blockers.

This is a task specification, not a claim that a background agent has actually executed it.
```

### 9.2 My background-agent task

| | |
| --- | --- |
| Goal (the issue) | #16: add a C3 regression test for 121 minutes |
| Allowed files | app/src/week13-duration.test.ts, app/src/contract.ts (read only) |
| Allowed commands | git status, git diff, git log, npm ci, npm test, npm run build |
| Runtime limit | 15 minutes |
| Sandbox | Isolated feature branch; temporary local workspace, fictional data only |
| Forbidden | Secrets, credentials, production access, deployment, push or merge directly to main or week-13 |
| Must return | Branch, focused diff, test logs, pull request description for human submission |
| Human approval | Independent classmate and author; five gates before merge |
| Rollback | Discard the isolated branch or revert its reviewed commit |

### 9.3 The merge gate

| Gate (deck slide 29) | Met | Evidence |
| --- | --- | --- |
| Issue is clear and linked to the PR | yes | #15, #16, PR #17 |
| Diff is focused; no secrets or unrelated changes | yes | Only the two app files in evidence/fix.diff; dynamic text and regression tests |
| Required tests pass and evidence is visible | yes | 7/7 cases and both npm test logs; build log |
| Reviewer questions are answered | yes | GitHub PR #17: 2/2 reviewer comments have author replies. |
| Human reviewer approves before merge | yes | Serdarishe approved af1c753cf0e1f9e02770d0b5b76251ef7a6df963. |

**Decision:** MERGED

| | |
| --- | --- |
| Merge commit (if merged) | 216704b57cfc5a3fd90430e99c426c7ab154d07e |
| Blocker and next step (if NO MERGE) | Merged after all five gates; verified via GitHub. |

```text
* b7ed3d2 week-13: complete AI review and agent task
* 8f5e47e week-13: record approved merge and verification
*   216704b Merge pull request #17 from Ismatulla607/fix/duration-feedback
|\  
| * af1c753 Add C3 duration feedback regression test (#16)
| * b370512 Explain the 120-minute limit for long requests (#15)
* | c80f23d week-13: record mutual human review
* | 8168260 week-13: add issue screenshot and update evidence
* | 300a6d5 week-13: synchronize checker and declaration
* | e8111e3 week-13: record issues, test evidence and merge gate
|/  
* 10b3299 week-13: baseline with README and .gitignore
* 4b9fac8 readme
```

### 9.4 The evidence trace

| | |
| --- | --- |
| Issue IDs | #15, #16 |
| Branch | fix/duration-feedback |
| Commit IDs | b370512, af1c753 |
| Pull request | https://github.com/Ismatulla607/se-practice/pull/17 |
| Reviewer | Serdarishe (assigned; review pending) |
| Test result | C1–C7 7/7; both suites passed |
| Final merge status | MERGED |

### 9.5 Checks I am keeping as FAIL or ERROR

| Check | Why it stays |
| --- | --- |
| none | No failing checks. |

---

## 10. Reflection

<!-- 80-150 words, in your own words, without the assistant: what the collaboration prevented or
     improved. Name at least one issue (#4), case (C3) or review comment.
     Worthless: "Code review is important and teamwork helps. AI was useful."
     Worth everything: "My reviewer asked whether C2 still passed, and it did not: my new check used
     >= 120, so 120 minutes became too_long. Without the review that would have reached week-13.
     The AI's security reviewer said the message 'leaks the duration', which I marked unsupported:
     it is the student's own input. Issue #5's test now pins both the code and the limit." -->

<!-- Write your reflection below this line -->

Before this task, I thought a small change only needs a quick code fix and a test run. This practice helped me understand how important the team process is.

The most useful moment was the code review with Serdar. During the review, I noticed that his message suggested splitting a booking into two parts, but it did not check that both parts were available. After my comment, he changed the message and added an extra check to the test.

Serdar also pointed out a weakness in my regression tests. This helped me see the difference between checking the implementation and checking the expected behaviour.

Even when all 35 tests pass, an independent review can find a problem the developer missed. In future projects, I would like to use this approach even for small changes.
