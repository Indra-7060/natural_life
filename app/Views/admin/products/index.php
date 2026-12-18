<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$toggle = static function (array $r, string $field, string $label) {
    return '<form method="post" action="' . site_url('admin/products/' . $r['id'] . '/toggle/' . $field) . '">' . csrf_field()
        . '<button class="switch-btn" type="submit" aria-label="Toggle ' . $label . '" aria-pressed="' . ($r[$field] ? 'true' : 'false') . '"><span class="switch ' . ($r[$field] ? 'on' : '') . '"></span></button></form>';
};
// Tabs keep the search and category; each tab sets either "show" (visibility) or "stock".
$tabUrl = static function (array $set) use ($q, $cat): string {
    $query = array_filter(array_merge(['q' => $q, 'category' => $cat ?: ''], $set), static fn ($v) => $v !== '' && $v !== null);

    return site_url('admin/products') . ($query ? '?' . http_build_query($query) : '');
};
$tab      = $stock === 'out_of_stock' ? 'out' : ($show === 'visible' || $show === 'hidden' ? $show : ($stock === '' ? 'all' : ''));
$filtered = $q !== '' || $cat;
?>
<div class="a-head">
    <div><h1>Products</h1><p class="a-sub"><?= $counts['all_n'] ?> product<?= $counts['all_n'] === 1 ? '' : 's' ?><?= $counts['out_of_stock'] ? ' · ' . $counts['out_of_stock'] . ' out of stock' : '' ?><?= $counts['hidden'] ? ' · ' . $counts['hidden'] . ' hidden from the shop' : '' ?></p></div>
    <a class="btn btn-primary" href="<?= site_url('admin/products/new') ?>"><i class="bi bi-plus-lg"></i> Add product</a>
</div>

<nav class="a-tabs" aria-label="Filter products">
    <a class="<?= $tab === 'all' ? 'is-active' : '' ?>" href="<?= $tabUrl([]) ?>">All <span class="tab-count"><?= $counts['all_n'] ?></span></a>
    <a class="<?= $tab === 'visible' ? 'is-active' : '' ?>" href="<?= $tabUrl(['show' => 'visible']) ?>">In the shop <span class="tab-count"><?= $counts['visible'] ?></span></a>
    <a class="<?= $tab === 'hidden' ? 'is-active' : '' ?>" href="<?= $tabUrl(['show' => 'hidden']) ?>">Hidden <span class="tab-count"><?= $counts['hidden'] ?></span></a>
    <a class="<?= $tab === 'out' ? 'is-active' : '' ?>" href="<?= $tabUrl(['stock' => 'out_of_stock']) ?>">Out of stock <span class="tab-count"><?= $counts['out_of_stock'] ?></span></a>
</nav>

<div class="panel">
    <form class="filters-bar" method="get" action="<?= site_url('admin/products') ?>">
        <?php if ($show !== ''): ?><input type="hidden" name="show" value="<?= esc($show, 'attr') ?>"><?php endif ?>
        <?php if ($stock !== ''): ?><input type="hidden" name="stock" value="<?= esc($stock, 'attr') ?>"><?php endif ?>
        <div class="filters-bar__search grow"><i class="bi bi-search" aria-hidden="true"></i><input class="form-control" type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Search by name or SKU" aria-label="Search products"></div>
        <select class="form-select" name="category" aria-label="Category" data-autosubmit><option value="">All categories</option>
            <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $cat === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach ?></select>
        <button class="btn btn-light" type="submit">Search</button>
        <?php if ($filtered): ?><a class="btn btn-link btn-sm text-secondary" href="<?= $tabUrl(array_filter(['show' => $show, 'stock' => $stock]) + ['q' => '', 'category' => '']) ?>">Clear search</a><?php endif ?>
    </form>
    <?php if (! $rows): ?>
        <div class="empty"><i class="bi bi-box-seam"></i><?= $filtered || $tab !== 'all' ? 'No products match these filters.' : 'No products yet. Add your first product to start selling.' ?></div>
    <?php else: ?>
    <div class="table-scroll"><table class="a-table">
        <thead><tr><th colspan="2">Product</th><th>Category</th><th>Price</th><th>Stock</th><th class="text-center">In shop</th><th class="text-center">Featured</th><th class="actions"><span class="visually-hidden">Actions</span></th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): $edit = site_url('admin/products/' . $r['id'] . '/edit'); ?>
            <tr class="is-link<?= $r['is_visible'] ? '' : ' is-muted' ?>" data-href="<?= $edit ?>">
                <td style="width:60px"><img class="thumb" src="<?= media_url($r['image'], 'sm') ?>" alt="" loading="lazy"></td>
                <td><a class="order-no" href="<?= $edit ?>"><?= esc($r['name']) ?></a>
                    <small class="d-block text-secondary"><?= $r['type'] === 'variable' ? (int) $r['variation_count'] . ' pack sizes' : 'Single pack' . ($r['pack_label'] ? ' · ' . esc($r['pack_label']) : '') ?><?= $r['sku'] ? ' · SKU ' . esc($r['sku']) : '' ?></small></td>
                <td><?= esc($r['category_name'] ?? '—') ?></td>
                <td class="text-nowrap"><?= $r['type'] === 'variable' ? money($r['price_min']) . ' – ' . money($r['price_max']) : ($r['sale_price'] !== null ? '<span class="fw-semibold">' . money($r['sale_price']) . '</span> <del class="text-secondary small">' . money($r['regular_price']) . '</del>' : money($r['regular_price'])) ?></td>
                <td class="text-nowrap"><?= status_badge($r['stock_status']) ?><?= $r['manage_stock'] && $r['stock_qty'] !== null ? '<small class="d-block text-secondary mt-1">' . (int) $r['stock_qty'] . ' left</small>' : '' ?></td>
                <td class="text-center"><?= $toggle($r, 'is_visible', 'visibility') ?></td>
                <td class="text-center"><?= $toggle($r, 'is_featured', 'featured') ?></td>
                <td class="actions">
                    <a class="btn-icon" href="<?= site_url('product/' . $r['slug']) ?>" target="_blank" rel="noopener" title="View on website" aria-label="View on website"><i class="bi bi-box-arrow-up-right"></i></a>
                    <a class="btn-icon" href="<?= $edit ?>" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                    <form class="d-inline" method="post" action="<?= site_url('admin/products/' . $r['id'] . '/delete') ?>" data-confirm="Delete “<?= esc($r['name'], 'attr') ?>”? It will be removed from the shop. Past orders keep their records."><?= csrf_field() ?>
                        <button class="btn-icon danger" type="submit" title="Delete" aria-label="Delete"><i class="bi bi-trash"></i></button></form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
    <div class="table-foot">
        <span class="text-secondary small">Showing <?= count($rows) ?> of <?= (int) $total ?></span>
        <?= $pager->links('admin', 'admin') ?>
    </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
