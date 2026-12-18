<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $gi = 0; ?>
<div class="a-head">
    <div><h1>Team members</h1><p class="a-sub">People on the <a href="<?= site_url('team') ?>" target="_blank" rel="noopener">Team page</a>, grouped as they appear there. <?= $shown ?> of <?= $total ?> shown.</p></div>
    <a class="btn btn-primary" href="<?= site_url($path . '/new') ?>"><i class="bi bi-plus-lg"></i> Add team member</a>
</div>

<div class="panel">
    <form class="filters-bar" method="get" action="<?= site_url($path) ?>">
        <div class="filters-bar__search grow"><i class="bi bi-search" aria-hidden="true"></i><input class="form-control" type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Search by name, designation or group" aria-label="Search team members"></div>
        <button class="btn btn-light" type="submit">Search</button>
        <?php if ($q !== ''): ?><a class="btn btn-link btn-sm text-secondary" href="<?= site_url($path) ?>">Clear search</a><?php endif ?>
    </form>
    <?php if (! $groups): ?>
        <div class="empty"><i class="bi bi-people"></i><?= $q !== '' ? 'No team members match this search.' : 'No team members yet.' ?></div>
    <?php else: ?>
    <div class="table-scroll"><table class="a-table">
        <thead><tr><th style="width:64px">Photo</th><th>Name</th><th>Bio</th><th class="text-end">Order</th><th class="text-center">On website</th><th class="actions"><span class="visually-hidden">Actions</span></th></tr></thead>
        <?php foreach ($groups as $group => $people): $gi++; ?>
        <tbody>
            <tr class="group-row"><th colspan="6"><?= esc($group) ?> <span class="text-secondary fw-normal">· <?= count($people) ?> <?= count($people) === 1 ? 'person' : 'people' ?><?= $gi === 1 && $q === '' ? ' · shown largest' : '' ?></span></th></tr>
            <?php foreach ($people as $m): $edit = site_url($path . '/' . $m['id'] . '/edit'); ?>
            <tr class="is-link<?= $m['is_active'] ? '' : ' is-muted' ?>" data-href="<?= $edit ?>">
                <td><?php if ($m['image']): ?><img class="thumb thumb--round" src="<?= media_url($m['image'], 'sm') ?>" alt="" loading="lazy"><?php else: ?><span class="person__avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($m['name'], 0, 1))) ?></span><?php endif ?></td>
                <td><a class="order-no" href="<?= $edit ?>"><?= esc($m['name']) ?></a><small class="d-block text-secondary"><?= esc($m['designation'] ?: 'No designation') ?></small></td>
                <td class="text-secondary small"><?= $m['bio'] ? esc(plain((string) $m['bio'], 80)) : '—' ?><?= $m['image'] ? '' : '<span class="badge-status badge-status--warning ms-1">No photo</span>' ?></td>
                <td class="text-end text-secondary"><?= (int) $m['sort_order'] ?></td>
                <td class="text-center"><form method="post" action="<?= site_url($path . '/' . $m['id'] . '/toggle/is_active') ?>"><?= csrf_field() ?><button class="switch-btn" type="submit" aria-label="<?= $m['is_active'] ? 'Hide' : 'Show' ?> <?= esc($m['name'], 'attr') ?>" aria-pressed="<?= $m['is_active'] ? 'true' : 'false' ?>"><span class="switch <?= $m['is_active'] ? 'on' : '' ?>"></span></button></form></td>
                <td class="actions">
                    <a class="btn-icon" href="<?= $edit ?>" title="Edit" aria-label="Edit <?= esc($m['name'], 'attr') ?>"><i class="bi bi-pencil"></i></a>
                    <form class="d-inline" method="post" action="<?= site_url($path . '/' . $m['id'] . '/delete') ?>" data-confirm="Remove <?= esc($m['name'], 'attr') ?> from the team? This cannot be undone."><?= csrf_field() ?><button class="btn-icon danger" type="submit" title="Delete" aria-label="Delete <?= esc($m['name'], 'attr') ?>"><i class="bi bi-trash"></i></button></form>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
        <?php endforeach ?>
    </table></div>
    <div class="table-foot">Showing <?= $found ?> of <?= $total ?></div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
