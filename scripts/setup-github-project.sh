#!/usr/bin/env bash
# KhoRepo: idempotent-ish GitHub Project setup via authenticated GitHub CLI.
# Requires: gh CLI >= 2.97, existing gh auth with 'project' scope, Bash.
# Does not create a new Project or change repository permissions.
set -euo pipefail
OWNER="fusumivietnam"
REPO="fusumivietnam/khorepo"
PROJECT=8
BASE="https://github.com/${REPO}"
DRY_RUN="${DRY_RUN:-0}"

command -v gh >/dev/null || { echo "ERROR: GitHub CLI missing (https://cli.github.com/)"; exit 1; }
gh auth status >/dev/null
gh project view "$PROJECT" --owner "$OWNER" --format json >/dev/null || {
  echo "Cannot access Project #8. Run: gh auth refresh -s project"; exit 1;
}

run() {
  printf '  +'; printf ' %q' "$@"; printf '\n'
  if [[ "$DRY_RUN" != "1" ]]; then "$@"; fi
}

field_exists() {
  gh project field-list "$PROJECT" --owner "$OWNER" --format json --jq '.fields[].name' | grep -Fxq "$1"
}
ensure_field() {
  local name="$1" type="$2" opts="${3:-}"
  if field_exists "$name"; then echo "EXISTS field: $name"; return; fi
  if [[ "$type" == "SINGLE_SELECT" ]]; then
    run gh project field-create "$PROJECT" --owner "$OWNER" --name "$name" --data-type SINGLE_SELECT --single-select-options "$opts"
  else
    run gh project field-create "$PROJECT" --owner "$OWNER" --name "$name" --data-type TEXT
  fi
}

# Native Title, Status, Assignees, Labels, Milestone are left unchanged.
ensure_field "Priority" SINGLE_SELECT "P0,P1,P2"
ensure_field "Component" SINGLE_SELECT "Core,Forum,Integrations,Content-SEO,Operations"
ensure_field "Phase" SINGLE_SELECT "R0,R1,R2,R3,R4,R5"
ensure_field "Decision blocker" TEXT

# Re-read live item list once. A GitHub Project may already contain these links.
existing="$(gh project item-list "$PROJECT" --owner "$OWNER" --limit 200 --format json --jq '.items[].content.url // empty')"
for n in {1..9}; do
  url="$BASE/issues/$n"
  if grep -Fxq "$url" <<< "$existing"; then
    echo "EXISTS item: #$n"
  else
    run gh project item-add "$PROJECT" --owner "$OWNER" --url "$url"
  fi
done

# PRs are also work items; add only open PRs, without creating duplicates.
while IFS= read -r url; do
  [[ -z "$url" ]] && continue
  if grep -Fxq "$url" <<< "$existing"; then echo "EXISTS PR: $url"
  else run gh project item-add "$PROJECT" --owner "$OWNER" --url "$url"; fi
done < <(gh pr list --repo "$REPO" --state open --json url --jq '.[].url')

# Set values only for known Issues. Do not change existing Status/assignee.
if [[ "$DRY_RUN" != "1" ]]; then
  for n in {1..9}; do
    url="$BASE/issues/$n"
    phase="R1"; comp="Core"; priority="P1"
    case "$n" in
      1) phase="R1"; comp="Core"; priority="P0";;
      2|3|4|5) phase="R1"; comp="Core";;
      6|7) phase="R2"; comp="Integrations";;
      8) phase="R0"; comp="Operations"; priority="P0";;
      9) phase="R4"; comp="Forum"; priority="P2";;
    esac
    gh project item-edit "$PROJECT" --owner "$OWNER" --url "$url" --field "Priority" --value "$priority"
    gh project item-edit "$PROJECT" --owner "$OWNER" --url "$url" --field "Component" --value "$comp"
    gh project item-edit "$PROJECT" --owner "$OWNER" --url "$url" --field "Phase" --value "$phase"
  done
  gh project item-edit "$PROJECT" --owner "$OWNER" --url "$BASE/issues/1" --field "Decision blocker" --value "DEC-007"
  gh project item-edit "$PROJECT" --owner "$OWNER" --url "$BASE/issues/2" --field "Decision blocker" --value "DEC-008"
  gh project item-edit "$PROJECT" --owner "$OWNER" --url "$BASE/issues/4" --field "Decision blocker" --value "DEC-009"
fi

echo "Verify Project: https://github.com/users/$OWNER/projects/$PROJECT"
gh project field-list "$PROJECT" --owner "$OWNER"
gh project item-list "$PROJECT" --owner "$OWNER" --limit 50
echo "Status options and Board/Table views should be adjusted in the Project UI after inspection."
