<?php $count = array_sum(array_column($lines, 'quantity')); ?>
<h1 class="bag-heading">Your bag <span aria-live="polite"><?= $count ?> <?= $count === 1 ? 'item' : 'items' ?></span></h1>
<?php if (!$lines): ?>
<div class="bag-empty">
  <div>
    <h2>Your bag is empty</h2>
    <p>Start with the kitchen staples.</p>
  </div>
  <a class="btn" href="/shop">Explore our products <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
</div>
<?php else: ?>
<div class="cart-layout">
  <ul aria-label="Items in your bag">
    <?php foreach ($lines as $line): $url = site_url('product/' . $line['slug']); ?>
    <li class="cart-item">
      <a class="cart-item__img" href="<?= esc($url) ?>"><img src="<?= media_url($line['image'], 'sm') ?>" width="110" height="110" alt="<?= esc($line['name']) ?>"></a>
      <div>
        <a class="cart-item__name" href="<?= esc($url) ?>"><?= esc($line['name']) ?></a>
        <p class="cart-item__meta"><?= esc($line['variation_label'] ?? '') ?> · <?= money($line['unit_price']) ?> each</p>
        <?php if (!$line['available']): ?><p>Currently unavailable</p><?php endif ?>
        <form class="cart-item__controls" method="post" action="/cart/update">
          <?= csrf_field() ?>
          <input type="hidden" name="item_id" value="<?= $line['id'] ?>">
          <div class="qty">
            <button type="submit" name="quantity" value="<?= $line['quantity']-1 ?>" aria-label="Decrease quantity" <?= $line['quantity']<=1?'disabled':'' ?>>−</button>
            <input type="number" min="1" max="20" aria-label="Quantity" value="<?= $line['quantity'] ?>" data-line-qty>
            <button type="submit" name="quantity" value="<?= $line['quantity']+1 ?>" aria-label="Increase quantity" <?= $line['quantity']>=20?'disabled':'' ?>>+</button>
          </div>
          <button class="cart-item__remove" formaction="/cart/remove">Remove</button>
        </form>
      </div>
      <p class="cart-item__total"><?= money($line['line_total']) ?></p>
    </li>
    <?php endforeach ?>
  </ul>
  <aside class="summary">
    <h2>Order summary</h2>
    <?php if ($totals['free_threshold'] > 0): ?>
    <div class="ship-meter">
      <div class="ship-meter__bar"><span style="width:<?= min(100,100*$totals['subtotal']/$totals['free_threshold']) ?>%"></span></div>
      <p><?= $totals['free_remaining'] > 0 ? 'Add '.money($totals['free_remaining']).' more to qualify for free shipping.' : 'Your order qualifies for free shipping.' ?></p>
    </div>
    <?php endif ?>
    <form class="field-inline" method="post" action="/cart/coupon<?= $totals['coupon_code'] ? '/remove' : '' ?>">
      <?= csrf_field() ?>
      <input name="code" aria-label="Coupon code" placeholder="Coupon code" value="<?= esc($totals['coupon_code'] ?? '') ?>" <?= $totals['coupon_code']?'readonly':'required' ?>>
      <button class="btn btn--sm"><?= $totals['coupon_code']?'Remove':'Apply' ?></button>
    </form>
    <dl>
      <div><dt>Subtotal</dt><dd><?= money($totals['subtotal']) ?></dd></div>
      <?php if ($totals['discount']): ?><div><dt>Discount</dt><dd>−<?= money($totals['discount']) ?></dd></div><?php endif ?>
      <div><dt>Shipping</dt><dd><?= $totals['shipping'] ? money($totals['shipping']) : 'Free' ?></dd></div>
      <div class="summary__total"><dt>Total</dt><dd><?= money($totals['total']) ?></dd></div>
    </dl>
    <a href="/checkout" class="btn btn--block" style="margin-top:1.6rem">Proceed to checkout <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    <p class="muted" style="font-size:.8rem;margin-top:1rem;text-align:center">Taxes included where applicable.</p>
    <p style="text-align:center;margin-top:1rem"><a class="link-arrow" href="/shop" style="font-size:.88rem">Continue shopping</a></p>
  </aside>
</div>
<?php endif ?>
