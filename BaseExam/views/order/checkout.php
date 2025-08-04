<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin giao hàng</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label for="shipping_address" class="form-label">Địa chỉ giao hàng *</label>
                        <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" required><?= $_SESSION['user']['address'] ?? '' ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="shipping_phone" class="form-label">Số điện thoại *</label>
                        <input type="tel" class="form-control" id="shipping_phone" name="shipping_phone" value="<?= $_SESSION['user']['phone'] ?? '' ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="note" class="form-label">Ghi chú</label>
                        <textarea class="form-control" id="note" name="note" rows="3" placeholder="Ghi chú cho đơn hàng..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg">Đặt hàng</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4>Đơn hàng</h4>
            </div>
            <div class="card-body">
                <?php foreach ($cartItems as $item): ?>
                <div class="d-flex justify-content-between mb-2">
                    <div>
                        <h6 class="mb-0"><?= $item['name'] ?></h6>
                        <small class="text-muted">Số lượng: <?= $item['quantity'] ?></small>
                    </div>
                    <div class="text-end">
                        <?php if ($item['sale_price']): ?>
                        <span class="text-decoration-line-through text-muted small"><?= number_format($item['price']) ?>đ</span><br>
                        <span class="text-danger fw-bold"><?= number_format($item['sale_price']) ?>đ</span>
                        <?php else: ?>
                        <span class="fw-bold"><?= number_format($item['price']) ?>đ</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <hr>
                
                <div class="d-flex justify-content-between">
                    <h5>Tổng cộng:</h5>
                    <h5 class="text-primary"><?= number_format($total) ?>đ</h5>
                </div>
            </div>
        </div>
    </div>
</div> 