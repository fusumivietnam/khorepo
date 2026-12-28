# Definition of Done — KhoRepo

## Trạng thái bằng chứng
- `DESIGNED`: tài liệu / mockup.
- `IMPLEMENTED`: đã ghi code, chưa chứng minh chạy.
- `TESTED`: có output test hợp lệ trên môi trường xác định.
- `DEPLOYED`: có xác nhận môi trường đích, URL/health check và phiên bản deploy.
- Không nói `DONE` thay cho `TESTED` hoặc `DEPLOYED` khi task yêu cầu mức cao hơn.

## Điều kiện chung (mọi task)
- [ ] Có task ID/mục tiêu rõ, scope và out-of-scope; không mở rộng ngoài yêu cầu.
- [ ] Quyết định blocking đã resolved; thay đổi lớn có ADR và Owner approval.
- [ ] Code/docs chỉ thay phần liên quan; cấu trúc rõ, không thêm dependency không cần thiết.
- [ ] Không chứa secrets, credentials, PII, production exports hoặc paid-service activation trái phép.
- [ ] Link/tài liệu và compatibility được kiểm tra; không có mâu thuẫn baseline.
- [ ] Có summary diff, files changed, known limitations và next step đề xuất ngắn.
- [ ] Trạng thái test thực tế: `PASS / FAIL / NOT RUN` từng kiểm tra; không tạo bằng chứng giả.
- [ ] Commit SHA/PR hoặc artifact được xác minh và liên kết.

## Gate cho code
- [ ] Code format/lint/static analysis chạy theo toolchain đã lựa chọn; nếu chưa thiết lập, đánh dấu NOT RUN và lý do.
- [ ] Unit/feature tests cho phần có thể tự động; regression và permission tests cho auth/content.
- [ ] Migration schema qua test DB tạm, không chỉnh DB của Flarum, có backup/rollback plan khi deploy.
- [ ] Cập nhật cache/index/jobs theo trạng thái provider; tests cho retry/idempotency khi có external calls.
- [ ] API timeout/validation/log redaction, authz, CSRF/rate limit khi có form public.
- [ ] Frontend kiểm tra responsive, accessibility cơ bản và không nhúng tracking ngoài config.
- [ ] Composer lock và compatibility notes khi thêm dependency.

## Gate cho tích hợp
- [ ] Contract schema/DTO version, ownership, auth type, quota/cost and disable behavior rõ.
- [ ] Provider OFF: Core vẫn xem/search được, không làm mất dữ liệu.
- [ ] Provider failure: timeout, fallback, retry giới hạn; job lặp không tạo side effect trùng.
- [ ] External provider chưa kết nối thật không được báo `healthy`.

## Gate cho deployment
- [ ] Được phép triển khai đích cụ thể.
- [ ] Snapshot và backup ngoài host; restore được thử khi rủi ro dữ liệu.
- [ ] Run staging test, health checks, queue/scheduler checks.
- [ ] Ghi commit/release, deployment log, smoke test, downtime, rollback procedure.
- [ ] Sau release giám sát lỗi và xác minh data integrity.

## Mẫu kết quả bắt buộc
```text
Task: R1-xx
Changed: ...
Commit/PR: ...
Design status: DESIGNED | IMPLEMENTED | TESTED | DEPLOYED
Tests: PASS ...; FAIL ...; NOT RUN ... (why)
Security/data impact: ...
Decisions needed: ... / none
Known limitations: ...
Next allowed task: ...
```

**Nguyên tắc:** task tài liệu không cần test PHP; task code không được DONE chỉ vì có tài liệu; task production cần evidence của production.
