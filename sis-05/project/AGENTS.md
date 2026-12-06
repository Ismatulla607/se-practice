# AGENTS.md — Smart Campus

## Purpose
Check fictional room availability without storing bookings or using real user data. Preserve valid-input behavior.

## Architecture
`src/main.tsx` mounts `src/App.tsx`; `src/contract.ts` parses time and maps messages; `src/booking.ts` owns deterministic availability rules; `src/explain.ts` contains a legacy explanation adapter. Tests are in `src/*.test.ts` and `checks/`.

## Setup
Use Node.js 22, npm and the committed package-lock.json. Run `npm ci` only after approval for network access. No production services are required.

## Safe commands
`git status --short`, `git diff`, `npm test`, `npm run build`, `bash scripts/check-core.sh` and `npm run dev` for a local browser check. Use `npm audit --omit=dev` only with network approval; review output without automatic fixes.

## Coding conventions
Keep logic separate from presentation; TypeScript strict mode; explicit validation at runtime boundaries; small focused changes. Do not change acceptance criteria. Prefer plain text React output.

## Test expectations
Run original tests and build when dependencies are available. Run core smoke and named risk tests; record actual output and failures. Add a failing regression before a fix. Never claim unrun tests passed. Submit diffs for human approval before merge.

## Forbidden actions
Never read, add or expose secrets or credentials. No production deploys. No destructive commands (including reset --hard, clean -fd or deleting user data). No unreviewed dependency changes: do not install new packages, update lockfiles or run audit fix without human approval. No pushes, merge, or external network actions without approval. Stop on unexpected changes.
