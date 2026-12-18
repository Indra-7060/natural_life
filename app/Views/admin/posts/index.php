<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$tab    = in_array($show, ['live', 'scheduled', 'draft'], true) ? $show : 'all';
$tabUrl = static function (array $set) use ($q, $cat): string {
    $query = array_filter(array_merge(['q' => $q, 'category' => $cat ?: ''], $set), static fn ($v) => $v !== '' && $v !== null);

    return site_url('admin/posts') . ($query ? '?' . http_build_query($query) : '');
};
$filtered = $q !== '' || $cat;
?>
<div class="a-head">
    <div><h1>Blog posts</h1><p class="a-sub"><?= $counts['all_n'] ?> post<?= $counts['all_n'] === 1 ? '' : 's' ?> · <?= $counts['live'] ?> on the <a href="<?= site_url('blog') ?>" target="_blank" rel="noopener">blog</a><?= $counts['scheduled'] ? ' · ' . $counts['scheduled'] . ' scheduled' : '' ?><?= $counts['draft'] ? ' · ' . $counts['draft'] . ' draft' . ($counts['draft'] === 1 ? '' : 's') : '' ?></p></div>
    <a class="btn btn-primary" href="<?= site_url('admin/posts/new') ?>"><i class="bi bi-plus-lg"></i> Write a post</a>
</div>

<nav class="a-tabs" aria-label="Filter posts">
    <a class="<?= $tab === 'all' ? 'is-active' : '' ?>" href="<?= $tabUrl(['show' => '']) ?>">All <span class="tab-count"><?= $counts['all_n'] ?></span></a>
    <a class="<?= $tab === 'live' ? 'is-active' : '' ?>" href="<?= $tabUrl(['show' => 'live']) ?>">Published <span class="tab-count"><?= $counts['live'] ?></span></a>
    <a class="<?= $tab === 'scheduled' ? 'is-active' : '' ?>" href="<?= $tabUrl(['show' => 'scheduled']) ?>">Scheduled <span class="tab-count"><?= $counts['scheduled'] ?></span></a>
    <a class="<?= $tab === 'draft' ? 'is-active' : '' ?>" href="<?= $tabUrl(['show' => 'draft']) ?>">Drafts <span class="tab-count"><?= $counts['draft'] ?></span></a>
</nav>

<div class="panel">
    <form class="filters-bar" method="get" action="<?= site_url('admin/posts') ?>">
        <?php if ($show !== ''): ?><input type="hidden" name="show" value="<?= esc($show, 'attr') ?>"><?php endif ?>
        <div class="filters-bar__search grow"><i class="bi bi-search" aria-hidden="true"></i><input class="form-control" type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Search by title, summary or author" aria-label="Search posts"></div>
        <?php if (count($categories) > 1): ?><select class="form-select" name="category" aria-label="Category" data-autosubmit><option value="">All categories</option>
            <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $cat === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach ?></select><?php endif ?>
        <button class="btn btn-light" type="submit">Search</button>
        <?php if ($filtered): ?><a class="btn btn-link btn-sm text-secondary" href="<?= $tabUrl(['q' => '', 'category' => '']) ?>">Clear search</a><?php endif ?>
    </form>
    <?php if (! $rows): ?>
        <div class="empty"><i class="bi bi-journal-text"></i><?= $filtered || $tab !== 'all' ? 'No posts match these filters.' : 'No posts yet. Write your first post.' ?></div>
    <?php else: ?>
    <div class="table-scroll"><table class="a-table">
        <thead><tr><th style="width:64px"></th><th>Post</th><th>Category</th><th>Date</th><th>SEO</th><th>Status</th><th class="text-center">Published</th><th class="actions"><span class="visually-hidden">Actions</span></th></tr></thead>
        <tbody><?php foreach ($rows as $p):
            $edit  = site_url('admin/posts/' . $p['id'] . '/edit');
            $state = ! $p['is_published'] ? 'draft' : ($p['published_at'] > $now ? 'scheduled' : 'live');
        ?><tr class="is-link<?= $state === 'draft' ? ' is-muted' : '' ?>" data-href="<?= $edit ?>">
            <td><?php if ($p['image']): ?><img class="thumb" src="<?= media_url($p['image'], 'sm') ?>" alt="" loading="lazy"><?php else: ?><span class="thumb thumb--empty" aria-hidden="true"><i class="bi bi-image"></i></span><?php endif ?></td>
            <td style="min-width:260px"><a class="order-no" href="<?= $edit ?>"><?= esc($p['title']) ?></a><small class="d-block text-secondary">/blog/<?= esc($p['slug']) ?><?= $p['author_name'] ? ' · by ' . esc($p['author_name']) : '' ?></small></td>
            <td class="text-secondary"><?= esc($p['category_name'] ?? '—') ?></td>
            <td class="text-nowrap"><?= $p['published_at'] ? date('j M Y', strtotime((string) $p['published_at'])) : '—' ?></td>
            <td><?= trim((string) $p['meta_description']) !== '' || trim((string) $p['excerpt']) !== '' ? '<span class="badge-status badge-status--success">Set</span>' : '<span class="badge-status badge-status--warning">Missing</span>' ?></td>
            <td><?= ['live' => '<span class="badge-status badge-status--success">Published</span>', 'scheduled' => '<span class="badge-status badge-status--info">Scheduled</span>', 'draft' => '<span class="badge-status badge-status--secondary">Draft</span>'][$state] ?></td>
            <td class="text-center"><form method="post" action="<?= site_url('admin/posts/' . $p['id'] . '/toggle/is_published') ?>"><?= csrf_field() ?><button class="switch-btn" type="submit" aria-label="<?= $p['is_published'] ? 'Unpublish' : 'Publish' ?> <?= esc($p['title'], 'attr') ?>" aria-pressed="<?= $p['is_published'] ? 'true' : 'false' ?>"><span class="switch <?= $p['is_published'] ? 'on' : '' ?>"></span></button></form></td>
            <td class="actions">
                <?php if ($state === 'live'): ?><a class="btn-icon" href="<?= site_url('blog/' . $p['slug']) ?>" target="_blank" rel="noopener" title="View on website" aria-label="View <?= esc($p['title'], 'attr') ?> on website"><i class="bi bi-box-arrow-up-right"></i></a><?php endif ?>
                <a class="btn-icon" href="<?= $edit ?>" title="Edit" aria-label="Edit <?= esc($p['title'], 'attr') ?>"><i class="bi bi-pencil"></i></a>
                <form class="d-inline" method="post" action="<?= site_url('admin/posts/' . $p['id'] . '/delete') ?>" data-confirm="Delete the post “<?= esc($p['title'], 'attr') ?>”? This cannot be undone."><?= csrf_field() ?><button class="btn-icon danger" type="submit" title="Delete" aria-label="Delete <?= esc($p['title'], 'attr') ?>"><i class="bi bi-trash"></i></button></form>
            </td>
        </tr><?php endforeach ?></tbody>
    </table></div>
    <div class="table-foot">Showing <?= count($rows) ?> of <?= $found ?></div>
    <?= $pager->links('admin', 'admin') ?>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
