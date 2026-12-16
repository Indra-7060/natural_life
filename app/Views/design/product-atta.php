
    <section class="section section--tight" style="padding-top:2rem">
      <div class="container">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li><a href="/">Home</a></li><li><a href="/shop">Shop</a></li><li><a href="/product-category?cat=flour">Low GI Wheat Flour</a></li><li aria-current="page">Low GI Wheat Flour (Atta)</li></ol></nav>
        <div class="pdp" data-hero>
          <div class="gallery" data-gallery>
            <div class="gallery__thumbs"><button class="gallery__thumb" type="button" data-gallery-thumb data-full="/uploads/media/original/products/atta.png" data-alt="Sugarlif Low GI Wheat Flour (Atta), image 1" aria-current="true" aria-label="Show image 1 of 3"><img src="/uploads/media/original/products/atta.png" alt="" width="84" height="84" loading="lazy"></button><button class="gallery__thumb" type="button" data-gallery-thumb data-full="/uploads/media/original/products/whole-wheat-flour-pack-of-3.jpeg" data-alt="Sugarlif Low GI Wheat Flour (Atta), image 2" aria-label="Show image 2 of 3"><img src="/uploads/media/original/products/whole-wheat-flour-pack-of-3.jpeg" alt="" width="84" height="84" loading="lazy"></button><button class="gallery__thumb" type="button" data-gallery-thumb data-full="/uploads/media/original/products/wheat-flour-pack-back.jpeg" data-alt="Sugarlif Low GI Wheat Flour (Atta), image 3" aria-label="Show image 3 of 3"><img src="/uploads/media/original/products/wheat-flour-pack-back.jpeg" alt="" width="84" height="84" loading="lazy"></button></div>
            <div class="gallery__stage"><img data-gallery-stage src="/uploads/media/original/products/atta.png" alt="Sugarlif Low GI Wheat Flour (Atta) pack" width="900" height="900" fetchpriority="high"></div>
          </div>
          <div class="pdp__info" data-product-form="low-gi-atta">
            <p class="eyebrow" data-reveal>Low GI Wheat Flour</p>
            <h1 data-split>Low GI Wheat Flour (Atta)</h1>
            <p class="pdp__price" data-reveal><span data-variant-price><?= money($detail['variants'][0]['price']) ?></span> <small class="muted" style="font-family:var(--font-body);font-size:.85rem" data-variant-note>3 kg pack</small></p>
            <p class="lead" data-reveal>Finely ground whole wheat atta for soft rotis, chapatis and parathas. It keeps the grain&#x27;s fibre and nutrients, and it handles just like the atta already in your kitchen.</p>
            <div data-reveal><fieldset class="option-group"><legend>Pack size</legend><?= view('design/packs', ['item' => $catalogue['low-gi-atta'] ?? null]) ?></fieldset></div>
            <div data-reveal><div class="buy-row">
              <div class="qty" data-qty><button type="button" data-step="-1" aria-label="Decrease quantity">−</button><input type="number" name="qty" value="1" min="1" max="20" aria-label="Quantity"><button type="button" data-step="1" aria-label="Increase quantity">+</button></div>
              <button class="btn" type="button" data-add-to-cart="low-gi-atta">Add to cart <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/></svg></button>
              <button class="wish-btn" type="button" data-wish="low-gi-atta" aria-pressed="false" aria-label="Save Low GI Wheat Flour (Atta) to wishlist" style="position:static;border:1px solid var(--line);width:52px;height:52px"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.6a4.3 4.3 0 0 1 7.5 2.7c0 5.6-7.5 10.2-7.5 10.2z"/></svg></button>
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
          <div class="prose"><p>Sugarlif Low GI Wheat Flour is made from 100% whole wheat grain and specially processed for a low glycemic index. It is finely ground and suits every Indian flatbread.</p></div>
          <h2 class="h4" style="margin:2rem 0 1.2rem">What to know</h2>
          <ul class="benefit-list"><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Made from 100% whole wheat grain</span></li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Low glycemic index through special processing, according to Sugarlif</span></li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>A source of dietary fibre, protein and complex carbohydrates</span></li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Finely ground for soft rotis, chapatis and parathas</span></li></ul>
        </div>
        <div class="tabs__panel" role="tabpanel" id="panel-ing" aria-labelledby="tab-ing" tabindex="0" hidden>
          <ul class="ingredient-list"><li>100% whole wheat grain</li></ul><p class="note" style="margin-top:1.5rem">A nutrition table for this product is not published on the current Sugarlif website.</p>
        </div>
        <div class="tabs__panel" role="tabpanel" id="panel-use" aria-labelledby="tab-use" tabindex="0" hidden>
          <div class="prose"><ul><li>Knead with water as you would any chakki atta, then rest the dough for 15 to 20 minutes.</li><li>Roll and cook rotis, chapatis, parathas and other flatbreads.</li><li>Store in an airtight container in a cool, dry place.</li></ul></div>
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
          <?= view('design/card', ['entry' => $catalogue['honey'] ?? null, 'order' => 3, 'homeCard' => false]) ?>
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
