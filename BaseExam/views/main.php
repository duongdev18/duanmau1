<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $title ?? 'Home' ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        .card-img-top {
            transition: transform 0.3s ease;
        }
        .card:hover .card-img-top {
            transform: scale(1.05);
        }
        .navbar-brand {
            color: #0d6efd !important;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>">
                <i class="bi bi-shop"></i> Fashion Store
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>?action=products">Sản phẩm</a>
                    </li>
                </ul>
                
                <form class="d-flex me-3" action="<?= BASE_URL ?>" method="GET">
                    <input type="hidden" name="action" value="search">
                    <input class="form-control me-2" type="search" name="q" placeholder="Tìm kiếm..." aria-label="Search">
                    <button class="btn btn-outline-primary" type="submit">Tìm</button>
                </form>
                
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>?action=cart">
                            <i class="bi bi-cart"></i> Giỏ hàng
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person"></i> <?= $_SESSION['user']['full_name'] ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>?action=order-history">Lịch sử đơn hàng</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>?action=logout">Đăng xuất</a></li>
                        </ul>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>?action=login">Đăng nhập</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>?action=register">Đăng ký</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="mt-3 mb-3"><?= $title ?? 'Home' ?></h1>

        <div class="row">
            <?php
            if (isset($view)) {
                require_once PATH_VIEW . $view . '.php';
            }
            ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        $(document).ready(function() {
            // Thêm vào giỏ hàng
            $('.add-to-cart').click(function() {
                var productId = $(this).data('product-id');
                var quantity = 1;
                
                $.post('<?= BASE_URL ?>?action=cart-add', {
                    product_id: productId,
                    quantity: quantity
                }, function(response) {
                    if (response.success) {
                        alert(response.message);
                    } else {
                        alert(response.message);
                    }
                }, 'json');
            });
            
            // Cập nhật số lượng trong giỏ hàng
            $('.update-quantity').click(function() {
                var productId = $(this).data('product-id');
                var action = $(this).data('action');
                var input = $('.quantity-input[data-product-id="' + productId + '"]');
                var quantity = parseInt(input.val());
                
                if (action === 'increase') {
                    quantity++;
                } else if (action === 'decrease' && quantity > 1) {
                    quantity--;
                }
                
                input.val(quantity);
                updateCartItem(productId, quantity);
            });
            
            // Cập nhật số lượng khi thay đổi input
            $('.quantity-input').change(function() {
                var productId = $(this).data('product-id');
                var quantity = parseInt($(this).val());
                updateCartItem(productId, quantity);
            });
            
            // Xóa sản phẩm khỏi giỏ hàng
            $('.remove-item').click(function() {
                var productId = $(this).data('product-id');
                
                if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
                    $.post('<?= BASE_URL ?>?action=cart-remove', {
                        product_id: productId
                    }, function(response) {
                        if (response.success) {
                            location.reload();
                        } else {
                            alert(response.message);
                        }
                    }, 'json');
                }
            });
            
            function updateCartItem(productId, quantity) {
                $.post('<?= BASE_URL ?>?action=cart-update', {
                    product_id: productId,
                    quantity: quantity
                }, function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                }, 'json');
            }
        });
    </script>
</body>

</html>