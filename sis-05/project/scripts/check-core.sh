#!/usr/bin/env bash
set -eu
cd "$(dirname "$0")/.."
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
if [ -x node_modules/.bin/tsc ]; then TSC=node_modules/.bin/tsc; else TSC=tsc; fi
"$TSC" --strict --target es2020 --module commonjs --outDir "$work" src/booking.ts src/contract.ts src/explain.ts
CORE_DIR="$work" node --test checks/smoke.cjs checks/risk-checks.cjs
