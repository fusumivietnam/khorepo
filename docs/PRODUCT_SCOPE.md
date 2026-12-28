# Product Scope — KhoRepo
**Trạng thái:** baseline MVP; chi tiết UI và số liệu cần kiểm chứng.

## Mục tiêu
Giúp người dùng Việt Nam khám phá repository hữu ích, hiểu công dụng, mức độ liên quan và truy cập nguồn chính thức; xây dữ liệu có chất lượng thay vì thu thập hàng loạt.

## Đối tượng
Người phát triển, người học công nghệ, self-hosters, người tìm giải pháp mã nguồn mở.

## P0 / MVP (bắt buộc)
1. Trang danh sách repository có phân trang, tìm theo từ khóa, lọc category/tags.
2. Trang repo: tiêu đề, GitHub URL, mô tả Việt, nguồn, metadata ghi rõ thời điểm cập nhật, link gốc.
3. Filament CRUD repository, taxonomy, trạng thái draft/review/published/archived, phân quyền editor/admin.
4. Chống trùng bằng GitHub repository ID; nhập qua URL; nguồn GitHub lỗi không chặn đọc nội dung cache.
5. Form đề xuất repo hoặc báo lỗi nội dung có kiểm duyệt và chống spam.
6. SEO cơ bản: URL chuẩn/canonical, sitemap, metadata, index/noindex hợp lý; analytics cơ bản.
7. Bảo mật nền tảng, backup/restore, logs, test smoke.

## P1 sau MVP
- Video YouTube liên kết repo/curated collections; diễn đàn Flarum độc lập có liên kết topic theo repo, không buộc tạo topic cho tất cả repo.
- Integration Manager read-only/limited toggles; GitHub sync theo lịch, retry/reconciliation.
- Community moderation và thống kê tương tác chuẩn hóa.

## Trì hoãn / ngoài phạm vi
- SSO tập trung, realtime chat, mạng xã hội, voting/gamification, recommendation AI, vector/graph DB, video hosting, multi-tenant, microservices, k8s, mass scraping/import, marketplace plugin, advanced ranking.

## Thước đo khi beta (giả thuyết)
- 100 repo được biên tập; 30 người dùng thử; kiểm thử tìm repo phù hợp trên tác vụ mẫu; theo dõi nguồn traffic, click sang GitHub, submission hợp lệ, lỗi sync.
- Không coi các ngưỡng này là dữ liệu thị trường hoặc dự báo doanh thu.

## Content rule
- Nội dung tiếng Việt do biên tập kiểm soát; metadata GitHub không thay thế thẩm định; không suy luận stars đồng nghĩa an toàn.
- Nội dung người dùng tạo cần báo cáo/kiểm duyệt, xử lý spam và liên kết outbound hợp lý.
