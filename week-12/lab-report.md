# Week 12 — Lab report

**Name:** Ismatulla Dulat
**Group:** MON 16:00-19:00
**Date:** 06.12.26

Fill in every section. **Do not delete, rename or renumber the headings.** The checker and the
grader find your answers by them. You can add rows to any table, but never remove its header.

---

## 1. Setup

| | |
| --- | --- |
| Starting point (`week-11`, `week-10`, `week-08` or `new`) | week-11 |
| Baseline commit — Part 1, step 5 | af88605 |
| Code-based stack (language, framework, test runner) | TypeScript, React, Vitest |
| Low-code builder | Google Sheets (live formula-based implementation) |
| Assistant (tool) | ChatGPT |
| Its exact model (with its version, or `not displayed`) | GPT-6.2 |
| Where the code build ran (Bolt.new / my computer / Codespace) | AI container (logic tests); student MacBook (browser at localhost:5173) |

---

## 2. Task 1 — the baseline

### 2.1 The frozen version

| | |
| --- | --- |
| Current version (commit hash) | af88605 |
| The availability function (file and name) | app/src/booking.ts availabilityReason |
| The booking data the page holds now | B1 10:00–11:00 |
| The behaviour I expect, in one sentence | Return availability without changing bookings. |

### 2.2 The existing checks

The command you ran and its **real** output, before any change. A project with no checks yet: write
`none:` and why, in the block.

```text
npm error code ENOTCACHED
npm error request to https://registry.npmjs.org/yallist/-/yallist-3.1.1.tgz failed: cache mode is 'only-if-cached' but no cached response is available.
npm error A complete log of this run can be found in: /home/oai/.npm/_logs/2026-12-05T20_13_02_238Z-debug-0.log
```

### 2.3 The baseline screenshot

The original Week 11 application was launched again on the student’s MacBook after the Week 12 implementation. `evidence/baseline.png` records the original interface retrospectively; it is not a screenshot taken before implementation. The original dependency installation failure remains recorded above.

---

## 3. Task 2 — the common contract, before any build

The fixed contract was supplied by the course. The Git contract commit was created retrospectively after implementation; it does not prove pre-build commit order.

### 3.1 The user story

As a student, I want to check room availability so that I can plan a visit.

### 3.2 SC1–SC6, for both builds

How each build will **show** the criterion: the field, the message, the rule.

| ID | Criterion (the deck's) | Code-based build | Low-code build |
| --- | --- | --- | --- |
| SC1 | Start time must be in the future. | Future start in UI | Future start in formula |
| SC2 | Duration must be greater than zero and at most 120 minutes. | Whole duration 1–120 in UI | Whole duration 1–120 in formula |
| SC3 | Overlapping bookings are unavailable. | Strict overlap in UI | Strict overlap in formula |
| SC4 | Blocked room is unavailable. | Blocked room in UI | Blocked room in formula |
| SC5 | Display a clear decision without changing existing bookings. | Read-only decision in UI | Read-only decision in formula |
| SC6 | Invalid input receives understandable feedback. | Clear reason and message in UI | Clear reason and message in formula |

### 3.3 Inputs and outputs

| Field | Type and allowed values | Code-based control or value | Low-code control or value |
| --- | --- | --- | --- |
| `start` | HH:MM | Start input | B6:B12 time values |
| `durationMinutes` | whole minutes | Duration input | C6:C12 number |
| `roomBlocked` | boolean | Checkbox | D6:D12 Yes/No (mapped to boolean) |
| `now` | HH:MM | Now input | E6:E12 time values |
| `bookings` | fixed B1 and B2 | Constant | A2:C3, labels and minute intervals |
| `isAvailable` | boolean | Decision | J6:J12 formula |
| `reasonCode` | six reason codes | Reason text | I6:I12 formula |
| `message` | text | Feedback | K6:K12 formula |

---

## 4. Task 3 — the code-based build

### 4.1 Three parts

| Part | File in `app/` (and function) | What it does |
| --- | --- | --- |
| Validation | app/src/contract.ts | Strict time parsing |
| Availability calculation | app/src/booking.ts | Ordered deterministic rules |
| UI display | app/src/App.tsx | Inputs and decision |

### 4.2 How to run it

```text
cd app
npm ci
npm test
npm run dev
```

### 4.3 The implementation prompt and the answer

What you sent, exactly (the deck's prompt with `[environment]` replaced, and the contract if you sent
it):

```text
Act as a software engineering assistant. Implement the Smart Campus availability contract in React and TypeScript. Keep all six acceptance criteria unchanged. Use fictional data only. Separate deterministic booking rules from presentation. Explain limitations and provide tests. Do not invent successful test results.
```

The assistant's answer, pasted unedited (its description of each changed file is enough if the code
is long):

```text
AI implementation summary (not a separate historical prompt response): contract.ts validates time and adapts duration to the existing booking rules. App.tsx displays the fixed bookings, input fields and reason code. The existing booking function remains unchanged. Logic tests ran through compiled TypeScript; the React build was not run at that stage, but was later launched on the student MacBook.
```

### 4.4 Every changed file, decided

**Decision:** `accept`, `modify` or `reject`.

| File | What the assistant changed | Decision | Why |
| --- | --- | --- | --- |
| app/src/contract.ts | Added adapter | accept | AI review: preserves rules |
| app/src/App.tsx | Updated controls | accept | AI review: matches contract |

### 4.5 Desktop and narrow screens

<!-- What evidence/code-desktop.png and evidence/code-narrow.png show, and anything you changed so the
     page works at phone width. Write below this line -->

`evidence/code-desktop.png` and `evidence/code-narrow.png` show the running React application at desktop width and a 375 × 812 responsive viewport. Both show T1 (11:30, 60 minutes, 09:00, unblocked) returning available, with the reason and message visible. The narrow layout fits the visible viewport. DevTools shows an error indicator; its cause has not been inspected.

---

## 5. Task 4 — the low-code build

### 5.1 The builder

| | |
| --- | --- |
| Builder | Google Sheets |
| Plan (must be a free one: say so) | free (Google Sheets used; no paid subscription required for this implementation) |
| Built-in AI used (`no`, or `yes` and for what) | no |
| Export (what is in `lowcode/`) | lowcode/formulas.txt, README.md and the actual Google Sheets export lowcode/smart-campus.xlsx |

### 5.2 The configuration

| | |
| --- | --- |
| Start-time control | B6:B12, time values |
| Duration control | C6:C12 number |
| Room-status control | D6:D12, Yes/No text |
| Current-time control | E6:E12, time values |
| Bookings data (where B1 and B2 live) | A2:C3: B1 = 600–660, B2 = 840–900 |
| Availability workflow (the rules, in order) | invalid_time, past_time, too_long, room_blocked, overlap, available |
| Expressions or scripts (paste each one) | G:H convert times to minutes; I applies the ordered rules; J returns a boolean; K maps the reason to feedback; L checks the expected result; B14:C14 check the fixed bookings. The working expressions are recorded below. |

```text
G6: =IFERROR(IF(ISNUMBER(B6),IF(AND(B6>=0,B6<1),ROUND(B6*1440,0),-1),IF(REGEXMATCH(TO_TEXT(B6),"^([01][0-9]|2[0-3]):[0-5][0-9]$"),VALUE(LEFT(B6,2))*60+VALUE(RIGHT(B6,2)),-1)),-1)
H6: =IFERROR(IF(ISNUMBER(E6),IF(AND(E6>=0,E6<1),ROUND(E6*1440,0),-1),IF(REGEXMATCH(TO_TEXT(E6),"^([01][0-9]|2[0-3]):[0-5][0-9]$"),VALUE(LEFT(E6,2))*60+VALUE(RIGHT(E6,2)),-1)),-1)
I6: =IFERROR(IF(OR(G6<0,H6<0,NOT(ISNUMBER(C6)),C6<>INT(C6),C6<=0,G6+C6>1440),"invalid_time",IF(G6<=H6,"past_time",IF(C6>120,"too_long",IF(D6="Yes","room_blocked",IF(OR(AND(G6<$C$2,G6+C6>$B$2),AND(G6<$C$3,G6+C6>$B$3)),"overlap","available"))))),"invalid_time")
J6: =I6="available"
K6: =SWITCH(I6,"available","Room is available.","overlap","Booking overlaps.","room_blocked","Room is blocked.","invalid_time","Invalid input.","too_long","Maximum 120 minutes.","past_time","Start must be in the future.")
L6: =IF(I6=F6,"PASS","FAIL")
B14: =IF(AND(A2="B1",B2=600,C2=660,A3="B2",B3=840,C3=900),"unchanged","changed")
C14: =IF(B14="unchanged","PASS","FAIL")
```

G6:L6 are filled down to row 12. The first paste failed with formula syntax errors because of locale settings. The student changed the locale to United States and pasted the corrected formulas again; the subsequent screenshot shows eight passing cases.

### 5.3 What the builder cannot implement

One row per requirement it could not meet, and what you did instead. If it met them all, one row:
`none`, and how you know.

| Requirement | What I did instead |
| --- | --- |
| Dedicated application controls and strict input format | Editable spreadsheet cells replace a standalone form. Google Sheets auto-converts time values and the formula accepts numeric time serials; strict raw HH:MM validation and invalid blocked values are not fully verified. |

### 5.4 Incomplete, mocked or simulated

<!-- Name every part of the low-code build that is not real. "None" only if true. Write below this line -->

T1–T8 ran in the live Google Sheets document, as shown in `evidence/lowcode-result.png`. No acceptance verdict is simulated. Sharing permissions, formula protection and additional hostile input cases have not been verified.

---

## 6. Task 5 — the identical tests

**Input** and **Expected** come from README §3.5, copied **before** either build. **Verdict:**
`PASS`, `FAIL`, `SIMULATED` or `NOT RUN`.

| ID | Input | Expected | Code-based observed | Code verdict | Low-code observed | Low-code verdict |
| --- | --- | --- | --- | --- | --- | --- |
| T1 | 11:30, 60 | available | available | PASS | available | PASS |
| T2 | 10:30, 60 | overlap | overlap | PASS | overlap | PASS |
| T3 | 11:30, 60, blocked | room_blocked | room_blocked | PASS | room_blocked | PASS |
| T4 | 11:30, 0 | invalid_time | invalid_time | PASS | invalid_time | PASS |
| T5 | 11:30, 121 | too_long | too_long | PASS | too_long | PASS |
| T6 | 08:00, 30 | past_time | past_time | PASS | past_time | PASS |
| T7 | 13:00, 60 | available | available | PASS | available | PASS |
| T8 | after T1–T7 | unchanged | unchanged | PASS | unchanged | PASS |

---

## 7. Task 6 — the engineering effort

### 7.1 Minutes per phase

Whole minutes, timed as you went. Exact per-phase timings were not recorded. The first low-code error screenshot (01:24:15) and the passing screenshot (01:38:33) are about 14 minutes apart; this is elapsed time spanning troubleshooting and checking, not a separate measurement of either phase. Missing phase values must not be invented.

| Phase | Code-based | Low-code |
| --- | --- | --- |
| Setup | Not measured | Not measured |
| Implementation | Not measured | Not measured |
| Debugging | Not measured | Not measured |
| Testing | Not measured | Not measured |

### 7.2 Results

| | Code-based | Low-code |
| --- | --- | --- |
| Acceptance tests passed (`N/8`, as in §6) | 8/8 | 8/8 |
| Unresolved defects (a number) | 1 | 1 |

The code-side open issue is the uninvestigated DevTools error indicator. The low-code open issue is incomplete strict validation of the raw time/status input. Neither prevented the eight fixed cases from passing.

### 7.3 Review, export and version control

| | Code-based | Low-code |
| --- | --- | --- |
| How a change is reviewed | Source diff | Formula diff |
| How it is exported | Source files | Formula text |
| How it is version-controlled | Git | Git text export |

### 7.4 Measured or impression

**Kind:** `measured` or `impression`. At least one of each.

| Statement | Kind |
| --- | --- |
| Both implementations passed 8/8 fixed cases; the live Sheets verdicts and the code logic-test log are the evidence. | measured |
| Source review seems easier than reviewing long formulas across cells. | impression |

---

## 8. Task 7 — the security review

**Result:** `ok`, `issue` or `n/a` (with the reason in the evidence).

| Area | What I inspected or tried | Code-based | Low-code | Evidence |
| --- | --- | --- | --- | --- |
| Input validation and output handling | Source review and fixed acceptance cases | issue | issue | Both reject zero duration (T4). Additional abc, -5 and HTML-like inputs have not been confirmed; strict spreadsheet input typing is incomplete. |
| Permissions and public sharing | Source review only | issue | issue | Live runtime and account checks incomplete; see code-tests.txt |
| Secrets | Source review only | issue | issue | Live runtime and account checks incomplete; see code-tests.txt |
| Connector access | Source review only | issue | issue | Live runtime and account checks incomplete; see code-tests.txt |
| Dependency and platform updates (SCA) | Source review only | issue | issue | Live runtime and account checks incomplete; see code-tests.txt |
| Safe manual runtime checks (DAST) | Browser T1 and live sheet T1–T8 | issue | issue | Functional runtime screenshots exist; dedicated security probes and DevTools error investigation remain unverified. |

**Only my own builds and my own account were tested:** yes

---

## 9. Comparison and recommendation

### 9.1 The comparison matrix

Evidence, not opinions. *Functional tests* is `N/8`, as in §6. *Build and repair time* is
implementation + debugging from §7.1, in minutes.

| Criterion | Code-based | Low-code | Evidence |
| --- | --- | --- | --- |
| Functional tests | 8/8 | 8/8 | evidence/code-tests.txt and evidence/lowcode-result.png |
| Build and repair time | Not measured | Not measured | No reliable timing |
| Customization | React source and separate validation/booking modules | Editable cells and formulas | app/src and live sheet configuration |
| Security controls | Input validation and React text output | Formula validation and cell output | T4 rejects zero; dedicated security checks not confirmed |
| Versioning / portability | Git and source files | Spreadsheet and formula text export | Source and formula configuration; verify spreadsheet export locally |
| Ongoing cost | No paid dependency | Free Google Sheets plan | No paid subscription required for these builds |

### 9.2 The comparison prompt and the answer

What you sent, exactly (the deck's prompt, then what you attached or pasted):

```text
Compare these code-based and low-code implementations against the same requirements and test evidence. Assess correctness, maintainability, portability, cost, and security. Identify unsupported assumptions. For each risk, provide the observable evidence needed to verify it. Do not treat a platform as secure merely because it is low-code.
```

The updated assistant comparison (based on the new live evidence, not the earlier pre-test answer):

```text
Both implementations passed the eight fixed cases: the code logic test log and live Google Sheets screenshot support equivalent correctness for those inputs, not for every possible input. The TypeScript modules make changes easier to inspect in Git, while the sheet formulas can be reviewed cell by cell and exported as text. The code also ran at desktop and narrow widths. Both approaches can be used without a paid subscription for this exercise, but future hosting and scale costs are unknown. Security superiority is unsupported: verify malicious-input handling, the npm audit output, the sheet sharing and protection settings, and absence of credentials or external connectors. Portability beyond the tested environments requires a fresh installation and recalculation of the exported workbook. The code and low-code phase timings were not recorded separately, so a speed comparison would be unsupported.
```

### 9.3 Its claims, checked

**Label:** `confirmed`, `plausible` or `unsupported`.

| Claim (from the answer) | What I checked | Label |
| --- | --- | --- |
| Both builds passed eight fixed cases | evidence/code-tests.txt and evidence/lowcode-result.png | confirmed |
| TypeScript modules separate validation, logic and UI | app/src/contract.ts, booking.ts and App.tsx | confirmed |
| Formula export is portable to another spreadsheet environment | Text expressions exist; recalculation outside Google Sheets has not been verified | plausible |
| Either build is faster or more secure | No complete timing or security evidence | unsupported |

### 9.4 My recommendation

**Recommended:** code-based

<!-- At least 40 words, citing your own numbers from §6, §7 and §8. Write below this line -->

The code-based approach is recommended for future Smart Campus development. Both implementations passed 8/8 cases, so correctness on these inputs does not distinguish them. The code separates validation, booking rules and presentation and can be reviewed through Git. The spreadsheet remains useful for quick demonstrations and also passes the boundary test T7. The missing phase timings and incomplete security review mean neither implementation can be declared faster or more secure.

### 9.5 Checks I am keeping as FAIL or ERROR

| Check | Why it stays |
| --- | --- |
| L7 | section 7.1: whole minutes for both builds in setup; 7.1: whole minutes for both builds in implementation; 7.1: whole minutes for both builds in debugging (+1 more) |
| L12 | section 10: 14 words, the task asks for 80-150 |

---

## 10. Reflection

<!-- 80-150 words, in your own words, without the assistant: what the AI produced, what it got
     wrong, and what you verified yourself. Name at least one test case (T1...).
     Worthless: "Low-code was easier but code is more flexible. AI helped a lot."
     Worth everything: "The builder's AI wrote the overlap rule with <=, so T7 (13:00, 60 min) came
     back Unavailable; I fixed the expression to <. The comparison answer said the builder 'encrypts
     all data', which I marked unsupported: nothing on the free plan's settings page says so. Setup
     took 34 minutes against 6." -->

<!-- Write your reflection below this line -->

Student reflection required: write 80–150 words personally after reviewing T7 and the evidence.
