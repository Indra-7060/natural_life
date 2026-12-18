<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$edit   = static fn (array $i) => site_url($path . '/' . $i['id'] . '/edit') . $ctx;
$isHead = $menu['location'] === 'primary';
$row    = static function (array $i, bool $child, ?string $parentLabel = null) use ($edit, $path, $ctx, $menu) {
    $e = $edit($i);
    ob_start(); ?>
    <tr class="is-link<?= $i['is_active'] ? '' : ' is-muted' ?><?= $child ? ' tree-child' : ' tree-top' ?>" data-href="<?= $e ?>">
        <td>
            <div class="tree-label">
                <?php if ($child): ?><span class="tree-branch" aria-hidden="true"></span><?php endif ?>
                <span>
                    <a class="order-no" href="<?= $e ?>"><?= esc($i['label']) ?></a>
                    <?php if ($i['open_new_tab']): ?><i class="bi bi-box-arrow-up-right text-secondary small ms-1" title="Opens in a new tab"></i><?php endif ?>
                    <?php if ($i['description']): ?><small class="d-block text-secondary"><?= esc($i['description']) ?></small><?php endif ?>
                </span>
            </div>
        </td>
        <td><code class="link-path"><?= esc($i['url']) ?></code></td>
        <td><?= $child && $i['group_label'] ? '<span class="chip">' . esc($i['group_label']) . '</span>' : '' ?><?= ! $child && ! empty($i['children']) ? '<span class="text-secondary small">Drop-down · ' . count($i['children']) . ' link' . (count($i['children']) === 1 ? '' : 's') . '</span>' : '' ?><?= ! $child && $menu['location'] === 'primary' && $i['url'] === '/shop' && empty($i['children']) ? '<span class="text-secondary small">Drop-down built automatically</span>' : '' ?></td>
        <td class="text-end text-secondary"><?= (int) $i['sort_order'] ?></td>
        <td class="text-center"><form method="post" action="<?= site_url($path . '/' . $i['id'] . '/toggle/is_active') . $ctx ?>"><?= csrf_field() ?><button class="switch-btn" type="submit" aria-label="<?= $i['is_active'] ? 'Hide' : 'Show' ?> <?= esc($i['label'], 'attr') ?>" aria-pressed="<?= $i['is_active'] ? 'true' : 'false' ?>"><span class="switch <?= $i['is_active'] ? 'on' : '' ?>"></span></button></form></td>
        <td class="actions">
            <a class="btn-icon" href="<?= $e ?>" title="Edit" aria-label="Edit <?= esc($i['label'], 'attr') ?>"><i class="bi bi-pencil"></i></a>
            <form class="d-inline" method="post" action="<?= site_url($path . '/' . $i['id'] . '/delete') . $ctx ?>" data-confirm="Delete “<?= esc($i['label'], 'attr') ?>”<?= ! empty($i['children']) ? ' and the ' . count($i['children']) . ' links inside it' : '' ?>? This cannot be undone."><?= csrf_field() ?><button class="btn-icon danger" type="submit" title="Delete" aria-label="Delete <?= esc($i['label'], 'attr') ?>"><i class="bi bi-trash"></i></button></form>
        </td>
    </tr>
    <?php return ob_get_clean();
};
?>
<div class="a-head">
    <div>
        <a class="a-back" href="<?= site_url('admin/menus') ?>"><i class="bi bi-arrow-left"></i> Navigation</a>
        <h1 class="mt-1"><?= esc($menu['name']) ?></h1>
        <p class="a-sub"><?= esc(trim($where[0] . ' · ' . $where[1], ' ·')) ?> · <?= $total ?> link<?= $total === 1 ? '' : 's' ?><?= $hidden ? ' · ' . $hidden . ' hidden' : '' ?></p>
    </div>
    <a class="btn btn-primary" href="<?= site_url($path . '/new') . $ctx ?>"><i class="bi bi-plus-lg"></i> Add link</a>
</div>

<div class="panel">
    <?php if (! $tops): ?>
        <div class="empty"><i class="bi bi-list"></i>No links in this menu yet.</div>
    <?php else: ?>
    <div class="table-scroll"><table class="a-table">
        <thead><tr><th>Label</th><th>Goes to</th><th><?= $isHead ? 'Drop-down' : '' ?></th><th class="text-end">Order</th><th class="text-center">Shown</th><th class="actions"><span class="visually-hidden">Actions</span></th></tr></thead>
        <tbody>
        <?php foreach ($tops as $t): ?>
            <?= $row($t, false) ?>
            <?php foreach ($t['children'] as $c): ?><?= $row($c, true) ?><?php endforeach ?>
        <?php endforeach ?>
        </tbody>
    </table></div>
    <div class="table-foot"><?= $isHead ? 'Links indented under another appear in its drop-down, grouped by their column heading.' : 'Shown top to bottom in order.' ?></div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
