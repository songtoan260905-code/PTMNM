<?php
$pageTitle = $pageTitle ?? 'Website bán hàng';
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int) ($item['quantity'] ?? 0);
    }
}
$currentUrl = $_GET['url'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?> | ShopHub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo asset_url('assets/css/style.css'); ?>" rel="stylesheet">
    <script>
        function validateForm() {
            let name = document.getElementById('name').value;
            let price = document.getElementById('price').value;
            let errors = [];

            if (name.length < 10 || name.length > 100) {
                errors.push('Tên sản phẩm phải có từ 10 đến 100 ký tự.');
            }
            if (price <= 0 || isNaN(price)) {
                errors.push('Giá phải là một số dương lớn hơn 0.');
            }
            if (errors.length > 0) {
                alert(errors.join('\n'));
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
<nav class="navbar navbar-expand-lg site-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand brand-logo" href="<?php echo url('Product'); ?>">
            Shop<span>Hub</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo (strpos($currentUrl, 'Product') === 0 && strpos($currentUrl, 'cart') === false) ? 'active' : ''; ?>"
                       href="<?php echo url('Product'); ?>">
                        <i class="bi bi-grid me-1"></i> Sản phẩm
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo strpos($currentUrl, 'Category') !== false ? 'active' : ''; ?>"
                       href="<?php echo url('Category'); ?>">
                        <i class="bi bi-tags me-1"></i> Danh mục
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo strpos($currentUrl, 'Product/add') !== false ? 'active' : ''; ?>"
                       href="<?php echo url('Product/add'); ?>">
                        <i class="bi bi-plus-circle me-1"></i> Thêm sản phẩm
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <a href="<?php echo url('Product/cart'); ?>" class="btn btn-outline-primary position-relative">
                    <i class="bi bi-cart3"></i>
                    <span class="d-none d-md-inline ms-1">Giỏ hàng</span>
                    <?php if ($cartCount > 0): ?>
                        <span class="badge bg-danger rounded-pill cart-badge"><?php echo $cartCount; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>
</nav>
<main>
