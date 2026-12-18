<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$e       = $enquiry;
$name    = trim($e['first_name'] . ' ' . $e['last_name']);
$subject = 'Re: ' . ($e['subject'] ?: 'Your enquiry to Sugarlif');
$mailto  = 'mailto:' . $e['email'] . '?subject=' . rawurlencode($subject);
?>
<div class="a-head">
    <div>
        <a class="a-back" href="<?= site_url('admin/enquiries') ?>"><i class="bi bi-arrow-left"></i> Enquiries</a>
        <div class="d-flex flex-wrap align-items-center gap-2 mt-1"><h1><?= esc($e['subject'] ?: 'Enquiry from ' . $name) ?></h1><?= status_badge($e['status']) ?></div>
        <p class="a-sub">From <?= esc($name) ?> · Received <?= date('j M Y, g:i a', strtotime((string) $e['created_at'])) ?></p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="<?= esc($mailto, 'attr') ?>"><i class="bi bi-reply"></i> Reply by email</a>
        <form method="post" action="<?= site_url('admin/enquiries/' . $e['id'] . '/delete') ?>" data-confirm="Delete this enquiry permanently? This cannot be undone."><?= csrf_field() ?><button class="btn btn-light btn-light--danger" type="submit"><i class="bi bi-trash"></i> Delete</button></form>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel mb-4">
            <div class="panel__head"><h2>Message</h2></div>
            <div class="panel__body"><p class="enquiry-message mb-0"><?= esc($e['message']) ?></p></div>
        </div>
        <form class="panel" method="post" action="<?= site_url('admin/enquiries/' . $e['id']) ?>"><?= csrf_field() ?>
            <div class="panel__head"><h2>Follow-up</h2><span class="text-secondary small">Only visible to admins</span></div>
            <div class="panel__body"><div class="row g-3">
                <div class="col-md-4"><label class="form-label" for="status">Status</label>
                    <select class="form-select" id="status" name="status"><?php foreach ($statuses as $k => $l): ?><option value="<?= $k ?>" <?= $e['status'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select>
                    <div class="form-text">Set to Replied once you have answered.</div></div>
                <div class="col-md-8"><label class="form-label" for="admin_note">Internal note</label>
                    <textarea class="form-control" id="admin_note" name="admin_note" rows="3" maxlength="2000" placeholder="e.g. Called back on 12 Dec, sending samples"><?= esc((string) $e['admin_note']) ?></textarea></div>
            </div></div>
            <div class="form-foot"><button class="btn btn-primary" type="submit"><i class="bi bi-check-lg"></i> Save changes</button></div>
        </form>
    </div>
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel__head"><h2>Sender</h2></div>
            <div class="panel__body">
                <div class="person person--lg mb-3"><span class="person__avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($e['first_name'], 0, 1) . mb_substr((string) $e['last_name'], 0, 1))) ?></span><span><span class="fw-semibold d-block"><?= esc($name) ?></span><?php if ($customerId): ?><a class="small" href="<?= site_url('admin/customers/' . $customerId) ?>">Has a customer account</a><?php else: ?><small class="text-secondary">No customer account</small><?php endif ?></span></div>
                <dl class="dl" style="grid-template-columns:64px 1fr">
                    <dt>Email</dt><dd><a href="<?= esc($mailto, 'attr') ?>"><?= esc($e['email']) ?></a></dd>
                    <dt>Phone</dt><dd><?= $e['phone'] ? '<a href="tel:' . esc(preg_replace('/[^0-9+]/', '', $e['phone']), 'attr') . '">' . esc($e['phone']) . '</a>' : '<span class="text-secondary">Not given</span>' ?></dd>
                </dl>
                <?php if ($others): ?><a class="btn btn-light btn-sm w-100 mt-3" href="<?= site_url('admin/enquiries') ?>?q=<?= rawurlencode($e['email']) ?>"><?= $others ?> other enquir<?= $others === 1 ? 'y' : 'ies' ?> from this email</a><?php endif ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
