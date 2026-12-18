<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$isHome = $page && $page['slug'] === 'home';
$v      = static fn (string $f, $d = '') => old($f) ?? ($page[$f] ?? $d);
$simple = ! $page || in_array($page['template'], ['default', 'legal', 'contact'], true);
?>
<?php
$shownN   = count(array_filter($sections, static fn ($x) => $x['is_active']));
$homeLinks = $homeLinks ?? [];
?>
<div class="a-head">
    <div>
        <?php if (! $isHome): ?><a class="a-back" href="<?= site_url('admin/pages') ?>"><i class="bi bi-arrow-left"></i> Pages</a><?php endif ?>
        <div class="d-flex flex-wrap align-items-center gap-2<?= $isHome ? '' : ' mt-1' ?>">
            <h1><?= $isHome ? 'Home page' : ($page ? esc($page['title']) : 'Add page') ?></h1>
            <?php if ($page && ! $isHome): ?><?= $page['is_published'] ? '<span class="badge-status badge-status--success">Published</span>' : '<span class="badge-status badge-status--secondary">Draft</span>' ?><?php endif ?>
        </div>
        <p class="a-sub"><?php if ($page): ?><?= $sections ? count($sections) . ' section' . (count($sections) === 1 ? '' : 's') . ' · ' . $shownN . ' shown' : esc($templates[$page['template']] ?? ucfirst($page['template'])) . ' layout' ?><?= ! empty($page['updated_at']) ? ' · Last updated ' . date('j M Y, g:i a', strtotime((string) $page['updated_at'])) : '' ?><?php else: ?>Fields marked * are required.<?php endif ?></p>
    </div>
    <?php if ($page): ?><a class="btn btn-light" href="<?= site_url($isHome ? '/' : $page['slug']) ?>" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> View page</a><?php endif ?>
</div>

<?php if ($isHome): ?><div class="row g-4"><div class="col-xl-8"><?php endif ?>
<?php if ($page && $sections): ?>
<div class="panel mb-4" id="sections">
    <div class="panel__head"><h2>Page sections</h2><span class="text-secondary small">Top to bottom, as on the page. Hidden sections are skipped.</span></div>
    <div class="table-scroll"><table class="a-table">
        <thead><tr><th style="width:52px">#</th><th>Section</th><th>Contains</th><th class="text-center">Shown</th><th class="actions"><span class="visually-hidden">Edit</span></th></tr></thead>
        <tbody><?php foreach ($sections as $i => $s): $n = count(section_items($s)); $url = site_url('admin/pages/sections/' . $s['id'] . '/edit'); ?><tr class="is-link<?= $s['is_active'] ? '' : ' is-muted' ?>" data-href="<?= $url ?>">
            <td><span class="step-no"><?= $i + 1 ?></span></td>
            <td><a class="order-no" href="<?= $url ?>"><?= esc($s['admin_label']) ?></a><small class="d-block text-secondary"><?= esc(plain((string) $s['heading'], 70)) ?: 'No heading' ?></small></td>
            <td><div class="chips"><?php foreach (array_filter([$s['body'] ? 'Text' : '', $s['image'] ? 'Image' : '', $n ? $n . ' rows' : '', $s['cta_label'] ? 'Button' : '']) as $chip): ?><span class="chip"><?= $chip ?></span><?php endforeach ?></div></td>
            <td class="text-center"><form method="post" action="<?= site_url('admin/pages/sections/' . $s['id'] . '/toggle') ?>"><?= csrf_field() ?><button class="switch-btn" type="submit" aria-label="Show or hide <?= esc($s['admin_label'], 'attr') ?>" aria-pressed="<?= $s['is_active'] ? 'true' : 'false' ?>"><span class="switch <?= $s['is_active'] ? 'on' : '' ?>"></span></button></form></td>
            <td class="actions"><a class="btn-icon" href="<?= $url ?>" title="Edit section" aria-label="Edit <?= esc($s['admin_label'], 'attr') ?>"><i class="bi bi-pencil"></i></a></td>
        </tr><?php endforeach ?></tbody>
    </table></div>
</div>
<?php endif ?>
<?php if ($isHome): ?></div><div class="col-xl-4">
    <div class="panel">
        <div class="panel__head"><h2>Also on the home page</h2></div>
        <div class="link-list">
            <?php foreach ($homeLinks as [$label, $path, $icon, $meta]): ?>
                <a href="<?= site_url($path) ?>"><i class="bi bi-<?= $icon ?>" aria-hidden="true"></i><span><span class="fw-semibold d-block"><?= esc($label) ?></span><small class="text-secondary"><?= esc($meta) ?></small></span><i class="bi bi-chevron-right ms-auto text-secondary" aria-hidden="true"></i></a>
            <?php endforeach ?>
        </div>
    </div>
<?php endif ?>

<form class="panel" method="post" action="<?= site_url('admin/pages' . ($page ? '/' . $page['id'] : '')) ?>" enctype="multipart/form-data" data-guard novalidate>
    <?= csrf_field() ?>
    <div class="panel__head"><h2><?= $isHome ? 'Search &amp; sharing' : 'Page details' ?></h2></div>
    <div class="panel__body"><div class="row g-3">
        <div class="<?= $isHome ? 'col-12' : 'col-md-6' ?>"><label class="form-label" for="title">Page title *</label><input class="form-control" id="title" name="title" value="<?= esc((string) $v('title'), 'attr') ?>" required maxlength="190"></div>
        <?php if (! $page): ?>
            <div class="col-md-3"><label class="form-label" for="slug">URL slug</label><input class="form-control" id="slug" name="slug" value="<?= esc((string) old('slug', ''), 'attr') ?>"><div class="form-text">Leave blank to use the title.</div></div>
            <div class="col-md-3"><label class="form-label" for="template">Layout</label><select class="form-select" id="template" name="template"><?php foreach ($templates as $k => $l): ?><option value="<?= $k ?>"><?= esc($l) ?></option><?php endforeach ?></select></div>
        <?php elseif (! $isHome): ?>
            <div class="col-md-3"><label class="form-label">Address</label><input class="form-control" value="/<?= esc($isHome ? '' : $page['slug'], 'attr') ?>" disabled><div class="form-text">Kept fixed so existing links keep working.</div></div>
            <div class="col-md-3"><label class="form-label">Layout</label><input class="form-control" value="<?= esc($templates[$page['template']] ?? ucfirst($page['template']), 'attr') ?>" disabled></div>
        <?php endif ?>
        <?php if (! $isHome): ?>
            <div class="col-md-6"><label class="form-label" for="eyebrow">Small label above the heading</label><input class="form-control" id="eyebrow" name="eyebrow" value="<?= esc((string) $v('eyebrow'), 'attr') ?>" maxlength="120"></div>
            <div class="col-md-6"><label class="form-label" for="intro">Main heading / introduction</label><input class="form-control" id="intro" name="intro" value="<?= esc((string) $v('intro'), 'attr') ?>"><div class="form-text">Shown as the large heading at the top of the page.</div></div>
            <?php if ($simple): ?><div class="col-12"><label class="form-label">Page text</label><?= view('admin/partials/rte', ['name' => 'body', 'value' => $v('body'), 'label' => 'Page text']) ?></div>
            <?php else: ?><textarea name="body" hidden><?= esc((string) $v('body')) ?></textarea><?php endif ?>
            <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" <?= (old('title') !== null ? old('is_published') : ($page['is_published'] ?? 1)) ? 'checked' : '' ?>><label class="form-check-label" for="is_published">Published (visible on the website)</label></div></div>
        <?php endif ?>
        <?php if (! $isHome): ?><div class="col-12"><div class="form-section">Search engines (SEO)</div></div><?php endif ?>
        <div class="col-12"><label class="form-label" for="meta_title">SEO title</label><input class="form-control" id="meta_title" name="meta_title" value="<?= esc((string) $v('meta_title'), 'attr') ?>" maxlength="190"><div class="form-text"><span data-count-for="meta_title"></span> · aim for 50–60</div></div>
        <div class="col-12"><label class="form-label" for="meta_description">SEO description</label><textarea class="form-control" id="meta_description" name="meta_description" rows="2" maxlength="320"><?= esc((string) $v('meta_description')) ?></textarea><div class="form-text"><span data-count-for="meta_description"></span> · aim for 140–160</div></div>
        <div class="<?= $isHome ? 'col-12' : 'col-md-6' ?>"><?= view('admin/partials/image_field', ['name' => 'og_image', 'value' => $v('og_image'), 'label' => 'Social sharing image', 'help' => 'Optional. Choose from the media library.']) ?></div>
    </div></div>
    <div class="form-foot"><button class="btn btn-primary" type="submit"><i class="bi bi-check-lg"></i> <?= $page ? 'Save changes' : 'Create page' ?></button><?php if (! $isHome): ?><a class="btn btn-light" href="<?= site_url('admin/pages') ?>">Cancel</a><?php endif ?></div>
</form>
<?php if ($isHome): ?></div></div><?php endif ?>
<?= $this->endSection() ?>
