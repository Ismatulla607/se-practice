#!/usr/bin/env python3
"""Resolve the actual Git hashes and dates in the report, then rerun official checks."""
from pathlib import Path
import argparse
import re
import subprocess
import sys

root = Path(__file__).resolve().parent
parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('--student-id', help='Only use for a private repository or approved private submission')
args = parser.parse_args()
if args.student_id and not re.fullmatch(r'\d{2}[A-Z]\d{6}', args.student_id):
    parser.error('Expected KBTU student ID format 00X000000')

def git(*args):
    return subprocess.check_output(['git', *args], cwd=root, text=True).strip()

branch = git('branch', '--show-current')
if branch != 'tsis-01':
    sys.exit(f'Wrong branch: {branch}. Switch to the tsis-01 worktree first.')

report = (root / 'report.md').read_text()
for i, short in enumerate(['3050d55', '81eeb2a', 'aea5078', '9fdb2ac'], 1):
    full = git('rev-parse', '--verify', short + '^{commit}')
    date = git('show', '-s', '--format=%cs', full)
    message = git('show', '-s', '--format=%s', full)
    if f'CP{i}' not in message:
        sys.exit(f'Unexpected checkpoint message: {message}')
    subprocess.run(['git','merge-base','--is-ancestor',full,'HEAD'], cwd=root, check=True)
    pattern = rf'(?m)^(\| CP{i}[^|]*\|)[^|]*\|[^|]*\|'
    report, count = re.subn(pattern, lambda m: f'{m[1]} {date} | `{full}` |', report)
    if count != 1:
        sys.exit(f'Expected one CP{i} row, found {count}')
    report = re.sub(rf'(?<![0-9a-f]){short}(?![0-9a-f])', full, report)
    print(f'CP{i}: {full} | {date}')
(root / 'report.md').write_text(report)
if args.student_id:
    p = root / 'submission.yml'
    text = p.read_text()
    text = re.sub(r'(?m)^  student_id:.*$', f'  student_id: "{args.student_id}"', text, count=1)
    p.write_text(text)
subprocess.run([sys.executable, str(root/'tests/finalize.py'), '--sync-only'], cwd=root, check=True)
