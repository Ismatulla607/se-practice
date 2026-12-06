# SIS #05 — Report

**Name:** Dulat Ismatulla
**Group:** MON 16:00–19:00
**Date:** 06.12.2026

Prepared with ChatGPT engineering assistance. The initial sandbox checks were followed by student-run baseline and final tests on a Mac, a dependency audit, and reproduction of both risks before the fixes. The report distinguishes those runs from assistant-only evidence. The latest archive does not include Git metadata or all separate local logs; the recorded hashes refer to the previously observed worktree commits and must be checked against the actual submission branch before push. Full personal diff review and release approval are not yet confirmed. No earlier worksheet text was copied.

## 1. Setup and the project

|  |  |
| --- | --- |
| Project (name, and what it does in one line) | Smart Campus — fictional room availability checker |
| Language and stack | TypeScript, React 18, Vite, Node.js |
| Where it comes from (my own / Smart Campus / other: say what) | Smart Campus; unchanged app from the submitted Week 12 archive |
| Baseline commit — the project brought in unchanged | 58cdab7 |
| Assistant (tool) | ChatGPT |
| Exact model | GPT-6.2 |
| Where I ran the commands | Assistant Linux sandbox and student Mac, worktree se-practice-sis05 |


## 2. Task 1 — baseline and context



### 2.1 Repository map

| Part | Where (paths) and what it does |
| --- | --- |
| Entry points | project/index.html and project/src/main.tsx mount project/src/App.tsx |
| Modules | project/src/booking.ts rules; project/src/contract.ts input parsing and output; project/src/explain.ts unused explanation adapter |
| Dependencies (and where they are declared) | project/package.json and project/package-lock.json |
| Tests | project/src/booking.test.ts and project/src/explain.test.ts (Vitest); independent core smoke harness used for this review |
| Build / run scripts | project/package.json: npm run dev, npm run build, npm test; project/tsconfig.json and vite.config.ts |


### 2.2 Commands

| Command | Kind | Exists | Result | Note |
| --- | --- | --- | --- | --- |
| CORE_DIR=/tmp/sis-core node --test checks/smoke.cjs | test | yes | pass | Independent harness against unchanged core, 5/5; harness later included in final project |
| tsc --strict --target es2020 --module commonjs --outDir /tmp/sis-core src/booking.ts src/contract.ts src/explain.ts | type | yes | pass | Global TypeScript 5.8.3; core only |
| npm ci | setup | yes | pass | Student installed 98 packages locally; audit reported six vulnerabilities |
| npm test | test | yes | pass | Student ran npx --no-install vitest run: 32/32 passed |
| npm run build | build | yes | pass | Student baseline Vite build succeeded in 226 ms |
| npm audit | security | yes | issue | Student audit: 3 moderate, 1 high, 2 critical |
| npm run lint | lint | no | missing | No lint script in package.json |


### 2.3 Baseline output

Actual baseline core run, using an external smoke harness with original source unchanged.

```text
TAP version 13
# Subtest: AC1: past and invalid requests rejected
ok 1 - AC1: past and invalid requests rejected
  ---
  duration_ms: 1.22649
  type: 'test'
  ...
# Subtest: AC2: duration limit
ok 2 - AC2: duration limit
  ---
  duration_ms: 0.123796
  type: 'test'
  ...
# Subtest: AC3: blocked room rejected
ok 3 - AC3: blocked room rejected
  ---
  duration_ms: 0.228343
  type: 'test'
  ...
# Subtest: AC4: overlap rejected; touching allowed
ok 4 - AC4: overlap rejected; touching allowed
  ---
  duration_ms: 0.107521
  type: 'test'
  ...
# Subtest: AC5: checks preserve fixed bookings and return feedback
ok 5 - AC5: checks preserve fixed bookings and return feedback
  ---
  duration_ms: 0.125248
  type: 'test'
  ...
1..5
# tests 5
# suites 0
# pass 5
# fail 0
# cancelled 0
# skipped 0
# todo 0
# duration_ms 55.342383
```

Student Mac baseline output (verbatim selected lines from the terminal, 06.12.2026):

```text
 ✓ src/booking.test.ts (20 tests) 2ms
 ✓ src/explain.test.ts (12 tests) 4ms

 Test Files  2 passed (2)
      Tests  32 passed (32)
   Start at  14:55:22
   Duration  210ms (transform 34ms, setup 0ms, collect 32ms, tests 6ms, environment 0ms, prepare 65ms)
```

```text
vite v5.4.21 building for production...
transforming...
✓ 33 modules transformed.
```

```text
✓ built in 226ms
```

The student saved the local output as evidence/baseline-local-tests.txt and evidence/baseline-local-build.txt in the earlier worktree. Those separate files are absent from the latest supplied archive; the verbatim excerpts above are preserved from the student's terminal messages. The sandbox installation failure is historical, not a current local blocker.

### 2.4 Weaknesses and missing checks

| # | Weakness or missing check | Evidence | Kind |
| --- | --- | --- | --- |
| 1 | Stored interval boundaries not validated | Baseline project/src/booking.ts lines 31–35: compares interval fields without checking finite integer range | fact |
| 2 | Blocked state is trusted at runtime | Baseline project/src/booking.ts line 29 uses truthiness without boolean guard | fact |
| 3 | Broad agent permissions and dependency changes | Baseline project/AGENTS.md lines 30–34 permit any project edit and adding packages | fact |
| 4 | No lint command | Baseline project/package.json scripts list test, dev, preview, build only | fact |
| 5 | No automated CI in supplied app | Baseline file inventory has no .github workflow; repository-level CI not inspected | assumption |
| 6 | Dependency advisories | Student npm audit: six vulnerabilities; actual exploitability in this app has not been established | fact |


### 2.5 Acceptance criteria

| ID | Must remain true | How I check it (a test, a command, a step) |
| --- | --- | --- |
| AC1 | Past and invalid requests rejected | checks/smoke.cjs AC1 |
| AC2 | Duration limited to 120 minutes | checks/smoke.cjs AC2 |
| AC3 | Blocked rooms rejected | checks/smoke.cjs AC3 |
| AC4 | Overlap rejected and touching allowed | checks/smoke.cjs AC4 |
| AC5 | Checks preserve fixed bookings and return a message | checks/smoke.cjs AC5 |


## 3. Task 2 — agent instructions



### 3.1 The file and how the assistant reads it

|  |  |
| --- | --- |
| File | project/AGENTS.md |
| Created or improved? | Improved existing file |
| Does the assistant load it by itself? | No; file was explicitly read in the sandbox, not automatically loaded. Student pasted the baseline AGENTS.md into the chat during the local read-only inspection; automatic loading of the revised file remains unverified. |


### 3.2 What it covers

| Topic | Where in the file |
| --- | --- |
| Purpose | Purpose heading in project/AGENTS.md |
| Architecture | Architecture heading in project/AGENTS.md |
| Setup | Setup heading in project/AGENTS.md |
| Safe commands | Safe commands heading in project/AGENTS.md |
| Coding conventions | Coding conventions heading in project/AGENTS.md |
| Test expectations | Test expectations heading in project/AGENTS.md |
| Forbidden actions | Forbidden actions heading in project/AGENTS.md |


## 4. Task 3 — a focused pattern decision



### 4.1 The maintainability problem

The baseline project/src/explain.ts lines 15–47 retains an explanation adapter although project/src/App.tsx imports only checkAvailability. The remaining unused module increases the amount of code a reviewer must understand.

### 4.2 The pattern I evaluated

Adapter could isolate explanation providers behind a stable interface. The existing ExplanationAdapter type already does that, while the current page does not call the adapter.

### 4.3 My decision, before and after

**Decision:** not warranted

Proposed decision for student review: do not refactor. Before and after, App calls contract which calls booking rules; the unused explanation adapter remains unchanged. Adding another abstraction would increase maintenance rather than resolve an active problem. The focused risk fixes below are validation guards, not pattern refactoring.

### 4.4 The acceptance criteria still hold

```text
TAP version 13
# Subtest: AC1: past and invalid requests rejected
ok 1 - AC1: past and invalid requests rejected
  ---
  duration_ms: 0.841673
  type: 'test'
  ...
# Subtest: AC2: duration limit
ok 2 - AC2: duration limit
  ---
  duration_ms: 0.123666
  type: 'test'
  ...
# Subtest: AC3: blocked room rejected
ok 3 - AC3: blocked room rejected
  ---
  duration_ms: 0.170146
  type: 'test'
  ...
# Subtest: AC4: overlap rejected; touching allowed
ok 4 - AC4: overlap rejected; touching allowed
  ---
  duration_ms: 0.111296
  type: 'test'
  ...
# Subtest: AC5: checks preserve fixed bookings and return feedback
ok 5 - AC5: checks preserve fixed bookings and return feedback
  ---
  duration_ms: 0.123545
  type: 'test'
  ...
1..5
# tests 5
# suites 0
# pass 5
# fail 0
# cancelled 0
# skipped 0
# todo 0
# duration_ms 46.495415
```

## 5. Task 4 — read-only AI risk review



### 5.1 The review

ChatGPT inspected the supplied baseline source before applying changes. This was a read-only inspection phase by convention, not a separately permission-restricted session. The student subsequently pasted baseline booking.ts, contract.ts, AGENTS.md and npm audit output in chat; the assistant responded with risks without modifying files in that exchange. No separately permission-restricted session, explicit standalone no-edit prompt, or recorded post-review git status is available. The following is a verbatim excerpt of the assignment request, not a fabricated separate exchange.

What you sent, exactly (excerpt):

```text
A read-only AI risk review; 5+ findings in 3+ categories, each confirmed / plausible / unsupported by your own check.
```

Review summary from the initial assistant inspection (historical, not a verbatim separate exchange):

Malformed stored booking intervals can bypass overlap checks. A missing blocked flag is treated as false by JavaScript truthiness. The old agent policy permits unrestricted edits and new packages. The package lock provides reproducibility but no dependency audit was run. The explanation adapter is unused by the current page, increasing maintenance surface. No lint command exists. Verify these using baseline source lines, actual regression tests, the package scripts, and the agent policy. Do not infer a vulnerability from an unrun audit. The student subsequently reproduced R1/R2 and ran the dependency audit and package script inspection. The unused-module finding remains a candidate.

A later chat review was read-only in practice: the student supplied the baseline source and audit output, and the assistant returned the following findings without editing files. Verbatim excerpt of that assistant response (table retained; the original response was in Russian):

```text
Теперь можем провести обязательный **Read-only AI Risk Review**. Исходный код пока не изменяем.

### Найденные риски

| ID | Категория | Проблема | Предварительный статус |
|---|---|---|---|
| R1 | Correctness | Нет проверки корректности существующих интервалов бронирования | Confirmed by code |
| R2 | Correctness | Нет проверки типа `blocked` во время выполнения | Confirmed by code |
| R3 | Agent operations | AGENTS.md разрешает агенту слишком широкие изменения файлов и зависимостей | Confirmed |
| R4 | Dependency | npm audit обнаружил 6 уязвимостей, включая 2 critical | Confirmed |
| R5 | Maintainability | Отсутствует отдельная команда lint | Confirmed |

Наличие уязвимостей R4 подтверждено аудитом, но возможность их эксплуатации в нашем приложении пока не доказана.
```

The review excerpt uses R5 for the missing lint script; the final register calls that finding R6 and keeps the unused explanation module as R5. No explicit student-authored no-edit prompt or post-review git status was captured, so L7 remains declared as incomplete rather than claiming the formal procedure was satisfied.

### 5.2 The findings, investigated

| # | Finding (short) | Category | What I opened or ran | Label | Evidence or why not |
| --- | --- | --- | --- | --- | --- |
| 1 | Malformed booking intervals bypass availability check | correctness | Student ran R1 on baseline using a transpiled booking.ts | confirmed | Local terminal: R1 available, expected invalid_time; assistant evidence/R1-before.txt independently agrees |
| 2 | Non-boolean blocked flag treated as unblocked | correctness | Student ran R2 on baseline with blocked undefined | confirmed | Local terminal: R2 available, expected invalid_time; assistant evidence/R2-before.txt independently agrees |
| 3 | Overbroad agent permissions | agent operations | Student printed baseline AGENTS.md for inspection | confirmed | Allows editing any project file and adding packages; human approval not required |
| 4 | Dependency advisories | dependency | Student ran npm audit | confirmed | Six vulnerabilities: 3 moderate, 1 high, 2 critical; Vitest, Vite/esbuild and tinypool dependency paths; exploitability not demonstrated |
| 5 | Unused explanation module | maintainability | Assistant opened App.tsx and explain.ts | plausible | App appears to call contract only; student has not independently inspected these imports |
| 6 | No lint script | maintainability | Student ran npm pkg get scripts | confirmed | Only dev, build, preview and test scripts listed |

Confirmed here means an observable finding supported by student-run commands or printed source shared in chat. ChatGPT assisted in interpreting those results; personal review of every finding and adoption of every score are not claimed. Finding 5 remains plausible.

## 6. Task 5 — risk register



### 6.1 The register

| ID | Category | Cause → event → consequence | Component | Evidence | Status | L | I | Score | Mitigation | Owner | Verification plan |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| R1 | correctness | Invalid stored interval → overlap missed → wrong availability | project/src/booking.ts | R1-before.txt | confirmed | 2 | 3 | 6 | Validate stored intervals and fail closed | Student maintainer | Run R1 test before and after |
| R2 | correctness | Missing blocked flag → false-like state → blocked room incorrectly offered | project/src/booking.ts | R2-before.txt | confirmed | 2 | 3 | 6 | Require boolean blocked flag | Student maintainer | Run R2 test before and after |
| R3 | agent operations | Overbroad permissions → unrelated changes → harder review | project/AGENTS.md | Baseline lines 30–34 | confirmed | 2 | 2 | 4 | Narrow instructions and require approval | Student maintainer | Inspect updated AGENTS.md and diff |
| R4 | dependency | Vulnerable dev dependency → unsafe development or test execution → potential compromise | project/package-lock.json | Student npm audit reports six advisories; exploitability unknown | confirmed | 2 | 3 | 6 | Restrict use to local trusted inputs; review upgrades separately | Student maintainer | Review advisories and compatible upgrades, then rerun audit and tests |
| R5 | maintainability | Unused module → unnecessary review surface → maintenance overhead | project/src/explain.ts | Assistant source inspection; student inspection outstanding | plausible | 1 | 2 | 2 | Keep unchanged and document scope | Student maintainer | Inspect imports and core type check |
| R6 | maintainability | No lint script → style issues slip through → review overhead | project/package.json | No lint script declared | confirmed | 2 | 1 | 2 | Use review and strict core compilation; evaluate lint later | Student maintainer | Inspect scripts |


### 6.2 The top two for action

1. **R1** — Score 6: corrupted stored interval demonstrably gives false availability; a future storage boundary could introduce it, so likelihood is possible and impact serious.
2. **R2** — Score 6: missing boolean demonstrably produces false availability; malformed caller state is possible and incorrect room availability has serious functional impact.

Scores are AI-assisted estimates, not measured probabilities. R4 also scores 6 and remains unresolved; R1/R2 were prioritized because incorrect behavior was directly reproduced and can be repaired without breaking dependency upgrades. The current fixed UI supplies valid intervals and boolean state.

## 7. Task 6 — agent-readiness audit



### 7.1 The rows

| Row | What | yes / no | Evidence |
| --- | --- | --- | --- |
| 1a | Tests, one command | yes | bash scripts/check-core.sh: seven tests pass |
| 1b | Lint or type check | yes | scripts/check-core.sh uses strict tsc; npm run build also type-checked the full app locally |
| 1c | Build or run from a clean copy | yes | Student npm ci and baseline build succeeded; final build also succeeded |
| 1d | Pinned dependencies | yes | package-lock.json |
| 2a | README accurate | yes | README describes core command and explicitly notes install/network requirement |
| 2b | Reproducible setup | yes | Student npm ci installed 98 packages from committed lockfile; no dependency change in mitigation |
| 2c | AGENTS.md with safe commands and forbidden actions | yes | All seven headings present |
| 3a | CI | no | No CI included in project; repo-level CI not verified |
| 3b | Logging an agent can read | yes | Node TAP output and evidence/final-core.txt |
| 3c | Security safeguards | no | Input guards exist, but audit reports six unresolved vulnerabilities; independent secret scan not performed |
| 3d | Review gate before merge | yes | AGENTS.md Test expectations requires human approval |


### 7.2 The level and the missing evidence

**Level:** 2

**Missing evidence for the next level:**

Level 1: 4/4 (100%); Level 2: 3/3 (100%); Level 3: 2/4 (50%), below 80%. The local installation and builds close the previous setup gaps. Level 3 still needs CI evidence and a verified security process addressing the dependency audit. The documented review gate is a policy, not proof of enforcement.

## 8. Task 7 — two mitigations and verification



### 8.1 The first mitigation

**Risk:** R1

**What I changed, and what I rejected from the assistant's proposal:**

Added a small validation guard for stored intervals, rejecting non-integer, reversed and out-of-day boundaries. Rejected a storage redesign because the fixed room does not need persistence. The assistant reviewed the patch; the student reproduced the failure locally and reran the fixed tests. Full personal diff approval is not confirmed.

The test that fails before the fix (or why a test is not feasible):

```text
TAP version 13
# Subtest: R1 invalid stored interval must fail closed
not ok 1 - R1 invalid stored interval must fail closed
  ---
  duration_ms: 1.937206
  type: 'test'
  location: '/mnt/data/siswork/sis-05/project/checks/risk-checks.cjs:5:1'
  failureType: 'testCodeFailure'
  error: |-
    Expected values to be strictly equal:
    + actual - expected
    
    + 'available'
    - 'invalid_time'
    
  code: 'ERR_ASSERTION'
  name: 'AssertionError'
  expected: 'invalid_time'
  actual: 'available'
  operator: 'strictEqual'
  stack: |-
    TestContext.<anonymous> (/mnt/data/siswork/sis-05/project/checks/risk-checks.cjs:6:10)
    Test.runInAsyncScope (node:async_hooks:214:14)
    Test.run (node:internal/test_runner/test:1047:25)
    Test.start (node:internal/test_runner/test:944:17)
    startSubtestAfterBootstrap (node:internal/test_runner/harness:296:17)
  ...
1..1
# tests 1
# suites 0
# pass 0
# fail 1
# cancelled 0
# skipped 0
# todo 0
# duration_ms 83.507209
```

The diff (`git diff`):

```diff
diff --git a/tmp/sis-booking-original.ts b/tmp/sis-booking-r1.ts
index 249ed2c..5392095 100644
--- a/tmp/sis-booking-original.ts
+++ b/tmp/sis-booking-r1.ts
@@ -21,7 +21,10 @@ export function availabilityReason({
   blocked,
   bookings,
 }: BookingInput): AvailabilityReason {
-  if (![start, end, now].every(Number.isInteger)) return 'invalid_time';
+  if (![start, end, now].every(Number.isInteger) ||
+      !Array.isArray(bookings) || bookings.some(b => !b ||
+        !Number.isInteger(b.start) || !Number.isInteger(b.end) ||
+        b.start < 0 || b.start >= b.end || b.end > 1440)) return 'invalid_time';
   if (!(0 <= now && now <= 1440)) return 'invalid_time';
   if (!(0 <= start && start < end && end <= 1440)) return 'invalid_time';
   if (!(start > now)) return 'past_time';
```

Student baseline reproduction (verbatim selected terminal lines):

```text
R1: available
Expected: invalid_time
```

### 8.2 The second mitigation

**Risk:** R2

**What I changed, and what I rejected from the assistant's proposal:**

Added an explicit boolean check before availability rules. Rejected coercion of undefined to false because it silently offers unavailable rooms. The assistant reviewed the patch; the student reproduced the failure locally and reran the fixed tests. Full personal diff approval is not confirmed.

The test that fails before the fix (or why a test is not feasible):

```text
TAP version 13
# Subtest: R2 missing blocked state must fail closed
not ok 1 - R2 missing blocked state must fail closed
  ---
  duration_ms: 1.234471
  type: 'test'
  location: '/mnt/data/siswork/sis-05/project/checks/risk-checks.cjs:9:1'
  failureType: 'testCodeFailure'
  error: |-
    Expected values to be strictly equal:
    + actual - expected
    
    + 'available'
    - 'invalid_time'
    
  code: 'ERR_ASSERTION'
  name: 'AssertionError'
  expected: 'invalid_time'
  actual: 'available'
  operator: 'strictEqual'
  stack: |-
    TestContext.<anonymous> (/mnt/data/siswork/sis-05/project/checks/risk-checks.cjs:10:10)
    Test.runInAsyncScope (node:async_hooks:214:14)
    Test.run (node:internal/test_runner/test:1047:25)
    Test.start (node:internal/test_runner/test:944:17)
    startSubtestAfterBootstrap (node:internal/test_runner/harness:296:17)
  ...
1..1
# tests 1
# suites 0
# pass 0
# fail 1
# cancelled 0
# skipped 0
# todo 0
# duration_ms 46.97488
```

The diff (`git diff`):

```diff
diff --git a/tmp/sis-booking-r1.ts b/src/booking.ts
index 5392095..3ce4f5d 100644
--- a/tmp/sis-booking-r1.ts
+++ b/src/booking.ts
@@ -21,7 +21,7 @@ export function availabilityReason({
   blocked,
   bookings,
 }: BookingInput): AvailabilityReason {
-  if (![start, end, now].every(Number.isInteger) ||
+  if (typeof blocked !== 'boolean' || ![start, end, now].every(Number.isInteger) ||
       !Array.isArray(bookings) || bookings.some(b => !b ||
         !Number.isInteger(b.start) || !Number.isInteger(b.end) ||
         b.start < 0 || b.start >= b.end || b.end > 1440)) return 'invalid_time';
```

Student baseline reproduction (verbatim selected terminal lines):

```text
R2: available
Expected: invalid_time
```

### 8.3 The final checks

```text
TAP version 13
# Subtest: R1 invalid stored interval must fail closed
ok 1 - R1 invalid stored interval must fail closed
  ---
  duration_ms: 0.71231
  type: 'test'
  ...
# Subtest: R2 missing blocked state must fail closed
ok 2 - R2 missing blocked state must fail closed
  ---
  duration_ms: 0.118077
  type: 'test'
  ...
# Subtest: AC1: past and invalid requests rejected
ok 3 - AC1: past and invalid requests rejected
  ---
  duration_ms: 0.883116
  type: 'test'
  ...
# Subtest: AC2: duration limit
ok 4 - AC2: duration limit
  ---
  duration_ms: 0.125748
  type: 'test'
  ...
# Subtest: AC3: blocked room rejected
ok 5 - AC3: blocked room rejected
  ---
  duration_ms: 0.145489
  type: 'test'
  ...
# Subtest: AC4: overlap rejected; touching allowed
ok 6 - AC4: overlap rejected; touching allowed
  ---
  duration_ms: 0.10636
  type: 'test'
  ...
# Subtest: AC5: checks preserve fixed bookings and return feedback
ok 7 - AC5: checks preserve fixed bookings and return feedback
  ---
  duration_ms: 0.208333
  type: 'test'
  ...
1..7
# tests 7
# suites 0
# pass 7
# fail 0
# cancelled 0
# skipped 0
# todo 0
# duration_ms 50.263014
```

Tests and checks I did not run, and why:

The initial sandbox could not install dependencies. The student subsequently ran the full original suite, production build and audit on the Mac. The first post-patch Vitest run returned 31/32: X4 expected acceptance of a reversed stored interval. The student manually changed only X4's expected boolean to false to align it with the documented fail-closed rule, leaving T01's touching-boundary expectation true. The rerun passed 32/32. The build passed before this test-only edit (250 ms); a fresh build after that edit is not claimed.

Final student Vitest output (verbatim selected lines):

```text
 ✓ src/booking.test.ts (20 tests) 2ms
 ✓ src/explain.test.ts (12 tests) 4ms

 Test Files  2 passed (2)
      Tests  32 passed (32)
   Start at  15:06:14
   Duration  258ms (transform 60ms, setup 0ms, collect 68ms, tests 6ms, environment 0ms, prepare 93ms)
```

Student core rerun (verbatim selected lines from the earlier worktree; archived final-core.txt is the separate sandbox run):

```text
✔ R1 invalid stored interval must fail closed (0.325375ms)
✔ R2 missing blocked state must fail closed (0.046584ms)
✔ AC1: past and invalid requests rejected (0.5005ms)
✔ AC2: duration limit (0.058542ms)
✔ AC3: blocked room rejected (0.051292ms)
✔ AC4: overlap rejected; touching allowed (0.047792ms)
```

The same run reported the following totals:

```text
ℹ tests 7
ℹ suites 0
ℹ pass 7
ℹ fail 0
```

Browser interaction, CI, a standalone lint run (no script), and dependency remediation were not run. No external scans were attempted. The local npm audit reported six vulnerabilities and proposed breaking upgrades; no automatic upgrade was applied.

### 8.4 Updated scores and what remains

| ID | L before | I before | Score before | L after | I after | Score after | Evidence |
| --- | --- | --- | --- | --- | --- | --- | --- |
| R1 | 2 | 3 | 6 | 1 | 3 | 3 | R1 passes in student terminal rerun (§8.3) and the archived sandbox final-core.txt; impact unchanged |
| R2 | 2 | 3 | 6 | 1 | 3 | 3 | R2 passes in student terminal rerun (§8.3) and the archived sandbox final-core.txt; impact unchanged |
| R3 | 2 | 2 | 4 | 2 | 2 | 4 | AGENTS.md restricts scope, but personal review and enforcement not confirmed |
| R4 | 2 | 3 | 6 | 2 | 3 | 6 | Student npm audit reports unresolved advisories; no dependency changes |

**Remaining limitations and trade-offs:**

Guards protect the typed core against malformed runtime values but are not authentication or storage security. Browser interaction, dependency remediation and full personal diff review remain outstanding. Residual R1/R2 scores are AI-assisted judgement based on actual student reruns. No new dependency was introduced.

## 9. Tasks 8–9 — background-agent safeguards and the release decision



### 9.1 A hypothetical background-agent task

| Safeguard | For this project |
| --- | --- |
| The task | Add one regression for a malformed time input, preserving acceptance criteria |
| Isolation (branch or worktree) | Separate local worktree and risk-specific branch based on reviewed sis-05 commit |
| Allowed files | project/checks and project/src/contract.ts only; no package files |
| Commands | git status, git diff, bash scripts/check-core.sh, npm test if available |
| Time limit | 15 minutes, then stop and report partial output |
| Prohibited operations | No secrets, production deploys, destructive commands, unreviewed dependency changes, push or merge |
| Required artifacts | Patch, failing and passing test output, changed-file list and limitations |
| Human approval, failure and rollback | Student reviews diff and tests before merge; on failure stop and preserve branch, revert only reviewed changes |


### 9.2 Release decision

**Decision:** CONDITIONAL

The project is suitable for a restricted local demonstration, not an unconditional release. On the student Mac, 32 Vitest tests and seven core checks passed, and the production build succeeded. R1 and R2 were reproduced before the fixes and passed afterward; their proposed residual scores are three. R4 remains at six because npm audit reported unresolved vulnerabilities, including critical advisories. Level 2 readiness is supported by local installation and build evidence. R3 remains open until the revised agent policy and diffs receive human approval. Before broader release, review dependency advisories, approve compatible upgrades, rerun checks, inspect the diffs and perform a browser check. Do not expose the development server publicly.

## 10. AI reflection

Student-authored reflection not yet supplied. Write 200–300 words independently: assistant context, useful and weak suggestions, personal verification, and whether AGENTS.md helped. This section is intentionally incomplete.

## 11. AI evidence appendix



### 11.1 Exchange 1

|  |  |
| --- | --- |
| Tool and date | ChatGPT, 06.12.2026 |
| Exact model | GPT-6.2 |
| Prompt (summary) | Prepare SIS 05 from the uploaded instructions and template; complete project, tests and report |
| Output I used | Assistant inspected existing Week 12 app, prepared AGENTS.md, risk patches, tests, report and evidence |
| Problems I found in it | Assistant identified missing npm cache, no personal verification, and missing standalone read-only review |
| Changes I made | Assistant generated two validation guards; student later integrated the prepared files and changed X4 manually |
| How I verified it | Assistant ran core checks; student subsequently repeated R1/R2 and ran Vitest and build locally |


### 11.2 Exchange 2

|  |  |
| --- | --- |
| Tool and date | ChatGPT, 06.12.2026 |
| Exact model | GPT-6.2 |
| Prompt (summary) | Student supplied baseline npm audit output and the contents of contract.ts, booking.ts and AGENTS.md after being asked to run read-only inspection commands |
| Output I used | Assistant identified missing interval validation, missing blocked-state validation, broad agent permissions, dependency advisories and missing lint |
| Problems I found in it | The audit establishes advisories, not exploitability; source findings needed runtime evidence |
| Changes I made | No source change during this chat inspection; student executed the suggested two-case reproduction |
| How I verified it | Student terminal returned available instead of invalid_time for both R1 and R2; npm audit and package scripts supplied separately |

### 11.3 Exchange 3

|  |  |
| --- | --- |
| Tool and date | ChatGPT, 06.12.2026 |
| Exact model | GPT-6.2 |
| Prompt (summary) | Student pasted final Vitest failure for X4 and successful production build, then asked how to correct the test manually |
| Output I used | Assistant explained why a reversed stored interval should now be rejected; identified X4 rather than the valid touching-boundary T01 |
| Problems I found in it | Initial patch conflicted with the old X4 expectation; the first final run passed only 31 of 32 tests |
| Changes I made | Student manually changed X4 expectation to false and retained T01 expectation true |
| How I verified it | Student reran npm test: 32/32; bash scripts/check-core.sh: 7/7 including R1/R2 and AC1–AC5 |

### 11.4 Checks I am keeping as FAIL or ERROR

| Check | Why it stays |
| --- | --- |
| L7 | Read-only inspection occurred in chat, but no standalone explicit no-edit prompt or permission-restricted review transcript was captured |
| L14 | Personal reflection not yet written |

