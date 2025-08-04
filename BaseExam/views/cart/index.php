<div class="row">
    <div class="col-12">
        <h3>Giỏ hàng</h3>
        
        <?php if (empty($cartItems)): ?>
        <div class="alert alert-info">
            <p class="mb-0">Giỏ hàng trống. <a href="<?= BASE_URL ?>">Tiếp tục mua sắm</a></p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Tổng</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <?php if ($item['image']): ?>
                                <img src="<?= BASE_ASSETS_UPLOADS . $item['image'] ?>" 
                                     alt="<?= $item['name'] ?>" style="width: 50px; height: 50px; object-fit: cover;" class="me-3">
                                <?php else: ?>
                                <div class="bg-light me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <span class="text-muted small">No img</span>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <h6 class="mb-0"><?= $item['name'] ?></h6>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if ($item['sale_price']): ?>
                            <span class="text-decoration-line-through text-muted"><?= number_format($item['price']) ?>đ</span><br>
                            <span class="text-danger fw-bold"><?= number_format($item['sale_price']) ?>đ</span>
                            <?php else: ?>
                            <span class="fw-bold"><?= number_format($item['price']) ?>đ</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="input-group" style="width: 120px;">
                                <button class="btn btn-outline-secondary btn-sm update-quantity" 
                                        data-product-id="<?= $item['product_id'] ?>" 
                                        data-action="decrease">-</button>
                                <input type="number" class="form-control form-control-sm text-center quantity-input" 
                                       value="<?= $item['quantity'] ?>" min="1" 
                                       data-product-id="<?= $item['product_id'] ?>">
                                <button class="btn btn-outline-secondary btn-sm update-quantity" 
                                        data-product-id="<?= $item['product_id'] ?>" 
                                        data-action="increase">+</button>
                            </div>
                        </td>
                        <td>
                            <span class="fw-bold item-total">
                                <?= number_format(($item['sale_price'] ?: $item['price']) * $item['quantity']) ?>đ
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-danger btn-sm remove-item" 
                                    data-product-id="<?= $item['product_id'] ?>">
                                <i class="bi bi-trash"></i> Xóa
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <a href="<?= BASE_URL ?>?action=cart-clear" class="btn btn-outline-danger" 
                   onclick="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')">
                    Xóa giỏ hàng
                </a>
            </div>
            <div class="col-md-6 text-end">
                <h5>Tổng cộng: <span class="text-primary"><?= number_format($total) ?>đ</span></h5>
                <a href="<?= BASE_URL ?>?action=checkout" class="btn btn-primary btn-lg">
                    Thanh toán
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div> 