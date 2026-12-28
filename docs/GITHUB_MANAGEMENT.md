# GitHub Management — KhoRepo

**Status:** GitHub repository public; source of truth for Core. Owner đã cung cấp liên kết [KhoRepo Project #8](https://github.com/users/fusumivietnam/projects/8) và xác nhận đã tạo Project (2026-12-28). **Chưa xác minh được board fields, số items và quyền truy cập Project qua kết nối.** Rulesets và security settings chưa xác nhận; theo dõi ở [OPS-01](https://github.com/fusumivietnam/khorepo/issues/8).

## Organization model
- **Một GitHub Project** tên `KhoRepo Development` ở cấp tài khoản `fusumivietnam`, dùng để quản lý Issues/PR của nhiều repos. Không cần project riêng cho Laravel/Flarum.
- `fusumivietnam/khorepo`: Laravel Core, Filament, frontend, governance/docs, source API contract.
- `fusumivietnam/khorepo-forum`: **chưa tạo**, chỉ tạo khi R4-01 thực sự được duyệt và bắt đầu Flarum deployment/extension source.
- Không tạo `khorepo-shared` cho tới khi có dùng chung code và version contract thực sự.
- Laravel và Flarum quản lý dependencies qua Composer, không fork upstream frameworks chỉ để quản lý dự án.

## Project configuration — user-provided Project, fields not verified
Project URL: https://github.com/users/fusumivietnam/projects/8
Project name target: `KhoRepo Development` (chưa đọc được tên thực tế qua API)
Views:
1. **Board:** Todo / In Progress / In Review / Blocked / Done.
2. **Backlog table:** group by Milestone, sort by Priority.
3. **Roadmap:** optional after issue-level target dates exist; do not fabricate deadlines.
Fields:
- `Status`: Todo, In Progress, In Review, Blocked, Done.
- `Priority`: P0, P1, P2.
- `Component`: Core, Forum, Integrations, Content/SEO, Operations.
- `Milestone`: R0..R5 or repository milestone once created.
- `Decision blocker`: plain text DEC-xxx, optional.

Issues #1–#9 đã tạo; **chưa xác minh đã nằm trong Project #8**. Hãy thêm các Issue còn thiếu vào Project; không tạo trùng.

## Branch policy — target, not applied
Default `main`. Suggested Ruleset for main:
- Prevent deletion and force push; prevent bypass except authorized admin emergency procedure.
- Require Pull Request before merge *once* owner can reliably operate PR workflow.
- Require a passing docs validation check after first successful workflow run.
- For single maintainer do not require additional approving reviewer that makes merge impossible.
- Never enable required status check under an assumed name; inspect the exact check context from completed CI run.
- Disable auto merging or allow per owner preference; preserve existing merge strategies until decided.

## Workflow and security baseline (files deployed)
- `.github/workflows/docs-ci.yml`: read-only GitHub Actions with local JSON/Markdown-link validation; **not** PHP/Filament CI.
- `.github/dependabot.yml`: updates GitHub Actions dependencies only; add `composer` ecosystem once lockfile exists.
- `.github/ISSUE_TEMPLATE/`: task and bug reports; no blank issue.
- `.github/PULL_REQUEST_TEMPLATE.md`: test, risks, permissions and evidence.
- `SECURITY.md`: reporting channel policy; private vulnerability reporting must be enabled/verified in Settings.
- `CONTRIBUTING.md`: external contribution scope and safe PR procedure.

## UI-only Settings checklist
1. [KhoRepo Project #8](https://github.com/users/fusumivietnam/projects/8): **đã được Owner xác nhận tạo**; cần xác minh/tạo views, fields và thêm issues #1..#9 nếu còn thiếu.
2. Repo → Settings → Rules → Rulesets: add main branch ruleset, validate effective enforcement on current plan. Do not hard-block solo contributor.
3. Repo → Settings → Actions → General: restrict untrusted workflows/permissions as appropriate, default read-only token.
4. Repo → Settings → Security & analysis: inspect Dependabot alerts/security updates, secret scanning availability and enable supported protective features.
5. Repo → Security → Advisories: enable private vulnerability reporting if available.
6. Repo → Issues → Milestones: create R0-R5 **when tracking dates/sprints becomes useful**, don't invent due dates.
7. Verify one docs-ci run and mark CI check required only after a successful green run.

## First issues
- [#1 R1-01 Runtime compatibility](https://github.com/fusumivietnam/khorepo/issues/1).
- [#2 R1-02 Schema](https://github.com/fusumivietnam/khorepo/issues/2).
- [#3 R1-03 Filament CRUD](https://github.com/fusumivietnam/khorepo/issues/3).
- [#4 R1-04 Public frontend](https://github.com/fusumivietnam/khorepo/issues/4).
- [#5 R1-05 Submission](https://github.com/fusumivietnam/khorepo/issues/5).
- [#6 R2-01 GitHub adapter](https://github.com/fusumivietnam/khorepo/issues/6).
- [#7 R2-02 Queued sync](https://github.com/fusumivietnam/khorepo/issues/7).
- [#8 OPS-01 GitHub settings](https://github.com/fusumivietnam/khorepo/issues/8).
- [#9 R4-01 Flarum deferred](https://github.com/fusumivietnam/khorepo/issues/9).

## Verification / evidence
For each Settings change include date, link to Project/ruleset, allowed screenshot/export and actual observed state. A checklist is **not** a claim the setting is active.
