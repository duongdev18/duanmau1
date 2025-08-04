<?php

class OrderController
{
    private $orderModel;
    private $orderItemModel;
    private $cartModel;
    private $productModel;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->cartModel = new Cart();
        $this->productModel = new Product();
    }

    public function checkout()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $cartItems = $this->cartModel->getByUser($userId);
        $total = $this->cartModel->getTotal($userId);

        if (empty($cartItems)) {
            header('Location: ' . BASE_URL . '?action=cart');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'user_id' => $userId,
                'total_amount' => $total,
                'shipping_address' => $_POST['shipping_address'] ?? '',
                'shipping_phone' => $_POST['shipping_phone'] ?? '',
                'note' => $_POST['note'] ?? ''
            ];

            if (empty($data['shipping_address']) || empty($data['shipping_phone'])) {
                $error = 'Vui lòng nhập đầy đủ thông tin giao hàng';
            } else {
                // Kiểm tra tồn kho
                foreach ($cartItems as $item) {
                    $product = $this->productModel->getById($item['product_id']);
                    if ($product['stock'] < $item['quantity']) {
                        $error = "Sản phẩm {$product['name']} chỉ còn {$product['stock']} sản phẩm";
                        break;
                    }
                }

                if (empty($error)) {
                    // Tạo đơn hàng
                    $orderId = $this->orderModel->create($data);
                    
                    if ($orderId) {
                        // Tạo chi tiết đơn hàng
                        foreach ($cartItems as $item) {
                            $price = $item['sale_price'] ?: $item['price'];
                            $this->orderItemModel->create([
                                'order_id' => $orderId,
                                'product_id' => $item['product_id'],
                                'quantity' => $item['quantity'],
                                'price' => $price
                            ]);
                            
                            // Cập nhật tồn kho
                            $this->productModel->updateStock($item['product_id'], $item['quantity']);
                        }
                        
                        // Xóa giỏ hàng
                        $this->cartModel->clear($userId);
                        
                        header('Location: ' . BASE_URL . '?action=order-success&id=' . $orderId);
                        exit;
                    } else {
                        $error = 'Có lỗi xảy ra, vui lòng thử lại';
                    }
                }
            }
        }

        $title = 'Thanh toán';
        $view = 'order/checkout';
        require_once PATH_VIEW_MAIN;
    }

    public function success()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }

        $orderId = $_GET['id'] ?? 0;
        $order = $this->orderModel->getById($orderId);
        
        if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
            header('Location: ' . BASE_URL);
            exit;
        }

        $orderItems = $this->orderItemModel->getByOrder($orderId);
        
        $title = 'Đặt hàng thành công';
        $view = 'order/success';
        require_once PATH_VIEW_MAIN;
    }

    public function history()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $orders = $this->orderModel->getByUser($userId);
        
        $title = 'Lịch sử đơn hàng';
        $view = 'order/history';
        require_once PATH_VIEW_MAIN;
    }

    public function detail($id)
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }

        $order = $this->orderModel->getById($id);
        
        if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
            header('Location: ' . BASE_URL);
            exit;
        }

        $orderItems = $this->orderItemModel->getByOrder($id);
        
        $title = 'Chi tiết đơn hàng #' . $id;
        $view = 'order/detail';
        require_once PATH_VIEW_MAIN;
    }
} 