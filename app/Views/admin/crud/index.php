<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$ctx     = $context ?? '';
$total   = (int) ($total ?? count($rows));
$listSub = $listSub ?? [];
// The first plain-text column is the row's title: it links to the edit form and carries the optional second line.
$primary = array_key_first(array_filter($columns, static fn ($c) => ! is_array($c) || ($c[1] ?? 'text') === 'text'));
$label   = static fn ($col) => is_array($col) ? $col[0] : $col;
?>
<div class="a-head">
    <div>
        <h1><?= esc($plural) ?></h1>
        <p class="a-sub"><?= $q !== '' ? $total . ' result' . ($total === 1 ? '' : 's') . ' for “' . esc($q) . '”' : ($intro ? esc($intro) : $total . ' ' . esc(admin_lower($total === 1 ? $singular : $plural))) ?></p>
    </div>
    <?php if ($canCreate): ?><a class="btn btn-primary" href="<?= site_url($path . '/new') . $ctx ?>"><i class="bi bi-plus-lg"></i> Add <?= esc(admin_lower($singular)) ?></a><?php endif ?>
</div>

<div class="panel">
    <?php if ($searchable): ?>
        <form class="filters-bar" method="get" action="<?= site_url($path) ?>">
            <?php if ($ctx): parse_str(ltrim($ctx, '?'), $ctxParams); foreach ($ctxParams as $k => $v): ?><input type="hidden" name="<?= esc($k, 'attr') ?>" value="<?= esc($v, 'attr') ?>"><?php endforeach; endif ?>
            <div class="filters-bar__search grow"><i class="bi bi-search" aria-hidden="true"></i><input class="form-control" type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Search <?= esc(admin_lower($plural), 'attr') ?>" aria-label="Search <?= esc(admin_lower($plural), 'attr') ?>"></div>
            <button class="btn btn-light" type="submit">Search</button>
            <?php if ($q !== ''): ?><a class="btn btn-link btn-sm text-secondary" href="<?= site_url($path) . $ctx ?>">Clear search</a><?php endif ?>
        </form>
    <?php endif ?>

    <?php if (! $rows): ?>
        <div class="empty"><i class="bi bi-inbox"></i><?= $q !== '' ? 'Nothing matches your search.' : 'No ' . esc(admin_lower($plural)) . ' yet.' . ($canCreate ? ' Use “Add ' . esc(admin_lower($singular)) . '” to create one.' : '') ?></div>
    <?php else: ?>
        <div class="table-scroll">
            <table class="a-table">
                <thead><tr>
                    <?php foreach ($columns as $field => $col): $type = is_array($col) ? ($col[1] ?? 'text') : 'text'; ?><th scope="col" class="<?= $type === 'number' || $type === 'money' ? 'text-end' : ($type === 'toggle' ? 'text-center' : '') ?>"><?= esc($label($col)) ?></th><?php endforeach ?>
                    <th scope="col" class="actions"><span class="visually-hidden">Actions</span></th>
                </tr></thead>
                <tbody>
                <?php foreach ($rows as $row): $edit = site_url($path . '/' . $row['id'] . '/edit') . $ctx; $muted = array_key_exists('is_active', $row) && ! $row['is_active']; ?>
                    <tr class="is-link<?= $muted ? ' is-muted' : '' ?>" data-href="<?= $edit ?>">
                        <?php foreach ($columns as $field => $col): $type = is_array($col) ? ($col[1] ?? 'text') : 'text'; $val = $row[$field] ?? null; ?>
                            <?php if ($type === 'toggle'): ?>
                                <td class="text-center"><form method="post" action="<?= site_url($path . '/' . $row['id'] . '/toggle/' . $field) . $ctx ?>"><?= csrf_field() ?>
                                    <button class="switch-btn" type="submit" aria-label="<?= $val ? 'Turn off' : 'Turn on' ?> <?= esc($label($col), 'attr') ?>" aria-pressed="<?= $val ? 'true' : 'false' ?>"><span class="switch <?= $val ? 'on' : '' ?>"></span></button>
                                </form></td>
                            <?php elseif ($type === 'image'): ?>
                                <td style="width:60px"><?php if ($val): ?><img class="thumb" src="<?= media_url($val, 'sm') ?>" alt="" loading="lazy"><?php else: ?><span class="thumb thumb--empty" aria-hidden="true"><i class="bi bi-image"></i></span><?php endif ?></td>
                            <?php elseif ($type === 'date'): ?>
                                <td class="text-nowrap"><?= $val ? date('j M Y', strtotime((string) $val)) : '<span class="text-secondary">—</span>' ?></td>
                            <?php elseif ($type === 'money'): ?>
                                <td class="text-end text-nowrap"><?= money($val) ?></td>
                            <?php elseif ($type === 'number'): ?>
                                <td class="text-end"><?= $val === null || $val === '' ? '<span class="text-secondary">—</span>' : (int) $val ?></td>
                            <?php elseif ($type === 'badge'): ?>
                                <td><?= status_badge((string) $val) ?></td>
                            <?php elseif ($field === $primary): ?>
                                <td><a class="order-no" href="<?= $edit ?>"><?= esc(plain((string) $val, 90)) ?: '—' ?></a><?php if ($listSub && ! empty($row[$listSub[0]])): ?><small class="d-block text-secondary"><?= esc(($listSub[1] ?? '') . $row[$listSub[0]]) ?></small><?php endif ?></td>
                            <?php else: ?>
                                <td><?= ($val === null || $val === '') ? '<span class="text-secondary">—</span>' : esc(plain((string) $val, 70)) ?></td>
                            <?php endif ?>
                        <?php endforeach ?>
                        <td class="actions">
                            <?php if (! empty($publicUrl) && ! $muted): ?><a class="btn-icon" href="<?= site_url(preg_replace_callback('/\{(\w+)\}/', static fn ($m) => implode('/', array_map('rawurlencode', explode('/', trim((string) ($row[$m[1]] ?? ''), '/')))), $publicUrl)) ?>" target="_blank" rel="noopener" title="View on website" aria-label="View on website"><i class="bi bi-box-arrow-up-right"></i></a><?php endif ?>
                            <a class="btn-icon" href="<?= $edit ?>" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                            <?php if ($canDelete): ?>
                                <form class="d-inline" method="post" action="<?= site_url($path . '/' . $row['id'] . '/delete') . $ctx ?>" data-confirm="Delete this <?= esc(admin_lower($singular), 'attr') ?>? This cannot be undone."><?= csrf_field() ?>
                                    <button class="btn-icon danger" type="submit" title="Delete" aria-label="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="table-foot">
            <span class="text-secondary small">Showing <?= count($rows) ?> of <?= $total ?></span>
            <?= $pager->links('admin', 'admin') ?>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
