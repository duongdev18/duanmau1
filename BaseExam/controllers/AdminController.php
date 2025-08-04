<?php

class AdminController
{
    private $productModel;
    private $categoryModel;
    private $userModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->userModel = new User();
        
        // Kiểm tra quyền admin
        $this->checkAdminAuth();
    }

    private function checkAdminAuth()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: ' . BASE_URL . '?action=login');
            exit();
        }
    }

    public function index()
    {
        $title = 'Admin Dashboard';
        $view = 'admin/dashboard';
        require_once PATH_VIEW_MAIN;
    }

    public function products()
    {
        $products = $this->productModel->getAllAdmin();
        $title = 'Quản lý sản phẩm';
        $view = 'admin/products/index';
        require_once PATH_VIEW_MAIN;
    }

    public function productCreate()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            
            // Xử lý upload ảnh
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = PATH_ASSETS_UPLOADS;
                $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $fileName = uniqid() . '.' . $fileExtension;
                $uploadPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $data['image'] = $fileName;
                }
            }
            
            if ($this->productModel->create($data)) {
                header('Location: ' . BASE_URL . '?action=admin-products&success=1');
                exit();
            } else {
                $error = 'Có lỗi xảy ra khi tạo sản phẩm';
            }
        }
        
        $categories = $this->categoryModel->getAll();
        $title = 'Thêm sản phẩm mới';
        $view = 'admin/products/create';
        require_once PATH_VIEW_MAIN;
    }

    public function productEdit($id)
    {
        $product = $this->productModel->getById($id);
        if (!$product) {
            header('Location: ' . BASE_URL . '?action=admin-products&error=1');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            
            // Xử lý upload ảnh mới
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = PATH_ASSETS_UPLOADS;
                $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $fileName = uniqid() . '.' . $fileExtension;
                $uploadPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    // Xóa ảnh cũ nếu có
                    if ($product['image'] && file_exists($uploadDir . $product['image'])) {
                        unlink($uploadDir . $product['image']);
                    }
                    $data['image'] = $fileName;
                }
            } else {
                // Giữ ảnh cũ nếu không upload ảnh mới
                $data['image'] = $product['image'];
            }
            
            if ($this->productModel->update($id, $data)) {
                header('Location: ' . BASE_URL . '?action=admin-products&success=2');
                exit();
            } else {
                $error = 'Có lỗi xảy ra khi cập nhật sản phẩm';
            }
        }
        
        $categories = $this->categoryModel->getAll();
        $title = 'Chỉnh sửa sản phẩm';
        $view = 'admin/products/edit';
        require_once PATH_VIEW_MAIN;
    }

    public function productDelete($id)
    {
        $product = $this->productModel->getById($id);
        if ($product) {
            // Xóa ảnh nếu có
            if ($product['image']) {
                $imagePath = PATH_ASSETS_UPLOADS . $product['image'];
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            
            if ($this->productModel->delete($id)) {
                header('Location: ' . BASE_URL . '?action=admin-products&success=3');
                exit();
            }
        }
        
        header('Location: ' . BASE_URL . '?action=admin-products&error=2');
        exit();
    }

    public function categories()
    {
        $categories = $this->categoryModel->getAll();
        $title = 'Quản lý danh mục';
        $view = 'admin/categories/index';
        require_once PATH_VIEW_MAIN;
    }

    public function categoryCreate()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            
            if ($this->categoryModel->create($data)) {
                header('Location: ' . BASE_URL . '?action=admin-categories&success=1');
                exit();
            } else {
                $error = 'Có lỗi xảy ra khi tạo danh mục';
            }
        }
        
        $title = 'Thêm danh mục mới';
        $view = 'admin/categories/create';
        require_once PATH_VIEW_MAIN;
    }

    public function categoryEdit($id)
    {
        $category = $this->categoryModel->getById($id);
        if (!$category) {
            header('Location: ' . BASE_URL . '?action=admin-categories&error=1');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            
            if ($this->categoryModel->update($id, $data)) {
                header('Location: ' . BASE_URL . '?action=admin-categories&success=2');
                exit();
            } else {
                $error = 'Có lỗi xảy ra khi cập nhật danh mục';
            }
        }
        
        $title = 'Chỉnh sửa danh mục';
        $view = 'admin/categories/edit';
        require_once PATH_VIEW_MAIN;
    }

    public function categoryDelete($id)
    {
        if ($this->categoryModel->delete($id)) {
            header('Location: ' . BASE_URL . '?action=admin-categories&success=3');
            exit();
        }
        
        header('Location: ' . BASE_URL . '?action=admin-categories&error=2');
        exit();
    }

    public function orders()
    {
        $orderModel = new Order();
        $orders = $orderModel->getAll();
        $title = 'Quản lý đơn hàng';
        $view = 'admin/orders/index';
        require_once PATH_VIEW_MAIN;
    }

    public function orderDetail($id)
    {
        $orderModel = new Order();
        $orderItemModel = new OrderItem();
        
        $order = $orderModel->getById($id);
        if (!$order) {
            header('Location: ' . BASE_URL . '?action=admin-orders&error=1');
            exit();
        }
        
        $orderItems = $orderItemModel->getByOrder($id);
        $title = 'Chi tiết đơn hàng #' . $id;
        $view = 'admin/orders/detail';
        require_once PATH_VIEW_MAIN;
    }

    public function orderUpdateStatus($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status = $_POST['status'] ?? '';
            $orderModel = new Order();
            
            if ($orderModel->updateStatus($id, $status)) {
                header('Location: ' . BASE_URL . '?action=admin-order-detail&id=' . $id . '&success=1');
                exit();
            } else {
                header('Location: ' . BASE_URL . '?action=admin-order-detail&id=' . $id . '&error=1');
                exit();
            }
        }
        
        header('Location: ' . BASE_URL . '?action=admin-orders');
        exit();
    }
} 