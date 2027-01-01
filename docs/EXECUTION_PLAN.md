# Execution Plan — KhoRepo
**Phiên bản:** v1.0 · **Ngày:** 2026-12-28 · **Mục tiêu:** chỉ chạy một task trọng tâm ở một thời điểm.

## Trạng thái thực thi đã xác minh
- **R0-01 DONE (docs):** decision register, AI protocol, execution plan, DoD đã commit và đọc lại qua GitHub API.
- **R0-02 DONE (templates):** Issue/PR templates đã commit; Documentation CI đã PASS trên GitHub Actions.
- **R1-01 DONE (2027-01-01):** PHP **8.6.1** + MariaDB **12.3.4** (Docker port 3307) đã được xác minh trên WSL; Laravel 13.x / Filament 5.x bootstrap; Composer `php:^8.6` + lockfile commit `c1b2cc6`; OpenSpout v4.33.3 vá ba security advisories commit `06af0ad`; local PHPUnit 3/3 PASS, [Laravel CI + Composer audit PASS](https://github.com/fusumivietnam/khorepo/actions/runs/53151881723). [Issue #1 đã đóng](https://github.com/fusumivietnam/khorepo/issues/1). Chưa production deployment.
- **R1-02 DONE (2027-01-01):** Repository catalog migration, 6 Eloquent models, synthetic fixtures, feature tests đã commit. [CI PHP 8.6 / MariaDB 12.3](https://github.com/fusumivietnam/khorepo/actions/runs/53152669736) **9 tests / 34 assertions PASS**, security audit PASS, migration rollback/re-apply PASS. [Issue #2 đã đóng](https://github.com/fusumivietnam/khorepo/issues/2); [Schema contract](R1_02_SCHEMA.md).\n- **R1-03 DONE (2027-01-01):** Filament 5 CRUD repository/editorial/taxonomy, admin/editor policies, default-deny contributor, review/publish safeguards. [CI PHP 8.6 / MariaDB 12.3](https://github.com/fusumivietnam/khorepo/actions/runs/53153593863) **17 tests / 96 assertions PASS**, audit PASS, migration rollback/reapply PASS; [Issue #3 closed](https://github.com/fusumivietnam/khorepo/issues/3). [Admin guide](R1_03_ADMIN.md). Local UI smoke chưa chạy, staging/production chưa triển khai.\n- GitHub public và governance baseline hiện hữu; GitHub sync, Flarum và staging/production chưa triển khai.
- Kế hoạch này không phải giấy phép tự động triển khai production hoặc thay đổi tài khoản provider.

## Quy tắc điều hành
- Task có ID duy nhất, một mục tiêu, deliverables, dependencies, acceptance tests, evidence và out-of-scope.
- Trạng thái: `BACKLOG → READY → IN_PROGRESS → REVIEW → DONE`; `BLOCKED` khi thiếu quyết định hoặc quyền.
- Tối đa **1 IN_PROGRESS** ở Core. Công việc độc lập có thể chạy song song khi chủ dự án cho phép.
- Mỗi PR/commit gắn ID task. Khi xong cập nhật evidence/commit/remaining risks. Không nâng trạng thái bằng suy đoán.
- Nếu task yêu cầu quyết định OPEN trực tiếp, làm read-only preflight/POC để đưa khuyến nghị; chỉ chốt theo xác nhận.

## Trình tự triển khai / dependencies
| ID | Task | Depends on | Gate để DONE |
|---|---|---|---|
| R0-01 | Governance / decision register / DoD / agent protocol | — | Các tài liệu nhất quán, links tồn tại, review trên Git |
| R0-02 | Issue/PR templates, Git hygiene, code review policy | R0-01 | Template sử dụng được, public repo không có secrets |
| R1-01 | Khảo sát runtime + bootstrap Laravel/Filament | D-01 | App local chạy, test baseline PASS, version lock |
| R1-02 | Repository schema + migrations + seed fixtures | R1-01, D-02 | Schema test, unique GitHub IDs, statuses tách biệt |
| R1-03 | Filament CRUD + phân quyền editor/admin | R1-02 | CRUD/auth/validation feature tests PASS |
| R1-04 | Trang công khai list/detail/search/filter | R1-03, D-03 | Pagination, filter, SEO/canonical tối thiểu, mobile smoke |
| R1-05 | Submission/correction + moderation + anti-spam | R1-04 | Untrusted input không tự publish, tests/rate limits |
| R2-01 | GitHub REST adapter & metadata snapshots | R1-02 | Không overwrite editorial, duplicate/rename tested |
| R2-02 | Independent queue sync, retry/backoff, reconciliation | R2-01 | API lỗi vẫn browse, idempotent jobs |
| R3-01 | SEO sitemap, analytics/Turnstile configuration | R1-04 | Canonical/sitemap và tracking theo chính sách; test |
| R3-02 | Video refs & embed, curated collections | R1-04 | OFF/YouTube outage không hỏng trang |
| R4-01 | Flarum POC + separate DB/deployment | R1-04, D-04 | Version/extension matrix, smoke test, DB isolation |
| R4-02 | Forum topic mapping + discussion bridge | R4-01, R2-02 | No duplicate topic, graceful outage, contract tests |
| R4-03 | Identity/SSO POC **chỉ khi có nhu cầu** | R4-01, DEC-012 review | Có ADR/login/logout/account-link recovery tests |
| R5-01 | CI, security/static analysis, backup+restore | R1-01 (CI), R1-02 (restore) | Ghi log PASS, restore thử trên môi trường cô lập |
| R5-02 | Staging deploy, independent upgrade/rollback drills | R1-05, R2-02, R4-02 khi bật forum | Smoke, release evidence, không dùng secrets từ Git |
| R5-03 | Load/search/sync profiling theo dữ liệu thật | R5-02 | Baseline latency/DB usage và quyết định scale dựa trên số liệu |

## D-01 .. D-04 gates
- **D-01:** DONE — Owner LOCKED PHP 8.6 + Laravel 13.x + Filament 5.x (DEC-007); WSL, lockfile, Composer audit và primary CI đã PASS.
- **D-02:** MariaDB 12.3 LTS (DEC-008 LOCKED) là target cho schema R1-02. Dev/test phải dùng MariaDB, không dùng SQLite. Cần kiểm thử index/JSON/collation trên 12.3; production hosting chưa chọn.
- **D-03:** frontend view strategy và UI minimum; chỉ quyết định khi xây public UI.
- **D-04:** Flarum runtime, extension/API, hosting/forum repo layout; chỉ khi tiến tới R4.

## Next executable task
**R1-04 READY — public listing/detail/search/filter.** R1-03 code/CI đã DONE (17 tests / 96 assertions), local admin UI smoke chưa được xác minh. **DEC-009 (Blade hay Livewire cho public frontend) vẫn OPEN và trực tiếp chặn R1-04 implementation**; có thể chuẩn bị prototype/read-only design, không tự khóa quyết định. Không suy ra production đã triển khai.

## Scope guardrails
**Không bao gồm trong R1:** Flarum SSO, real-time chat, advanced ranking, AI search, R2/Brevo (OFF), microservices, custom plugin marketplace, automatic mass publication.

## GitHub tracking — created issues
- [#1 R1-01](https://github.com/fusumivietnam/khorepo/issues/1) · [#2 R1-02](https://github.com/fusumivietnam/khorepo/issues/2) · [#3 R1-03](https://github.com/fusumivietnam/khorepo/issues/3) · [#4 R1-04](https://github.com/fusumivietnam/khorepo/issues/4) · [#5 R1-05](https://github.com/fusumivietnam/khorepo/issues/5)
- [#6 R2-01](https://github.com/fusumivietnam/khorepo/issues/6) · [#7 R2-02](https://github.com/fusumivietnam/khorepo/issues/7) · [#8 OPS-01](https://github.com/fusumivietnam/khorepo/issues/8) · [#9 R4-01 DEFERRED](https://github.com/fusumivietnam/khorepo/issues/9)
- Repo-wide GitHub governance, single Project and Settings checklist: [GITHUB_MANAGEMENT.md](GITHUB_MANAGEMENT.md).
- **GitHub Project #8:** Owner đã tạo: [KhoRepo Project](https://github.com/users/fusumivietnam/projects/8). 11 items và fields được kiểm chứng một phần; metadata mapping chưa hoàn tất. GitHub API trả về không có ruleset tại lần rà soát 31/12/2026; OPS-01 chưa DONE. Không coi security settings là đã hoàn thành.

## Tracking
- Một GitHub Issue cho mỗi task khi bắt đầu, không nhất thiết tạo hàng loạt Issue khi chưa phân công.
- Issue: task ID, outcome, scope, out-of-scope, dependency, acceptance, tests, evidence, risk.
- PR: linked task, diff summary, test log, schema/security/compatibility impact, rollback.
- Các file docs nêu trạng thái kế hoạch; **Issue/PR và commit là bằng chứng tiến độ**. Khi xung đột, kiểm tra code và CI thực tế.

## Exit gate của mỗi milestone
R0: tài liệu và Issue/PR workflow thống nhất; CI code checks thuộc R1/R5 khi có ứng dụng.
R1: người dùng có thể xem và admin có thể quản lý repo nội bộ với test PASS.
R2: GitHub sync hoạt động độc lập, chống trùng và có fallback.
R3: website có sitemap/tracking/video nội dung được duyệt.
R4: Flarum độc lập, bridge không phá Core.
R5: hệ thống có staging, backup restore, kiểm thử nâng cấp, telemetry.
