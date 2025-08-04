# THÔNG TIN CONTROLLER QUẢN LÝ TRANG WEB

## 📁 Tổng quan các Controller

### 1. **HomeController.php** (518B)
**Chức năng:** Quản lý trang chủ website
- **Methods:**
  - `index()` - Hiển thị trang chủ với danh sách sản phẩm và danh mục
- **URL:** `/?action=/` (trang chủ)

### 2. **ProductController.php** (1.6KB)
**Chức năng:** Quản lý hiển thị sản phẩm cho người dùng
- **Methods:**
  - `index()` - Hiển thị danh sách tất cả sản phẩm
  - `detail($id)` - Hiển thị chi tiết sản phẩm
  - `category($categoryId)` - Hiển thị sản phẩm theo danh mục
  - `search()` - Tìm kiếm sản phẩm
- **URLs:**
  - `/?action=products` - Danh sách sản phẩm
  - `/?action=product-detail&id=X` - Chi tiết sản phẩm
  - `/?action=product-category&id=X` - Sản phẩm theo danh mục
  - `/?action=search&q=keyword` - Tìm kiếm

### 3. **AuthController.php** (3.5KB)
**Chức năng:** Quản lý xác thực người dùng (đăng nhập/đăng ký)
- **Methods:**
  - `login()` - Xử lý đăng nhập
  - `register()` - Xử lý đăng ký tài khoản
  - `logout()` - Đăng xuất
  - `validateRegister($data)` - Kiểm tra dữ liệu đăng ký
- **URLs:**
  - `/?action=login` - Trang đăng nhập
  - `/?action=register` - Trang đăng ký
  - `/?action=logout` - Đăng xuất

### 4. **CartController.php** (3.9KB)
**Chức năng:** Quản lý giỏ hàng
- **Methods:**
  - `index()` - Hiển thị giỏ hàng
  - `add()` - Thêm sản phẩm vào giỏ hàng (AJAX)
  - `update()` - Cập nhật số lượng sản phẩm (AJAX)
  - `remove()` - Xóa sản phẩm khỏi giỏ hàng (AJAX)
  - `clear()` - Xóa toàn bộ giỏ hàng
- **URLs:**
  - `/?action=cart` - Xem giỏ hàng
  - `/?action=cart-add` - Thêm vào giỏ hàng
  - `/?action=cart-update` - Cập nhật giỏ hàng
  - `/?action=cart-remove` - Xóa khỏi giỏ hàng
  - `/?action=cart-clear` - Xóa toàn bộ giỏ hàng

### 5. **OrderController.php** (4.9KB)
**Chức năng:** Quản lý đơn hàng
- **Methods:**
  - `checkout()` - Xử lý thanh toán đơn hàng
  - `success()` - Trang thành công sau khi đặt hàng
  - `history()` - Lịch sử đơn hàng
  - `detail($id)` - Chi tiết đơn hàng
- **URLs:**
  - `/?action=checkout` - Trang thanh toán
  - `/?action=order-success&id=X` - Trang thành công
  - `/?action=order-history` - Lịch sử đơn hàng
  - `/?action=order-detail&id=X` - Chi tiết đơn hàng

### 6. **AdminController.php** (6.5KB) ⭐ MỚI
**Chức năng:** Quản lý admin (thêm/sửa/xóa sản phẩm, danh mục)
- **Methods:**
  - `index()` - Dashboard admin
  - `products()` - Quản lý danh sách sản phẩm
  - `productCreate()` - Thêm sản phẩm mới
  - `productEdit($id)` - Chỉnh sửa sản phẩm
  - `productDelete($id)` - Xóa sản phẩm
  - `categories()` - Quản lý danh mục
  - `categoryCreate()` - Thêm danh mục mới
  - `categoryEdit($id)` - Chỉnh sửa danh mục
  - `categoryDelete($id)` - Xóa danh mục
- **URLs:**
  - `/?action=admin` - Dashboard admin
  - `/?action=admin-products` - Quản lý sản phẩm
  - `/?action=admin-product-create` - Thêm sản phẩm
  - `/?action=admin-product-edit&id=X` - Sửa sản phẩm
  - `/?action=admin-product-delete&id=X` - Xóa sản phẩm
  - `/?action=admin-categories` - Quản lý danh mục
  - `/?action=admin-category-create` - Thêm danh mục
  - `/?action=admin-category-edit&id=X` - Sửa danh mục
  - `/?action=admin-category-delete&id=X` - Xóa danh mục

## 🔐 Quyền truy cập Admin

**Tài khoản admin mặc định:**
- **Username:** `admin`
- **Password:** `password` (mã hóa trong database)
- **Email:** `admin@fashion.com`
- **Role:** `admin`

## 🚀 Cách truy cập Admin

1. **Đăng nhập với tài khoản admin:**
   ```
   http://localhost/duanmau1/BaseExam/?action=login
   ```

2. **Truy cập trang admin:**
   ```
   http://localhost/duanmau1/BaseExam/?action=admin
   ```

3. **Quản lý sản phẩm:**
   ```
   http://localhost/duanmau1/BaseExam/?action=admin-products
   ```

## 📋 Chức năng Admin có sẵn

✅ **Quản lý sản phẩm:**
- Xem danh sách tất cả sản phẩm
- Thêm sản phẩm mới với ảnh
- Chỉnh sửa thông tin sản phẩm
- Xóa sản phẩm
- Upload ảnh sản phẩm

✅ **Quản lý danh mục:**
- Xem danh sách danh mục
- Thêm danh mục mới
- Chỉnh sửa danh mục
- Xóa danh mục

✅ **Bảo mật:**
- Kiểm tra quyền admin
- Chỉ admin mới có thể truy cập
- Tự động chuyển hướng nếu không có quyền

## 🎯 Lưu ý quan trọng

1. **Không truy cập trực tiếp vào thư mục controllers** - Luôn sử dụng URL với `?action=`
2. **Phải đăng nhập với tài khoản admin** trước khi truy cập admin
3. **Tất cả chức năng admin đều có bảo mật** kiểm tra quyền
4. **Upload ảnh được hỗ trợ** trong quản lý sản phẩm 