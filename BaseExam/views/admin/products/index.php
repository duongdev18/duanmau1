<?php
$products = $products ?? [];
$success = $_GET['success'] ?? null;
$error = $_GET['error'] ?? null;
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Quản lý sản phẩm</h2>
                    <p class="text-muted mb-0">Thêm, sửa, xóa sản phẩm trong cửa hàng</p>
                </div>
                <a href="<?= BASE_URL ?>?action=admin-product-create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Thêm sản phẩm mới
                </a>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php
                    switch ($success) {
                        case '1':
                            echo 'Thêm sản phẩm thành công!';
                            break;
                        case '2':
                            echo 'Cập nhật sản phẩm thành công!';
                            break;
                        case '3':
                            echo 'Xóa sản phẩm thành công!';
                            break;
                    }
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php
                    switch ($error) {
                        case '1':
                            echo 'Không tìm thấy sản phẩm!';
                            break;
                        case '2':
                            echo 'Có lỗi xảy ra khi xóa sản phẩm!';
                            break;
                    }
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Ảnh</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Danh mục</th>
                                    <th>Giá</th>
                                    <th>Giá sale</th>
                                    <th>Tồn kho</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($products)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center">Không có sản phẩm nào</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td><?= $product['id'] ?></td>
                                            <td>
                                                <?php if ($product['image']): ?>
                                                    <img src="<?= BASE_ASSETS_UPLOADS . $product['image'] ?>" 
                                                         alt="<?= htmlspecialchars($product['name']) ?>" 
                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                                         style="width: 50px; height: 50px;">
                                                        <i class="fas fa-image"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($product['name']) ?></td>
                                            <td><?= htmlspecialchars($product['category_name'] ?? 'N/A') ?></td>
                                            <td><?= number_format($product['price']) ?> VNĐ</td>
                                            <td>
                                                <?= $product['sale_price'] ? number_format($product['sale_price']) . ' VNĐ' : 'N/A' ?>
                                            </td>
                                            <td><?= $product['stock'] ?></td>
                                            <td>
                                                <span class="badge <?= $product['status'] === 'active' ? 'bg-success' : 'bg-danger' ?>">
                                                    <?= $product['status'] === 'active' ? 'Hoạt động' : 'Ẩn' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?= BASE_URL ?>?action=admin-product-edit&id=<?= $product['id'] ?>" 
                                                   class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="<?= BASE_URL ?>?action=admin-product-delete&id=<?= $product['id'] ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 