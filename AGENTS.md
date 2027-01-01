# AGENTS.md — KhoRepo Development Rules

## Đọc trước mỗi nhiệm vụ
1. `docs/DECISION_REGISTER.md` — điều đã khóa, điều đang mở, quyền tự quyết.
2. `docs/AI_WORK_PROTOCOL.md` — cách nhận việc, kiểm chứng, xử lý thiếu thông tin.
3. `docs/EXECUTION_PLAN.md` — task hiện tại, phụ thuộc, việc ngoài phạm vi.
4. `docs/DEFINITION_OF_DONE.md` — tiêu chí nghiệm thu và báo cáo bằng chứng.
5. Khi task có liên quan: `docs/PRODUCT_SCOPE.md`, `docs/ARCHITECTURE.md`, `docs/DATA_OWNERSHIP_CONTRACT.md`, `docs/INTEGRATION_REGISTRY.md`, `docs/OPERATIONS_RUNBOOK.md`, `docs/adr/`.

**Chỉ thực hiện đúng một task đã được giao/ủy quyền.** Không tự động bắt đầu task kế tiếp. Không tự động triển khai sản phẩm chỉ vì kế hoạch có task.

## Architecture boundaries
- **Core development baseline (Owner LOCKED 2027-01-01): PHP 8.6.x + MariaDB 12.3.x LTS + Laravel 13.x + Filament 5.x.** WSL/hosting chỉ được đánh dấu đang dùng baseline này sau khi kiểm tra thực tế; CI primary phải PASS. Flarum forum độc lập, chưa triển khai trước R4. Không tự đổi framework, DB engine hoặc major version đã LOCKED.
- **Core và Forum không dùng chung tables/credentials/session/vendor/migrations.** Kết nối bằng versioned API/external references.
- Metadata GitHub, nội dung biên tập và thảo luận có chủ sở hữu riêng; không ghi đè dữ liệu chéo nguồn.
- Tích hợp bên ngoài là optional dependencies, cần timeout, retry có hạn, fallback, idempotency; lỗi provider không làm dừng directory.
- Thứ tự giải pháp: Laravel/Filament/Flarum built-ins → maintained packages → minimal custom code có test.
- ON/OFF trong registry là **target configuration**, không phải chứng nhận đã kết nối. Cloudflare DNS/CDN, UptimeRobot kiểm soát từ external dashboards.
- Brevo OFF nhưng public signup/password recovery vẫn cần transactional email phù hợp. R2 OFF; storage migration cần kiểm chứng dữ liệu.

## Authority, safety & public repository
- Không tự thêm features ngoài scope hoặc tự thay đổi LOCKED decisions; yêu cầu mới mâu thuẫn phải chỉ ra xung đột.
- Public GitHub repository: **không commit secret, token, credential, PII, production exports hoặc private data.**
- Không tự force push, xóa dữ liệu, đổi DNS, bật tính năng trả phí, kích hoạt provider, push/merge/deploy ngoài phạm vi được ủy quyền.
- Không thực hiện lệnh xóa dữ liệu live (`migrate:fresh`, `db:wipe`, DROP, delete storage); có backup, restore plan và sự cho phép khi migration rủi ro.
- Không thay đổi trực tiếp bảng của Flarum từ Laravel; không dùng quyền DB cross-app.

## Process (task loop)
1. Read live Git repo and relevant docs, not assumed files or historical ZIPs.
2. Identify task ID, owner intent, blocked dependencies, files changed, acceptance, risks.
3. If blocked by material OPEN decision, report decision gate and non-destructive findings; do not hallucinate defaults.
4. Implement smallest authorized change; test and inspect diff/secrets.
5. Report actual commit/PR + `PASS / FAIL / NOT RUN` evidence; separate `DESIGNED`, `IMPLEMENTED`, `TESTED`, `DEPLOYED`.
6. Update docs/ADR/task state only where appropriate; stop at task boundary.

## Explicit exclusions unless authorized
No mass auto-publishing, AI finder, standalone social network, realtime chat, microservices, graph/vector DB, plugin marketplace, unnecessary cloud dependencies, SSO before ADR and POC.

## If docs conflict
Use confirmed user decision + `docs/DECISION_REGISTER.md` / accepted ADR, then Product Scope & Data Ownership, then Execution Plan. Do not silently choose a deprecated plan. See `docs/AI_WORK_PROTOCOL.md`.
