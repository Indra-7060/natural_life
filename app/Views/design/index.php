
    <!-- 1. Hero: product promotion and offers. Price, offer badge and shipping line are filled from assets/js/products.js by assets/js/home.js. -->
    <section class="hero hero--product" data-hero aria-labelledby="hero-title" data-home-product="low-gi-sugar">
      <div class="hero__leaf" aria-hidden="true"></div>
      <div class="container hero__grid">
        <div class="hero__copy">
          <p class="eyebrow" data-reveal>Sugarlif Low GI Sugar</p>
          <h1 class="hero__title" id="hero-title" data-split>Real cane sugar, with a <em>lower glycemic index.</em></h1>
          <p class="lead" data-reveal>It looks, tastes and cooks like the sugar you know. Use the same quantity your recipe already calls for.</p>
          <div class="hero__buy" data-reveal>
            <p class="hero__price"><span data-home-price>From ₹250</span> <small data-home-packs>1 kg to 15 kg packs</small></p>
            <span class="tag tag--honey" data-home-offer hidden></span>
          </div>
          <div class="btn-row" data-reveal>
            <a class="btn btn--lg" href="/product/sugarlif-low-gi-diet-sugar">Shop Now <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
            <a class="btn btn--ghost btn--lg" href="#shop">Explore Products</a>
          </div>
          <div class="hero__facts" data-reveal>
            <div class="hero__where">
              <span id="hero-where-label">Also available on</span>
              <ul class="where" aria-labelledby="hero-where-label">
                <li><a href="https://www.amazon.in/s?k=sugarlif" rel="noopener" target="_blank">Amazon<span class="sr-only"> (opens in a new tab)</span></a></li>
                <li><a href="https://www.flipkart.com/search?q=sugarlif" rel="noopener" target="_blank">Flipkart<span class="sr-only"> (opens in a new tab)</span></a></li>
                <li><a href="https://www.jiomart.com/search/sugarlif" rel="noopener" target="_blank">JioMart<span class="sr-only"> (opens in a new tab)</span></a></li>
                <li><a href="https://www.1mg.com/search/all?name=sugarlif" rel="noopener" target="_blank">1mg<span class="sr-only"> (opens in a new tab)</span></a></li>
              </ul>
            </div>
          </div>
        </div>
        <div class="hero__visual">
          <div class="media hero__shot" data-img-reveal><img src="/uploads/media/original/products/sugar.png" alt="A pack of Sugarlif Low GI Cane Sugar on a wooden kitchen counter, beside a cup of chai and a jar of sugar" width="1024" height="1024" loading="eager" fetchpriority="high" decoding="async"></div>
          <div class="hero__badge" data-pop aria-hidden="true"><span>Low GI<small>Cane sugar</small></span></div>
        </div>
      </div>
    </section>

    <!-- Facts strip under the hero. Every line repeats a statement used elsewhere on this page; the shipping line is filled from products.js. -->
    <div class="hero-strip">
      <ul class="container" aria-label="Sugarlif Low GI Sugar at a glance">
        <li><strong>GI below 50</strong><span>As stated by Sugarlif, tested by GI Labs, Canada</span></li>
        <li><strong>Real cane sugar</strong><span>With natural, water-based herbal extracts</span></li>
        <li><strong>Same quantity</strong><span>Use the amount your recipe already calls for</span></li>
        <li><strong>Shipping</strong><span data-home-freeship>Free shipping on orders of ₹500 or more</span></li>
      </ul>
    </div>

    <!-- 2. Product showcase: shop by category. Filter chips reuse the shop filter in products.js; Add to Cart uses the shared bag. -->
    <section class="section bg-cream" id="shop" aria-labelledby="shop-title" data-shop data-default-cat="all">
      <div class="container">
        <div class="section-head">
          <div>
            <p class="eyebrow" data-reveal>Shop Sugarlif</p>
            <h2 id="shop-title" data-split>Start with <em>Low GI Sugar.</em></h2>
          </div>
          <div class="section-head__aside" data-reveal>
            <p class="muted">Seven everyday foods across four categories, shown in their original packaging.</p>
            <a class="link-arrow" href="/shop">Shop all products <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </div>
        </div>

        <article class="feature-product" data-home-product="low-gi-sugar" data-product-form="low-gi-sugar" data-reveal aria-labelledby="feature-name">
          <a class="feature-product__media" href="/product/sugarlif-low-gi-diet-sugar" tabindex="-1" aria-hidden="true">
            <img src="/uploads/media/original/products/sugar.png" alt="" width="768" height="768" loading="lazy" decoding="async">
          </a>
          <div class="feature-product__body">
            <div class="feature-product__top">
              <p class="product-card__cat">Featured · Low GI Sugar</p>
              <span class="tag tag--honey" data-home-offer hidden></span>
            </div>
            <h3 class="feature-product__name" id="feature-name"><a href="/product/sugarlif-low-gi-diet-sugar">Low GI Sugar</a></h3>
            <p class="muted">Cane sugar made with Sugarlif's Low GI process, for tea, coffee, baking and every sweet you already make at home.</p>
            <ul class="feature-product__points">
              <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Glycemic index below 50, as stated by Sugarlif and tested by GI Labs, Canada</li>
              <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Use the same quantity your recipe calls for in regular sugar</li>
              <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Made from cane sugar with natural, water-based herbal extracts</li>
            </ul>
            <fieldset class="option-group">
              <legend>Pack size</legend>
              <?= view('design/packs', ['item' => $catalogue['low-gi-sugar'] ?? null]) ?>
            </fieldset>
            <div class="feature-product__price">
              <p class="pdp__price" aria-live="polite"><span data-variant-price>₹250</span></p>
              <p class="muted" data-variant-note>1 kg pack</p>
              <p class="stock" data-home-stock>In stock</p>
            </div>
            <div class="btn-row">
              <button class="btn" type="button" data-add-to-cart="low-gi-sugar">Add to Cart <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/></svg></button>
              <a class="btn btn--ghost" href="/product/sugarlif-low-gi-diet-sugar">View details<span class="sr-only">: Low GI Sugar</span></a>
            </div>
          </div>
        </article>

        <div class="shop-filter" role="group" aria-label="Filter the range by category" data-reveal>
          <button class="chip" type="button" data-filter="all" aria-pressed="true">All</button>
          <button class="chip" type="button" data-filter="sweeteners" aria-pressed="false">Low GI Sugar &amp; Jaggery</button>
          <button class="chip" type="button" data-filter="flour" aria-pressed="false">Low GI Wheat Flour</button>
          <button class="chip" type="button" data-filter="honey" aria-pressed="false">Honey</button>
          <button class="chip" type="button" data-filter="sweets" aria-pressed="false">Traditional Sweets</button>
        </div>

        <div class="product-grid product-grid--3 home-grid" data-shop-grid data-stagger>
          <?= view('design/card', ['entry' => $catalogue['low-gi-sugar-sachets'] ?? null, 'order' => 0, 'homeCard' => true]) ?>
          <?= view('design/card', ['entry' => $catalogue['low-gi-jaggery'] ?? null, 'order' => 1, 'homeCard' => true]) ?>
          <?= view('design/card', ['entry' => $catalogue['low-gi-atta'] ?? null, 'order' => 2, 'homeCard' => true]) ?>
          <?= view('design/card', ['entry' => $catalogue['honey'] ?? null, 'order' => 3, 'homeCard' => true]) ?>
          <?= view('design/card', ['entry' => $catalogue['gulab-jamun'] ?? null, 'order' => 4, 'homeCard' => true]) ?>
          <?= view('design/card', ['entry' => $catalogue['rasgollas'] ?? null, 'order' => 5, 'homeCard' => true]) ?>
        </div>
      </div>
    </section>

    <!-- 3. Certifications and research validation. Text only until approved logos and certificate files are supplied; add <img> logos and document links per item then. -->
    <section class="section section--tight" id="trust" aria-labelledby="trust-title">
      <div class="container">
        <div class="section-head">
          <div>
            <p class="eyebrow" data-reveal>Testing and standards</p>
            <h2 id="trust-title" class="h2--sm" data-split>What Sugarlif reports, <em>and who tested it.</em></h2>
          </div>
          <p class="muted" data-reveal>These statements come from Sugarlif's own published information. Certificates and detailed reports are available from the company on request.</p>
        </div>
        <ul class="trust" data-stagger>
          <li class="trust__item">
            <p class="trust__kind">GI testing</p>
            <h3>GI Labs, Canada</h3>
            <p>Sugarlif states that its Low GI Sugar has a glycemic index below 50, tested by GI Labs.</p>
          </li>
          <li class="trust__item">
            <p class="trust__kind">Research evaluation</p>
            <h3>Whistler Center for Carbohydrate Research, USA</h3>
            <p>Sugarlif reports that its Low GI technology has been evaluated by the Whistler Center.</p>
          </li>
          <li class="trust__item">
            <p class="trust__kind">Food safety standard</p>
            <h3>BRC Global Standard for Food Safety</h3>
            <p>Sugarlif states that its dedicated facility in Maharashtra is certified to this standard.</p>
          </li>
          <li class="trust__item">
            <p class="trust__kind">Research</p>
            <h3>Dr. C. K. Nandagopalan</h3>
            <p>The process was developed from his research into low GI formulation across carbohydrate foods.</p>
          </li>
        </ul>
        <div class="trust-foot" data-reveal>
          <a class="link-arrow" href="/glycemic-index#journey-title">See research and validation <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          <a class="link-arrow" href="/contact-us">Request certificates <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </div>
      </div>
    </section>

    <!-- 4. Comparison. Only columns backed by project copy are published. To add a monk fruit or other sweetener column, add one <th scope="col"> and one <td data-label="..."> per row, each with its approved source in the notes list below. -->
    <section class="section bg-sage" id="compare" aria-labelledby="compare-title">
      <div class="container">
        <div class="section-head">
          <div>
            <p class="eyebrow" data-reveal>How it compares</p>
            <h2 id="compare-title" data-split>Sugarlif and regular sugar, <em>side by side.</em></h2>
          </div>
          <p class="lead" data-reveal>What changes when you switch, and what stays exactly the same.</p>
        </div>
        <div class="compare-wrap" role="region" aria-labelledby="compare-title" tabindex="0" data-reveal>
          <table class="compare-table" role="table">
            <caption class="sr-only">Sugarlif Low GI Sugar compared with regular sugar</caption>
            <thead role="rowgroup">
              <tr role="row">
                <td role="cell"></td>
                <th role="columnheader" scope="col" class="is-sugarlif">Sugarlif Low GI Sugar</th>
                <th role="columnheader" scope="col">Regular sugar</th>
              </tr>
            </thead>
            <tbody role="rowgroup">
              <tr role="row">
                <th role="rowheader" scope="row">Ingredients</th>
                <td role="cell" class="is-sugarlif" data-label="Sugarlif Low GI Sugar">Cane sugar with water-based extracts of fenugreek, turmeric, black pepper, ginger, cinnamon, gooseberry and pomegranate.</td>
                <td role="cell" data-label="Regular sugar">Cane sugar.</td>
              </tr>
              <tr role="row">
                <th role="rowheader" scope="row">Taste</th>
                <td role="cell" class="is-sugarlif" data-label="Sugarlif Low GI Sugar">No change in flavour and no bitter aftertaste, according to Sugarlif.</td>
                <td role="cell" data-label="Regular sugar">The sugar taste you already know.</td>
              </tr>
              <tr role="row">
                <th role="rowheader" scope="row">How much to use</th>
                <td role="cell" class="is-sugarlif" data-label="Sugarlif Low GI Sugar">The same quantity your recipe calls for in regular sugar.</td>
                <td role="cell" data-label="Regular sugar">As your recipe states.</td>
              </tr>
              <tr role="row">
                <th role="rowheader" scope="row">Glycemic index</th>
                <td role="cell" class="is-sugarlif" data-label="Sugarlif Low GI Sugar">Below 50, as stated by Sugarlif.<sup><a href="#compare-note-1" aria-label="Source note 1">1</a></sup> Foods at 55 or below are classed as low GI.</td>
                <td role="cell" data-label="Regular sugar">Not covered by Sugarlif's published testing.</td>
              </tr>
              <tr role="row">
                <th role="rowheader" scope="row">Cooking and baking</th>
                <td role="cell" class="is-sugarlif" data-label="Sugarlif Low GI Sugar">Use as usual in tea, coffee, halwa, kheer, cakes and chutneys.</td>
                <td role="cell" data-label="Regular sugar">Everyday use in drinks, cooking and baking.</td>
              </tr>
              <tr role="row">
                <th role="rowheader" scope="row">Calories</th>
                <td role="cell" class="is-sugarlif" data-label="Sugarlif Low GI Sugar">The same as regular sugar, so the usual advice on portion size still applies.</td>
                <td role="cell" data-label="Regular sugar">The reference point.</td>
              </tr>
            </tbody>
          </table>
        </div>
        <ol class="compare-notes" data-reveal>
          <li id="compare-note-1">GI value as stated by Sugarlif, tested by GI Labs, Canada. The report is available from Sugarlif on request. <a href="/glycemic-index#journey-title">Research and validation</a></li>
        </ol>
      </div>
    </section>

    <!-- 5. Why choose Sugarlif? -->
    <section class="section" id="why" aria-labelledby="why-title">
      <div class="container">
        <div class="section-head section-head--center">
          <div>
            <p class="eyebrow" data-reveal>Why choose Sugarlif?</p>
            <h2 id="why-title" data-split>The sugar you know, <em>reconsidered.</em></h2>
          </div>
        </div>
        <ul class="benefits" data-stagger>
          <li class="reason"><div class="reason__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 17l5-5 4 3 8-9"/><path d="M15 6h5v5"/></svg></div><h3>Low GI</h3><p>Glycemic index below 50, as stated by Sugarlif and tested by GI Labs, Canada.</p></li>
          <li class="reason"><div class="reason__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 9h13v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V9z"/><path d="M17 10h1.5a2.5 2.5 0 0 1 0 5H17M8 3c0 1.5 1.5 1.5 1.5 3M12.5 3c0 1.5 1.5 1.5 1.5 3"/></svg></div><h3>Familiar taste</h3><p>No change in flavour and no bitter aftertaste, according to Sugarlif.</p></li>
          <li class="reason"><div class="reason__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 8h12l-2-2M20 16H8l2 2"/></svg></div><h3>Same quantity as regular sugar</h3><p>Use the amount your recipe already calls for. No conversions.</p></li>
          <li class="reason"><div class="reason__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 11h18a9 9 0 0 1-18 0z"/><path d="M8 20h8"/><path d="M12 3v5"/></svg></div><h3>Made for everyday use</h3><p>For tea, coffee, cooking, baking and the sweets you make at home.</p></li>
          <li class="reason"><div class="reason__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 19c0-8 5-13 15-14-1 10-6 15-14 15"/><path d="M5 19c3-5 6-8 10-10"/></svg></div><h3>Natural herbal extracts</h3><p>Cane sugar treated with water-based extracts of familiar kitchen herbs and spices.</p></li>
        </ul>
        <p class="note home-note" data-reveal>Sugarlif products are foods, not medicines. If you are managing diabetes or another health condition, talk to your doctor before changing your diet.</p>
      </div>
    </section>

    <!-- 6. The Sugarlif story -->
    <section class="section bg-cream" id="story" aria-labelledby="story-title">
      <div class="container split">
        <div class="stack">
          <p class="eyebrow" data-reveal>The Sugarlif story</p>
          <h2 id="story-title" data-split>It started with <em>a mother's question.</em></h2>
          <p class="lead" data-reveal>A mother whose young son had juvenile diabetes asked Dr. C. K. Nandagopalan whether sweets could ever be part of her son's life again.</p>
          <p data-reveal>He went looking for an answer, travelling across South India and studying traditional food knowledge. In 2015 his team joined Natural Life Speciality in Pune to start Sugarlif. Today the range covers sugar, jaggery, whole wheat atta, honey and traditional sweets.</p>
          <div class="person" data-reveal>
            <img src="/uploads/media/original/team/dr-c-k-nandgopalan.png" alt="Portrait of Dr. C. K. Nandagopalan" width="128" height="128" loading="lazy" decoding="async">
            <p><strong>Dr. C. K. Nandagopalan</strong><span>Director, Research &amp; Development</span></p>
          </div>
          <p data-reveal><a class="btn" href="/our-story">Read Our Story <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></p>
        </div>
        <div class="media media--landscape story-range" data-img-reveal><img src="https://natural-life.in/wp-content/uploads/2026/06/product-group.png" alt="The Sugarlif range: Low GI Sugar, wheat flour, jaggery and honey" width="558" height="447" loading="lazy" decoding="async"></div>
      </div>
    </section>

    <!-- 7. Sugarlif in everyday life. Lifestyle photos are replaceable placeholders; keep each tile's aspect when swapping in brand photography. -->
    <section class="section" id="everyday" aria-labelledby="everyday-title">
      <div class="container">
        <div class="section-head">
          <div>
            <p class="eyebrow" data-reveal>Sugarlif in everyday life</p>
            <h2 id="everyday-title" data-split>Part of the day, <em>not apart from it.</em></h2>
          </div>
          <p class="lead" data-reveal>It goes into the food you were going to make anyway, in the same quantity as regular sugar.</p>
        </div>
        <div class="moments" data-stagger>
          <a class="moment" href="/recipe-masala-chai"><img src="https://images.unsplash.com/photo-1761483281417-778013dc0177?auto=format&amp;fit=crop&amp;w=1100&amp;q=70" srcset="https://images.unsplash.com/photo-1761483281417-778013dc0177?auto=format&amp;fit=crop&amp;w=600&amp;q=70 600w, https://images.unsplash.com/photo-1761483281417-778013dc0177?auto=format&amp;fit=crop&amp;w=1100&amp;q=70 1100w, https://images.unsplash.com/photo-1761483281417-778013dc0177?auto=format&amp;fit=crop&amp;w=1600&amp;q=70 1600w" sizes="(max-width: 1024px) 100vw, 58vw" alt="Chai being poured into small clay cups" width="1100" height="735" loading="lazy" decoding="async"><div class="moment__body"><small>Chai</small><h3>The first cup of the day</h3><p>Stir into tea, coffee and milk, sweetened the way you like it.</p></div></a>
          <a class="moment" href="/product/sugarlif-low-gi-diet-sugar"><img src="/uploads/media/original/products/sugar.png" alt="Sugarlif Low GI Sugar pack on a kitchen counter with a cup of chai" width="768" height="768" loading="lazy" decoding="async"><div class="moment__body"><small>Breakfast</small><h3>On the counter, ready to use</h3><p>Keep it in an airtight jar in a cool, dry place.</p></div></a>
          <a class="moment" href="/recipes"><img src="https://images.unsplash.com/photo-1742281257687-092746ad6021?auto=format&amp;fit=crop&amp;w=900&amp;q=70" srcset="https://images.unsplash.com/photo-1742281257687-092746ad6021?auto=format&amp;fit=crop&amp;w=600&amp;q=70 600w, https://images.unsplash.com/photo-1742281257687-092746ad6021?auto=format&amp;fit=crop&amp;w=900&amp;q=70 900w, https://images.unsplash.com/photo-1742281257687-092746ad6021?auto=format&amp;fit=crop&amp;w=1400&amp;q=70 1400w" sizes="(max-width: 720px) 100vw, (max-width: 1024px) 50vw, 33vw" alt="An Indian thali served with side dishes" width="900" height="675" loading="lazy" decoding="async"><div class="moment__body"><small>Everyday cooking</small><h3>Chutneys, sherbets and family meals</h3><p>Cook with it exactly as you do today.</p></div></a>
          <a class="moment" href="/product/sugarlif-low-gi-diet-sugar"><img src="https://images.unsplash.com/photo-1714842981153-ffeaf74e7a1a?auto=format&amp;fit=crop&amp;w=900&amp;q=70" srcset="https://images.unsplash.com/photo-1714842981153-ffeaf74e7a1a?auto=format&amp;fit=crop&amp;w=600&amp;q=70 600w, https://images.unsplash.com/photo-1714842981153-ffeaf74e7a1a?auto=format&amp;fit=crop&amp;w=900&amp;q=70 900w, https://images.unsplash.com/photo-1714842981153-ffeaf74e7a1a?auto=format&amp;fit=crop&amp;w=1400&amp;q=70 1400w" sizes="(max-width: 720px) 100vw, (max-width: 1024px) 50vw, 33vw" alt="A bowl of flour on a dark table" width="900" height="1350" loading="lazy" decoding="async"><div class="moment__body"><small>Baking</small><h3>Cakes and bakes</h3><p>Bake with it as usual. Your recipe stays the same.</p></div></a>
          <a class="moment" href="/recipe-atta-halwa"><img src="https://images.unsplash.com/photo-1778448806852-db6a837fa98f?auto=format&amp;fit=crop&amp;w=900&amp;q=70" srcset="https://images.unsplash.com/photo-1778448806852-db6a837fa98f?auto=format&amp;fit=crop&amp;w=600&amp;q=70 600w, https://images.unsplash.com/photo-1778448806852-db6a837fa98f?auto=format&amp;fit=crop&amp;w=900&amp;q=70 900w, https://images.unsplash.com/photo-1778448806852-db6a837fa98f?auto=format&amp;fit=crop&amp;w=1400&amp;q=70 1400w" sizes="(max-width: 720px) 100vw, (max-width: 1024px) 50vw, 33vw" alt="Golden jalebi and other fried sweets on a plate" width="900" height="600" loading="lazy" decoding="async"><div class="moment__body"><small>Traditional sweets</small><h3>Halwa, kheer and ladoos</h3><p>It is cane sugar, so it behaves like regular sugar in syrups and sweets.</p></div></a>
        </div>
      </div>
    </section>

    <!-- 8. Recipes and lifestyle. Each card links to an existing recipe page. Add the hidden attribute to a card whose content is not ready; the section hides itself when no card is visible. Preparation times are left off until confirmed. -->
    <section class="section bg-paper" id="recipes" aria-labelledby="recipes-title" data-hide-if-empty>
      <div class="container">
        <div class="section-head">
          <div>
            <p class="eyebrow" data-reveal>Recipes and lifestyle</p>
            <h2 id="recipes-title" data-split>From our kitchen <em>to yours.</em></h2>
          </div>
          <div class="section-head__aside" data-reveal><a class="link-arrow" href="/recipes">All recipes <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
        </div>
        <div class="recipe-row" data-stagger>
          <article class="story-card" data-item>
            <a class="media" href="/recipe-masala-chai" tabindex="-1" aria-hidden="true"><img src="https://images.unsplash.com/photo-1619581073186-5b4ae1b0caad?auto=format&amp;fit=crop&amp;w=800&amp;q=70" srcset="https://images.unsplash.com/photo-1619581073186-5b4ae1b0caad?auto=format&amp;fit=crop&amp;w=500&amp;q=70 500w, https://images.unsplash.com/photo-1619581073186-5b4ae1b0caad?auto=format&amp;fit=crop&amp;w=800&amp;q=70 800w, https://images.unsplash.com/photo-1619581073186-5b4ae1b0caad?auto=format&amp;fit=crop&amp;w=1200&amp;q=70 1200w" sizes="(max-width: 720px) 100vw, 33vw" alt="" width="800" height="600" loading="lazy" decoding="async"></a>
            <div class="story-card__meta"><span class="tag">Chai</span></div>
            <h3><a href="/recipe-masala-chai">Ginger and cardamom masala chai</a></h3>
            <p>Two cups of proper stovetop chai, simmered rather than rushed.</p>
            <a class="link-arrow" href="/recipe-masala-chai">Read the recipe <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg><span class="sr-only">: Ginger and cardamom masala chai</span></a>
          </article>
          <article class="story-card" data-item>
            <a class="media" href="/recipe-atta-halwa" tabindex="-1" aria-hidden="true"><img src="https://images.unsplash.com/photo-1731082300550-8093311708ef?auto=format&amp;fit=crop&amp;w=800&amp;q=70" srcset="https://images.unsplash.com/photo-1731082300550-8093311708ef?auto=format&amp;fit=crop&amp;w=500&amp;q=70 500w, https://images.unsplash.com/photo-1731082300550-8093311708ef?auto=format&amp;fit=crop&amp;w=800&amp;q=70 800w, https://images.unsplash.com/photo-1731082300550-8093311708ef?auto=format&amp;fit=crop&amp;w=1200&amp;q=70 1200w" sizes="(max-width: 720px) 100vw, 33vw" alt="" width="800" height="600" loading="lazy" decoding="async"></a>
            <div class="story-card__meta"><span class="tag">Homemade desserts</span></div>
            <h3><a href="/recipe-atta-halwa">Slow-roasted atta halwa</a></h3>
            <p>Whole wheat flour, ghee and sugar, roasted low and slow until the kitchen smells of biscuits.</p>
            <a class="link-arrow" href="/recipe-atta-halwa">Read the recipe <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg><span class="sr-only">: Slow-roasted atta halwa</span></a>
          </article>
          <article class="story-card" data-item>
            <a class="media" href="/recipe-til-gul-ladoo" tabindex="-1" aria-hidden="true"><img src="https://images.unsplash.com/photo-1788238025855-55581a2ed354?auto=format&amp;fit=crop&amp;w=800&amp;q=70" srcset="https://images.unsplash.com/photo-1788238025855-55581a2ed354?auto=format&amp;fit=crop&amp;w=500&amp;q=70 500w, https://images.unsplash.com/photo-1788238025855-55581a2ed354?auto=format&amp;fit=crop&amp;w=800&amp;q=70 800w, https://images.unsplash.com/photo-1788238025855-55581a2ed354?auto=format&amp;fit=crop&amp;w=1200&amp;q=70 1200w" sizes="(max-width: 720px) 100vw, 33vw" alt="" width="800" height="600" loading="lazy" decoding="async"></a>
            <div class="story-card__meta"><span class="tag">Indian sweets</span></div>
            <h3><a href="/recipe-til-gul-ladoo">Til-gul ladoos with jaggery</a></h3>
            <p>Toasted sesame and melted jaggery, rolled while warm. The taste of Makar Sankranti.</p>
            <a class="link-arrow" href="/recipe-til-gul-ladoo">Read the recipe <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg><span class="sr-only">: Til-gul ladoos with jaggery</span></a>
          </article>
        </div>
      </div>
    </section>

    <!-- 9. Customer reviews. Hidden until approved, verbatim reviews are added to S.home.reviews in assets/js/home.js. -->
    <section class="section bg-sage testimonials" id="reviews" aria-labelledby="voices-title" data-home-reviews hidden>
      <div class="container">
        <div class="section-head">
          <div>
            <p class="eyebrow">Customer reviews</p>
            <h2 id="voices-title">What customers say</h2>
          </div>
          <div class="section-head__aside">
            <div class="slider-nav">
              <button class="slider-btn" type="button" data-slider-prev aria-label="Previous reviews"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
              <button class="slider-btn" type="button" data-slider-next aria-label="Next reviews"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
            </div>
          </div>
        </div>
        <div class="swiper testimonial-swiper">
          <ul class="swiper-wrapper" data-home-reviews-list></ul>
        </div>
      </div>
    </section>

    <!-- 10. Final shopping CTA and newsletter. The promo line appears only when products.js holds an active offer. -->
    <section class="section section--tight" id="shop-now" aria-labelledby="cta-title">
      <div class="container">
        <div class="home-cta on-dark" data-home-product="low-gi-sugar" data-reveal>
          <div class="home-cta__copy">
            <p class="eyebrow">Sugarlif Low GI Sugar</p>
            <h2 id="cta-title">Make the switch at your next cup of chai.</h2>
            <p class="home-cta__price"><span data-home-price>From ₹250</span> <small data-home-packs>1 kg to 15 kg packs</small></p>
            <p class="home-cta__promo" data-home-promo="low-gi-sugar" hidden></p>
            <div class="btn-row">
              <a class="btn btn--light btn--lg" href="/product/sugarlif-low-gi-diet-sugar">Shop Now <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
              <a class="btn btn--ghost-light btn--lg" href="/shop">Shop the full range</a>
            </div>
            <p class="home-cta__ship" data-home-freeship>Free shipping on orders of ₹500 or more</p>
          </div>
          <a class="home-cta__media" href="/product/sugarlif-low-gi-diet-sugar" tabindex="-1" aria-hidden="true"><img src="/uploads/media/original/products/sugar.png" alt="" width="768" height="768" loading="lazy" decoding="async"></a>
        </div>

        <div class="newsletter newsletter--compact" data-reveal>
          <div class="stack">
            <p class="eyebrow">The Sugarlif letter</p>
            <h2 id="newsletter-title" class="h3">Recipes and Low GI notes, by email.</h2>
            <p class="muted">Seasonal recipes, kitchen ideas and plain-spoken notes on Low GI eating. Occasional, never noisy.</p>
          </div>
          <div>
            <form data-form action="/newsletter/subscribe" method="post" data-success="Thank you. You're on the list." aria-labelledby="newsletter-title">
            <?= csrf_field() ?><input type="text" name="website" tabindex="-1" autocomplete="off" hidden>
              <div class="field-inline">
                <label class="sr-only" for="nl-email">Email address</label>
                <input id="nl-email" name="email" type="email" required placeholder="Your email address" autocomplete="email" inputmode="email" aria-describedby="nl-msg">
                <button class="btn" type="submit">Subscribe <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
              </div>
            </form>
            <p class="form-msg" id="nl-msg" role="status" aria-live="polite"></p>
          </div>
        </div>
      </div>
    </section>
