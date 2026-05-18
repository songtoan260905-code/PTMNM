<?php
$pageTitle = 'Danh sách sản phẩm';
include ROOT_PATH . '/app/views/shares/header.php';
$heroTitle = 'Khám phá sản phẩm';
$heroSubtitle = count($products) . ' sản phẩm đang có sẵn — mua sắm ngay hôm nay';
$heroBreadcrumb = 'Sản phẩm';
include ROOT_PATH . '/app/views/shares/hero.php';
?>

<div class="container pb-5">
    <div class="toolbar">
        <div>
            <span class="text-muted small">Hiển thị <?php echo count($products); ?> kết quả</span>
        </div>
        <a href="<?php echo url('Product/add'); ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Thêm sản phẩm mới
        </a>
    </div>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <i class="bi bi-box-seam d-block"></i>
            <h4>Chưa có sản phẩm nào</h4>
            <p class="text-muted mb-3">Bắt đầu bằng cách thêm sản phẩm đầu tiên của bạn.</p>
            <a href="<?php echo url('Product/add'); ?>" class="btn btn-primary">Thêm sản phẩm</a>
        </div>
    <?php else: ?>
        <div class="row product-grid row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
            <?php foreach ($products as $product): ?>
                <?php
                $imgSrc = !empty($product->image)
                    ? asset_url($product->image)
                    : 'https://placehold.co/600x450/f1f5f9/94a3b8?text=' . urlencode('No Image');
                $priceFmt = number_format((float) $product->price, 0, ',', '.');
                ?>
                <div class="col">
                    <article class="product-card">
                        <div class="product-card__img-wrap">
                            <?php if (!empty($product->category_name)): ?>
                                <span class="product-card__badge"><?php echo htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                            <a href="<?php echo url('Product/show/' . $product->id); ?>">
                                <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" class="product-card__img">
                            </a>
                        </div>
                        <div class="product-card__body">
                            <?php if (!empty($product->category_name)): ?>
                                <div class="product-card__category"><?php echo htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8'); ?></div>
                            <?php endif; ?>
                            <h2 class="product-card__title">
                                <a href="<?php echo url('Product/show/' . $product->id); ?>">
                                    <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </h2>
                            <p class="product-card__desc"><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></p>
                            <div class="product-card__footer">
                                <div class="product-card__price">
                                    <?php echo $priceFmt; ?> <small>VND</small>
                                </div>
                            </div>
                            <div class="product-card__actions">
                                <a href="<?php echo url('Product/addToCart/' . $product->id); ?>" class="btn btn-primary btn-sm flex-grow-1">
                                    <i class="bi bi-cart-plus me-1"></i> Mua ngay
                                </a>
                                <a href="<?php echo url('Product/edit/' . $product->id); ?>" class="btn btn-outline-warning btn-sm" title="Sửa">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?php echo url('Product/delete/' . $product->id); ?>"
                                   class="btn btn-outline-danger btn-sm" title="Xóa"
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include ROOT_PATH . '/app/views/shares/footer.php'; ?>
