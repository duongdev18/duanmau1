<div class="row">
    <div class="col-12">
        <h3>Lịch sử đơn hàng</h3>
        
        <?php if (empty($orders)): ?>
        <div class="alert alert-info">
            <p class="mb-0">Bạn chưa có đơn hàng nào. <a href="<?= BASE_URL ?>">Bắt đầu mua sắm</a></p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                        <td><?= number_format($order['total_amount']) ?>đ</td>
                        <td>
                            <?php
                            $statusClass = '';
                            $statusText = '';
                            switch ($order['status']) {
                                case 'pending':
                                    $statusClass = 'bg-warning';
                                    $statusText = 'Chờ xác nhận';
                                    break;
                                case 'confirmed':
                                    $statusClass = 'bg-info';
                                    $statusText = 'Đã xác nhận';
                                    break;
                                case 'shipping':
                                    $statusClass = 'bg-primary';
                                    $statusText = 'Đang giao';
                                    break;
                                case 'delivered':
                                    $statusClass = 'bg-success';
                                    $statusText = 'Đã giao';
                                    break;
                                case 'cancelled':
                                    $statusClass = 'bg-danger';
                                    $statusText = 'Đã hủy';
                                    break;
                            }
                            ?>
                            <span class="badge <?= $statusClass ?>"><?= $statusText ?></span>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>?action=order-detail&id=<?= $order['id'] ?>" 
                               class="btn btn-outline-primary btn-sm">
                                Xem chi tiết
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div> 