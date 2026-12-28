#!/usr/bin/env bash
# KhoRepo Project #8: optimized GitHub CLI 2.46+ sync.
# Usage: DRY_RUN=1 bash scripts/setup-github-project.sh
#        bash scripts/setup-github-project.sh
set -euo pipefail
cd "$(dirname "$0")/.."
command -v gh >/dev/null || { echo "ERROR: GitHub CLI missing"; exit 1; }
command -v python3 >/dev/null || { echo "ERROR: Python3 missing"; exit 1; }
exec python3 scripts/sync_github_project.py
