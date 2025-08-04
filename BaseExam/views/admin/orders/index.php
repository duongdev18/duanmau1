<?php
$orders = $orders ?? [];
$success = $_GET['success'] ?? null;
$error = $_GET['error'] ?? null;
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Quản lý đơn hàng</h2>
                    <p class="text-muted mb-0">Xem và quản lý tất cả đơn hàng</p>
                </div>
                <a href="<?= BASE_URL ?>?action=admin" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Về Dashboard
                </a>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Cập nhật trạng thái đơn hàng thành công!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Có lỗi xảy ra khi cập nhật đơn hàng!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Mã đơn hàng</th>
                                    <th>Khách hàng</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                    <th>Ngày đặt</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($orders)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Không có đơn hàng nào</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td>#<?= $order['id'] ?></td>
                                            <td>
                                                <?php if ($order['user_id']): ?>
                                                    <?= htmlspecialchars($order['user_name'] ?? 'Khách hàng') ?>
                                                <?php else: ?>
                                                    Khách hàng
                                                <?php endif; ?>
                                            </td>
                                            <td><?= number_format($order['total_amount']) ?> VNĐ</td>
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
                                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                            <td>
                                                <a href="<?= BASE_URL ?>?action=admin-order-detail&id=<?= $order['id'] ?>" 
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> Xem chi tiết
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