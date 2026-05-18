<?php
$heroTitle = $heroTitle ?? 'Tiêu đề';
$heroSubtitle = $heroSubtitle ?? '';
?>
<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?php echo url('Product'); ?>" class="text-white-50 text-decoration-none">Trang chủ</a></li>
                <?php if (!empty($heroBreadcrumb)): ?>
                    <li class="breadcrumb-item active text-white" aria-current="page"><?php echo htmlspecialchars($heroBreadcrumb, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endif; ?>
            </ol>
        </nav>
        <h1><?php echo htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
        <?php if ($heroSubtitle): ?>
            <p><?php echo htmlspecialchars($heroSubtitle, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    </div>
</section>
