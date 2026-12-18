<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$tab    = in_array($show, ['subscribed', 'unsubscribed'], true) ? $show : 'all';
$tabUrl = static function (string $s) use ($q): string {
    $query = array_filter(['q' => $q, 'show' => $s], static fn ($v) => $v !== '');

    return site_url('admin/subscribers') . ($query ? '?' . http_build_query($query) : '');
};
$sources = ['website' => 'Website footer'];
?>
<div class="a-head">
    <div><h1>Newsletter</h1><p class="a-sub">People who signed up for e-mails on the website · <?= $counts['subscribed'] ?> subscribed<?= $counts['last30'] ? ' · ' . $counts['last30'] . ' new in the last 30 days' : '' ?></p></div>
    <a class="btn btn-primary<?= $counts['subscribed'] ? '' : ' disabled' ?>" href="<?= site_url('admin/subscribers/export') ?>"><i class="bi bi-download"></i> Export <?= $counts['subscribed'] ?> subscribed (CSV)</a>
</div>

<nav class="a-tabs" aria-label="Filter subscribers">
    <a class="<?= $tab === 'all' ? 'is-active' : '' ?>" href="<?= $tabUrl('') ?>">All <span class="tab-count"><?= $counts['all_n'] ?></span></a>
    <a class="<?= $tab === 'subscribed' ? 'is-active' : '' ?>" href="<?= $tabUrl('subscribed') ?>">Subscribed <span class="tab-count"><?= $counts['subscribed'] ?></span></a>
    <a class="<?= $tab === 'unsubscribed' ? 'is-active' : '' ?>" href="<?= $tabUrl('unsubscribed') ?>">Unsubscribed <span class="tab-count"><?= $counts['unsubscribed'] ?></span></a>
</nav>

<div class="panel">
    <form class="filters-bar" method="get" action="<?= site_url('admin/subscribers') ?>">
        <?php if ($show !== ''): ?><input type="hidden" name="show" value="<?= esc($show, 'attr') ?>"><?php endif ?>
        <div class="filters-bar__search grow"><i class="bi bi-search" aria-hidden="true"></i><input class="form-control" type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Search by email" aria-label="Search subscribers"></div>
        <button class="btn btn-light" type="submit">Search</button>
        <?php if ($q !== ''): ?><a class="btn btn-link btn-sm text-secondary" href="<?= site_url('admin/subscribers') . ($show !== '' ? '?show=' . rawurlencode($show) : '') ?>">Clear search</a><?php endif ?>
    </form>
    <?php if (! $rows): ?>
        <div class="empty"><i class="bi bi-send"></i><?= $q !== '' || $tab !== 'all' ? 'No subscribers match these filters.' : 'No subscribers yet. Sign-ups from the newsletter form in the website footer will appear here.' ?></div>
    <?php else: ?>
    <div class="table-scroll"><table class="a-table">
        <thead><tr><th>Email</th><th>Signed up</th><th>Source</th><th>Status</th><th class="text-center">Subscribed</th><th class="actions"><span class="visually-hidden">Remove</span></th></tr></thead>
        <tbody><?php foreach ($rows as $r): ?><tr class="<?= $r['is_active'] ? '' : 'is-muted' ?>">
            <td><div class="person"><span class="person__avatar" aria-hidden="true"><i class="bi bi-envelope"></i></span><a class="order-no" href="mailto:<?= esc($r['email'], 'attr') ?>"><?= esc($r['email']) ?></a></div></td>
            <td class="text-nowrap"><?= date('j M Y', strtotime((string) $r['created_at'])) ?></td>
            <td class="text-secondary"><?= esc($sources[$r['source']] ?? ($r['source'] ? ucfirst((string) $r['source']) : '—')) ?></td>
            <td><?= $r['is_active'] ? '<span class="badge-status badge-status--success">Subscribed</span>' : '<span class="badge-status badge-status--secondary">Unsubscribed</span>' ?></td>
            <td class="text-center"><form method="post" action="<?= site_url('admin/subscribers/' . $r['id'] . '/toggle') ?>"><?= csrf_field() ?><button class="switch-btn" type="submit" aria-label="<?= $r['is_active'] ? 'Unsubscribe' : 'Resubscribe' ?> <?= esc($r['email'], 'attr') ?>" aria-pressed="<?= $r['is_active'] ? 'true' : 'false' ?>"><span class="switch <?= $r['is_active'] ? 'on' : '' ?>"></span></button></form></td>
            <td class="actions"><form method="post" action="<?= site_url('admin/subscribers/' . $r['id'] . '/delete') ?>" data-confirm="Remove <?= esc($r['email'], 'attr') ?> from the list? This cannot be undone." data-confirm-label="Remove"><?= csrf_field() ?><button class="btn-icon danger" type="submit" title="Remove" aria-label="Remove <?= esc($r['email'], 'attr') ?>"><i class="bi bi-trash"></i></button></form></td>
        </tr><?php endforeach ?></tbody>
    </table></div>
    <div class="table-foot">Showing <?= count($rows) ?> of <?= $found ?> · The export includes subscribed addresses only, ready for your e-mail marketing service.</div>
    <?= $pager->links('admin', 'admin') ?>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
