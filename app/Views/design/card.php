<?php
if (!$entry) return;
$packs = $entry['variants'];
$first = array_values(array_filter($packs, static fn($p) => $p['available']))[0] ?? $packs[0];
$price = min(array_column($packs, 'price'));
$tag = $entry['inStock'] ? ($first['was'] ? 'Offer' : ($entry['tag'] ?? '')) : 'Out of stock';
?>
<article class="product-card" data-product-card <?= $homeCard ? 'data-home-product="' . esc($entry['id']) . '"' : '' ?>
         data-cat="<?= esc($entry['cat']) ?>" data-category="<?= esc($entry['sourceCategory']) ?>" data-price="<?= $price ?>" data-name="<?= esc($entry['name']) ?>" data-order="<?= $order ?>">
  <div class="product-card__media">
    <?php if ($homeCard): ?>
      <div class="product-card__flags"><span class="tag tag--honey" data-home-offer hidden></span><span class="tag tag--terra" data-home-out hidden>Out of stock</span></div>
    <?php elseif ($tag): ?>
      <div class="product-card__flags"><span class="tag <?= !$entry['inStock'] ? 'tag--terra' : ($tag === 'Family favourite' ? '' : 'tag--honey') ?>"><?= esc($tag) ?></span></div>
    <?php endif ?>
    <button class="wish-btn" type="button" data-wish="<?= esc($entry['id']) ?>" aria-pressed="false" aria-label="Save <?= esc($entry['name']) ?> to wishlist"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.6a4.3 4.3 0 0 1 7.5 2.7c0 5.6-7.5 10.2-7.5 10.2z"/></svg></button>
    <img src="<?= esc($entry['photo'] ?? $entry['image']) ?>" alt="<?= esc($entry['name']) ?>" width="600" height="600" loading="lazy" decoding="async">
  </div>
  <div class="product-card__body">
    <p class="product-card__cat"><?= esc($entry['category']) ?></p>
    <h3 class="product-card__name"><a href="<?= esc($entry['url']) ?>"><?= esc($entry['name']) ?></a></h3>
    <p class="product-card__desc"><?= esc(($homeCard ? ($entry['homeDesc'] ?? null) : null) ?? $entry['desc'] ?? $entry['keywords']) ?></p>
    <div class="product-card__foot">
      <p class="price"><span data-home-price><?php if (count($packs)>1): ?><small>From</small> <?php elseif ($first['was']): ?><del><?= money($first['was']) ?></del><?php endif ?><?= money($price) ?></span>
        <?php if (count($packs)===1 || $homeCard): ?><small data-home-packs>/ <?= esc($first['label']) ?></small><?php endif ?>
      </p>
    </div>
    <div class="product-card__actions">
      <a class="btn btn--ghost btn--sm" href="<?= esc($entry['url']) ?>">View product</a>
      <button class="btn btn--sm" type="button" data-add-to-cart="<?= esc($entry['id']) ?>" data-variant="<?= esc($first['label']) ?>" <?= $entry['inStock']?'':'disabled' ?>><?= $entry['inStock'] ? ($homeCard ? 'Add to Cart' : 'Add to cart') : 'Out of stock' ?><?php if ($homeCard && count($packs)>1): ?><span class="sr-only">: <?= esc($first['label']) ?> pack</span><?php endif ?></button>
    </div>
  </div>
</article>
