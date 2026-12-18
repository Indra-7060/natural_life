<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$all    = $counts['active'] + $counts['disabled'];
$tabUrl = static function (string $s) use ($q): string {
    $query = array_filter(['q' => $q, 'status' => $s], static fn ($v) => $v !== '');

    return site_url('admin/customers') . ($query ? '?' . http_build_query($query) : '');
};
$initials = static fn (array $c): string => strtoupper(mb_substr((string) $c['first_name'], 0, 1) . mb_substr((string) $c['last_name'], 0, 1)) ?: '?';
?>
<div class="a-head">
    <div><h1>Customers</h1><p class="a-sub"><?= $all ?> registered account<?= $all === 1 ? '' : 's' ?></p></div>
</div>

<nav class="a-tabs" aria-label="Filter by account status">
    <a class="<?= $status === '' ? 'is-active' : '' ?>" href="<?= $tabUrl('') ?>">All <span class="tab-count"><?= $all ?></span></a>
    <a class="<?= $status === 'active' ? 'is-active' : '' ?>" href="<?= $tabUrl('active') ?>">Active <span class="tab-count"><?= $counts['active'] ?></span></a>
    <a class="<?= $status === 'disabled' ? 'is-active' : '' ?>" href="<?= $tabUrl('disabled') ?>">Disabled <span class="tab-count"><?= $counts['disabled'] ?></span></a>
</nav>

<div class="panel">
    <form class="filters-bar" method="get" action="<?= site_url('admin/customers') ?>">
        <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= esc($status, 'attr') ?>"><?php endif ?>
        <div class="filters-bar__search grow"><i class="bi bi-search" aria-hidden="true"></i><input class="form-control" type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Search name, email or phone" aria-label="Search customers"></div>
        <button class="btn btn-light" type="submit">Search</button>
        <?php if ($q !== ''): ?><a class="btn btn-link btn-sm text-secondary" href="<?= site_url('admin/customers') . ($status !== '' ? '?status=' . urlencode($status) : '') ?>">Clear search</a><?php endif ?>
    </form>
    <?php if (! $rows): ?>
        <div class="empty"><i class="bi bi-people"></i><?= $q !== '' || $status !== '' ? 'No customers match this search.' : 'No customers yet. Accounts appear here when shoppers register.' ?></div>
    <?php else: ?>
    <div class="table-scroll"><table class="a-table">
        <thead><tr><th>Customer</th><th>Phone</th><th class="text-end">Orders</th><th class="text-end">Total spent</th><th>Last order</th><th>Joined</th><th>Status</th><th class="actions"><span class="visually-hidden">Open</span></th></tr></thead>
        <tbody><?php foreach ($rows as $c): $url = site_url('admin/customers/' . $c['id']); ?><tr class="is-link" data-href="<?= $url ?>">
            <td><div class="person"><span class="person__avatar" aria-hidden="true"><?= esc($initials($c)) ?></span><div><a class="order-no" href="<?= $url ?>"><?= esc(trim($c['first_name'] . ' ' . $c['last_name'])) ?></a><small class="d-block text-secondary"><?= esc($c['email']) ?></small></div></div></td>
            <td class="text-nowrap"><?= esc((string) $c['phone']) ?: '<span class="text-secondary">—</span>' ?></td>
            <td class="text-end"><?= (int) $c['order_count'] ?></td>
            <td class="text-end text-nowrap fw-semibold"><?= money($c['spent']) ?></td>
            <td class="text-nowrap"><?= $c['last_order_at'] ? date('j M Y', strtotime((string) $c['last_order_at'])) : '<span class="text-secondary">—</span>' ?></td>
            <td class="text-nowrap"><?= date('j M Y', strtotime((string) $c['created_at'])) ?></td>
            <td><?= $c['is_active'] ? '<span class="badge-status badge-status--success">Active</span>' : '<span class="badge-status badge-status--secondary">Disabled</span>' ?></td>
            <td class="actions"><i class="bi bi-chevron-right text-secondary" aria-hidden="true"></i></td>
        </tr><?php endforeach ?></tbody>
    </table></div>
    <div class="table-foot">
        <span class="text-secondary small">Showing <?= count($rows) ?> of <?= (int) $total ?></span>
        <?= $pager->links('admin', 'admin') ?>
    </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
