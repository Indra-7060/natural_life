
    <section class="page-hero" data-hero>
      <div class="container">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li><a href="/">Home</a></li><li aria-current="page">Shop</li></ol></nav>
        <p class="eyebrow" data-reveal>The Sugarlif range</p>
        <h1 data-split style="margin-top:1rem">Everything for a <em>thoughtful kitchen.</em></h1>
        <p class="lead" data-reveal>Low GI sugar, jaggery and whole wheat atta, forest honey and traditional sweets. Free shipping on orders of ₹500 or more.</p>

      </div>
    </section>
    <section class="section section--tight">
      <div class="container shop-layout" data-shop data-original-category="<?= esc($filters['category'] ?? '') ?>" data-original-name="<?= esc($category['name'] ?? '') ?>" data-original-description="<?= esc(strip_tags($category['description'] ?? '')) ?>" data-default-cat="all">
        <aside class="filters" aria-label="Filter products">
          <div><h2>Category</h2><ul class="filters__list"><li><button type="button" data-filter="all" aria-pressed="false">All products<small>7</small></button></li><li><button type="button" data-filter="sweeteners" aria-pressed="false">Low GI Sugar &amp; Jaggery<small>3</small></button></li><li><button type="button" data-filter="flour" aria-pressed="false">Low GI Wheat Flour<small>1</small></button></li><li><button type="button" data-filter="honey" aria-pressed="false">Honey<small>1</small></button></li><li><button type="button" data-filter="sweets" aria-pressed="false">Traditional Sweets<small>2</small></button></li></ul></div>
          <div class="callout" style="background:var(--sage-soft);color:var(--forest);grid-template-columns:auto 1fr"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7.5" cy="17.5" r="1.7"/><circle cx="17.5" cy="17.5" r="1.7"/></svg><p>Free shipping on orders of ₹500 or more.</p></div>
        </aside>
        <div>
          <div class="shop-toolbar">
              <p data-shop-count aria-live="polite"></p>
              <label><span class="sr-only">Sort products</span>
                <select class="select" data-shop-sort>
                  <option value="featured">Featured</option>
                  <option value="price-asc">Price: low to high</option>
                  <option value="price-desc">Price: high to low</option>
                  <option value="name">Name: A to Z</option>
                </select>
              </label>
            </div>
          <div class="product-grid product-grid--3" data-shop-grid data-stagger>
          <?php foreach ($catalogue as $entry):
              if (isset($matchingIds) && !in_array($entry['productId'], $matchingIds, true)) continue; ?>
            <?= view('design/card', ['entry' => $entry, 'order' => $entry['order'], 'homeCard' => false]) ?>
          <?php endforeach ?>
          <p class="empty-state" hidden>No products in this category yet.</p>
          </div>
        </div>
      </div>
    </section>
    <section class="section section--tight">
      <div class="container"><div class="cta-band on-dark" data-reveal><div class="stack"><h2 class="h3" style="font-size:var(--step-3)">New to Low GI?</h2><p class="lead">Start with a five-minute read on what the glycemic index means and how Sugarlif approaches it.</p></div><a class="btn btn--light" href="/glycemic-index">Read the science <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div></div>
    </section>
    <section class="section section--tight" aria-labelledby="newsletter-title">
      <div class="container">
        <div class="newsletter" data-reveal>
          <div class="stack">
            <p class="eyebrow">The Sugarlif letter</p>
            <h2 id="newsletter-title" class="h2">Stay inspired. Eat better. <em>Live better.</em></h2>
          </div>
          <div>
            <p class="muted">Seasonal recipes, kitchen ideas and plain-spoken notes on Low GI eating. Occasional, never noisy.</p>
            <form data-form action="/newsletter/subscribe" method="post" data-success="Thank you. You're on the list." style="margin-top:1.4rem">
            <?= csrf_field() ?><input type="text" name="website" tabindex="-1" autocomplete="off" hidden>
              <div class="field-inline">
                <label class="sr-only" for="nl-email">Email address</label>
                <input id="nl-email" name="email" type="email" required placeholder="Your email address" autocomplete="email">
                <button class="btn" type="submit">Subscribe <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
              </div>
            </form>
            <p class="form-msg" role="status" aria-live="polite"></p>
          </div>
        </div>
      </div>
    </section>
