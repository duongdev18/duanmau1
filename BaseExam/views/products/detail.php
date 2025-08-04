<div class="row">
    <div class="col-md-6">
        <?php if ($product['image']): ?>
        <img src="<?= BASE_ASSETS_UPLOADS . $product['image'] ?>" 
             class="img-fluid rounded" alt="<?= $product['name'] ?>">
        <?php else: ?>
        <div class="bg-light rounded d-flex align-items-center justify-content-center" 
             style="height: 400px;">
            <span class="text-muted">Không có hình ảnh</span>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="col-md-6">
        <h2><?= $product['name'] ?></h2>
        <p class="text-muted">Danh mục: <?= $product['category_name'] ?></p>
        
        <div class="mb-3">
            <?php if ($product['sale_price']): ?>
            <span class="text-decoration-line-through text-muted h4"><?= number_format($product['price']) ?>đ</span>
            <span class="text-danger h3 fw-bold"><?= number_format($product['sale_price']) ?>đ</span>
            <?php else: ?>
            <span class="h3 fw-bold"><?= number_format($product['price']) ?>đ</span>
            <?php endif; ?>
        </div>
        
        <div class="mb-3">
            <span class="badge bg-secondary">Còn lại: <?= $product['stock'] ?> sản phẩm</span>
        </div>
        
        <div class="mb-4">
            <h5>Mô tả sản phẩm:</h5>
            <p><?= $product['description'] ?: 'Chưa có mô tả' ?></p>
        </div>
        
        <?php if ($product['stock'] > 0): ?>
        <div class="d-grid">
            <button class="btn btn-primary btn-lg add-to-cart" 
                    data-product-id="<?= $product['id'] ?>">
                <i class="bi bi-cart-plus"></i> Thêm vào giỏ hàng
            </button>
        </div>
        <?php else: ?>
        <div class="d-grid">
            <button class="btn btn-secondary btn-lg" disabled>
                <i class="bi bi-x-circle"></i> Hết hàng
            </button>
        </div>
        <?php endif; ?>
        
        <div class="mt-3">
            <a href="<?= BASE_URL ?>?action=products" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Quay lại danh sách
            </a>
        </div>
    </div>
</div> 