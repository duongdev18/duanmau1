<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-4">
                    <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                </div>
                
                <h2 class="text-success mb-3">Đặt hàng thành công!</h2>
                <p class="lead">Cảm ơn bạn đã mua sắm tại Fashion Store</p>
                
                <div class="alert alert-info">
                    <h5>Thông tin đơn hàng #<?= $order['id'] ?></h5>
                    <p class="mb-1"><strong>Tổng tiền:</strong> <?= number_format($order['total_amount']) ?>đ</p>
                    <p class="mb-1"><strong>Trạng thái:</strong> 
                        <span class="badge bg-warning">Chờ xác nhận</span>
                    </p>
                    <p class="mb-1"><strong>Địa chỉ giao hàng:</strong> <?= $order['shipping_address'] ?></p>
                    <p class="mb-0"><strong>Số điện thoại:</strong> <?= $order['shipping_phone'] ?></p>
                </div>
                
                <div class="mt-4">
                    <a href="<?= BASE_URL ?>?action=order-detail&id=<?= $order['id'] ?>" class="btn btn-primary me-2">
                        Xem chi tiết đơn hàng
                    </a>
                    <a href="<?= BASE_URL ?>" class="btn btn-outline-primary">
                        Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        </div>
    </div>
</div> 