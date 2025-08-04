<?php

class CartController
{
    private $cartModel;
    private $productModel;

    public function __construct()
    {
        $this->cartModel = new Cart();
        $this->productModel = new Product();
    }

    public function index()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $cartItems = $this->cartModel->getByUser($userId);
        $total = $this->cartModel->getTotal($userId);
        
        $title = 'Giỏ hàng';
        $view = 'cart/index';
        require_once PATH_VIEW_MAIN;
    }

    public function add()
    {
        if (!isset($_SESSION['user'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'] ?? 0;
            $quantity = $_POST['quantity'] ?? 1;
            $userId = $_SESSION['user']['id'];

            $product = $this->productModel->getById($productId);
            if (!$product) {
                echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại']);
                return;
            }

            if ($product['stock'] < $quantity) {
                echo json_encode(['success' => false, 'message' => 'Số lượng sản phẩm không đủ']);
                return;
            }

            if ($this->cartModel->add($userId, $productId, $quantity)) {
                $count = $this->cartModel->getCount($userId);
                echo json_encode(['success' => true, 'message' => 'Đã thêm vào giỏ hàng', 'count' => $count]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra']);
            }
        }
    }

    public function update()
    {
        if (!isset($_SESSION['user'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'] ?? 0;
            $quantity = $_POST['quantity'] ?? 0;
            $userId = $_SESSION['user']['id'];

            if ($this->cartModel->updateQuantity($userId, $productId, $quantity)) {
                $total = $this->cartModel->getTotal($userId);
                $count = $this->cartModel->getCount($userId);
                echo json_encode(['success' => true, 'total' => $total, 'count' => $count]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra']);
            }
        }
    }

    public function remove()
    {
        if (!isset($_SESSION['user'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'] ?? 0;
            $userId = $_SESSION['user']['id'];

            if ($this->cartModel->remove($userId, $productId)) {
                $total = $this->cartModel->getTotal($userId);
                $count = $this->cartModel->getCount($userId);
                echo json_encode(['success' => true, 'total' => $total, 'count' => $count]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra']);
            }
        }
    }

    public function clear()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $this->cartModel->clear($userId);
        
        header('Location: ' . BASE_URL . '?action=cart');
        exit;
    }
} 