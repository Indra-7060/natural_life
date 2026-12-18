<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$c        = $customer;
$name     = trim($c['first_name'] . ' ' . $c['last_name']);
$initials = strtoupper(mb_substr((string) $c['first_name'], 0, 1) . mb_substr((string) $c['last_name'], 0, 1)) ?: '?';
$orderN   = (int) ($stats['orders'] ?? 0);
$paidN    = (int) ($stats['paid_orders'] ?? 0);
$spent    = (float) ($stats['spent'] ?? 0);
?>
<div class="a-head">
    <div>
        <a class="a-back" href="<?= site_url('admin/customers') ?>"><i class="bi bi-arrow-left"></i> Customers</a>
        <div class="person person--lg mt-2">
            <span class="person__avatar" aria-hidden="true"><?= esc($initials) ?></span>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2"><h1><?= esc($name) ?></h1><?= $c['is_active'] ? '<span class="badge-status badge-status--success">Active</span>' : '<span class="badge-status badge-status--secondary">Disabled</span>' ?></div>
                <p class="a-sub">Customer since <?= date('j M Y', strtotime((string) $c['created_at'])) ?> · Last sign-in <?= $c['last_login_at'] ? date('j M Y, g:i a', strtotime((string) $c['last_login_at'])) : 'never' ?></p>
            </div>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-light" href="mailto:<?= esc($c['email'], 'attr') ?>"><i class="bi bi-envelope"></i> Email</a>
        <form method="post" action="<?= site_url('admin/customers/' . $c['id'] . '/toggle') ?>" <?= $c['is_active'] ? 'data-confirm="Disable this account? The customer will not be able to sign in." data-confirm-label="Disable"' : '' ?>><?= csrf_field() ?>
            <button class="btn btn-light<?= $c['is_active'] ? ' btn-light--danger' : '' ?>" type="submit"><?= $c['is_active'] ? '<i class="bi bi-slash-circle"></i> Disable account' : '<i class="bi bi-check-circle"></i> Enable account' ?></button>
        </form>
    </div>
</div>

<div class="stat-strip">
    <div><span>Orders</span><b><?= $orderN ?></b></div>
    <div><span>Total spent</span><b><?= money($spent) ?></b><small><?= $paidN ?> paid order<?= $paidN === 1 ? '' : 's' ?></small></div>
    <div><span>Average order</span><b><?= $paidN ? money($spent / $paidN) : '—' ?></b></div>
    <div><span>Last order</span><b><?= $stats['last_order_at'] ? date('j M Y', strtotime((string) $stats['last_order_at'])) : '—' ?></b></div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="panel">
            <div class="panel__head"><h2>Orders</h2><span class="text-secondary small"><?= $orderN > count($orders) ? 'Latest ' . count($orders) . ' of ' . $orderN : $orderN . ' order' . ($orderN === 1 ? '' : 's') ?></span></div>
            <?php if (! $orders): ?><div class="empty"><i class="bi bi-receipt"></i>This customer hasn't placed an order yet.</div><?php else: ?>
            <div class="table-scroll"><table class="a-table">
                <thead><tr><th>Order</th><th>Date</th><th>Payment</th><th>Fulfilment</th><th class="text-end">Total</th><th class="actions"><span class="visually-hidden">Open</span></th></tr></thead>
                <tbody><?php foreach ($orders as $o): $url = site_url('admin/orders/' . $o['id']); ?><tr class="is-link" data-href="<?= $url ?>">
                    <td><a class="order-no" href="<?= $url ?>"><?= esc($o['order_number']) ?></a></td>
                    <td class="text-nowrap"><?= date('j M Y', strtotime((string) $o['created_at'])) ?></td>
                    <td><?= status_badge($o['payment_status']) ?></td><td><?= status_badge($o['status']) ?></td>
                    <td class="text-end fw-semibold text-nowrap"><?= money($o['grand_total']) ?></td>
                    <td class="actions"><i class="bi bi-chevron-right text-secondary" aria-hidden="true"></i></td>
                </tr><?php endforeach ?></tbody>
            </table></div>
            <?php endif ?>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="panel">
            <div class="panel__head"><h2>Contact</h2></div>
            <div class="panel__body">
                <h3 class="side-label">Email</h3>
                <p class="mb-3"><a href="mailto:<?= esc($c['email'], 'attr') ?>"><?= esc($c['email']) ?></a></p>
                <h3 class="side-label">Phone</h3>
                <p class="mb-0"><?= $c['phone'] ? '<a href="tel:' . esc(preg_replace('/[^\d+]/', '', (string) $c['phone']), 'attr') . '">' . esc((string) $c['phone']) . '</a>' : '<span class="text-secondary">Not given</span>' ?></p>
            </div>
        </div>
        <div class="panel">
            <div class="panel__head"><h2>Saved addresses</h2><span class="text-secondary small"><?= count($addresses) ?></span></div>
            <div class="panel__body">
                <?php if (! $addresses): ?><p class="text-secondary mb-0">No saved addresses.</p><?php endif ?>
                <?php foreach ($addresses as $i => $a): ?>
                    <?php if ($i): ?><hr><?php endif ?>
                    <div class="d-flex align-items-center gap-2 mb-1"><h3 class="side-label mb-0"><?= esc($a['label']) ?></h3><?= $a['is_default'] ? '<span class="badge-status badge-status--primary">Default</span>' : '' ?></div>
                    <address class="mb-0"><span class="fw-semibold"><?= esc($a['full_name']) ?></span><br><?= esc($a['line1']) ?><?= $a['line2'] ? ', ' . esc($a['line2']) : '' ?><br><?= esc($a['city']) ?>, <?= esc($a['state']) ?> <?= esc($a['postcode']) ?><?= $a['phone'] ? '<br>' . esc($a['phone']) : '' ?></address>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
