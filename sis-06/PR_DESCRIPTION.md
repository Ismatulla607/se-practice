## Feature and baseline
StockCheck: one deterministic read-only stock-availability rule, new application. Shared contract and 12 cases frozen before implementation in the preparation history.

## Implementations
Python standard library + Tk GUI and formula-only XLSX (free local formula engine). Code and low-code exports in `sis-06/`.

## Tests and evidence
Python 12/12; workbook formula engine 12/12. Initial T8 and T9 failures, real diffs and final retests are preserved. Check current checker and validator logs in `sis-06/evidence/`.

## Review and security
Five inspected findings, two validation fixes, local runtime hostile-input tests, dependency inspection, threat model. No external systems scanned. Student review and cloud spreadsheet verification must be completed and recorded.

## Decision and limitations
Proposed code-based selection; Ready with conditions for fictional local demonstration. See report for remaining checks, student-authored reflection and AI disclosure. PR stays open.
