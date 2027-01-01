# Decision Register — KhoRepo
**Ngày:** 2026-12-28 · **Owner:** Project Owner · **Nguồn chuẩn:** tài liệu này + ADR liên quan.

## Quy ước trạng thái
- **LOCKED:** đã quyết định, agent không tự đổi; thay đổi cần yêu cầu rõ + ADR khi ảnh hưởng kiến trúc.
- **PROVISIONAL:** baseline dùng để lập kế hoạch/POC; chỉ nâng lên LOCKED bằng bằng chứng và phê duyệt.
- **OPEN:** chưa quyết định; không tự điền giá trị không có căn cứ.
- **DEFERRED:** chưa cần cho giai đoạn hiện tại, không phát triển.
- **SUPERSEDED:** quyết định cũ đã được thay thế; chỉ để tra cứu lịch sử.

Mỗi quyết định có ID, phạm vi, trạng thái, bằng chứng/căn cứ và điều kiện xét lại. `OPEN` chỉ chặn công việc nếu tác động trực tiếp tới tác vụ đang thực hiện.

| ID | Quyết định | Trạng thái | Phạm vi / điều kiện |
|---|---|---|---|
| DEC-001 | Repository `fusumivietnam/khorepo` là **Public** | LOCKED | Không push secret/dữ liệu riêng tư; đổi visibility cần chỉ thị mới |
| DEC-002 | Laravel + Filament cho Core/Admin | PROVISIONAL (bootstrap TESTED) | Đã tích hợp Core vào `main`; tiếp tục dùng baseline hiện tại cho R1, chưa coi là phát hành production |
| DEC-003 | Flarum làm cộng đồng độc lập | PROVISIONAL | Không cần triển khai trước R4; không dùng chung DB/schema |
| DEC-004 | Quyền sở hữu dữ liệu riêng theo app, không JOIN cross-DB | LOCKED | Xem `DATA_OWNERSHIP_CONTRACT.md` / ADR-0001 |
| DEC-005 | 7 tích hợp ON và 2 OFF | LOCKED | **Chính sách mục tiêu**, chưa xác nhận kết nối; xem registry |
| DEC-006 | GitHub metadata và nội dung biên tập không ghi đè nhau | LOCKED | Per-source ownership / sync state độc lập |
| DEC-007 | Laravel 13 / Filament 5 / **PHP 8.6** | **LOCKED (development target 2027-01-01)** | Owner chốt PHP **8.6.x** làm tuyến chính từ đầu, Laravel **13.x** và Filament **5.x** giữ nguyên cho Core; [ma trận tương thích 4/4 PASS](https://github.com/fusumivietnam/khorepo/actions/runs/53146671710). WSL đã xác minh PHP **8.6.1**, MariaDB **12.3.4**; Composer manifest `php:^8.6` và lockfile được cập nhật trên `main` bởi commit `c1b2cc6`; chưa có hosting production. |
| DEC-008 | **MariaDB 12.3 LTS** làm database chính | **LOCKED (development target 2027-01-01)** | Owner chốt MariaDB **12.3.x** làm tuyến chính cho schema mới; CI dùng `mariadb:12.3`, InnoDB/utf8mb4. WSL đã xác minh MariaDB **12.3.4** bằng Docker, Core kết nối `127.0.0.1:3307`; server Ubuntu **11.8.6** cũ vẫn riêng ở cổng 3306; hosting chưa lựa chọn. Core/Flarum sử dụng DB và credentials độc lập. |
| DEC-009 | Frontend công khai: Blade mặc định hay thêm Livewire | OPEN | **Chặn R1-04**; ưu tiên Blade server-rendered, Livewire chỉ nếu cần tương tác |
| DEC-010 | Source layout của Core/Flarum; Flarum repo riêng? | OPEN | Quyết định trước R4; R1 chỉ cần Core trong repo hiện có |
| DEC-011 | Hosting dev & runtime queue/cron | OPEN | Chặn deploy staging; không chặn viết/test local |
| DEC-012 | Authentication/SSO hợp nhất | DEFERRED | Sau POC Flarum; theo ADR-0003 |
| DEC-013 | Transactional mail transport | OPEN | Chặn mở đăng ký/recovery public, không chặn CRUD admin local |
| DEC-014 | Công cụ search nâng cao (Scout/Meilisearch) | DEFERRED | Chỉ sau benchmark truy vấn thực |
| DEC-015 | Cloudflare R2 và Brevo | DEFERRED | OFF trong profile; dùng provider tương đương khi có quyết định |
| DEC-016 | Các gói tài liệu/bootstraps Drupal cũ | SUPERSEDED | Không sử dụng cho source hiện hành |
| DEC-017 | Giấy phép mã nguồn public (LICENSE) | OPEN | Không tự chọn MIT/GPL/Apache; Owner quyết định trước khi chấp nhận đóng góp code bên ngoài |

## Quyết định chuyển baseline (2027-01-01)
- **Owner phê duyệt** PHP **8.6.x + MariaDB 12.3.x LTS** làm nền tảng phát triển chính cho KhoRepo từ đầu; đây là *quyết định công nghệ*, không phải xác nhận đã nâng WSL/hosting.
- [Ma trận 4/4 PASS](https://github.com/fusumivietnam/khorepo/actions/runs/53146671710) là bằng chứng tương thích baseline migrations và tests. [Laravel CI](https://github.com/fusumivietnam/khorepo/blob/main/.github/workflows/laravel-ci.yml) chuyển sang cặp **8.6/12.3** bắt buộc; phải có run mới PASS trước khi đóng gate.
- Laravel 13.x, Filament 5.x giữ nguyên; **không tự động cập nhật major khác**. `composer.json` hiện yêu cầu PHP `^8.6`, `composer.lock` đã cập nhật bằng Composer và đẩy lên GitHub trong commit `c1b2cc6`. Local `composer validate`, `composer install`, 3 PHPUnit tests/5 assertions PASS trên PHP 8.6.1 và MariaDB 12.3.4.
- WSL đã chạy PHP 8.6.1 và MariaDB 12.3.4 bằng Docker (127.0.0.1:3307), migrations mặc định PASS. Ubuntu MariaDB 11.8 vẫn riêng ở cổng 3306; chưa deploy production. Đã vá `openspout/openspout` lên **v4.33.3** (commit `06af0ad`); [CI Composer audit PASS](https://github.com/fusumivietnam/khorepo/actions/runs/53151881723).

## Danh sách quyết định thực sự cần sớm
1. **D-01 cho R1-01:** DONE: Owner LOCKED PHP 8.6 / MariaDB 12.3; WSL runtime, Composer constraint+lock, local tests, CI và Composer audit PASS; [Issue #1 closed](https://github.com/fusumivietnam/khorepo/issues/1).
2. **D-02 cho R1-02:** DONE: MariaDB 12.3 LTS, schema/indexes/JSON, source uniqueness, editorial isolation, synthetic fixtures; [CI 9 tests / 34 assertions + rollback PASS](https://github.com/fusumivietnam/khorepo/actions/runs/53152669736); [Issue #2 closed](https://github.com/fusumivietnam/khorepo/issues/2). Hosting production chưa chọn.
3. **D-03 cho R1-04:** frontend tối thiểu Blade, có/không Livewire sau UI prototype.

Không yêu cầu giải quyết DEC-010..015 trước khi có dependency thực sự.

## Quy trình cập nhật
1. Ghi vấn đề, lựa chọn, trade-off, tài liệu/POC và người quyết định.
2. Nếu thay đổi ranh giới dữ liệu, provider quan trọng, phiên bản nền tảng có ảnh hưởng lớn: lập/thay ADR.
3. Chủ dự án xác nhận → cập nhật trạng thái và tham chiếu commit/ADR.
4. Không coi đề xuất của AI là quyết định được duyệt. Không mượn một câu trả lời cũ để tự khóa quyết định còn OPEN.

## Mâu thuẫn tài liệu
- Quyết định mới nhất được chủ dự án xác nhận > Decision Register + ADR đã duyệt > Product Scope > Architecture/Data Contract > Execution Plan > hướng dẫn task.
- Mâu thuẫn không thể tự giải quyết từ nguồn chuẩn: báo rõ xung đột, tác động và phương án, không âm thầm sửa các tài liệu theo suy đoán.
