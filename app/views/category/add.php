<?php
$pageTitle = 'Thêm danh mục';
include ROOT_PATH . '/app/views/shares/header.php';
$heroTitle = 'Thêm danh mục mới';
$heroSubtitle = 'Tạo nhóm sản phẩm mới cho cửa hàng';
$heroBreadcrumb = 'Thêm danh mục';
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

        <form method="POST" action="<?php echo url('Category/save'); ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Tên danh mục</label>
                <input type="text" id="name" name="name" class="form-control"
                       placeholder="VD: Electronics, Fashion..."
                       value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Thêm danh mục</button>
                <a href="<?php echo url('Category'); ?>" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>

<?php include ROOT_PATH . '/app/views/shares/footer.php'; ?>
