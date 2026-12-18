<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
use App\Models\OrderModel;

$o       = $order;
$placed  = strtotime((string) $o['created_at']);
$qty     = array_sum(array_map(static fn ($i) => (int) $i['quantity'], $o['items']));
$address = static fn (string $p) => implode('<br>', array_filter([
    '<strong>' . esc((string) $o[$p . '_name']) . '</strong>',
    esc(trim($o[$p . '_line1'] . ($o[$p . '_line2'] ?? '' ? ', ' . $o[$p . '_line2'] : ''))),
    esc(trim($o[$p . '_city'] . ', ' . ($o[$p . '_state'] ?? '') . ' ' . $o[$p . '_postcode'], ', ')),
    isset($o[$p . '_phone']) ? esc((string) $o[$p . '_phone']) : '',
]));
?>
<div class="a-head a-head--order">
    <div>
        <a class="a-back" href="<?= site_url('admin/orders') ?>"><i class="bi bi-arrow-left"></i> Orders</a>
        <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
            <h1>Order <?= esc($o['order_number']) ?></h1>
            <?= status_badge($o['payment_status']) ?> <?= status_badge($o['status']) ?>
        </div>
        <p class="a-sub">Placed <?= date('j M Y', $placed) ?> at <?= date('g:i a', $placed) ?> · <?= $qty ?> item<?= $qty === 1 ? '' : 's' ?> · <?= money($o['grand_total']) ?> via <?= esc(ucfirst((string) $o['payment_method'])) ?></p>
    </div>
    <div class="d-flex flex-wrap gap-2 d-print-none">
        <button class="btn btn-light" type="button" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
        <a class="btn btn-light" href="<?= site_url('order/' . $o['order_number']) ?>?key=<?= esc($o['access_token'], 'attr') ?>" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> Customer view</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="panel">
            <div class="panel__head"><h2>Items</h2><span class="text-secondary small"><?= count($o['items']) ?> product<?= count($o['items']) === 1 ? '' : 's' ?></span></div>
            <div class="table-scroll"><table class="a-table a-table--fit">
                <thead><tr><th colspan="2">Product</th><th class="text-end">Price</th><th class="text-end">Qty</th><th class="text-end">Total</th></tr></thead>
                <tbody><?php foreach ($o['items'] as $i): ?><tr>
                    <td style="width:60px"><img class="thumb" src="<?= media_url($i['image'], 'sm') ?>" alt=""></td>
                    <td><span class="fw-semibold"><?= esc($i['product_name']) ?></span><?= $i['variation_label'] ? '<small class="d-block text-secondary">' . esc($i['variation_label']) . '</small>' : '' ?><?= $i['sku'] ? '<small class="d-block text-secondary">SKU ' . esc($i['sku']) . '</small>' : '' ?></td>
                    <td class="text-end text-nowrap"><?= money($i['unit_price']) ?></td><td class="text-end">× <?= (int) $i['quantity'] ?></td><td class="text-end text-nowrap"><?= money($i['line_total']) ?></td>
                </tr><?php endforeach ?></tbody>
            </table></div>
            <dl class="totals">
                <dt>Subtotal</dt><dd><?= money($o['subtotal']) ?></dd>
                <?php if ((float) $o['discount_total'] > 0): ?><dt>Discount<?= $o['coupon_code'] ? ' <span class="text-secondary">(' . esc($o['coupon_code']) . ')</span>' : '' ?></dt><dd>−<?= money($o['discount_total']) ?></dd><?php endif ?>
                <dt>Shipping<?= $o['shipping_method'] ? ' <span class="text-secondary">· ' . esc($o['shipping_method']) . '</span>' : '' ?></dt><dd><?= (float) $o['shipping_total'] > 0 ? money($o['shipping_total']) : 'Free' ?></dd>
                <dt class="totals__grand">Total</dt><dd class="totals__grand"><?= money($o['grand_total']) ?></dd>
            </dl>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>Payment</h2><?= status_badge($o['payment_status']) ?></div>
            <?php if ($o['payments']): ?>
                <div class="table-scroll"><table class="a-table">
                    <thead><tr><th>Date</th><th>Gateway</th><th>Result</th><th>Reference</th><th>Mode</th><th class="text-end">Amount</th><th>Verified</th></tr></thead>
                    <tbody><?php foreach ($o['payments'] as $pay): ?><tr>
                        <td class="text-nowrap"><?= date('j M Y, g:i a', strtotime((string) $pay['created_at'])) ?></td><td><?= esc(ucfirst($pay['gateway'])) ?></td><td><?= esc($pay['status']) ?><?= $pay['message'] ? '<small class="d-block text-secondary">' . esc($pay['message']) . '</small>' : '' ?></td>
                        <td><?= esc((string) $pay['gateway_reference']) ?: '—' ?></td><td><?= esc((string) $pay['payment_mode']) ?: '—' ?></td><td class="text-end text-nowrap"><?= money($pay['amount']) ?></td><td class="text-nowrap"><?= $pay['verified'] ? '<i class="bi bi-check-circle-fill text-success"></i> Yes' : '<i class="bi bi-x-circle text-danger"></i> No' ?></td>
                    </tr><?php endforeach ?></tbody>
                </table></div>
            <?php else: ?><div class="panel__body pb-0"><p class="text-secondary mb-0">No payment attempts recorded yet. Payment method: <?= esc(ucfirst((string) $o['payment_method'])) ?>.</p></div><?php endif ?>
            <?php if ($o['payment_status'] !== 'paid'): ?>
                <div class="panel__body d-print-none">
                    <details class="disclosure">
                        <summary>Record a payment received outside the gateway</summary>
                        <form class="row g-3 mt-1" method="post" action="<?= site_url('admin/orders/' . $o['id'] . '/payment') ?>" data-confirm="Mark this order as paid (<?= money($o['grand_total']) ?>)? Only do this after confirming the money has been received." data-confirm-label="Mark as paid"><?= csrf_field() ?>
                            <div class="col-md-6"><label class="form-label" for="reference">Payment reference *</label><input class="form-control" id="reference" name="reference" placeholder="Bank / UPI reference" required></div>
                            <div class="col-md-6"><label class="form-label" for="mode">Mode</label><input class="form-control" id="mode" name="mode" placeholder="e.g. Bank transfer"></div>
                            <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" id="confirm" name="confirm" value="1" required><label class="form-check-label" for="confirm">I have confirmed that <?= money($o['grand_total']) ?> has been received.</label></div></div>
                            <div class="col-12"><button class="btn btn-primary" type="submit">Record payment</button></div>
                        </form>
                    </details>
                </div>
            <?php else: ?><div class="pb-3"></div><?php endif ?>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>Delivery</h2><?= $o['tracking_number'] ? '<span class="text-secondary small">Tracking added</span>' : '' ?></div>
            <form class="panel__body row g-3 align-items-end" method="post" action="<?= site_url('admin/orders/' . $o['id'] . '/shipping') ?>"><?= csrf_field() ?>
                <div class="col-md-3"><label class="form-label" for="courier_name">Courier</label><input class="form-control" id="courier_name" name="courier_name" value="<?= esc((string) $o['courier_name'], 'attr') ?>" placeholder="e.g. Delhivery"></div>
                <div class="col-md-3"><label class="form-label" for="tracking_number">Tracking number</label><input class="form-control" id="tracking_number" name="tracking_number" value="<?= esc((string) $o['tracking_number'], 'attr') ?>"></div>
                <div class="col-md-4"><label class="form-label" for="tracking_url">Tracking link</label><input class="form-control" type="url" id="tracking_url" name="tracking_url" value="<?= esc((string) $o['tracking_url'], 'attr') ?>" placeholder="https://"></div>
                <div class="col-md-2 d-print-none"><button class="btn btn-light w-100" type="submit">Save</button></div>
            </form>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>History</h2></div>
            <div class="panel__body"><ul class="timeline"><?php foreach (array_reverse($o['history']) as $h): ?><li><span class="fw-semibold"><?= esc(OrderModel::STATUSES[$h['status']] ?? ucfirst($h['status'])) ?></span><?= $h['note'] ? ' — ' . esc((string) $h['note']) : '' ?><small><?= date('j M Y, g:i a', strtotime((string) $h['created_at'])) ?><?= $h['changed_by'] ? ' · ' . esc((string) $h['changed_by']) : '' ?></small></li><?php endforeach ?></ul></div>
        </div>

        <div class="panel d-print-none">
            <div class="panel__head"><h2>Internal note</h2></div>
            <form class="panel__body" method="post" action="<?= site_url('admin/orders/' . $o['id'] . '/note') ?>"><?= csrf_field() ?>
                <label class="visually-hidden" for="admin_note">Internal note</label>
                <textarea class="form-control mb-3" id="admin_note" name="admin_note" rows="3" placeholder="Only visible to administrators"><?= esc((string) $o['admin_note']) ?></textarea>
                <button class="btn btn-light w-100" type="submit">Save note</button>
            </form>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="panel d-print-none">
            <div class="panel__head"><h2>Update status</h2></div>
            <form class="panel__body" method="post" action="<?= site_url('admin/orders/' . $o['id'] . '/status') ?>"><?= csrf_field() ?>
                <label class="form-label" for="status">Order status</label>
                <select class="form-select mb-3" id="status" name="status"><?php foreach (OrderModel::STATUSES as $k => $l): ?><option value="<?= $k ?>" <?= $o['status'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select>
                <label class="form-label" for="note">Note <span class="text-secondary fw-normal">(shown in the history)</span></label>
                <textarea class="form-control mb-3" id="note" name="note" rows="2" maxlength="250"></textarea>
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="notify" name="notify" value="1" checked><label class="form-check-label" for="notify">Email the customer about this update</label></div>
                <button class="btn btn-primary w-100" type="submit">Update status</button>
            </form>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>Customer</h2><?= $customer ? '<a class="small" href="' . site_url('admin/customers/' . $customer['id']) . '">View profile</a>' : '<span class="text-secondary small">Guest checkout</span>' ?></div>
            <div class="panel__body">
                <p class="mb-1 fw-semibold"><?= esc($customer ? trim($customer['first_name'] . ' ' . $customer['last_name']) : $o['shipping_name']) ?></p>
                <p class="mb-1"><a href="mailto:<?= esc($o['email'], 'attr') ?>"><?= esc($o['email']) ?></a></p>
                <p class="mb-1"><a href="tel:<?= esc(preg_replace('/[^\d+]/', '', (string) $o['phone']), 'attr') ?>"><?= esc($o['phone']) ?></a></p>
                <p class="text-secondary small mb-0"><?= (int) $orderCount ?> order<?= (int) $orderCount === 1 ? '' : 's' ?> with this email</p>
                <hr>
                <h3 class="side-label">Shipping address</h3>
                <address class="mb-3"><?= $address('shipping') ?></address>
                <h3 class="side-label">Billing address</h3>
                <address class="mb-0"><?= $address('billing') ?></address>
                <?php if ($o['customer_note']): ?><div class="a-flash a-flash--info mt-3 mb-0"><i class="bi bi-chat-left-text"></i><div><strong>Customer note</strong><br><?= esc($o['customer_note']) ?></div></div><?php endif ?>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection() ?>
