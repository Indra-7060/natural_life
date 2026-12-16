
    <section class="page-hero" data-hero>
      <div class="container">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li><a href="/">Home</a></li><li><a href="/shop">Shop</a></li><li aria-current="page">Category</li></ol></nav>
        <p class="eyebrow" data-reveal>Shop by category</p>
        <h1 style="margin-top:1rem" data-cat-title>Low GI Sugar &amp; Jaggery</h1>
        <p class="lead" data-cat-intro>Cane sugar and jaggery made with Sugarlif&#x27;s Low GI process. Use them exactly as you use the regular kind.</p>
        <div class="cat-tiles" style="margin-top:2.5rem" data-reveal><a class="cat-tile" href="/product-category?cat=sweeteners" data-filter="sweeteners"><strong>Low GI Sugar &amp; Jaggery</strong><span>3 products</span></a><a class="cat-tile" href="/product-category?cat=flour" data-filter="flour"><strong>Low GI Wheat Flour</strong><span>1 products</span></a><a class="cat-tile" href="/product-category?cat=honey" data-filter="honey"><strong>Honey</strong><span>1 products</span></a><a class="cat-tile" href="/product-category?cat=sweets" data-filter="sweets"><strong>Traditional Sweets</strong><span>2 products</span></a></div>
      </div>
    </section>
    <section class="section section--tight">
      <div class="container" data-shop data-original-category="<?= esc($filters['category'] ?? '') ?>" data-original-name="<?= esc($category['name'] ?? '') ?>" data-original-description="<?= esc(strip_tags($category['description'] ?? '')) ?>" data-default-cat="sweeteners">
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
        <div class="product-grid" data-shop-grid>
          <?php foreach ($catalogue as $entry):
              if (isset($matchingIds) && !in_array($entry['productId'], $matchingIds, true)) continue; ?>
            <?= view('design/card', ['entry' => $entry, 'order' => $entry['order'], 'homeCard' => false]) ?>
          <?php endforeach ?>
          <p class="empty-state" hidden>No products in this category yet.</p>
        </div>
        <p style="margin-top:2.5rem"><a class="link-arrow" href="/shop">View all products <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></p>
      </div>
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
