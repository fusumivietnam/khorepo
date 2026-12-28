# Security Policy

KhoRepo đang trong giai đoạn thiết kế/phát triển ban đầu, chưa có bản phát hành ứng dụng được hỗ trợ.

## Báo cáo lỗ hổng
**Không công khai chi tiết khai thác, credentials hoặc dữ liệu nhạy cảm trong GitHub Issues hay Pull Requests.**
Hãy sử dụng mục **Security → Advisories → Report a vulnerability** của repository nếu tính năng private vulnerability reporting đang được bật. Nếu không khả dụng, liên hệ maintainer qua một kênh riêng đã được xác minh thay vì đăng công khai.

## Quy tắc dữ liệu và secrets
- Không commit `.env`, token, private key, secrets hoặc bản sao DB production.
- Báo cáo có thể bao gồm các bước tái hiện đã được biên tập để không chứa dữ liệu nhạy cảm.
- Mọi thay đổi về authentication, access control, import dữ liệu và tích hợp provider cần review riêng.

## Hỗ trợ
Chưa công bố chính sách support/version SLA. Chính sách này cần cập nhật trước khi có bản beta công khai.
