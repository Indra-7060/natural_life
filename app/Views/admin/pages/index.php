<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$q      = $filters['q'];
$show   = $filters['show'];
$tab    = in_array($show, ['published', 'draft'], true) ? $show : 'all';
$tabUrl = static function (string $s) use ($q): string {
    $query = array_filter(['q' => $q, 'show' => $s], static fn ($v) => $v !== '');

    return site_url('admin/pages') . ($query ? '?' . http_build_query($query) : '');
};
$date = static fn ($d) => $d ? date('j M Y', strtotime((string) $d)) : '—';
?>
<div class="a-head">
    <div><h1>Pages</h1><p class="a-sub"><?= $counts['all_n'] ?> page<?= $counts['all_n'] === 1 ? '' : 's' ?><?= $counts['draft'] ? ' · ' . $counts['draft'] . ' not published' : '' ?> · Open a page to edit its text, sections and SEO.</p></div>
    <a class="btn btn-primary" href="<?= site_url('admin/pages/new') ?>"><i class="bi bi-plus-lg"></i> Add page</a>
</div>

<nav class="a-tabs" aria-label="Filter pages">
    <a class="<?= $tab === 'all' ? 'is-active' : '' ?>" href="<?= $tabUrl('') ?>">All <span class="tab-count"><?= $counts['all_n'] ?></span></a>
    <a class="<?= $tab === 'published' ? 'is-active' : '' ?>" href="<?= $tabUrl('published') ?>">Published <span class="tab-count"><?= $counts['published'] ?></span></a>
    <a class="<?= $tab === 'draft' ? 'is-active' : '' ?>" href="<?= $tabUrl('draft') ?>">Drafts <span class="tab-count"><?= $counts['draft'] ?></span></a>
</nav>

<a class="home-strip" href="<?= site_url('admin/home') ?>">
    <i class="bi bi-house" aria-hidden="true"></i>
    <span><span class="fw-semibold d-block">Home page</span><small class="text-secondary">Has its own editor for its sections, banners and featured content<?= ! empty($home['updated_at']) ? ' · Last updated ' . $date($home['updated_at']) : '' ?></small></span>
    <i class="bi bi-chevron-right ms-auto text-secondary" aria-hidden="true"></i>
</a>

<div class="panel">
    <form class="filters-bar" method="get" action="<?= site_url('admin/pages') ?>">
        <?php if ($show !== ''): ?><input type="hidden" name="show" value="<?= esc($show, 'attr') ?>"><?php endif ?>
        <div class="filters-bar__search grow"><i class="bi bi-search" aria-hidden="true"></i><input class="form-control" type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Search by title or address" aria-label="Search pages"></div>
        <button class="btn btn-light" type="submit">Search</button>
        <?php if ($q !== ''): ?><a class="btn btn-link btn-sm text-secondary" href="<?= site_url('admin/pages') . ($show !== '' ? '?show=' . rawurlencode($show) : '') ?>">Clear search</a><?php endif ?>
    </form>
    <?php if (! $rows): ?>
        <div class="empty"><i class="bi bi-file-earmark-text"></i><?= $q !== '' || $tab !== 'all' ? 'No pages match these filters.' : 'No pages yet.' ?></div>
    <?php else: ?>
    <div class="table-scroll"><table class="a-table">
        <thead><tr><th>Page</th><th>Layout</th><th>Sections</th><th>SEO</th><th>Updated</th><th>Status</th><th class="actions"><span class="visually-hidden">Actions</span></th></tr></thead>
        <tbody><?php foreach ($rows as $r): $edit = site_url('admin/pages/' . $r['id'] . '/edit'); $seo = trim((string) $r['meta_title']) !== '' && trim((string) $r['meta_description']) !== ''; ?><tr class="is-link<?= $r['is_published'] ? '' : ' is-muted' ?>" data-href="<?= $edit ?>">
            <td><a class="order-no" href="<?= $edit ?>"><?= esc($r['title']) ?></a><small class="d-block text-secondary">/<?= esc($r['slug']) ?></small></td>
            <td class="text-secondary"><?= esc($templates[$r['template']] ?? ucfirst($r['template'])) ?></td>
            <td><?php if ($r['section_count']): ?><?= (int) $r['shown_count'] ?> of <?= (int) $r['section_count'] ?> shown<?php else: ?><span class="text-secondary">No sections</span><?php endif ?></td>
            <td><?= $seo ? '<span class="badge-status badge-status--success">Set</span>' : '<span class="badge-status badge-status--warning">Missing</span>' ?></td>
            <td class="text-secondary text-nowrap"><?= $date($r['updated_at']) ?></td>
            <td><?= $r['is_published'] ? '<span class="badge-status badge-status--success">Published</span>' : '<span class="badge-status badge-status--secondary">Draft</span>' ?></td>
            <td class="actions">
                <?php if ($r['is_published']): ?><a class="btn-icon" href="<?= site_url($r['slug']) ?>" target="_blank" rel="noopener" title="View on website" aria-label="View <?= esc($r['title'], 'attr') ?> on website"><i class="bi bi-box-arrow-up-right"></i></a><?php endif ?>
                <a class="btn-icon" href="<?= $edit ?>" title="Edit" aria-label="Edit <?= esc($r['title'], 'attr') ?>"><i class="bi bi-pencil"></i></a>
                <?php if (! $r['is_system'] && $r['template'] === 'default'): ?>
                    <form class="d-inline" method="post" action="<?= site_url('admin/pages/' . $r['id'] . '/delete') ?>" data-confirm="Delete the page “<?= esc($r['title'], 'attr') ?>”?"><?= csrf_field() ?><button class="btn-icon danger" type="submit" title="Delete" aria-label="Delete <?= esc($r['title'], 'attr') ?>"><i class="bi bi-trash"></i></button></form>
                <?php endif ?>
            </td>
        </tr><?php endforeach ?></tbody>
    </table></div>
    <div class="table-foot">Showing <?= count($rows) ?> of <?= $counts['all_n'] ?></div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
