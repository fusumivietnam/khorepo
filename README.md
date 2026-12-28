# KhoRepo — Governance & Architecture Baseline v1.0

**Ngày chuẩn hóa:** 2026-12-28  
**Trạng thái:** Approved as planning baseline (tạm chốt stack), **NOT IMPLEMENTED / NOT DEPLOYED**.  
**Repository:** Public GitHub repository (`fusumivietnam/khorepo`).
**Ưu tiên:** Nội dung đã được người dùng lựa chọn trong cuộc trao đổi > quyết định này > tài liệu lịch sử Drupal.

## Mục đích
KhoRepo là hệ thống khám phá và tuyển chọn repository, cung cấp mô tả tiếng Việt, phân loại, tìm kiếm, video liên quan và liên kết cộng đồng. KhoRepo **không** phải Git hosting, bản sao toàn bộ GitHub, mạng xã hội riêng, hoặc nền tảng AI bắt buộc.

## Baseline
- **Core:** Laravel (public website + nghiệp vụ), Filament (admin).
- **Community:** Flarum độc lập về codebase, DB, quyền và lifecycle.
- **Storage:** ưu tiên MariaDB/MySQL; **chưa chốt engine/phiên bản** cho tới POC.
- **Hosting:** local → staging → cPanel/DirectAdmin hoặc VPS nếu đạt requirements; ưu tiên portability.
- **Source code:** public Git theo quyết định của chủ dự án; commit có kiểm soát, CI + kiểm thử, deployment thủ công đến khi đủ tin cậy. **Tuyệt đối không commit secret hoặc dữ liệu cá nhân/production.**
- **Integrations:** 7 ON / 2 OFF theo docs/INTEGRATION_REGISTRY.md; ON chỉ là target configuration.

## Đọc theo thứ tự
1. `AGENTS.md` — guardrails cho con người và AI.
2. `docs/PRODUCT_SCOPE.md` — ranh giới chức năng.
3. `docs/ARCHITECTURE.md` — hệ thống, ranh giới lỗi, vận hành độc lập.
4. `docs/DATA_OWNERSHIP_CONTRACT.md` — chủ sở hữu dữ liệu, ID, sync.
5. `docs/INTEGRATION_REGISTRY.md` — bật/tắt dịch vụ, phạm vi external.
6. `docs/OPERATIONS_RUNBOOK.md` — triển khai/backup/restore/sự cố.
7. `docs/GOVERNANCE.md` — quyền, thay đổi và quản lý.
8. `docs/ACCEPTANCE_AND_ROADMAP.md` — kiểm thử / tiêu chí nghiệm thu.
9. `docs/adr/` — quyết định kiến trúc.

## Di sản trước đây
Các gói `khorepo-baseline-v1`, `khorepo-r0-kit-v1.1`, `khorepo-hosting-portable-v1.2`, `khorepo-core-r1-v1.3`, `khorepo-r1-execution-v1.4` dựa trên Drupal được đánh dấu **SUPERSEDED / REFERENCE ONLY**. Không copy AGENTS.md, Drupal bootstrap scripts hoặc Composer dependencies từ đó vào source Laravel mới.

## Điều chưa kiểm chứng
Chưa có bằng chứng runtime Laravel/Flarum, schema/migrations, forum SSO, CI, kết nối provider, staging, production hoặc backup/restore thực tế. Tài liệu này **không phải source app Laravel**.
