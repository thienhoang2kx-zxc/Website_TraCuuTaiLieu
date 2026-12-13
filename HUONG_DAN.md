# PikaDoc

## Chạy trên máy
Cần WampServer có PHP 8.3 trở lên.

1. Bật WampServer.
2. Nếu chưa có database: tạo `document_manager` (utf8mb4) rồi import `database_hosting.sql`.
   Nếu đã có database cũ thì giữ nguyên, không import lại.
3. Bấm đúp `chay.bat` rồi mở http://127.0.0.1:8000

Database mới có sẵn: `admin` / `Admin@123` và `user` (trưởng đơn vị) / `Truong@123`.
Database cũ vẫn dùng mật khẩu cũ. Nếu `.env` của máy có mật khẩu MySQL thì sửa `DB_PASSWORD`.

## Các loại tài khoản
- Quản trị viên: duyệt đăng ký nhân viên, đổi vai trò, quản lý danh mục; chỉ duyệt tài liệu khi đơn vị không có trưởng đơn vị duyệt được.
- Trưởng đơn vị: phê duyệt, yêu cầu bổ sung, phát hành, thu hồi.
- Nhân viên: tạo hồ sơ, tải phiên bản mới, gửi duyệt.
- Người dùng (sinh viên, giảng viên): tự đăng ký, tra cứu và tải tài liệu.

## Thử nhanh
1. Đăng ký một nhân viên, đăng nhập admin để duyệt.
2. Nhân viên tạo hồ sơ rồi gửi duyệt.
3. Trưởng đơn vị phê duyệt và phát hành.
4. Đăng ký một sinh viên, tìm tài liệu bằng tên không dấu.
