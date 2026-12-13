# Hướng dẫn chạy và đưa lên hosting

Yêu cầu: PHP 8.3 trở lên (bật pdo_mysql, mbstring, zip), MySQL 8.0.16+ hoặc MariaDB.
Thư mục `vendor` đã có sẵn, không cần chạy composer.

## Chạy trên máy (WampServer)

1. Bật WampServer.
2. Database: nếu đang có `document_manager` thì dùng luôn. Nếu chưa có, tạo database
   `document_manager` (utf8mb4) rồi import `database_hosting.sql`.
3. Bấm đúp `chay.bat`, mở http://localhost:8000

Tài khoản: xem `ADMIN_*` và `REVIEWER_*` trong `.env` (trên máy). Nếu dùng database cũ
thì mật khẩu là mật khẩu lúc tạo tài khoản.

## Checklist tự kiểm tra

- [ ] Đăng nhập admin, vào Danh mục, thêm một danh mục
- [ ] Hồ sơ > Tạo hồ sơ mới, tải lên file PDF hoặc DOCX
- [ ] Bấm "Gửi duyệt"
- [ ] Đăng nhập tài khoản duyệt (cửa sổ ẩn danh), vào Kiểm duyệt > "Yêu cầu bổ sung"
- [ ] Admin tải lên phiên bản mới rồi gửi duyệt lại
- [ ] Tài khoản duyệt phê duyệt, sau đó bấm "Phát hành"
- [ ] Tìm kiếm bằng một từ có trong nội dung file
- [ ] Thu hồi phiên bản, kiểm tra phần "Lịch sử thao tác"

## Đưa lên hosting

1. Chọn hosting có PHP 8.3+, Apache/LiteSpeed và cho phép tạo TRIGGER trong MySQL.
2. Tạo database trống và user trên hosting, import `database_hosting.sql` bằng phpMyAdmin.
3. Nén toàn bộ project, upload vào `public_html` rồi giải nén (nhớ bật hiện file ẩn).
4. Trên hosting: xóa `.env`, đổi tên `.env.hosting` thành `.env`, rồi sửa
   `APP_URL`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
5. Đảm bảo `storage` và `bootstrap/cache` được phép ghi (thường là 755 hoặc 775).
6. Mở tên miền. Thử thêm `/.env` sau tên miền: phải KHÔNG xem được.

Sau khi import xong nên xóa `database_hosting.sql` trên hosting.

Lỗi 500: xem `storage/logs/laravel.log`.
