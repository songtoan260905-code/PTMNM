<?php
$pageTitle = $product->name ?? 'Chi tiết sản phẩm';
include ROOT_PATH . '/app/views/shares/header.php';
$heroTitle = htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8');
$heroSubtitle = 'Xem chi tiết và thêm vào giỏ hàng';
$heroBreadcrumb = 'Chi tiết';
include ROOT_PATH . '/app/views/shares/hero.php';
$imgSrc = !empty($product->image)
    ? asset_url($product->image)
    : 'https://placehold.co/800x800/f1f5f9/94a3b8?text=No+Image';
$priceFmt = number_format((float) $product->price, 0, ',', '.');
?>

<div class="container pb-5">
    <div class="row g-4 align-items-start">
        <div class="col-lg-6">
            <div class="form-card p-2">
                <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" class="product-detail-img rounded-3">
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-card border-0 shadow-none p-0 bg-transparent">
                <span class="badge bg-primary mb-3">Sản phẩm nổi bật</span>
                <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?></h2>
                <p class="text-muted lead mb-4"><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="product-detail-price mb-4"><?php echo $priceFmt; ?> <span class="fs-6 text-muted fw-normal">VND</span></p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo url('Product/addToCart/' . $product->id); ?>" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-cart-plus me-2"></i>Thêm vào giỏ hàng
                    </a>
                    <a href="<?php echo url('Product/edit/' . $product->id); ?>" class="btn btn-outline-warning btn-lg">
                        <i class="bi bi-pencil me-1"></i>Sửa
                    </a>
                    <a href="<?php echo url('Product'); ?>" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/app/views/shares/footer.php'; ?>
