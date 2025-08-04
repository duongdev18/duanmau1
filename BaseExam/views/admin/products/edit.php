<?php
$product = $product ?? null;
$categories = $categories ?? [];
$error = $error ?? null;
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Chỉnh sửa sản phẩm</h2>
                    <p class="text-muted mb-0">Cập nhật thông tin sản phẩm</p>
                </div>
                <a href="<?= BASE_URL ?>?action=admin-products" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($product): ?>
                <div class="card">
                    <div class="card-body">
                        <form action="<?= BASE_URL ?>?action=admin-product-edit&id=<?= $product['id'] ?>" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Tên sản phẩm *</label>
                                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Mô tả</label>
                                        <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="price" class="form-label">Giá gốc *</label>
                                                <input type="number" class="form-control" id="price" name="price" min="0" step="1000" value="<?= $product['price'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="sale_price" class="form-label">Giá sale</label>
                                                <input type="number" class="form-control" id="sale_price" name="sale_price" min="0" step="1000" value="<?= $product['sale_price'] ?? '' ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="category_id" class="form-label">Danh mục</label>
                                                <select class="form-control" id="category_id" name="category_id">
                                                    <option value="">Chọn danh mục</option>
                                                    <?php foreach ($categories as $category): ?>
                                                        <option value="<?= $category['id'] ?>" <?= ($product['category_id'] == $category['id']) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($category['name']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="stock" class="form-label">Tồn kho</label>
                                                <input type="number" class="form-control" id="stock" name="stock" min="0" value="<?= $product['stock'] ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="status" class="form-label">Trạng thái</label>
                                        <select class="form-control" id="status" name="status">
                                            <option value="active" <?= ($product['status'] === 'active') ? 'selected' : '' ?>>Hoạt động</option>
                                            <option value="inactive" <?= ($product['status'] === 'inactive') ? 'selected' : '' ?>>Ẩn</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Ảnh sản phẩm</label>
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                        <div class="form-text">Chọn file ảnh mới (JPG, PNG, GIF)</div>
                                    </div>

                                    <div class="mb-3">
                                        <?php if ($product['image']): ?>
                                            <div class="mb-2">
                                                <label class="form-label">Ảnh hiện tại:</label>
                                                <img src="<?= BASE_ASSETS_UPLOADS . $product['image'] ?>" 
                                                     alt="<?= htmlspecialchars($product['name']) ?>" 
                                                     class="img-fluid rounded" style="max-height: 150px;">
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div id="imagePreview" class="d-none">
                                            <label class="form-label">Ảnh mới:</label>
                                            <img id="preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 150px;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="<?= BASE_URL ?>?action=admin-products" class="btn btn-secondary">Hủy</a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save"></i> Cập nhật sản phẩm
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-danger">
                    Không tìm thấy sản phẩm!
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('preview');
    const previewDiv = document.getElementById('imagePreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewDiv.classList.remove('d-none');
        }
        reader.readAsDataURL(file);
    } else {
        previewDiv.classList.add('d-none');
    }
});
</script> 