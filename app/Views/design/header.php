
  <a class="skip-link" href="#main">Skip to content</a>
  <div class="page-loader" aria-hidden="true"><div><div class="page-loader__word">Sugarlif</div><div class="page-loader__line"></div><div class="page-loader__tag">Good food. Better choices.</div></div></div>
  <div class="page-veil" aria-hidden="true"></div>
  <div class="scroll-progress" aria-hidden="true"></div>

  <div class="announce" role="region" aria-label="Announcements">
    <div class="announce__track">
      <p class="announce__item is-active">Discover a better way to enjoy everyday sweetness.</p>
      <p class="announce__item" aria-hidden="true">Free shipping on orders of ₹500 or more.</p>
      <p class="announce__item" aria-hidden="true"><a href="/shop">Explore the Sugarlif Low GI food range</a></p>
    </div>
  </div>

  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="/" aria-label="Sugarlif home"><img src="/uploads/media/original/brand/sugarlife-logo-1.svg" alt="Sugarlif" width="150" height="42"></a>
      <nav class="primary-nav" aria-label="Primary">
        <ul>
          <li><a class="nav-link" href="/"<?= $navPage === 'index' ? ' aria-current="page"' : '' ?>>Home</a></li><li><a class="nav-link" href="/our-story"<?= $navPage === 'our-story' ? ' aria-current="page"' : '' ?>>Our Story</a></li><li><a class="nav-link" href="/shop"<?= $navPage === 'shop' ? ' aria-current="page"' : '' ?> data-mega-trigger aria-expanded="false" aria-controls="mega-shop" aria-haspopup="true">Shop <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 4l4 4 4-4"/></svg></a></li><li><a class="nav-link" href="/glycemic-index"<?= $navPage === 'low-gi-science' ? ' aria-current="page"' : '' ?>>Low GI Science</a></li><li><a class="nav-link" href="/recipes"<?= $navPage === 'recipes' ? ' aria-current="page"' : '' ?>>Recipes &amp; Lifestyle</a></li><li><a class="nav-link" href="/contact-us"<?= $navPage === 'contact' ? ' aria-current="page"' : '' ?>>Contact</a></li>
        </ul>
      </nav>
      <div class="header-actions">
        <button class="icon-btn" type="button" data-search-open aria-label="Search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></button>
        <a class="icon-btn hide-tablet" href="/my-account" rel="noopener" aria-label="Account"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/></svg></a>
        <a class="icon-btn hide-tablet" href="/wishlist" aria-label="Wishlist"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.6a4.3 4.3 0 0 1 7.5 2.7c0 5.6-7.5 10.2-7.5 10.2z"/></svg><span class="count-badge" data-wish-count aria-hidden="true">0</span></a>
        <a class="icon-btn" href="/cart" aria-label="Shopping bag" data-cart-label><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/></svg><span class="count-badge" data-cart-count aria-hidden="true">0</span></a>
        <button class="icon-btn menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu"><span></span><span></span><span></span></button>
      </div>
    </div>
    <div class="mega" id="mega-shop">
      <div class="container mega__inner">
        <div>
          <p class="mega__title">Shop by category</p>
          <ul class="mega__list"><li data-mega-item><a href="/product-category?cat=sweeteners">Low GI Sugar &amp; Jaggery<small>3 products</small></a></li><li data-mega-item><a href="/product-category?cat=flour">Low GI Wheat Flour<small>1 products</small></a></li><li data-mega-item><a href="/product-category?cat=honey">Honey<small>1 products</small></a></li><li data-mega-item><a href="/product-category?cat=sweets">Traditional Sweets<small>2 products</small></a></li></ul>
        </div>
        <div>
          <p class="mega__title">Explore</p>
          <ul class="mega__list">
            <li data-mega-item><a href="/shop">All products<small><?= count($catalogue) ?> items</small></a></li>
            <li data-mega-item><a href="/glycemic-index">How Low GI works</a></li>
            <li data-mega-item><a href="/recipes">Cook with Sugarlif</a></li>
            <li data-mega-item><a href="/faq">Questions, answered</a></li>
          </ul>
        </div>
        <div>
          <p class="mega__title">Kitchen staples</p>
          <div class="mega__feature">
            <a class="mega-card" href="/product/sugarlif-low-gi-diet-sugar" data-mega-item>
              <img src="/uploads/media/original/products/sugar.png" alt="" width="96" height="96" loading="lazy">
              <span><strong>Low GI Sugar</strong><?= esc($catalogue['low-gi-sugar']['range'] ?? '') ?></span>
            </a>
            <a class="mega-card" href="/product/sugarlif-low-gi-wheat-flour-atta" data-mega-item>
              <img src="/uploads/media/original/products/atta.png" alt="" width="96" height="96" loading="lazy">
              <span><strong>Low GI Wheat Flour (Atta)</strong><?= esc($catalogue['low-gi-atta']['range'] ?? '') ?></span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <nav class="mobile-menu" id="mobile-menu" aria-label="Mobile">
    <ul class="mobile-menu__list"><li><a href="/" style="--i:0">Home<small>01</small></a></li><li><a href="/our-story" style="--i:1">Our Story<small>02</small></a></li><li><a href="/shop" style="--i:2">Shop<small>03</small></a></li><li><a href="/glycemic-index" style="--i:3">Low GI Science<small>04</small></a></li><li><a href="/recipes" style="--i:4">Recipes &amp; Lifestyle<small>05</small></a></li><li><a href="/contact-us" style="--i:5">Contact<small>06</small></a></li><li><a href="/faq" style="--i:6">FAQ<small>07</small></a></li></ul>
    <div class="mobile-menu__cats">
      <p id="mobile-cats-label">Shop by category</p>
      <ul aria-labelledby="mobile-cats-label"><li><a href="/product-category?cat=sweeteners">Low GI Sugar &amp; Jaggery</a></li><li><a href="/product-category?cat=flour">Low GI Wheat Flour</a></li><li><a href="/product-category?cat=honey">Honey</a></li><li><a href="/product-category?cat=sweets">Traditional Sweets</a></li></ul>
    </div>
    <div class="mobile-menu__meta">
      <a href="tel:+918007291595">+91 800 729 1595</a>
      <span>F-7, Sacred World Mall, Wanwadi, Pune 411040</span>
    </div>
  </nav>

  <div class="search-panel" id="search-panel" role="dialog" aria-modal="true" aria-label="Search Sugarlif">
    <div class="search-panel__sheet">
      <div class="container">
        <form role="search">
          <div class="search-field">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <label class="sr-only" for="site-search">Search products, recipes and pages</label>
            <input id="site-search" type="search" placeholder="Search sugar, atta, recipes…" autocomplete="off">
            <button class="icon-btn" type="button" data-search-close aria-label="Close search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
          </div>
        </form>
        <div class="search-suggest">
          <span>Popular</span>
          <button class="chip" type="button" data-search-term="sugar">Low GI Sugar</button>
          <button class="chip" type="button" data-search-term="atta">Atta</button>
          <button class="chip" type="button" data-search-term="jaggery">Jaggery</button>
          <button class="chip" type="button" data-search-term="honey">Honey</button>
          <button class="chip" type="button" data-search-term="recipes">Recipes</button>
        </div>
        <div class="search-results" aria-live="polite"></div>
      </div>
    </div>
  </div>
