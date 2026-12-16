  <footer class="site-footer">
    <div class="container">
      <div class="footer-top">
        <div class="footer-brand">
          <img src="/uploads/media/original/brand/sugarlife-logo-white-1.svg" alt="Sugarlif" width="164" height="46" loading="lazy">
          <p style="max-width:34ch">Low GI food for everyday family kitchens, from Natural Life Speciality Pvt. Ltd., Pune.</p>
          <p style="margin-top:1.2rem"><a href="tel:+918007291595" style="color:var(--paper);font-family:var(--font-display);font-size:1.4rem">+91 800 729 1595</a></p>
        </div>
        <nav aria-label="Shop">
          <h2>Shop</h2>
          <ul class="footer-links"><li><a href="/shop">All products</a></li><li><a href="/product-category?cat=sweeteners">Low GI Sugar &amp; Jaggery</a></li><li><a href="/product-category?cat=flour">Low GI Wheat Flour</a></li><li><a href="/product-category?cat=honey">Honey</a></li><li><a href="/product-category?cat=sweets">Traditional Sweets</a></li></ul>
        </nav>
        <nav aria-label="About Sugarlif">
          <h2>Sugarlif</h2>
          <ul class="footer-links">
            <li><a href="/about-naturalife">About us</a></li>
            <li><a href="/our-story">Our story</a></li>
            <li><a href="/glycemic-index">Low GI science</a></li>
            <li><a href="/recipes">Recipes &amp; lifestyle</a></li>
          </ul>
        </nav>
        <nav aria-label="Help">
          <h2>Help</h2>
          <ul class="footer-links">
            <li><a href="/contact-us">Contact us</a></li>
            <li><a href="/faq">FAQ</a></li>
            <li><a href="/cart">Your bag</a></li>
            <li><a href="/refund_returns" rel="noopener">Refunds &amp; returns</a></li>
            <li><a href="/privacy-policy" rel="noopener">Privacy policy</a></li>
          </ul>
        </nav>
        <div>
          <h2>Also available on</h2>
          <div class="where" style="margin-bottom:1.6rem">
            <a href="https://www.amazon.in/s?k=sugarlif" rel="noopener" target="_blank">Amazon</a>
            <a href="https://www.flipkart.com/search?q=sugarlif" rel="noopener" target="_blank">Flipkart</a>
            <a href="https://www.jiomart.com/search/sugarlif" rel="noopener" target="_blank">JioMart</a>
            <a href="https://www.1mg.com/search/all?name=sugarlif" rel="noopener" target="_blank">1mg</a>
          </div>
          <h2>Newsletter</h2>
          <form data-form action="/newsletter/subscribe" method="post" data-success="Thank you. You're on the list.">
            <?= csrf_field() ?><input type="text" name="website" tabindex="-1" autocomplete="off" hidden>
            <div class="field-inline">
              <label class="sr-only" for="ft-email">Email address</label>
              <input id="ft-email" name="email" type="email" required placeholder="Email address" autocomplete="email">
              <button class="btn btn--light btn--sm" type="submit">Join</button>
            </div>
          </form>
          <p class="form-msg" role="status" aria-live="polite"></p>
        </div>
      </div>
    </div>
    <div class="footer-word" aria-hidden="true">Sugarlif</div>
    <div class="container">
      <div class="footer-bottom">
        <p>© <span data-year>2026</span> Natural Life Speciality Pvt. Ltd. Sugarlif products are foods, not medicines.</p>
        <ul>
          <li><a href="/refund_returns" rel="noopener">Refunds &amp; returns</a></li>
          <li><a href="/privacy-policy" rel="noopener">Privacy</a></li>
          <li><a href="/faq">FAQ</a></li>
        </ul>
      </div>
    </div>
  </footer>
  <div class="toast" role="status" aria-live="polite"></div>
