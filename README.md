# PikaDoc – Quản lý và tra cứu tài liệu

Đây là ứng dụng Laravel phục vụ việc lưu hồ sơ tài liệu, quản lý phiên bản và kiểm duyệt tài liệu trong một trường đại học.

## Chức năng hiện có

- Đăng nhập và phân quyền theo vai trò, đơn vị.
- Quản lý danh mục và hồ sơ tài liệu.
- Tải lên tệp PDF/DOCX, lưu tệp trong vùng riêng tư.
- Tạo phiên bản mới, gửi duyệt, yêu cầu bổ sung, phát hành và thu hồi phiên bản.
- Tra cứu tài liệu đang có hiệu lực; lọc theo từ khóa và danh mục.
- Ghi nhận lịch sử thao tác và lịch sử tìm kiếm.

Cơ sở dữ liệu có một số bảng dành cho chức năng hỏi đáp và đánh giá. Phần giao diện hỏi đáp AI chưa được nối thành chức năng hoàn chỉnh trong phiên bản này.

## Công nghệ

- PHP 8.3 trở lên
- Laravel 13
- MySQL 8.0.16 trở lên
- Blade, HTML và CSS

## Cấu trúc chính

- `app/Http/Controllers`: xử lý yêu cầu từ người dùng.
- `app/Models`: ánh xạ các bảng dữ liệu.
- `app/Services`: xử lý quyền đơn vị, nhật ký và tách nội dung tài liệu.
- `resources/views`: các trang giao diện Blade.
- `routes/web.php`: khai báo đường dẫn.
- `database_hosting.sql`: cấu trúc và dữ liệu nền của database.
- `public/css` và `public/images`: giao diện tĩnh và logo.

## Chạy trên máy cá nhân

Xem hướng dẫn trong `HUONG_DAN.md`. Không chạy `php artisan migrate` để tạo database chính; hãy import file SQL trước.
