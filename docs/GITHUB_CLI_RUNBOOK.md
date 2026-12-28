# GitHub CLI runbook — KhoRepo Project #8

**Project:** https://github.com/users/fusumivietnam/projects/8  
**Core repository:** https://github.com/fusumivietnam/khorepo  
**Status:** Scripts committed for Owner execution; do **not** mark Project fields/Ruleset/Security as APPLIED until command output is verified.

## 0. Requirements
- Install official [GitHub CLI](https://cli.github.com/), with GitHub CLI 2.46.0 or later supporting ID-based `gh project item-edit` flags.
- Your WSL Ubuntu 26.04.1 / `gh 2.46.0` / `project` token scope have been verified from Owner-provided terminal output (2026-12-28). GitHub CLI authentication: `gh auth login`, `gh auth status`.
- Authorize Projects: `gh auth refresh -s project`.
- Bash shell on Linux/macOS, or Git Bash/WSL on Windows; no PAT in command line or committed files.
- `gh 2.46.0` uses node IDs for item edits (`--id`, `--project-id`, `--field-id`, `--single-select-option-id`/`--text`); script resolves IDs automatically. No upgrade needed solely for this workflow.
- These scripts use account `fusumivietnam`, Project #8 and repository `fusumivietnam/khorepo` explicitly; inspect before reuse elsewhere.

## 1. Fetch latest project content
```bash
git clone https://github.com/fusumivietnam/khorepo.git
cd khorepo
gh auth status
gh auth refresh -s project
gh project view 8 --owner fusumivietnam
```
If already cloned: run `git pull --ff-only` on a clean `main` instead of cloning again.

## 2. Synchronize Project fields and issues
```bash
DRY_RUN=1 bash scripts/setup-github-project.sh
bash scripts/setup-github-project.sh
```
Expected: Project fields Priority / Component / Phase / Decision blocker (if absent); add Issues #1..#9 and open PRs; assign known phases, components, priorities. Existing `Status` values are **not** overwritten. The helper `scripts/sync_github_project.py` reads item/field lists once, sends field updates in small GraphQL batches and can be rerun without creating duplicate items.

**If you already added the 11 items and hit `GraphQL: API rate limit exceeded`:** Do not retry repeatedly. Check reset via `gh api rate_limit --jq '.resources.graphql | {remaining,limit,reset}'` and `date -d @RESET_EPOCH`. After the reset, `git pull --ff-only` then execute the optimized script once. The existing 11 items will be reused and only field values remain to finish.

```bash
gh project field-list 8 --owner fusumivietnam
gh project item-list 8 --owner fusumivietnam --limit 100
```
Manual in Project UI: check **Status** options, add `Blocked` and `In Review` if wanted (default options may differ), and create Table/Board views. Don't fabricate target dates.

## 3. Apply minimal security safeguards
```bash
bash scripts/setup-github-security.sh
bash scripts/setup-github-security.sh --apply
```
The apply command enables repository vulnerability alerts, private vulnerability reporting, and a minimal **active** main ruleset that prevents deletion/force-push; it does NOT force PR reviews or required status checks. If GitHub plan/permissions reject a call, record the error and configure only supported features in Settings. Do not keep rerunning failing operations or assume success.

Verify:
```bash
gh api repos/fusumivietnam/khorepo/rulesets --jq '.[] | {id,name,enforcement}'
gh api repos/fusumivietnam/khorepo --jq '{visibility,default_branch,security_and_analysis}'
gh api repos/fusumivietnam/khorepo/vulnerability-alerts --include
gh api repos/fusumivietnam/khorepo/private-vulnerability-reporting --include
```

## 4. Validate GitHub Actions / Dependabot
```bash
gh run list --repo fusumivietnam/khorepo --workflow docs-ci.yml --limit 10
gh pr list --repo fusumivietnam/khorepo --state open
```
If docs workflow did not pass, inspect logs with `gh run view RUN_ID --log-failed`. Do not require the check on `main` until it passes reliably. Dependabot PRs must be evaluated before merge (major updates require care).

## 5. Project Issue OPS-01 and evidence
After executing:
- Add real Project URL, field/item count from `gh project`, ruleset name/id, security config state and check result to [OPS-01](https://github.com/fusumivietnam/khorepo/issues/8).
- Close OPS-01 only once Project/Rulesets/Security acceptance criteria truly pass.
- Don't create `khorepo-forum` until approved R4 work starts; don't create other GitHub Projects.
- A public repository without a LICENSE file does not automatically grant open-source reuse rights. DEC-017 remains OPEN until Owner selects a license.

## 6. Rollback
- Project fields can be removed in UI; scripts do not delete existing items/settings.
- Ruleset can be switched to Evaluate/Disabled or deleted in **Settings → Rules → Rulesets** by an authorized admin.
- Vulnerability alerts and private reporting can be disabled via corresponding Security settings if necessary.
- Do not use `git push --force` to roll back docs or workflows. Use revert/PR.

## 7. Direct GraphQL workaround for Project #8
On 2026-12-28 the owner verified `viewer.projectV2(number:8).items.totalCount = 11` through `gh api graphql`, while `gh project view/field-list/item-list` reported `GraphQL: API rate limit already exceeded` even after upgrading to CLI 2.108.0. Thus a working direct GraphQL query does not imply the `gh project` subcommands are usable.

The project sync helper now uses **only** `gh api graphql` for Project reads and batched field writes. It assumes the four custom fields and Issues #1–#9 already exist (verified in the earlier shell log). It does not recreate Project items or fields.

```bash
cd /home/fusumi/projects/khorepo
git pull --ff-only
python3 -m py_compile scripts/sync_github_project.py
DRY_RUN=1 bash scripts/setup-github-project.sh
# Only if dry run lists 30 planned assignments without error:
bash scripts/setup-github-project.sh
```

The dry run performs one GraphQL read and **zero writes**. If even the direct read is rate-limited, stop; don't create more tokens or keep retrying. Verify field values on [Project #8](https://github.com/users/fusumivietnam/projects/8) after success. `gh project` commands are intentionally excluded from this workaround.
