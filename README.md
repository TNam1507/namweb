# Quản Lý Sản Phẩm - PHP Thuần

Project quản lý sản phẩm sử dụng PHP thuần (procedural), không dùng framework, không dùng Composer, không dùng OOP.

## Yêu Cầu Hệ Thống

- PHP 7.4 trở lên
- MySQL 5.7 trở lên hoặc MariaDB
- XAMPP, Laragon, hoặc web server tương tự

## Cài Đặt

### 1. Cấu hình Database

- Mở file `config/db.php` và chỉnh sửa thông tin kết nối:
  ```php
  $db_host = 'localhost';
  $db_user = 'root';
  $db_pass = '';
  $db_name = 'product_management';
  ```

### 2. Tạo Database

- Import file `database.sql` vào MySQL hoặc chạy các lệnh SQL trong file đó.

### 3. Cấu hình Web Server

- Đặt project vào thư mục `htdocs` (XAMPP) hoặc `www` (Laragon)
- Truy cập: `http://localhost/bt3_ltw/public/index.php`

## Cấu Trúc Thư Mục

```
project/
├── config/
│     └── db.php              # Cấu hình kết nối database
├── templates/
│     ├── header.php          # Header với Bootstrap 5
│     └── footer.php          # Footer
├── public/
│     ├── index.php           # Danh sách sản phẩm
│     ├── add.php             # Form thêm sản phẩm
│     ├── add_process.php     # Xử lý thêm sản phẩm
│     ├── edit.php            # Form sửa sản phẩm
│     ├── edit_process.php    # Xử lý sửa sản phẩm
│     └── delete.php          # Xử lý xóa sản phẩm
├── database.sql              # File SQL tạo database
└── README.md                 # File hướng dẫn
```

## Tính Năng

✅ **CRUD đầy đủ**
- Thêm sản phẩm
- Sửa sản phẩm
- Xóa sản phẩm
- Hiển thị danh sách sản phẩm

✅ **Tìm kiếm**
- Tìm kiếm theo tên sản phẩm

✅ **Sắp xếp**
- Giá tăng dần
- Giá giảm dần
- Mới nhất
- Cũ nhất

✅ **Phân trang**
- 5 hoặc 10 sản phẩm mỗi trang

✅ **Thông báo**
- Alert Bootstrap khi thêm/sửa/xóa thành công

✅ **Xác nhận xóa**
- Confirm dialog trước khi xóa

✅ **Validation**
- Tên không được để trống
- Giá phải là số và > 0

✅ **Định dạng tiền tệ**
- Sử dụng `number_format()` để hiển thị giá

## Công Nghệ Sử Dụng

- PHP thuần (procedural)
- MySQL (mysqli)
- HTML5, CSS3
- Bootstrap 5 (CDN)
- JavaScript thuần

## Lưu Ý

- Project sử dụng 100% PHP thuần, không dùng framework
- Không sử dụng Composer
- Không sử dụng OOP, chỉ procedural PHP
- Chỉ sử dụng mysqli procedural

