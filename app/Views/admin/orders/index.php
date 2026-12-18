<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
use App\Models\OrderModel;

$filtered = $q !== '' || $payment || $from || $to;
// Keeps the other filters when switching status tabs.
$tabUrl = static function (string $s) use ($q, $payment, $from, $to): string {
    $query = array_filter(['q' => $q, 'status' => $s, 'payment' => $payment, 'from' => $from, 'to' => $to], static fn ($v) => $v !== '' && $v !== null);

    return site_url('admin/orders') . ($query ? '?' . http_build_query($query) : '');
};
$allCount = array_sum($statusCounts);
?>
<div class="a-head">
    <div><h1>Orders</h1><p class="a-sub"><?= $allCount ?> order<?= $allCount === 1 ? '' : 's' ?> in total<?= ($statusCounts['processing'] ?? 0) ? ' · ' . $statusCounts['processing'] . ' to fulfil' : '' ?></p></div>
</div>

<nav class="a-tabs" aria-label="Filter by order status">
    <a class="<?= $status === '' ? 'is-active' : '' ?>" href="<?= $tabUrl('') ?>">All <span class="tab-count"><?= $allCount ?></span></a>
    <?php foreach (OrderModel::STATUSES as $k => $l): ?>
        <a class="<?= $status === $k ? 'is-active' : '' ?>" href="<?= $tabUrl($k) ?>"><?= esc($k === 'pending' ? 'Pending' : $l) ?> <span class="tab-count"><?= $statusCounts[$k] ?? 0 ?></span></a>
    <?php endforeach ?>
</nav>

<div class="panel">
    <form class="filters-bar" method="get" action="<?= site_url('admin/orders') ?>">
        <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= esc($status, 'attr') ?>"><?php endif ?>
        <div class="filters-bar__search grow"><i class="bi bi-search" aria-hidden="true"></i><input class="form-control" type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Search order number, name, email or phone" aria-label="Search orders"></div>
        <select class="form-select" name="payment" aria-label="Payment status"><option value="">All payments</option><?php foreach (OrderModel::PAYMENT_STATUSES as $k => $l): ?><option value="<?= $k ?>" <?= $payment === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select>
        <div class="date-range">
            <label class="visually-hidden" for="from">From date</label><input class="form-control" type="date" id="from" name="from" value="<?= esc($from, 'attr') ?>">
            <span aria-hidden="true">to</span>
            <label class="visually-hidden" for="to">To date</label><input class="form-control" type="date" id="to" name="to" value="<?= esc($to, 'attr') ?>">
        </div>
        <button class="btn btn-light" type="submit">Apply</button>
        <?php if ($filtered): ?><a class="btn btn-link btn-sm text-secondary" href="<?= site_url('admin/orders') . ($status !== '' ? '?status=' . urlencode($status) : '') ?>">Clear filters</a><?php endif ?>
    </form>
    <?php if (! $rows): ?>
        <div class="empty"><i class="bi bi-receipt"></i><?= $filtered || $status !== '' ? 'No orders match these filters.' : 'No orders yet. New orders will appear here.' ?></div>
    <?php else: ?>
    <div class="table-scroll"><table class="a-table a-table--orders">
        <thead><tr><th>Order</th><th>Date</th><th>Customer</th><th>Payment</th><th>Fulfilment</th><th class="text-end">Total</th><th class="actions"><span class="visually-hidden">Open</span></th></tr></thead>
        <tbody><?php foreach ($rows as $o): $url = site_url('admin/orders/' . $o['id']); $n = $itemCounts[(int) $o['id']] ?? 0; $ts = strtotime((string) $o['created_at']); ?><tr class="is-link" data-href="<?= $url ?>">
            <td><a class="order-no" href="<?= $url ?>"><?= esc($o['order_number']) ?></a><small class="d-block text-secondary"><?= $n ?> item<?= $n === 1 ? '' : 's' ?></small></td>
            <td class="text-nowrap"><?= date('j M Y', $ts) ?><small class="d-block text-secondary"><?= date('g:i a', $ts) ?></small></td>
            <td><?= esc($o['shipping_name']) ?><small class="d-block text-secondary"><?= esc($o['email']) ?></small></td>
            <td><?= status_badge($o['payment_status']) ?></td>
            <td><?= status_badge($o['status']) ?></td>
            <td class="text-end fw-semibold text-nowrap"><?= money($o['grand_total']) ?></td>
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
