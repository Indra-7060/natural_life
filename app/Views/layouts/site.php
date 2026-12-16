<?php
/**
 * Storefront layout. Expects $seo (from BaseController::seo()), $customer, $cartCount, $wishlistCount.
 */
$siteName = setting('site_name', 'Sugarlif');
$ogImage  = $seo['og_image'] ?: media_url(setting('logo'), 'original');
?>
<!doctype html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($seo['title']) ?></title>
    <meta name="description" content="<?= esc($seo['description'], 'attr') ?>">
    <?php if ($seo['noindex']): ?><meta name="robots" content="noindex, follow"><?php else: ?><meta name="robots" content="index, follow, max-image-preview:large"><?php endif ?>
    <link rel="canonical" href="<?= esc($seo['canonical'], 'attr') ?>">
    <meta property="og:site_name" content="<?= esc($siteName, 'attr') ?>">
    <meta property="og:type" content="<?= esc($seo['og_type'], 'attr') ?>">
    <meta property="og:title" content="<?= esc($seo['title'], 'attr') ?>">
    <meta property="og:description" content="<?= esc($seo['description'], 'attr') ?>">
    <meta property="og:url" content="<?= esc($seo['canonical'], 'attr') ?>">
    <meta property="og:image" content="<?= esc($ogImage, 'attr') ?>">
    <meta property="og:locale" content="en_IN">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= esc($seo['title'], 'attr') ?>">
    <meta name="twitter:description" content="<?= esc($seo['description'], 'attr') ?>">
    <meta name="twitter:image" content="<?= esc($ogImage, 'attr') ?>">
    <meta name="theme-color" content="#111c4e">
    <link rel="icon" href="<?= media_url(setting('favicon'), 'sm') ?>">
    <link rel="apple-touch-icon" href="<?= media_url(setting('favicon'), 'original') ?>">

    <?php
    $isHome = $designPage === 'index';
    $navPage = match (true) {
        $detail !== null, $designPage === 'product-category' => 'shop',
        str_starts_with($designPage ?? '', 'recipe-') => 'recipes',
        default => $designPage,
    };
    if (!$designPage): ?>
    <link href="<?= base_url('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= asset_url('css/site.css') ?>" rel="stylesheet">
    <link href="<?= asset_url('css/site-v2.css') ?>" rel="stylesheet">
    <link href="<?= asset_url('css/pack-theme.css') ?>" rel="stylesheet">
    <?php endif ?>
    <?php require __DIR__ . '/../design/styles.php' ?>
    <link rel="stylesheet" href="<?= asset_url('design/css/store.css') ?>">
    <?= csrf_meta() ?>
    <?php foreach ($seo['jsonld'] as $block): ?>
    <script type="application/ld+json"><?= json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
    <?php endforeach ?>
</head>
<body class="<?= $isHome ? 'home' : ($designPage ? '' : 'store-page') ?>" data-base="<?= rtrim(site_url(), '/') ?>" data-csrf-name="<?= csrf_token() ?>">
<?php require __DIR__ . '/../design/header.php' ?>
<main id="main">
    <?php // Registration feedback is rendered inside the #register panel. ?>
    <?php if (session('form') !== 'register' && (session('success') || session('error') || session('info') || session('errors'))): ?>
        <div class="<?= $designPage ? 'container' : 'shell' ?> site-notices"><?= $this->include('partials/flash') ?></div>
    <?php endif ?>
    <?php if ($designPage): ?>
        <?= $this->include('design/' . $designPage) ?>
    <?php else: ?>
        <?= $this->renderSection('content') ?>
    <?php endif ?>
</main>
<?php require __DIR__ . '/../design/footer.php' ?>
<script type="application/json" id="store-data"><?= json_encode([
    'products' => array_values($catalogue),
    'shipping' => (float) setting('free_shipping_threshold', '500'),
    'count' => $cartCount,
    'wishlist' => array_map('intval', array_values($wishlistIds)),
    'csrf' => csrf_hash(),
], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php require __DIR__ . '/../design/scripts.php' ?>
<?php if (!$designPage): ?>
<!-- Cart drawer -->
<div class="offcanvas offcanvas-end cart-drawer" tabindex="-1" id="cartDrawer" aria-labelledby="cartDrawerTitle">
    <div class="offcanvas-header">
        <h2 class="h4 mb-0" id="cartDrawerTitle">Your cart</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close cart"></button>
    </div>
    <div class="offcanvas-body" id="cartDrawerBody">
        <div class="empty-state"><div class="spinner-border text-secondary" role="status"><span class="visually-hidden">Loading…</span></div></div>
    </div>
</div>

<!-- Quick view -->
<div class="modal fade" id="quickView" tabindex="-1" aria-label="Quick view" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close position-absolute end-0 top-0 m-3" style="z-index:5" data-bs-dismiss="modal" aria-label="Close"></button>
            <div id="quickViewBody"></div>
        </div>
    </div>
</div>

<button class="to-top" type="button" data-to-top aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>
<div class="toast-stack" id="toasts" aria-live="polite" aria-atomic="true"></div>

<script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>" defer></script>
<script src="<?= asset_url('js/site.js') ?>" defer></script>
<?= $this->renderSection('scripts') ?>
<?php endif ?>
</body>
</html>
