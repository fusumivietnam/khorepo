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
| DEC-002 | Laravel + Filament cho Core/Admin | PROVISIONAL | Ứng viên thực thi R1; POC/requirements trước khi khóa version |
| DEC-003 | Flarum làm cộng đồng độc lập | PROVISIONAL | Không cần triển khai trước R4; không dùng chung DB/schema |
| DEC-004 | Quyền sở hữu dữ liệu riêng theo app, không JOIN cross-DB | LOCKED | Xem `DATA_OWNERSHIP_CONTRACT.md` / ADR-0001 |
| DEC-005 | 7 tích hợp ON và 2 OFF | LOCKED | **Chính sách mục tiêu**, chưa xác nhận kết nối; xem registry |
| DEC-006 | GitHub metadata và nội dung biên tập không ghi đè nhau | LOCKED | Per-source ownership / sync state độc lập |
| DEC-007 | Laravel 13 / Filament 5 với PHP 8.5 | PROVISIONAL (POC PASS) | WSL POC Laravel **13.49.0**, Filament **5.12.7**, Livewire **4.4.14**, PHP **8.5.4**, Composer **2.9.5**; 3 migration mặc định MariaDB PASS, 2 sample tests PASS. Chưa nhập app vào repo chính, chưa kiểm thử quyền Filament, chưa xác minh production runtime. Khóa lockfile sau khi tích hợp và được duyệt. |
| DEC-008 | **MariaDB** làm DB chính; **11.8 LTS** là baseline trên Ubuntu 26.04 | LOCKED (engine); PROVISIONAL (production version) | Không dùng SQLite làm DB mặc định; Laravel development và integration tests chạy MariaDB, InnoDB/utf8mb4. Hosting production phải xác minh phiên bản MariaDB trước deploy; Core và Flarum dùng DB/user riêng |
| DEC-009 | Frontend công khai: Blade mặc định hay thêm Livewire | OPEN | **Chặn R1-04**; ưu tiên Blade server-rendered, Livewire chỉ nếu cần tương tác |
| DEC-010 | Source layout của Core/Flarum; Flarum repo riêng? | OPEN | Quyết định trước R4; R1 chỉ cần Core trong repo hiện có |
| DEC-011 | Hosting dev & runtime queue/cron | OPEN | Chặn deploy staging; không chặn viết/test local |
| DEC-012 | Authentication/SSO hợp nhất | DEFERRED | Sau POC Flarum; theo ADR-0003 |
| DEC-013 | Transactional mail transport | OPEN | Chặn mở đăng ký/recovery public, không chặn CRUD admin local |
| DEC-014 | Công cụ search nâng cao (Scout/Meilisearch) | DEFERRED | Chỉ sau benchmark truy vấn thực |
| DEC-015 | Cloudflare R2 và Brevo | DEFERRED | OFF trong profile; dùng provider tương đương khi có quyết định |
| DEC-016 | Các gói tài liệu/bootstraps Drupal cũ | SUPERSEDED | Không sử dụng cho source hiện hành |
| DEC-017 | Giấy phép mã nguồn public (LICENSE) | OPEN | Không tự chọn MIT/GPL/Apache; Owner quyết định trước khi chấp nhận đóng góp code bên ngoài |

## Danh sách quyết định thực sự cần sớm
1. **D-01 cho R1-01:** chọn phiên bản Laravel/Filament, PHP/extensions tương thích. Phải đối chiếu documentation + môi trường thực và test composer install.
2. **D-02 cho R1-02:** MariaDB đã chọn; 11.8 LTS cho Ubuntu dev. Cần xác minh version thực tế trên production, JSON/index/collation và migration tests trước khi đánh dấu R1-02 DONE.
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
