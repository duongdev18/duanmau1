# Fashion Store - Website Bán Quần Áo

## Mô tả
Website bán quần áo được xây dựng bằng PHP thuần với kiến trúc MVC, sử dụng MySQL làm cơ sở dữ liệu.

## Tính năng
- ✅ Đăng ký và đăng nhập người dùng
- ✅ Xem danh sách sản phẩm theo danh mục
- ✅ Tìm kiếm sản phẩm
- ✅ Xem chi tiết sản phẩm
- ✅ Thêm sản phẩm vào giỏ hàng
- ✅ Quản lý giỏ hàng (cập nhật số lượng, xóa sản phẩm)
- ✅ Đặt hàng và thanh toán
- ✅ Xem lịch sử đơn hàng
- ✅ Responsive design với Bootstrap 5

## Cài đặt

### Yêu cầu hệ thống
- PHP 8.0 trở lên
- MySQL 5.7 trở lên
- XAMPP/WAMP/LAMP

### Bước 1: Cài đặt XAMPP
1. Tải và cài đặt XAMPP từ [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Khởi động Apache và MySQL

### Bước 2: Clone/Copy project
1. Copy thư mục `BaseExam` vào `htdocs` của XAMPP
2. Đường dẫn sẽ là: `C:\xampp\htdocs\BaseExam\`

### Bước 3: Tạo cơ sở dữ liệu
1. Mở phpMyAdmin: http://localhost/phpmyadmin
2. Tạo database mới tên `fashion_store`
3. Import file `database.sql` vào database vừa tạo

### Bước 4: Cấu hình
1. Mở file `configs/env.php`
2. Kiểm tra các thông tin kết nối database:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USERNAME', 'root');
   define('DB_PASSWORD', '');
   define('DB_NAME', 'fashion_store');
   ```

### Bước 5: Truy cập website
- URL: http://localhost/BaseExam/
- Tài khoản admin mặc định:
  - Username: `admin`
  - Password: `password`

## Cấu trúc thư mục
```
BaseExam/
├── assets/
│   └── uploads/          # Thư mục upload hình ảnh
├── configs/
│   ├── env.php           # Cấu hình môi trường
│   └── helper.php        # Helper functions
├── controllers/           # Controllers
├── models/               # Models
├── routes/
│   └── index.php         # Định tuyến
├── views/                # Views
├── database.sql          # File SQL tạo database
└── index.php             # Entry point
```

## Sử dụng

### Đăng ký tài khoản
1. Truy cập website
2. Click "Đăng ký"
3. Điền thông tin và tạo tài khoản

### Mua sắm
1. Xem danh sách sản phẩm
2. Click "Chi tiết" để xem thông tin sản phẩm
3. Click "Thêm vào giỏ" để thêm vào giỏ hàng
4. Vào giỏ hàng để quản lý
5. Click "Thanh toán" để đặt hàng

### Quản lý đơn hàng
1. Đăng nhập vào tài khoản
2. Vào "Lịch sử đơn hàng" để xem các đơn đã đặt
3. Click vào đơn hàng để xem chi tiết

## Tính năng nâng cao có thể phát triển
- [ ] Trang quản trị admin
- [ ] Quản lý sản phẩm (thêm, sửa, xóa)
- [ ] Quản lý danh mục
- [ ] Quản lý đơn hàng
- [ ] Upload hình ảnh sản phẩm
- [ ] Phân trang
- [ ] Bình luận và đánh giá sản phẩm
- [ ] Mã giảm giá
- [ ] Thanh toán online
- [ ] Email xác nhận đơn hàng

## Hỗ trợ
Nếu có vấn đề gì, vui lòng liên hệ để được hỗ trợ. 