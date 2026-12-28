#!/usr/bin/env bash
# KhoRepo Project #8 setup for GitHub CLI 2.46+ (ID-based item-edit).
# Run: DRY_RUN=1 bash scripts/setup-github-project.sh
# Then: bash scripts/setup-github-project.sh
set -euo pipefail

OWNER="fusumivietnam"
REPO="fusumivietnam/khorepo"
PROJECT_NUMBER=8
DRY_RUN="${DRY_RUN:-0}"
BASE="https://github.com/$REPO"

command -v gh >/dev/null || { echo "ERROR: GitHub CLI not installed."; exit 1; }
gh auth status >/dev/null
PROJECT_ID="$(gh project view "$PROJECT_NUMBER" --owner "$OWNER" --format json --jq '.id')"
[[ -n "$PROJECT_ID" && "$PROJECT_ID" != "null" ]] || { echo "ERROR: Cannot read Project ID; check 'project' auth scope."; exit 1; }

run() {
  printf '+ '
  printf '%q ' "$@"
  printf '\n'
  if [[ "$DRY_RUN" != "1" ]]; then "$@"; fi
}

fields_json() { gh project field-list "$PROJECT_NUMBER" --owner "$OWNER" --format json; }
items_json() { gh project item-list "$PROJECT_NUMBER" --owner "$OWNER" --limit 200 --format json; }

# gh uses jq filtering internally, requiring no system jq installation.
get_field_id() {
  local field="$1"
  gh project field-list "$PROJECT_NUMBER" --owner "$OWNER" --format json --jq ".fields[] | select(.name == \"$field\") | .id" | head -n1
}
get_option_id() {
  local field="$1" value="$2"
  gh project field-list "$PROJECT_NUMBER" --owner "$OWNER" --format json --jq ".fields[] | select(.name == \"$field\") | .options[] | select(.name == \"$value\") | .id" | head -n1
}
get_item_id() {
  local url="$1"
  gh project item-list "$PROJECT_NUMBER" --owner "$OWNER" --limit 200 --format json --jq ".items[] | select(.content.url == \"$url\") | .id" | head -n1
}
ensure_field() {
  local name="$1" type="$2" options="${3:-}"
  local found
  found="$(get_field_id "$name")"
  if [[ -n "$found" ]]; then echo "EXISTS field: $name"; return; fi
  if [[ "$type" == "SINGLE_SELECT" ]]; then
    run gh project field-create "$PROJECT_NUMBER" --owner "$OWNER" --name "$name" --data-type SINGLE_SELECT --single-select-options "$options"
  else
    run gh project field-create "$PROJECT_NUMBER" --owner "$OWNER" --name "$name" --data-type TEXT
  fi
}

ensure_field Priority SINGLE_SELECT "P0,P1,P2"
ensure_field Component SINGLE_SELECT "Core,Forum,Integrations,Content-SEO,Operations"
ensure_field Phase SINGLE_SELECT "R0,R1,R2,R3,R4,R5"
ensure_field "Decision blocker" TEXT

for n in {1..9}; do
  url="$BASE/issues/$n"
  if [[ -n "$(get_item_id "$url")" ]]; then
    echo "EXISTS item #$n"
  else
    run gh project item-add "$PROJECT_NUMBER" --owner "$OWNER" --url "$url"
  fi
done

while IFS= read -r url; do
  [[ -z "$url" ]] && continue
  if [[ -n "$(get_item_id "$url")" ]]; then
    echo "EXISTS PR $url"
  else
    run gh project item-add "$PROJECT_NUMBER" --owner "$OWNER" --url "$url"
  fi
done < <(gh pr list --repo "$REPO" --state open --json url --jq '.[].url')

if [[ "$DRY_RUN" == "1" ]]; then
  echo "DRY RUN complete: no writes. Execute without DRY_RUN to add and update items."
  exit 0
fi

set_select() {
  local issue_no="$1" field="$2" value="$3"
  local url="$BASE/issues/$issue_no" item fid option
  item="$(get_item_id "$url")"
  fid="$(get_field_id "$field")"
  option="$(get_option_id "$field" "$value")"
  if [[ -z "$item" || -z "$fid" || -z "$option" ]]; then
    echo "ERROR: Missing item/field/option for #$issue_no $field=$value" >&2
    return 1
  fi
  gh project item-edit --id "$item" --project-id "$PROJECT_ID" --field-id "$fid" --single-select-option-id "$option" >/dev/null
  echo "SET #$issue_no $field=$value"
}
set_text() {
  local issue_no="$1" field="$2" value="$3"
  local item fid
  item="$(get_item_id "$BASE/issues/$issue_no")"
  fid="$(get_field_id "$field")"
  [[ -n "$item" && -n "$fid" ]] || { echo "ERROR: Missing item/field #$issue_no $field"; return 1; }
  gh project item-edit --id "$item" --project-id "$PROJECT_ID" --field-id "$fid" --text "$value" >/dev/null
}

for n in {1..9}; do
  phase=R1; component=Core; priority=P1
  case "$n" in
    1) priority=P0;;
    6|7) phase=R2; component=Integrations;;
    8) phase=R0; component=Operations; priority=P0;;
    9) phase=R4; component=Forum; priority=P2;;
  esac
  set_select "$n" Phase "$phase"
  set_select "$n" Component "$component"
  set_select "$n" Priority "$priority"
done
set_text 1 "Decision blocker" "DEC-007"
set_text 2 "Decision blocker" "DEC-008"
set_text 4 "Decision blocker" "DEC-009"

echo "Project updated: https://github.com/users/$OWNER/projects/$PROJECT_NUMBER"
gh project item-list "$PROJECT_NUMBER" --owner "$OWNER" --limit 30
echo "Review Status options and Board/Table views manually in GitHub Project UI."
