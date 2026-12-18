<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$all    = array_sum($counts);
$tabUrl = static function (string $s) use ($q): string {
    $query = array_filter(['q' => $q, 'status' => $s], static fn ($v) => $v !== '');

    return site_url('admin/enquiries') . ($query ? '?' . http_build_query($query) : '');
};
$when = static function (string $d): string {
    $t = strtotime($d);
    if (date('Y-m-d', $t) === date('Y-m-d')) {
        return 'Today, ' . date('g:i a', $t);
    }
    if (date('Y-m-d', $t) === date('Y-m-d', strtotime('-1 day'))) {
        return 'Yesterday, ' . date('g:i a', $t);
    }

    return date('j M Y', $t);
};
?>
<div class="a-head">
    <div><h1>Enquiries</h1><p class="a-sub">Messages sent through the contact form<?= $all ? ' · ' . $all . ' total' : '' ?><?= ! empty($counts['new']) ? ' · <strong>' . $counts['new'] . ' new</strong>' : '' ?></p></div>
</div>

<nav class="a-tabs" aria-label="Filter enquiries">
    <a class="<?= $status === '' ? 'is-active' : '' ?>" href="<?= $tabUrl('') ?>">All <span class="tab-count"><?= $all ?></span></a>
    <?php foreach ($statuses as $k => $l): ?>
        <a class="<?= $status === $k ? 'is-active' : '' ?>" href="<?= $tabUrl($k) ?>"><?= $l ?> <span class="tab-count"><?= $counts[$k] ?? 0 ?></span></a>
    <?php endforeach ?>
</nav>

<div class="panel">
    <form class="filters-bar" method="get" action="<?= site_url('admin/enquiries') ?>">
        <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= esc($status, 'attr') ?>"><?php endif ?>
        <div class="filters-bar__search grow"><i class="bi bi-search" aria-hidden="true"></i><input class="form-control" type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Search by name, email, subject or message" aria-label="Search enquiries"></div>
        <button class="btn btn-light" type="submit">Search</button>
        <?php if ($q !== ''): ?><a class="btn btn-link btn-sm text-secondary" href="<?= site_url('admin/enquiries') . ($status !== '' ? '?status=' . rawurlencode($status) : '') ?>">Clear search</a><?php endif ?>
    </form>
    <?php if (! $rows): ?>
        <div class="empty"><i class="bi bi-envelope"></i><?= $q !== '' || $status !== '' ? 'No enquiries match these filters.' : 'No enquiries yet. Messages from the contact form will appear here.' ?></div>
    <?php else: ?>
    <div class="table-scroll"><table class="a-table">
        <thead><tr><th>From</th><th>Message</th><th>Received</th><th>Status</th><th class="actions"><span class="visually-hidden">Open</span></th></tr></thead>
        <tbody><?php foreach ($rows as $e): $url = site_url('admin/enquiries/' . $e['id']); $name = trim($e['first_name'] . ' ' . $e['last_name']); $new = $e['status'] === 'new'; ?>
        <tr class="is-link<?= $e['status'] === 'closed' ? ' is-muted' : '' ?><?= $new ? ' is-unread' : '' ?>" data-href="<?= $url ?>">
            <td style="min-width:220px"><div class="person"><span class="person__avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($e['first_name'], 0, 1) . mb_substr((string) $e['last_name'], 0, 1))) ?></span><span><a class="order-no" href="<?= $url ?>"><?= esc($name) ?></a><small class="d-block text-secondary"><?= esc($e['email']) ?><?= $e['phone'] ? ' · ' . esc($e['phone']) : '' ?></small></span></div></td>
            <td style="min-width:280px"><?= $e['subject'] ? '<span class="' . ($new ? 'fw-bold' : 'fw-semibold') . '">' . esc($e['subject']) . '</span><br>' : '' ?><span class="text-secondary small"><?= esc(plain($e['message'], 100)) ?></span></td>
            <td class="text-nowrap" title="<?= date('j M Y, g:i a', strtotime((string) $e['created_at'])) ?>"><?= $when((string) $e['created_at']) ?></td>
            <td><?= status_badge($e['status']) ?></td>
            <td class="actions"><i class="bi bi-chevron-right text-secondary" aria-hidden="true"></i></td>
        </tr><?php endforeach ?></tbody>
    </table></div>
    <div class="table-foot">Showing <?= count($rows) ?> of <?= $found ?></div>
    <?= $pager->links('admin', 'admin') ?>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
