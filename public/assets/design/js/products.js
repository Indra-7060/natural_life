/* Client catalogue interactions, backed by the current CodeIgniter session. */
(function () {
  "use strict";
  const S = window.Sugarlif;
  const store = JSON.parse(document.getElementById("store-data").textContent);
  S.freeShippingThreshold = store.shipping;
  S.products = store.products;

  S.post = async function (url, fields) {
    const body = new URLSearchParams(fields);
    body.set(document.body.dataset.csrfName, store.csrf);
    const response = await fetch(url, {
      method: "POST", body, headers: {"X-Requested-With":"XMLHttpRequest", Accept:"application/json"}
    });
    const result = await response.json();
    if (result.csrf) {
      store.csrf = result.csrf;
      document.querySelectorAll("input[type=hidden]").forEach(input => {
        if (input.name === document.body.dataset.csrfName) input.value = store.csrf;
      });
    }
    if (!response.ok || !result.ok) throw new Error(result.message || "Please refresh the page and try again.");
    return result;
  };

  S.categories = {
    "all": {
      "title": "All products",
      "intro": "The full Sugarlif range: everyday sweeteners, whole wheat atta, honey and traditional sweets."
    },
    "sweeteners": {
      "title": "Low GI Sugar & Jaggery",
      "intro": "Cane sugar and jaggery made with Sugarlif's Low GI process. Use them exactly as you use the regular kind."
    },
    "flour": {
      "title": "Low GI Wheat Flour",
      "intro": "100% whole wheat atta for the rotis, chapatis and parathas you already make every day."
    },
    "honey": {
      "title": "Honey",
      "intro": "Forest honey for tea, warm milk, smoothies and the breakfast table."
    },
    "sweets": {
      "title": "Traditional Sweets",
      "intro": "Classic Indian sweets, sweetened with Sugarlif Low GI Sugar."
    }
  };

  /* ---- Helpers ---- */
  S.money = function (amount) {
    return "₹" + Number(amount).toLocaleString("en-IN");
  };
  S.findProduct = function (id) {
    for (var i = 0; i < S.products.length; i++) if (S.products[i].id === id) return S.products[i];
    return null;
  };
  S.findVariant = function (product, label) {
    for (var i = 0; i < product.variants.length; i++) if (product.variants[i].label === label) return product.variants[i];
    return product.variants.find(v => v.available) || product.variants[0];
  };
  S.priceLabel = function (product) {
    var prices = product.variants.map(function (v) { return v.price; });
    var min = Math.min.apply(null, prices), max = Math.max.apply(null, prices);
    return min === max ? S.money(min) : S.money(min) + " – " + S.money(max);
  };


  function cartCount() { return store.count; }
  const wishlist = store.wishlist;
  function updateBadges(bump) {
    document.querySelectorAll("[data-cart-count]").forEach(function (el) {
      var n = cartCount();
      el.textContent = String(n);
      el.classList.toggle("has-items", n > 0);
      if (bump) { el.classList.remove("bump"); void el.offsetWidth; el.classList.add("bump"); }
    });
    document.querySelectorAll("[data-wish-count]").forEach(function (el) {
      el.textContent = String(wishlist.length);
      el.classList.toggle("has-items", wishlist.length > 0);
    });
    document.querySelectorAll("[data-cart-label]").forEach(function (el) {
      el.setAttribute("aria-label", "Shopping bag, " + cartCount() + " items");
    });
  }


  function syncWishButtons() {
    document.querySelectorAll("[data-wish]").forEach(btn => {
      const product = S.findProduct(btn.dataset.wish);
      btn.disabled = !product;
      btn.setAttribute("aria-pressed", String(!!product && wishlist.includes(product.productId)));
    });
  }

  const bag = document.querySelector("[data-cart]");

  async function changeCart(url, fields, suggestion) {
    if (bag) {
      fields.cart_view = "bag";
      bag.setAttribute("aria-busy", "true");
    }
    try {
      const result = await S.post(url, fields);
      store.count = result.count;
      if (!bag) return;
      const coupon = bag.querySelector("[name=code]:not([readonly])");
      const active = document.activeElement;
      const line = active.form?.elements.item_id?.value;
      const control = active.closest(".qty") ? [...active.parentElement.children].indexOf(active) : -1;
      // The recommendations move when the bag grows above them.
      const top = suggestion?.getBoundingClientRect().top;
      const previousY = scrollY;
      const height = bag.offsetHeight;
      bag.innerHTML = result.bag;
      const nextCoupon = bag.querySelector("[name=code]:not([readonly])");
      if (coupon && nextCoupon) nextCoupon.value = coupon.value;
      if (line && control >= 0) {
        const row = bag.querySelector('input[name=item_id][value="' + line + '"]');
        row?.form.querySelector(".qty").children[control]?.focus({preventScroll:true});
      }
      if (suggestion && top < innerHeight && top > 0) {
        const y = previousY + bag.offsetHeight - height;
        if (S.lenis) { S.lenis.resize(); S.lenis.scrollTo(y, {immediate:true}); }
        else window.scrollTo({top:y, behavior:"instant"});
      }
      window.ScrollTrigger?.refresh();
    } finally {
      bag?.removeAttribute("aria-busy");
    }
  }

  function initActions() {
    document.addEventListener("click", async event => {
      const btn = event.target.closest("[data-add-to-cart],[data-wish]");
      if (!btn || btn.tagName !== "BUTTON" || btn.disabled) return;
      event.preventDefault();
      const p = S.findProduct(btn.dataset.wish || btn.dataset.addToCart);
      if (!p) return;
      if (bag?.hasAttribute("aria-busy") && btn.hasAttribute("data-add-to-cart")) return;
      btn.disabled = true;
      try {
        if (btn.hasAttribute("data-wish")) {
          const result = await S.post("/wishlist/toggle", {product_id:p.productId});
          const pos = wishlist.indexOf(p.productId);
          if (result.added && pos < 0) wishlist.push(p.productId);
          if (!result.added && pos >= 0) wishlist.splice(pos,1);
          S.toast(p.name + (result.added ? " saved to your wishlist" : " removed from your wishlist"));
          syncWishButtons();
        } else {
          const form = btn.closest("[data-product-form]");
          const label = form?.querySelector("input[name=variant]:checked")?.value || btn.dataset.variant;
          const variant = S.findVariant(p,label);
          const quantity = form?.querySelector("input[name=qty]")?.value || 1;
          await changeCart("/cart/add", {
            product_id:p.productId, variation_id:variant.variationId || "", quantity
          }, btn);
          S.toast(p.name + " (" + variant.label + ") added to your bag", "/cart", "View bag");
        }
        updateBadges(true);
      } catch (error) {
        S.toast(error instanceof SyntaxError ? "Refresh the page and try again." : error.message);
      } finally {
        btn.disabled = false;
      }
    });

    if (!bag) return;
    bag.addEventListener("submit", async event => {
      event.preventDefault();
      if (bag.hasAttribute("aria-busy")) return;
      const form = event.target;
      const button = event.submitter;
      const fields = Object.fromEntries(new FormData(form));
      const input = form.querySelector("[data-line-qty]");
      if (input) fields.quantity = button?.value || input.value;
      try {
        await changeCart(button?.getAttribute("formaction") || form.action, fields);
        updateBadges(true);
      } catch (error) {
        if (input) input.value = input.defaultValue;
        S.toast(error instanceof SyntaxError ? "Refresh the page and try again." : error.message);
      }
    });
    bag.addEventListener("change", event => {
      const input = event.target;
      if (input.matches("[data-line-qty]") && input.value !== input.defaultValue) input.form.requestSubmit();
    });
    bag.addEventListener("keydown", event => {
      if (event.key === "Enter" && event.target.matches("[data-line-qty]")) {
        event.preventDefault();
        event.target.form.requestSubmit();
      }
    });
  }

  /* ---- Shop listing: filter and sort ---- */
  function initShop() {
    var shop = document.querySelector("[data-shop]");
    if (!shop) return;
    var cards = Array.prototype.slice.call(shop.querySelectorAll("[data-product-card]"));
    var grid = shop.querySelector("[data-shop-grid]");
    var count = shop.querySelector("[data-shop-count]");
    var sort = shop.querySelector("[data-shop-sort]");
    var title = document.querySelector("[data-cat-title]");
    var intro = document.querySelector("[data-cat-intro]");
    var buttons = Array.prototype.slice.call(document.querySelectorAll("[data-filter]"));
    var params = new URLSearchParams(window.location.search);
    var active = params.get("cat") || shop.getAttribute("data-default-cat") || "all";
    let original = params.has("cat") ? "" : shop.dataset.originalCategory;
    var empty = shop.querySelector(".empty-state");

    function apply() {
      var shown = 0;
      cards.forEach(function (card) {
        var match = original ? card.dataset.category === original : active === "all" || card.dataset.cat === active;
        card.hidden = !match;
        if (match) shown++;
      });
      buttons.forEach(function (b) {
        var on = !original && b.getAttribute("data-filter") === active;
        if (b.tagName === "A") { if (on) b.setAttribute("aria-current", "true"); else b.removeAttribute("aria-current"); }
        else b.setAttribute("aria-pressed", String(on));
        b.classList.toggle("is-active", on);
      });
      if (count) count.textContent = shown + (shown === 1 ? " product" : " products");
      if (empty) empty.hidden = shown > 0;
      var meta = original ? {title:shop.dataset.originalName || original, intro:shop.dataset.originalDescription} : S.categories[active];
      if (title && meta) title.textContent = meta.title;
      if (intro && meta) intro.textContent = meta.intro;
      if (window.ScrollTrigger) window.ScrollTrigger.refresh();
    }

    function sortCards(mode) {
      var sorted = cards.slice().sort(function (a, b) {
        var pa = parseFloat(a.getAttribute("data-price")), pb = parseFloat(b.getAttribute("data-price"));
        if (mode === "price-asc") return pa - pb;
        if (mode === "price-desc") return pb - pa;
        if (mode === "name") return a.getAttribute("data-name").localeCompare(b.getAttribute("data-name"));
        return parseInt(a.getAttribute("data-order"), 10) - parseInt(b.getAttribute("data-order"), 10);
      });
      sorted.forEach(function (card) { grid.appendChild(card); });
      if (empty) grid.appendChild(empty);
    }

    buttons.forEach(function (b) {
      b.addEventListener("click", function (event) {
        if (b.tagName === "A") event.preventDefault();
        original = "";
        active = b.getAttribute("data-filter");
        apply();
        try {
          var url = new URL(window.location.href);
          if (window.location.pathname.startsWith("/product-category/")) url.pathname = "/product-category";
          url.searchParams.delete("category");
          if (active === "all") url.searchParams.delete("cat"); else url.searchParams.set("cat", active);
          window.history.replaceState(null, "", url);
        } catch (e) { /* file:// history is best-effort */ }
      });
    });
    if (sort && [...sort.options].some(o => o.value === params.get("sort"))) {
      sort.value = params.get("sort");
      sortCards(sort.value);
    }
    if (sort) sort.addEventListener("change", function () { sortCards(sort.value); });
    apply();
  }

  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("button[data-add-to-cart]").forEach(btn => {
      if (!S.findProduct(btn.dataset.addToCart)?.inStock) {
        btn.disabled = true;
        btn.textContent = "Out of stock";
      }
    });
    updateBadges(false);
    syncWishButtons();
    initActions();
    initShop();

  });
})();
