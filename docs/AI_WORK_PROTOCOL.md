# AI Work Protocol — KhoRepo
**Applies to:** ChatGPT, coding agents and humans delegating tasks.

## 1. Source-of-truth order
1. Yêu cầu mới nhất **được Owner xác nhận**, trong đúng phạm vi.
2. `AGENTS.md` + `docs/DECISION_REGISTER.md` và ADR có status accepted.
3. `docs/PRODUCT_SCOPE.md`, `docs/DATA_OWNERSHIP_CONTRACT.md`, `docs/ARCHITECTURE.md`.
4. `docs/EXECUTION_PLAN.md` và Issue/task cụ thể.
5. `docs/DEFINITION_OF_DONE.md`, `docs/INTEGRATION_REGISTRY.md`, Runbook.
6. README và tài liệu legacy không được ghi đè quyết định hiện hành.

Nếu có xung đột giữa yêu cầu mới với quyết định LOCKED: trình bày xung đột và phạm vi trước khi thay đổi.

## 2. Preflight cho mỗi task
- Đọc state hiện tại từ Git (không suy từ lời hứa, ZIP cũ hay chat cũ).
- Xác định **task ID, done criteria, dependencies, authoritative decisions, các file sẽ sửa**.
- Kiểm tra dữ liệu/phiên bản thực; nếu chưa đủ, làm read-only investigation, không tự invent values.
- Kết luận rõ: `READY`, `BLOCKED` hay `RESEARCH_ONLY`.

## 3. Autonomy boundaries
**Được chủ động:** sửa lỗi nhỏ liên quan task, thêm tests, chọn tên biến và cấu trúc đơn giản không làm đổi API contract, ghi chú các giả định không trọng yếu.
**Phải xin quyết định:** công nghệ/DB engine/version chưa khóa có tác động lớn; thay đổi ranh giới dữ liệu, public auth/SSO, schema breaking, chi phí, provider mới, quyền truy cập production, nội dung không thuộc MVP.
**Không được làm không có chỉ thị:** tạo/mở private data ở public repo, force push, xóa dữ liệu, triển khai production, thay đổi DNS, billing, reset auth, tự phát hành hàng loạt nội dung.
- Khi thiếu một chi tiết **không quan trọng**, dùng mặc định có thể đảo ngược và báo rõ.
- Khi thiếu quyết định **blocking**, chỉ hỏi một câu ngắn kèm khuyến nghị + hệ quả; không chặn nghiên cứu/POC không phá hủy.
- Không hỏi lại thứ đã có trong Decision Register/Issue/commit.

## 4. One-task execution
1. Nêu mục tiêu và giới hạn thay đổi.
2. Kiểm tra branch/working tree/dependencies.
3. Thực hiện thay đổi nhỏ nhất; không tự thêm feature.
4. Kiểm thử đúng phạm vi; ghi chính xác lệnh, môi trường và output.
5. Rà soát diff, secrets, migrations, contracts.
6. Chỉ push/merge/deploy theo quyền tác vụ; báo commit/PR và rủi ro.
7. Cập nhật task evidence + quyết định nếu được duyệt.

## 5. Handoff/report format
```text
TASK: ID — title
SCOPE: accomplished / not accomplished
FILES: ...
EVIDENCE: commit/PR/test commands and output
TEST STATUS: PASS/FAIL/NOT RUN
OPEN DECISIONS: only blocking ones
RISKS: ...
NEXT: one bounded next task
```

## 6. Anti-patterns to avoid
- Kiến trúc/phần mềm mới khi task chỉ là docs/UI/CRUD.
- Phỏng đoán source code, quyền truy cập, hosting, version/quota, deploy trạng thái.
- Tự đổi scope vì suy luận ý định của Owner.
- Viết package/plugin framework riêng khi built-in đáp ứng.
- Cài dịch vụ mới và tăng recurring cost để giải quyết việc chưa đo được.
- Trộn metadata GitHub và editorial hoặc dùng cross-DB joins giữa Flarum/Laravel.
- Dùng nhiều tài liệu có nội dung mâu thuẫn mà không giải quyết source-of-truth.
