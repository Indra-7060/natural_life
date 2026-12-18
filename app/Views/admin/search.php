<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$icons = ['Products' => 'box-seam', 'Categories' => 'tags', 'Orders' => 'receipt', 'Customers' => 'people', 'Pages' => 'file-earmark-text', 'FAQs' => 'question-circle', 'Blog posts' => 'journal-text', 'Enquiries' => 'envelope'];
$total = array_sum(array_map('count', $results));
?>
<div class="a-head">
    <div><h1><?= $q !== '' ? 'Results for “' . esc($q) . '”' : 'Search' ?></h1>
    <?php if (mb_strlen($q) >= 2): ?><p class="a-sub"><?= $total ? $total . ' result' . ($total === 1 ? '' : 's') . ' in ' . count($results) . ' section' . (count($results) === 1 ? '' : 's') . ' · Showing up to 8 per section' : 'Searched products, categories, orders, customers, pages, FAQs, blog posts and enquiries' ?></p><?php endif ?></div>
</div>
<?php if (mb_strlen($q) < 2): ?>
    <div class="panel"><div class="empty"><i class="bi bi-search"></i>Type at least two characters in the search box at the top.</div></div>
<?php elseif (! $results): ?>
    <div class="panel"><div class="empty"><i class="bi bi-search"></i>Nothing found for “<?= esc($q) ?>”. Try a shorter word, an order number or an email address.</div></div>
<?php else: ?>
<div class="row g-4">
<?php foreach ($results as $group => $items): ?>
    <div class="col-xl-6">
        <div class="panel h-100">
            <div class="panel__head"><h2><i class="bi bi-<?= $icons[$group] ?? 'search' ?> me-2 text-secondary" aria-hidden="true"></i><?= esc($group) ?></h2><span class="text-secondary small"><?= count($items) ?></span></div>
            <table class="a-table"><tbody>
                <?php foreach ($items as [$label, $url, $meta]): ?><tr class="is-link" data-href="<?= esc($url, 'attr') ?>"><td><a class="order-no" href="<?= esc($url, 'attr') ?>"><?= esc($label) ?></a></td><td class="text-end text-secondary small text-nowrap"><?= esc($meta) ?></td><td class="actions" style="width:32px"><i class="bi bi-chevron-right text-secondary" aria-hidden="true"></i></td></tr><?php endforeach ?>
            </tbody></table>
        </div>
    </div>
<?php endforeach ?>
</div>
<?php endif ?>
<?= $this->endSection() ?>
