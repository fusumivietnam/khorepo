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
| PHP runtime (tuyến chính) | **PHP 8.6.x** |
| Database (tuyến chính) | **MariaDB 12.3.x LTS** |
| Ứng dụng web | Laravel 13.x |
| Quản trị nội dung | Filament 5.x |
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

Dự án đang thiết lập nền tảng. **Từ 01/01/2027, PHP 8.6 + MariaDB 12.3 LTS là baseline phát triển chính** theo quyết định của Owner. Core Laravel **13.x** và Filament **5.x** đã bootstrap, [CI tương thích PHP 8.6 + MariaDB 12.3 PASS](https://github.com/fusumivietnam/khorepo/actions/runs/53146671710). Môi trường WSL trước đó vẫn ở PHP 8.5 / MariaDB 11.8 và **chưa được xác minh nâng cấp**; chưa có production deployment. Chức năng repository CRUD và giao diện công khai còn trong R1.

---

**KhoRepo** · Discover · Share · Discuss
