<?php
$pageTitle = 'Sửa sản phẩm';
include ROOT_PATH . '/app/views/shares/header.php';
$heroTitle = 'Sửa sản phẩm';
$heroSubtitle = 'Cập nhật thông tin sản phẩm: ' . $product->name;
$heroBreadcrumb = 'Chỉnh sửa';
include ROOT_PATH . '/app/views/shares/hero.php';
$imgSrc = !empty($product->image) ? asset_url($product->image) : '';
?>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="form-card text-center">
                <?php if ($imgSrc): ?>
                    <img src="<?php echo $imgSrc; ?>" alt="Preview" class="img-fluid rounded-3 mb-3 product-detail-img">
                <?php else: ?>
                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center mb-3" style="aspect-ratio:1;">
                        <i class="bi bi-image text-muted" style="font-size:3rem;"></i>
                    </div>
                <?php endif; ?>
                <p class="text-muted small mb-0">Ảnh hiện tại — upload file mới để thay đổi</p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="form-card">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo url('Product/update'); ?>" enctype="multipart/form-data" onsubmit="return validateForm();">
                    <input type="hidden" name="id" value="<?php echo $product->id; ?>">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="name" class="form-label">Tên sản phẩm</label>
                            <input type="text" id="name" name="name" class="form-control"
                                   value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">Mô tả</label>
                            <textarea id="description" name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="price" class="form-label">Giá (VND)</label>
                            <input type="number" id="price" name="price" class="form-control" step="0.01"
                                   value="<?php echo htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="category_id" class="form-label">Danh mục</label>
                            <select id="category_id" name="category_id" class="form-select" required>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category->id; ?>"
                                        <?php echo $category->id == $product->category_id ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="image" class="form-label">Hình ảnh mới</label>
                            <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product->image ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Lưu thay đổi
                        </button>
                        <a href="<?php echo url('Product'); ?>" class="btn btn-outline-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/app/views/shares/footer.php'; ?>
