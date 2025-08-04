<?php
$user = $_SESSION['user'] ?? null;
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <p class="lead mb-4">Chào mừng, <?= htmlspecialchars($user['full_name'] ?? $user['username'] ?? 'Admin') ?>!</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Quản lý sản phẩm</h5>
                    <p class="card-text">Thêm, sửa, xóa sản phẩm trong cửa hàng</p>
                    <a href="<?= BASE_URL ?>?action=admin-products" class="btn btn-primary">Quản lý sản phẩm</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Quản lý danh mục</h5>
                    <p class="card-text">Thêm, sửa, xóa danh mục sản phẩm</p>
                    <a href="<?= BASE_URL ?>?action=admin-categories" class="btn btn-success">Quản lý danh mục</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Quản lý đơn hàng</h5>
                    <p class="card-text">Xem và quản lý tất cả đơn hàng</p>
                    <a href="<?= BASE_URL ?>?action=admin-orders" class="btn btn-info">Quản lý đơn hàng</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Về trang chủ</h5>
                    <p class="card-text">Quay lại trang chủ cửa hàng</p>
                    <a href="<?= BASE_URL ?>" class="btn btn-secondary">Về trang chủ</a>
                </div>
            </div>
        </div>
    </div>
</div> 