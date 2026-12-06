# Smart Campus availability checker
React/TypeScript/Vite app using fictional room A-101. It checks availability without modifying bookings. No database, account, or external service.

## Setup and commands
Use Node.js 22 and npm. Run `npm ci` from this folder (requires network or a complete cache). The lockfile pins the dependency graph. `npm run dev` starts the local page; `npm test` runs the original Vitest suite; `npm run build` type-checks and builds the web app. There is no lint script.

For dependency-light checks, use `bash scripts/check-core.sh` (requires Node.js 22 and TypeScript 5.x, either installed locally by npm ci or already on PATH). It compiles the deterministic core into a temporary directory and runs seven Node tests, then removes the temporary output. This is not a substitute for the browser or original Vitest checks.

## Structure
`src/App.tsx` renders the form, `src/contract.ts` parses inputs, `src/booking.ts` decides availability, `src/explain.ts` contains the unused explanation adapter. `src/*.test.ts` are the original tests. `checks/` contains new core and risk checks. See AGENTS.md for review policy.
