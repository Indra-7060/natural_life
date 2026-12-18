<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
use App\Controllers\Admin\Menus;

$areas = [];
foreach ($menus as $m) {
    $areas[(Menus::LOCATIONS[$m['location']] ?? ['Other'])[0]][] = $m;
}
?>
<div class="a-head">
    <div><h1>Navigation</h1><p class="a-sub"><?= count($menus) ?> menus · Open a menu to add, rename, reorder or hide its links.</p></div>
    <a class="btn btn-light" href="<?= site_url('/') ?>" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> View website</a>
</div>

<?php foreach ($areas as $area => $list): ?>
<div class="panel mb-4">
    <div class="panel__head"><h2><?= esc($area) ?></h2><?php if ($area === 'Header'): ?><span class="text-secondary small">The Shop drop-down is built automatically from your categories and featured products.</span><?php endif ?></div>
    <div class="table-scroll"><table class="a-table">
        <thead><tr><th>Menu</th><th>Links</th><th class="text-end">Count</th><th class="actions"><span class="visually-hidden">Edit</span></th></tr></thead>
        <tbody><?php foreach ($list as $m): $url = site_url('admin/menu-items') . '?menu=' . $m['id']; ?><tr class="is-link" data-href="<?= $url ?>">
            <td style="min-width:220px"><a class="order-no" href="<?= $url ?>"><?= esc($m['name']) ?></a><small class="d-block text-secondary"><?= esc((Menus::LOCATIONS[$m['location']] ?? ['', $m['location']])[1]) ?></small></td>
            <td><div class="chips"><?php foreach ($m['top'] as $t): ?><span class="chip<?= $t['is_active'] ? '' : ' chip--off' ?>"><?= esc($t['label']) ?></span><?php endforeach ?><?= $m['top'] ? '' : '<span class="text-secondary">No links yet</span>' ?></div></td>
            <td class="text-end text-nowrap"><?= (int) $m['item_count'] ?><?= $m['hidden_count'] ? '<small class="d-block text-secondary">' . (int) $m['hidden_count'] . ' hidden</small>' : '' ?></td>
            <td class="actions"><a class="btn-icon" href="<?= $url ?>" title="Edit links" aria-label="Edit <?= esc($m['name'], 'attr') ?> links"><i class="bi bi-pencil"></i></a></td>
        </tr><?php endforeach ?></tbody>
    </table></div>
</div>
<?php endforeach ?>
<?= $this->endSection() ?>
