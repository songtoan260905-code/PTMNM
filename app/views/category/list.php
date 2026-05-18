<?php
$pageTitle = 'Danh mục';
include ROOT_PATH . '/app/views/shares/header.php';
$heroTitle = 'Quản lý danh mục';
$heroSubtitle = 'Phân loại sản phẩm theo nhóm ngành hàng';
$heroBreadcrumb = 'Danh mục';
include ROOT_PATH . '/app/views/shares/hero.php';
?>

<div class="container pb-5">
    <div class="toolbar">
        <span class="text-muted small"><?php echo count($categories); ?> danh mục</span>
        <a href="<?php echo url('Category/add'); ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Thêm danh mục
        </a>
    </div>

    <?php if (empty($categories)): ?>
        <div class="empty-state">
            <i class="bi bi-tags d-block"></i>
            <h4>Chưa có danh mục</h4>
            <a href="<?php echo url('Category/add'); ?>" class="btn btn-primary mt-2">Tạo danh mục đầu tiên</a>
        </div>
    <?php else: ?>
        <div class="admin-table table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th width="80">ID</th>
                        <th>Tên danh mục</th>
                        <th width="200" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><span class="badge bg-light text-dark">#<?php echo $category->id; ?></span></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-end">
                                <a href="<?php echo url('Category/edit/' . $category->id); ?>" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i> Sửa
                                </a>
                                <a href="<?php echo url('Category/delete/' . $category->id); ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <a href="<?php echo url('Product'); ?>" class="btn btn-outline-secondary mt-4">
        <i class="bi bi-arrow-left me-1"></i> Quay lại sản phẩm
    </a>
</div>

<?php include ROOT_PATH . '/app/views/shares/footer.php'; ?>
