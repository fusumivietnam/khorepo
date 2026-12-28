#!/usr/bin/env bash
# KhoRepo settings bootstrap. Review all effects before running.
# Usage: bash scripts/setup-github-security.sh --apply
set -euo pipefail
REPO="fusumivietnam/khorepo"
if [[ "${1:-}" != "--apply" ]]; then
  echo "DRY RUN — no GitHub settings changed."
  echo "Inspect: gh api repos/$REPO --jq '{visibility,default_branch,security_and_analysis}'"
  echo "Inspect: gh api repos/$REPO/rulesets"
  echo "To enable two GitHub native security controls:"
  echo "  gh api -X PUT repos/$REPO/vulnerability-alerts"
  echo "  gh api -X PUT repos/$REPO/private-vulnerability-reporting"
  echo "To add minimal main ruleset, rerun with --apply (no required PR/status checks)."
  exit 0
fi

command -v gh >/dev/null || { echo "Install GitHub CLI: https://cli.github.com/"; exit 1; }
gh auth status >/dev/null

echo "Enable dependency vulnerability alerts..."
gh api -X PUT "repos/$REPO/vulnerability-alerts" >/dev/null
echo "Enable private vulnerability reporting..."
gh api -X PUT "repos/$REPO/private-vulnerability-reporting" >/dev/null

echo "Check existing rulesets..."
rules="$(gh api "repos/$REPO/rulesets" --jq '.[].name')"
name="KhoRepo main — basic safeguards"
if grep -Fxq "$name" <<<"$rules"; then
  echo "Existing ruleset '$name' unchanged."
else
  temp="$(mktemp)"
  trap 'rm -f "$temp"' EXIT
  cat > "$temp" <<'JSON'
{
  "name": "KhoRepo main — basic safeguards",
  "target": "branch",
  "enforcement": "active",
  "bypass_actors": [],
  "conditions": {
    "ref_name": {"include": ["~DEFAULT_BRANCH"], "exclude": []}
  },
  "rules": [
    {"type": "deletion"},
    {"type": "non_fast_forward"}
  ]
}
JSON
  gh api -X POST "repos/$REPO/rulesets" --input "$temp" >/dev/null
  echo "Created non-destructive safeguards for default branch."
fi
echo "Verified rulesets:"
gh api "repos/$REPO/rulesets" --jq '.[] | {id,name,enforcement}'
echo "Additional PR/check requirements should be enabled only after docs CI passes."
