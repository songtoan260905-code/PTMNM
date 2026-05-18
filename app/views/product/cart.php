<?php
$pageTitle = 'Giỏ hàng';
include ROOT_PATH . '/app/views/shares/header.php';
$heroTitle = 'Giỏ hàng của bạn';
$heroSubtitle = 'Kiểm tra đơn hàng trước khi thanh toán';
$heroBreadcrumb = 'Giỏ hàng';
include ROOT_PATH . '/app/views/shares/hero.php';
$total = 0;
?>

<div class="container pb-5">
    <?php if (empty($cart)): ?>
        <div class="empty-state">
            <i class="bi bi-cart-x d-block"></i>
            <h4>Giỏ hàng trống</h4>
            <p class="text-muted mb-3">Hãy thêm sản phẩm yêu thích vào giỏ nhé!</p>
            <a href="<?php echo url('Product'); ?>" class="btn btn-primary">Mua sắm ngay</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <?php foreach ($cart as $id => $item): ?>
                    <?php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; ?>
                    <div class="cart-item d-flex align-items-center gap-3">
                        <?php if (!empty($item['image'])): ?>
                            <img src="<?php echo asset_url($item['image']); ?>" alt="" class="rounded-3" style="width:72px;height:72px;object-fit:cover;">
                        <?php else: ?>
                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="width:72px;height:72px;">
                                <i class="bi bi-box text-muted"></i>
                            </div>
                        <?php endif; ?>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-semibold"><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></h6>
                            <span class="text-muted small"><?php echo number_format($item['price'], 0, ',', '.'); ?> VND × <?php echo (int) $item['quantity']; ?></span>
                        </div>
                        <strong class="text-primary me-2"><?php echo number_format($subtotal, 0, ',', '.'); ?> VND</strong>
                        <a href="<?php echo url('Product/removeFromCart/' . $id); ?>"
                           class="btn btn-outline-danger btn-sm"
                           title="Xóa khỏi giỏ"
                           onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?');">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="col-lg-4">
                <div class="cart-summary">
                    <h5 class="fw-bold mb-3">Tóm tắt đơn hàng</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tạm tính</span>
                        <span><?php echo number_format($total, 0, ',', '.'); ?> VND</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Phí vận chuyển</span>
                        <span class="text-success">Miễn phí</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Tổng cộng</strong>
                        <strong class="text-primary fs-5"><?php echo number_format($total, 0, ',', '.'); ?> VND</strong>
                    </div>
                    <button class="btn btn-primary w-100 btn-lg mb-2" type="button">
                        <i class="bi bi-credit-card me-1"></i> Thanh toán
                    </button>
                    <a href="<?php echo url('Product'); ?>" class="btn btn-outline-secondary w-100">
                        Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include ROOT_PATH . '/app/views/shares/footer.php'; ?>
