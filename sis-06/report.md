# SIS #06 — Report

**Name:** Dulat Ismatulla  
**Group:** MON 16:00–19:00 (from prior coursework; verify timetable)  
**Date:** 2026-12-12

Prepared with ChatGPT; student verification and reflection remain required. All runtime evidence below was collected in the assistant development environment.


## 1. Setup

|   |   |
| --- | --- |
| Application (name, and what it does in one line) | StockCheck — fictional inventory availability checker |
| The feature (one line) | Return one availability status for requested and available units |
| Starting version | new |
| Code-based stack | Python 3.13.5, Tk 8.6, standard library |
| Low-code platform and plan | Spreadsheet formulas (free local artifact_tool engine; XLSX portable to Google Sheets free account, import not tested) |
| Assistant (tool) | ChatGPT |
| Exact model | GPT-6.2 |
| Environment | Linux container, Python 3.13.5, Tk 8.6, Xvfb, terminal; no browser required for local tests |


## 2. Task 1 — baseline and requirements



### 2.1 User, problem, feature and scope

StockCheck is intended for a small fictional computer parts shop. A shop assistant receives a request for a number of items and needs to decide whether the current stock can satisfy it. Without a consistent rule, a worker could accept an order for more units than are available, confuse missing stock information with zero stock, or accidentally treat fractional quantities as physical products. The feature accepts a requested quantity and an available stock quantity, validates both inputs, and displays one clear status. The request must be a whole number from one to one hundred, while the stock must be a whole number from zero to one hundred. A missing or invalid stock quantity produces a separate unavailable status rather than an incorrect approval. The same request may be evaluated repeatedly without changing inventory because this feature is a read-only calculation, not an order system. The scope includes a local Python interface, a spreadsheet implementation, consistent validation, a shared test suite and security checks using fictional data. Customer identities, payments, inventory persistence, authentication, network integration and actual order reservations are outside the scope. The comparison focuses on whether a small deterministic rule can be expressed and maintained reliably in both approaches.

### 2.2 Acceptance criteria

| ID | Observable criterion | Kind | How I check it |
| --- | --- | --- | --- |
| AC1 | Valid request at or below stock returns AVAILABLE | normal | T1, T4 |
| AC2 | Valid request above stock returns INSUFFICIENT | normal | T2, T3 |
| AC3 | Invalid request returns INVALID_REQUEST | invalid input | T5, T6, T9–T11 |
| AC4 | Missing or invalid stock returns STOCK_UNAVAILABLE without crashing | failure | T8, T12 |
| AC5 | Repeating a valid input produces the same result without modifying stock | normal | T1, T7 |


### 2.3 Feature contract

| Part | Specification |
| --- | --- |
| Inputs (types, allowed ranges) | Numeric whole request 1–100; numeric whole stock 0–100; reject empty, text, boolean, fractions and out-of-range values. UI converts numeric text into numbers. |
| Outputs | One of AVAILABLE, INSUFFICIENT, INVALID_REQUEST, STOCK_UNAVAILABLE |
| Rules | Validate request first, stock second, compare request <= stock, no mutation |
| Error feedback | INVALID_REQUEST for invalid request; STOCK_UNAVAILABLE for missing or invalid stock |

| # | Input | Expected result |
| --- | --- | --- |
| 1 | request 5, stock 12 | AVAILABLE |
| 2 | request 12, stock 5 | INSUFFICIENT |
| 3 | request 0, stock 12 | INVALID_REQUEST |
| 4 | request 5, stock empty | STOCK_UNAVAILABLE |


## 3. Task 2 — code-based implementation



### 3.1 Structure

| Part | File in code/ | What it does |
| --- | --- | --- |
| Input validation | code/validation.py | Validates numeric type, bounds and whole quantity |
| Core logic | code/logic.py | Returns status with deterministic precedence |
| User-facing output | code/output.py; code/app.py | CLI parsing and status; Tk form and result |


### 3.2 Build and run

```text
python3 code/output.py 5 12
python3 code/output.py 5 ''
python3 tests/run_code.py
python3 code/app.py
```


### 3.3 Demonstration

`evidence/code-stockcheck.png` is a real capture of the running Tk interface after invoking Check availability for request 5 and stock 12. The screen shows AVAILABLE. The GUI capture was taken in the assistant Linux environment, not on the student Mac.

### 3.4 AI prompts, edits and my own decisions

| # | Kind | What | Why |
| --- | --- | --- | --- |
| 1 | prompt | User supplied SIS #06 brief and requested complete implementation | Follow contract-first and compare both builds |
| 2 | edit | Assistant tightened fractional validation and stock type-check order after failures | T9 and T8 failed in the initial run |
| 3 | decision | Assistant selected a small read-only inventory rule and Python standard library | No sensitive data, hosting, packages or external credentials; student approval pending |


## 4. Task 3 — low-code implementation



### 4.1 Platform

|   |   |
| --- | --- |
| Platform | Spreadsheet formulas, artifact_tool spreadsheet engine; XLSX export |
| Plan (free and its name) | free local runtime; no paid plan |
| Built-in AI used? | no; expressions generated by ChatGPT |
| Export in lowcode/ | lowcode/stockcheck.xlsx, lowcode/formulas.txt, lowcode/README.md |


### 4.2 Configuration

| Part | How I configured it |
| --- | --- |
| Inputs | Blue cells B5:C16 for requested units and stock |
| Rules | ISNUMBER, range comparisons, MOD for integer, IFERROR for invalid values, nested IF with request precedence |
| Outputs | Column D contains status formulas; E frozen expectations; F formula comparison |
| Sample data | Same 12 fictional cases from tests/cases.json |
| Expressions | Formula export lowcode/formulas.txt; D5:D16 and F5:F16 |

The actual formula-engine render is `evidence/lowcode-workbook.png`; it is not a screenshot from a Google Sheets account.

### 4.3 Restrictions and workarounds

| Restriction | Workaround |
| --- | --- |
| No cloud account access in this session | Export a portable XLSX and test formulas locally; student can import into Google Sheets |
| Spreadsheet inputs may be overwritten by editors | Clearly distinguish input and formula cells; avoid public edit sharing |
| Different spreadsheet engines may coerce entered text differently | Retest in the intended spreadsheet editor before sharing |


### 4.4 Incomplete, mocked or simulated

No simulated or manually supplied observed results were counted. Formula results were calculated locally by artifact_tool. Import into Google Sheets and an interactive screenshot from that builder are NOT RUN. This limits cross-platform claims.

## 5. Task 4 — common test suite

Frozen tests and contract were committed in the assistant preparation repository before either implementation (`5388e24`). The staged import recreates that order on the student branch, without claiming the student authored the earlier assistant work. T7 repeats T1 with the same data; the rule has no mutable inventory.

| ID | Category | Input | Expected | Code-based observed | Code verdict | Low-code observed | Low-code verdict |
| --- | --- | --- | --- | --- | --- | --- | --- |
| T1 | normal | request=5, stock=12 | AVAILABLE | AVAILABLE | PASS | AVAILABLE | PASS |
| T2 | normal | request=12, stock=5 | INSUFFICIENT | INSUFFICIENT | PASS | INSUFFICIENT | PASS |
| T3 | boundary | request=1, stock=0 | INSUFFICIENT | INSUFFICIENT | PASS | INSUFFICIENT | PASS |
| T4 | boundary | request=100, stock=100 | AVAILABLE | AVAILABLE | PASS | AVAILABLE | PASS |
| T5 | invalid | request=0, stock=12 | INVALID_REQUEST | INVALID_REQUEST | PASS | INVALID_REQUEST | PASS |
| T6 | invalid | request=101, stock=12 | INVALID_REQUEST | INVALID_REQUEST | PASS | INVALID_REQUEST | PASS |
| T7 | repeated | request=5, stock=12 | AVAILABLE | AVAILABLE | PASS | AVAILABLE | PASS |
| T8 | error | request=5, stock=None | STOCK_UNAVAILABLE | STOCK_UNAVAILABLE | PASS | STOCK_UNAVAILABLE | PASS |
| T9 | invalid | request=2.5, stock=12 | INVALID_REQUEST | INVALID_REQUEST | PASS | INVALID_REQUEST | PASS |
| T10 | invalid | request=<script>, stock=12 | INVALID_REQUEST | INVALID_REQUEST | PASS | INVALID_REQUEST | PASS |
| T11 | invalid | request=None, stock=12 | INVALID_REQUEST | INVALID_REQUEST | PASS | INVALID_REQUEST | PASS |
| T12 | error | request=5, stock=-1 | STOCK_UNAVAILABLE | STOCK_UNAVAILABLE | PASS | STOCK_UNAVAILABLE | PASS |

Low-code observed values are from the local spreadsheet runtime, not Google Sheets. Raw logs: `evidence/fix-2-test.txt`, `evidence/lowcode-tests.txt`.

## 6. Task 5 — agentic code review



### 6.1 The review

The assistant inspected the initial committed source and baseline tests before editing, using read-only file display and Git status commands. The review was an assistant self-review, not a separate student-sent exchange. No separate student-authored exact review prompt is available; the following is the review scope and findings recorded by the assistant, not a verbatim separate dialogue.

Review scope: do not modify files while inspecting correctness, security, maintainability, testing and failure handling.

The initial validation accepts fractional requests and checks stock range before its type, which explains T9 and T8. The runner covers the domain function but not interactive events. The command line parser permits arbitrarily long strings, although inputs stay local and are not interpreted as commands. A concern about repeated requests changing inventory is unsupported because decide has no assignment to persistent state. The two reproducible functional errors should be corrected before release. Student should send their own read-only review prompt and paste the real reply here.

### 6.2 The findings, investigated

| # | Finding (short) | Area | What I opened or ran | Label | Evidence or why not |
| --- | --- | --- | --- | --- | --- |
| 1 | Fractional requests accepted | correctness | Initial T9 | confirmed | code/validation.py initial line 2; T9 returned AVAILABLE |
| 2 | Absent stock throws TypeError | failure handling | Initial T8 | confirmed | code/validation.py initial line 6; T8 exception |
| 3 | No automated GUI event coverage | testing | Opened tests/run_code.py | confirmed | code/app.py GUI not invoked by tests/run_code.py; domain only |
| 4 | No length limit on pasted input | security | Opened parser and Tk Entry | confirmed | code/output.py parse_input and code/app.py Entry have no length cap; local-only impact |
| 5 | Repeated calls might mutate inventory | maintainability | Opened decide; repeated T1 and T7 | unsupported | code/logic.py returns status only; no shared state or persistence |


### 6.3 The first fix

**Finding:** #1

**What I changed, and why:**

Add an integer equality check after the safe numeric range check to reject fractional quantities.

The diff (`git diff`), or `not feasible` and why:

```text
diff --git a/sis-06/code/validation.py b/sis-06/code/validation.py
index a226c74..e320a13 100644
--- a/sis-06/code/validation.py
+++ b/sis-06/code/validation.py
@@ -1,5 +1,5 @@
 def valid_request(value):
-    return type(value) in (int, float) and 1 <= value <= 100
+    return type(value) in (int, float) and 1 <= value <= 100 and int(value) == value
 
 
 def valid_stock(value):
```

The re-test:

```text
T1 PASS AVAILABLE
T2 PASS INSUFFICIENT
T3 PASS INSUFFICIENT
T4 PASS AVAILABLE
T5 PASS INVALID_REQUEST
T6 PASS INVALID_REQUEST
T7 PASS AVAILABLE
T8 FAIL TypeError: '<=' not supported between instances of 'int' and 'NoneType'
T9 PASS INVALID_REQUEST
T10 PASS INVALID_REQUEST
T11 PASS INVALID_REQUEST
T12 PASS STOCK_UNAVAILABLE
11/12 passed
```


### 6.4 The second fix

**Finding:** #2

**What I changed, and why:**

Check the numeric type before comparing stock with bounds to prevent an exception on absent stock.

The diff (`git diff`), or `not feasible` and why:

```text
diff --git a/sis-06/code/validation.py b/sis-06/code/validation.py
index e320a13..b62a79b 100644
--- a/sis-06/code/validation.py
+++ b/sis-06/code/validation.py
@@ -3,4 +3,4 @@ def valid_request(value):
 
 
 def valid_stock(value):
-    return 0 <= value <= 100 and type(value) in (int, float) and int(value) == value
+    return type(value) in (int, float) and 0 <= value <= 100 and int(value) == value
```

The re-test:

```text
T1 PASS AVAILABLE
T2 PASS INSUFFICIENT
T3 PASS INSUFFICIENT
T4 PASS AVAILABLE
T5 PASS INVALID_REQUEST
T6 PASS INVALID_REQUEST
T7 PASS AVAILABLE
T8 PASS STOCK_UNAVAILABLE
T9 PASS INVALID_REQUEST
T10 PASS INVALID_REQUEST
T11 PASS INVALID_REQUEST
T12 PASS STOCK_UNAVAILABLE
12/12 passed
```


## 7. Task 6 — security assessment



### 7.1 Threat model

|   |   |
| --- | --- |
| Assets | Correct availability status and fictional stock numbers, source and formulas |
| Trust boundaries | Untrusted local user inputs cross into validation; spreadsheet input cells cross into formulas |
| Attack surfaces | CLI arguments, Tk entries, editable workbook cells, file sharing |
| Likely misuse | Negative/fractional or huge input, formula replacement, sharing with edit rights, missing stock |


### 7.2 Inspection

| Area | What I inspected | Result | Evidence |
| --- | --- | --- | --- |
| Input / output handling | Type, bounds, integer checks and status output | ok | T5, T6, T8–T12 |
| Injection or XSS | No browser/SQL/eval; fixed status strings, hostile input rejected | ok | evidence/dast.txt; code/output.py |
| Permissions | Local files only; workbook formulas editable | issue | No protection against an editor altering formulas; lowcode/README.md |
| Public sharing | No cloud publication performed | n/a | Local export only; do not grant anonymous editing |
| Secrets | Imports and source inspected; no credentials | ok | evidence/sast-sca.txt; standard library only |


### 7.3 SAST, DAST and SCA

| Kind | What it is, in my words | What I applied to this project | Result |
| --- | --- | --- | --- |
| SAST | Inspect source without running the feature | Manual inspection of validation, parsing and output; python compileall | Two validation issues fixed; no dynamic execution found |
| DAST | Exercise running implementation with hostile and missing inputs | CLI with script text, negative number, blank stock, fraction, valid request | Five statuses printed as expected; evidence/dast.txt |
| SCA | Review dependencies and their exposure | Inspected imports: argparse, tkinter and local modules; no third-party app packages | n/a for package audit; Python and Tk runtime still need OS updates |


### 7.4 Agent tool permissions and prompt-injection exposure

The assistant could read and write project files and run local test commands in a sandbox. During inspection it only displayed committed source and reviewed test output. The application never sends user data to an AI, shell or database. If future versions send spreadsheet content to a model, that content must be treated as untrusted data, not instructions. Limit the agent to repository files, avoid credentials, and require approval before external writes.

## 8. Task 7 — compare the approaches



### 8.1 Time, in minutes

Assistant preparation elapsed phase timers (rounded to whole minutes; sub-minute phases appear as 0). Code setup was about 1 second, initial implementation including first test about 27 seconds, fixes about 2 seconds. Low-code implementation, calculation, rendering and export together took about 61 seconds, including environment and evidence work; no separate low-code phase timers were recorded, so the zeros for setup/debug/testing denote no separately timed phase, not proof of zero effort. Student time is not measured.

| Phase | Code-based | Low-code |
| --- | --- | --- |
| Setup | 0 | 0 |
| Implementation | 0 | 1 |
| Debugging | 0 | 0 |
| Testing | 0 | 0 |


### 8.2 Comparison matrix

| Criterion | Code-based | Low-code | Evidence |
| --- | --- | --- | --- |
| Test pass count | 12/12 | 12/12 | Final domain tests and local workbook formula tests in evidence/ |
| Customization | Separate Tk/CLI views | Editable spreadsheet styling and formulas | code/app.py; lowcode/stockcheck.xlsx |
| Maintainability | Small explicit validation and logic functions | Repeated row formulas; portable formula text | code/validation.py; lowcode/formulas.txt |
| Security controls | Input checks, fixed output; no network | Input checks; formulas editable | T10, T11; lowcode/README.md |
| Portability / versioning | Text source and Git diffs | XLSX binary plus text formula export | evidence/fix-1.diff; lowcode/formulas.txt |
| Cost | Free Python standard library | Free local spreadsheet runtime; no account purchase | No paid services or app dependencies |


### 8.3 My selection

**Selected:** code-based

The code-based version is the assistant’s proposed selection for this feature because the final twelve tests pass and the validation changes are small, reviewable Git diffs. The spreadsheet also passes twelve cases locally and is useful for a quick table demonstration. However, editable formula cells and unverified import behavior add uncertainty when sharing it with other users. The Python version has a clearer path for adding automated regression tests without exposing credentials or relying on a cloud account. Student approval remains necessary.

## 9. Task 8 — final engineering decision



### 9.1 Summary

|   |   |
| --- | --- |
| Confirmed defects | Fractional request accepted (T9), missing stock exception (T8), GUI coverage gap and unrestricted input length |
| Fixes | Integer validation and stock type-check ordering; final suite 12/12 |
| Remaining limitations | GUI only smoke-tested; spreadsheet cloud import not verified; no persistent inventory by design |
| Residual security risks | Untrusted file edits, local huge input, runtime updates and spreadsheet sharing |


### 9.2 Release decision

**Decision:** Ready with conditions

The Python feature is ready for a fictional local demonstration because T8 and T9 now pass and all twelve domain cases match their expected outputs. Before a real release, the owner should verify the interface on their machine, limit unusually long inputs, and test the target spreadsheet environment if it will be shared. No real inventory changes or personal data are supported.

## 10. Reflection

Student-authored reflection required (150–200 words). Write your own account of the two failed tests, the fixes, what you personally verified and what you would choose. The assistant has not written this section on the student’s behalf.

**Next improvement:** Add an automated GUI regression test and test spreadsheet import in Google Sheets.

## 11. AI evidence appendix



### 11.1 Exchange 1

|   |   |
| --- | --- |
| Tool and date | ChatGPT, 2026-12-12 |
| Exact model | GPT-6.2 |
| Prompt (summary) | User provided the SIS #06 brief and asked to complete the assignment |
| Output I used | Assistant prepared contract, Python app, spreadsheet formulas and evidence |
| Problems I found in it | Initial T8 and T9 failed |
| Changes I made | Assistant fixed both validation defects; student approval pending |
| Verification sources | evidence/code-before.txt, fix-1.diff, fix-2.diff, fix-2-test.txt |


### 11.2 Exchange 2

A second actual student-to-assistant exchange is required. Suggested next step: send a read-only review request with the five areas, then paste the real prompt, response and your verification. No fictitious dialogue is included.

### 11.3 Checks I am keeping as FAIL or ERROR

| Check | Why it stays |
| --- | --- |
| L8 | Separate student-authored read-only review prompt and reply not supplied. |
| L16 | Student reflection must be written by the student. |
| L17 | Only one actual student-to-assistant exchange recorded so far. |

