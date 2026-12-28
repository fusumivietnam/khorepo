# Governance & Management Operating Model

**Operational decision source:** [DECISION_REGISTER.md](DECISION_REGISTER.md).  
**Execution workflow:** [EXECUTION_PLAN.md](EXECUTION_PLAN.md), [AI_WORK_PROTOCOL.md](AI_WORK_PROTOCOL.md), [DEFINITION_OF_DONE.md](DEFINITION_OF_DONE.md).

## Operating principle
**Central policy / distributed execution:** Owner quyết định scope, bảo mật, chi phí; Filament quản lý dữ liệu KhoRepo, Flarum moderators quản lý forum; dịch vụ infrastructure do provider quản lý.

## Roles (one person may hold several)
| Role | Can do | Cannot assume |
|---|---|---|
| Owner | Phê duyệt scope, breaking changes, chi phí, production releases | Một tài liệu được duyệt nghĩa là software đã deploy |
| System Admin | Hosting, backups, env, integration config, incidents | Quyền biên tập mọi nội dung |
| Editor | Draft/edit/review/publish repo | Root access vào Flarum hoặc hosting |
| Moderator | Duyệt submissions và xử lý report, forum rights riêng | Global database / infrastructure |
| Contributor | Submit repo/video/correction | Direct publication |
| Member/Guest | Browse, thảo luận theo quyền, báo lỗi | Admin privileges |

## Decision authority
- Quyết định được Owner xác nhận mới nâng từ OPEN/PROVISIONAL lên LOCKED.
- ADR bắt buộc cho: thay đổi framework, DB/data owner, SSO/identity, provider có chi phí, major breaking integration/schema, persistent infrastructure mới.
- Không chặn coding bởi quyết định DEFERRED, trừ khi task phụ thuộc trực tiếp và Owner mở lại.

## Change management
Issue có task ID → impact check → branch/PR → tests → staging khi có → approval → deployment được ủy quyền → monitoring.
- Mỗi task có mục tiêu/out-of-scope, acceptance và evidence.
- PR report PASS/FAIL/NOT RUN, không che giấu NOT RUN.
- Không nâng trạng thái `DEPLOYED` khi chỉ push docs/code.
- Ràng buộc source data: Laravel ↔ Flarum qua API/IDs; mỗi bên sở hữu DB và migration riêng.

## Product/content moderation
Người dùng gửi dữ liệu không đáng tin cho tới khi kiểm duyệt; cần anti-spam, nguồn, sửa sai và cơ chế xử lý báo cáo. Không đăng hàng loạt nội dung tự động chỉ để lấy traffic.

## Project status on 2026-12-28
- Stack Laravel + Filament + Flarum: PROVISIONAL architecture.
- GitHub public and seven ON/two OFF: recorded decisions, integration target only.
- Runtime versions, DB engine, hosting dev, SSO and mail transport: OPEN/DEFERRED as in Decision Register.
- Chưa có bằng chứng app/deployment hoặc provider connectivity.
