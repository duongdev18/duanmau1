<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h5>Danh mục sản phẩm</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <?php foreach ($categories as $category): ?>
                    <li class="list-group-item">
                        <a href="<?= BASE_URL ?>?action=product-category&id=<?= $category['id'] ?>" 
                           class="text-decoration-none">
                            <?= $category['name'] ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <div class="mb-3">
            <form action="<?= BASE_URL ?>" method="GET" class="d-flex">
                <input type="hidden" name="action" value="search">
                <input type="text" name="q" class="form-control me-2" placeholder="Tìm kiếm sản phẩm..." 
                       value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            </form>
        </div>
        
        <?php if (!empty($_GET['q'])): ?>
        <h4>Kết quả tìm kiếm cho: "<?= htmlspecialchars($_GET['q']) ?>"</h4>
        <?php endif; ?>
        
        <div class="row">
            <?php if (empty($products)): ?>
            <div class="col-12">
                <div class="alert alert-info">
                    Không tìm thấy sản phẩm nào phù hợp với từ khóa "<?= htmlspecialchars($_GET['q'] ?? '') ?>".
                </div>
            </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <?php if ($product['image']): ?>
                        <img src="<?= BASE_ASSETS_UPLOADS . $product['image'] ?>" 
                             class="card-img-top" alt="<?= $product['name'] ?>" style="height: 200px; object-fit: cover;">
                        <?php else: ?>
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                             style="height: 200px;">
                            <span class="text-muted">Không có hình ảnh</span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <h5 class="card-title"><?= $product['name'] ?></h5>
                            <p class="card-text text-muted"><?= $product['category_name'] ?></p>
                            <p class="card-text"><?= substr($product['description'], 0, 100) ?>...</p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <?php if ($product['sale_price']): ?>
                                    <span class="text-decoration-line-through text-muted"><?= number_format($product['price']) ?>đ</span>
                                    <span class="text-danger fw-bold"><?= number_format($product['sale_price']) ?>đ</span>
                                    <?php else: ?>
                                    <span class="fw-bold"><?= number_format($product['price']) ?>đ</span>
                                    <?php endif; ?>
                                </div>
                                <span class="badge bg-secondary">Còn: <?= $product['stock'] ?></span>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <div class="d-flex justify-content-between">
                                <a href="<?= BASE_URL ?>?action=product-detail&id=<?= $product['id'] ?>" 
                                   class="btn btn-outline-primary btn-sm">Chi tiết</a>
                                <?php if ($product['stock'] > 0): ?>
                                <button class="btn btn-primary btn-sm add-to-cart" 
                                        data-product-id="<?= $product['id'] ?>">
                                    Thêm vào giỏ
                                </button>
                                <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>Hết hàng</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div> 