# AGENTS.md — KhoRepo Coding & Change Policy

## Nguyên tắc bắt buộc
- Đọc `README.md`, `docs/PRODUCT_SCOPE.md`, `docs/ARCHITECTURE.md`, `docs/DATA_OWNERSHIP_CONTRACT.md`, `docs/INTEGRATION_REGISTRY.md` trước khi thay đổi kiến trúc/mã nguồn.
- Stack **tạm chốt**: Laravel + Filament (core/admin), Flarum (forum độc lập); không tự đổi framework hoặc dựng microservices.
- Quyết định công nghệ phiên bản, DB engine và auth/SSO **chưa chốt**: xác minh yêu cầu phiên bản chính thức và POC trước khi khóa dependency.
- Trình tự ưu tiên: Laravel/Filament/Flarum built-ins → package có bảo trì, license phù hợp → custom code giới hạn có test; dùng framework abstraction (mail, cache, storage, queue) trước khi tự làm adapter.
- Mọi external provider là **optional dependency**; lỗi provider không được phá repository browse/search. Không dùng chung DB, tables, passwords, sessions, vendor directories hay migrations giữa Laravel và Flarum.
- Không tự tạo repo GitHub, push, merge, deploy, đổi DNS, bật dịch vụ trả phí hoặc thay đổi cấu hình live nếu chưa có ủy quyền cụ thể.
- Repository **Public**: chỉ commit nội dung được phép công bố; không bao giờ đưa secrets, API token, production dataset, private credential, dữ liệu cá nhân vào commit, tài liệu, log hoặc artifact.
- Không chạy lệnh phá hủy dữ liệu (`migrate:fresh`, `db:wipe`, DROP, force-push, delete storage) trên dữ liệu thật; backup và verify restore trước migration rủi ro.
- Không dựng feature ngoài MVP hay tự động đăng hàng loạt nội dung không qua kiểm duyệt.
- Không tuyên bố "đã chạy", "đã test", "đã kết nối" khi thiếu log chứng minh. Phân biệt `DESIGNED`, `IMPLEMENTED`, `TESTED`, `DEPLOYED`.

## Quy trình thay đổi
1. Xác minh code, phiên bản, môi trường và phạm vi yêu cầu.
2. Trình bày thay đổi nhỏ nhất, dependency mới, dữ liệu bị ảnh hưởng và kế hoạch rollback.
3. Nếu vượt baseline, thêm ADR trong `docs/adr/` (Context/Decision/Consequences/Status).
4. Implement, thêm test phù hợp và migration theo hướng expand/contract khi thay đổi schema.
5. Report test là PASS/FAIL/NOT RUN với lệnh/log; chỉ thực thi deploy theo quyền đã cho.

## Do not conflate
- `ON` trong integration registry = mong muốn kích hoạt, **không phải** đã được kết nối.
- Cloudflare DNS/CDN và UptimeRobot là external/controlled: Filament chỉ hiển thị trạng thái/tài liệu, không trực tiếp kiểm soát hạ tầng.
- Tắt Brevo không có nghĩa không cần email giao dịch; chọn SMTP/transport hợp lệ trước khi mở đăng ký.
- Flarum identity và moderation là miền riêng; SSO chỉ khi có POC và quyết định ADR.
