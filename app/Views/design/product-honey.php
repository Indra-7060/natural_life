
    <section class="section section--tight" style="padding-top:2rem">
      <div class="container">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li><a href="/">Home</a></li><li><a href="/shop">Shop</a></li><li><a href="/product-category?cat=honey">Honey</a></li><li aria-current="page">Honey</li></ol></nav>
        <div class="pdp" data-hero>
          <div class="gallery" data-gallery>
            <div class="gallery__thumbs"><button class="gallery__thumb" type="button" data-gallery-thumb data-full="/uploads/media/original/products/honey.png" data-alt="Sugarlif Honey, image 1" aria-current="true" aria-label="Show image 1 of 5"><img src="/uploads/media/original/products/honey.png" alt="" width="84" height="84" loading="lazy"></button><button class="gallery__thumb" type="button" data-gallery-thumb data-full="/uploads/media/original/products/frame-1000004798.png" data-alt="Sugarlif Honey, image 2" aria-label="Show image 2 of 5"><img src="/uploads/media/original/products/frame-1000004798.png" alt="" width="84" height="84" loading="lazy"></button><button class="gallery__thumb" type="button" data-gallery-thumb data-full="/uploads/media/original/products/img-5-1.png" data-alt="Sugarlif Honey, image 3" aria-label="Show image 3 of 5"><img src="/uploads/media/original/products/img-5-1.png" alt="" width="84" height="84" loading="lazy"></button><button class="gallery__thumb" type="button" data-gallery-thumb data-full="/uploads/media/original/products/product-image-3.png" data-alt="Sugarlif Honey, image 4" aria-label="Show image 4 of 5"><img src="/uploads/media/original/products/product-image-3.png" alt="" width="84" height="84" loading="lazy"></button><button class="gallery__thumb" type="button" data-gallery-thumb data-full="/uploads/media/original/products/img-4.png" data-alt="Sugarlif Honey, image 5" aria-label="Show image 5 of 5"><img src="/uploads/media/original/products/img-4.png" alt="" width="84" height="84" loading="lazy"></button></div>
            <div class="gallery__stage"><img data-gallery-stage src="/uploads/media/original/products/honey.png" alt="Sugarlif Honey pack" width="900" height="900" fetchpriority="high"></div>
          </div>
          <div class="pdp__info" data-product-form="honey">
            <p class="eyebrow" data-reveal>Honey</p>
            <h1 data-split>Honey</h1>
            <p class="pdp__price" data-reveal><span data-variant-price><?= money($detail['variants'][0]['price']) ?></span> <small class="muted" style="font-family:var(--font-body);font-size:.85rem" data-variant-note>500 g pack</small></p>
            <p class="lead" data-reveal>A 500 g jar of forest honey that Sugarlif describes as unprocessed, unpasteurised and unadulterated. Spoon it over breakfast or stir it into tea, warm milk and smoothies.</p>
            <div data-reveal><input type="radio" name="variant" value="500 g" checked hidden><p class="muted">Pack size: <strong style="color:var(--forest-deep)">500 g</strong></p></div>
            <div data-reveal><div class="buy-row">
              <div class="qty" data-qty><button type="button" data-step="-1" aria-label="Decrease quantity">−</button><input type="number" name="qty" value="1" min="1" max="20" aria-label="Quantity"><button type="button" data-step="1" aria-label="Increase quantity">+</button></div>
              <button class="btn" type="button" data-add-to-cart="honey">Add to cart <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/></svg></button>
              <button class="wish-btn" type="button" data-wish="honey" aria-pressed="false" aria-label="Save Honey to wishlist" style="position:static;border:1px solid var(--line);width:52px;height:52px"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.6a4.3 4.3 0 0 1 7.5 2.7c0 5.6-7.5 10.2-7.5 10.2z"/></svg></button>
            </div></div>
            <ul class="assurances" data-reveal>
              <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7.5" cy="17.5" r="1.7"/><circle cx="17.5" cy="17.5" r="1.7"/></svg><span>Free shipping on orders of ₹500 or more</span></li>
              <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 19c0-8 5-13 15-14-1 10-6 15-14 15"/><path d="M5 19c3-5 6-8 10-10"/></svg><span>Made at a dedicated facility in Maharashtra</span></li>
              <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 11h18a9 9 0 0 1-18 0z"/><path d="M8 20h8M9 4c0 1.5 1.5 1.5 1.5 3M13.5 4c0 1.5 1.5 1.5 1.5 3"/></svg><span>Cook with it exactly as you do today</span></li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--tight bg-paper">
      <div class="container container--narrow" data-tabs>
        <div class="tabs__list" role="tablist" aria-label="Product information">
          <button class="tabs__tab" role="tab" id="tab-desc" aria-controls="panel-desc" aria-selected="true">Description</button>
          <button class="tabs__tab" role="tab" id="tab-ing" aria-controls="panel-ing" aria-selected="false" tabindex="-1">Ingredients &amp; nutrition</button>
          <button class="tabs__tab" role="tab" id="tab-use" aria-controls="panel-use" aria-selected="false" tabindex="-1">How to use</button>
          <button class="tabs__tab" role="tab" id="tab-rev" aria-controls="panel-rev" aria-selected="false" tabindex="-1">Reviews</button>
        </div>
        <div class="tabs__panel" role="tabpanel" id="panel-desc" aria-labelledby="tab-desc" tabindex="0">
          <div class="prose"><p>Sugarlif Honey is a wildflower forest honey with a floral sweetness. It is vegetarian and comes in a 500 g jar.</p></div>
          <h2 class="h4" style="margin:2rem 0 1.2rem">What to know</h2>
          <ul class="benefit-list"><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Forest (wildflower) honey</span></li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Unprocessed, unpasteurised and unadulterated, according to Sugarlif</span></li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>A natural sweetener for drinks and cooking</span></li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>500 g jar · vegetarian</span></li></ul>
        </div>
        <div class="tabs__panel" role="tabpanel" id="panel-ing" aria-labelledby="tab-ing" tabindex="0" hidden>
          <ul class="ingredient-list"><li>Honey</li></ul><table class="fact-table" style="margin-top:1.5rem"><caption class="sr-only">Product facts</caption><tbody><tr><th scope="row">Net weight</th><td>500 g</td></tr><tr><th scope="row">Honey type</th><td>Wildflower / forest</td></tr><tr><th scope="row">Diet type</th><td>Vegetarian</td></tr><tr><th scope="row">Pack dimensions</th><td>14.4 × 9.2 × 9.2 cm</td></tr></tbody></table><p class="note" style="margin-top:1.5rem">A nutrition table for this product is not published on the current Sugarlif website.</p>
        </div>
        <div class="tabs__panel" role="tabpanel" id="panel-use" aria-labelledby="tab-use" tabindex="0" hidden>
          <div class="prose"><ul><li>Drizzle over toast, fruit, curd or porridge.</li><li>Stir into tea, warm milk, smoothies and shakes.</li><li>Honey can crystallise naturally. Stand the jar in warm water to loosen it.</li></ul></div>
        </div>
        <div class="tabs__panel" role="tabpanel" id="panel-rev" aria-labelledby="tab-rev" tabindex="0" hidden>
          <p class="muted">There are no reviews for this product on the Sugarlif store yet.</p>
        </div>
        <div style="margin-top:2.5rem"><div class="callout" role="note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.6v.1"/></svg><p><strong>Sugarlif products are foods, not medicines.</strong> They are not intended to diagnose, treat, cure or prevent any disease. If you are managing diabetes or another health condition, talk to your doctor before changing your diet.</p></div></div>
      </div>
    </section>

    <section class="section" aria-labelledby="related-title">
      <div class="container">
        <div class="section-head"><div><p class="eyebrow" data-reveal>Goes well with</p><h2 id="related-title" class="h2" data-split style="font-size:var(--step-3)">You may also like</h2></div></div>
        <div class="product-grid" data-stagger>
          <?= view('design/card', ['entry' => $catalogue['low-gi-sugar'] ?? null, 'order' => 0, 'homeCard' => false]) ?>
          <?= view('design/card', ['entry' => $catalogue['low-gi-sugar-sachets'] ?? null, 'order' => 1, 'homeCard' => false]) ?>
          <?= view('design/card', ['entry' => $catalogue['low-gi-jaggery'] ?? null, 'order' => 2, 'homeCard' => false]) ?>
          <?= view('design/card', ['entry' => $catalogue['low-gi-atta'] ?? null, 'order' => 3, 'homeCard' => false]) ?>
        </div>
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
