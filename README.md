# KhoRepo

**KhoRepo** là nền tảng khám phá và chia sẻ các repository hữu ích, giúp người dùng tìm kiếm, đánh giá và trao đổi kinh nghiệm về công cụ, dự án mã nguồn mở.

## Tính năng định hướng

- **Khám phá repository:** tìm kiếm, lọc theo danh mục và thẻ.
- **Thông tin có chọn lọc:** mô tả tiếng Việt, metadata từ GitHub và liên kết nguồn.
- **Nội dung liên quan:** bộ sưu tập và video hướng dẫn.
- **Đóng góp cộng đồng:** đề xuất repository, cập nhật thông tin và thảo luận.

## Nền tảng

| Thành phần | Công nghệ |
| --- | --- |
| Ứng dụng web | Laravel |
| Quản trị nội dung | Filament |
| Diễn đàn cộng đồng | Flarum |
| Dữ liệu repository | GitHub REST API |
| Video | YouTube Embed |

KhoRepo và Flarum được thiết kế như hai ứng dụng độc lập, liên kết qua API và định danh; mỗi hệ thống quản lý dữ liệu và vòng đời triển khai riêng. Các dịch vụ bên ngoài được tích hợp theo nhu cầu, có thể vô hiệu hóa mà không làm mất dữ liệu cốt lõi.

## Tài liệu dự án

- [Phạm vi sản phẩm](docs/PRODUCT_SCOPE.md)
- [Kiến trúc](docs/ARCHITECTURE.md)
- [Quy ước dữ liệu và đồng bộ](docs/DATA_OWNERSHIP_CONTRACT.md)
- [Các dịch vụ tích hợp](docs/INTEGRATION_REGISTRY.md)
- [Quản lý và vận hành](docs/GOVERNANCE.md)
- [Lộ trình phát triển](docs/ACCEPTANCE_AND_ROADMAP.md)
- [Quy tắc đóng góp và phát triển](AGENTS.md)

## Trạng thái

Dự án đang ở giai đoạn thiết lập nền tảng và phát triển ban đầu. Core Laravel **13.49.0** và Filament **5.12.7** đã được bootstrap; MariaDB **11.8** là database chính. Các migrations Laravel mặc định và kiểm thử cơ bản đã chạy thành công trên WSL và GitHub Actions. **Chưa có bản phát hành hoặc triển khai production**; các tính năng danh mục repository, CRUD và giao diện công khai còn trong lộ trình R1.

---

**KhoRepo** · Discover · Share · Discuss
