<?php
$pageTitle = 'Thêm sản phẩm';
include ROOT_PATH . '/app/views/shares/header.php';
$heroTitle = 'Thêm sản phẩm mới';
$heroSubtitle = 'Điền thông tin chi tiết để đăng sản phẩm lên cửa hàng';
$heroBreadcrumb = 'Thêm mới';
include ROOT_PATH . '/app/views/shares/hero.php';
?>

<div class="container pb-5">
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

        <form method="POST" action="<?php echo url('Product/save'); ?>" enctype="multipart/form-data" onsubmit="return validateForm();">
            <div class="row g-3">
                <div class="col-12">
                    <label for="name" class="form-label">Tên sản phẩm</label>
                    <input type="text" id="name" name="name" class="form-control"
                           placeholder="VD: Laptop Dell Inspiron 15..."
                           value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                    <div class="form-text">Từ 10 đến 100 ký tự</div>
                </div>
                <div class="col-12">
                    <label for="description" class="form-label">Mô tả</label>
                    <textarea id="description" name="description" class="form-control" rows="4"
                              placeholder="Mô tả chi tiết sản phẩm..." required><?php echo htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                <div class="col-md-6">
                    <label for="price" class="form-label">Giá (VND)</label>
                    <input type="number" id="price" name="price" class="form-control" step="0.01" min="0"
                           placeholder="999000"
                           value="<?php echo htmlspecialchars($_POST['price'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="category_id" class="form-label">Danh mục</label>
                    <select id="category_id" name="category_id" class="form-select" required>
                        <option value="">-- Chọn danh mục --</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category->id; ?>"
                                <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label for="image" class="form-label">Hình ảnh sản phẩm</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*">
                    <div class="form-text">JPG, PNG, GIF — tối đa 10MB</div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i> Thêm sản phẩm
                </button>
                <a href="<?php echo url('Product'); ?>" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>

<?php include ROOT_PATH . '/app/views/shares/footer.php'; ?>
