/* SUGARLIF — home.js (index.html only)
   Keeps the homepage in step with the catalogue in products.js: prices, pack
   sizes, offer badges, stock and the free-shipping line are read from
   S.products, so nothing on the homepage can drift from the shop.
   Also renders customer reviews once approved ones are added below, and hides
   any section that has nothing approved to show.
   Load after products.js and before interactions.js. */
(function () {
  "use strict";

  var S = (window.Sugarlif = window.Sugarlif || {});

  /* ---- Homepage content that is waiting on the client ----
     Reviews: the section stays hidden until at least one entry has
     approved: true and the customer's own words in `text`. Set
     verified: true only where the store confirms the purchase. The entries
     below are the reviewers listed on natural-life.in; their wording has not
     been supplied yet, so none is published. */
  S.home = {
    reviews: [
      { name: "Kiran Kumar", source: "Amazon customer", product: "Low GI Sugar", rating: 5, verified: false, text: "", approved: false },
      { name: "AKS Mineral", source: "Amazon customer", product: "Low GI Wheat Flour", rating: 5, verified: false, text: "", approved: false },
      { name: "A. Mailerum Perumal", source: "Amazon customer", product: "Honey", rating: 5, verified: false, text: "", approved: false },
      { name: "Sarfraz Shaikh", source: "Amazon customer", product: "Honey", rating: 5, verified: false, text: "", approved: false },
      { name: "Balamurugan", source: "Amazon customer", product: "Low GI Sugar", rating: 5, verified: false, text: "", approved: false }
    ]
  };

  function el(tag, cls, text) {
    var node = document.createElement(tag);
    if (cls) node.className = cls;
    if (text != null) node.textContent = text;
    return node;
  }

  function cheapest(product) {
    return product.variants.reduce(function (a, b) { return b.price < a.price ? b : a; });
  }

  /* The variant with the largest saving, or null when nothing is on offer. */
  function bestOffer(product) {
    var best = null;
    product.variants.forEach(function (v) {
      if (v.was && v.was > v.price && (!best || v.was - v.price > best.was - best.price)) best = v;
    });
    return best;
  }

  function packsLabel(product, long) {
    var labels = product.variants.map(function (v) { return v.label; });
    if (labels.length === 1) return long ? labels[0] + " pack" : "/ " + labels[0];
    if (labels.length > 3) return labels[0] + " to " + labels[labels.length - 1] + " packs";
    return (long ? "" : "/ ") + labels.join(", ");
  }

  function fillPrice(node, product) {
    var v = cheapest(product);
    node.textContent = "";
    if (v.was && v.was > v.price) node.appendChild(el("del", null, S.money(v.was)));
    node.appendChild(document.createTextNode((product.variants.length > 1 ? "From " : "") + S.money(v.price)));
  }

  /* ---- Prices, packs, offers and stock from products.js ---- */
  function initProducts() {
    if (!S.findProduct) return;
    document.querySelectorAll("[data-home-product]").forEach(function (box) {
      var product = S.findProduct(box.getAttribute("data-home-product"));
      if (!product) return;
      var offer = bestOffer(product);
      var isCard = box.hasAttribute("data-product-card");

      box.querySelectorAll("[data-home-price]").forEach(function (node) { fillPrice(node, product); });
      box.querySelectorAll("[data-home-packs]").forEach(function (node) { node.textContent = packsLabel(product, !isCard); });
      box.querySelectorAll("[data-home-offer]").forEach(function (node) {
        node.hidden = !(offer && product.inStock);
        if (offer) node.textContent = "Save " + S.money(offer.was - offer.price);
      });
      box.querySelectorAll("[data-home-out]").forEach(function (node) { node.hidden = product.inStock; });
      box.querySelectorAll("[data-home-stock]").forEach(function (node) {
        node.textContent = product.inStock ? "In stock" : "Out of stock";
        node.classList.toggle("is-out", !product.inStock);
      });
      box.querySelectorAll("[data-add-to-cart]").forEach(function (btn) {
        if (product.inStock) { btn.disabled = false; return; }
        btn.disabled = true;
        btn.textContent = "Out of stock";
      });
    });

    document.querySelectorAll("[data-home-freeship]").forEach(function (node) {
      if (S.freeShippingThreshold > 0) node.textContent = "Free shipping on orders of " + S.money(S.freeShippingThreshold) + " or more";
      else node.hidden = true;
    });
  }

  /* ---- Promo line in the final CTA: only when an offer is live ----
     Prefers the featured product, then the first in-stock product on offer. */
  function initPromo() {
    if (!S.products) return;
    document.querySelectorAll("[data-home-promo]").forEach(function (node) {
      var featured = S.findProduct(node.getAttribute("data-home-promo"));
      var list = (featured ? [featured] : []).concat(S.products);
      var product = null, offer = null;
      for (var i = 0; i < list.length && !offer; i++) {
        if (!list[i].inStock) continue;
        offer = bestOffer(list[i]);
        if (offer) product = list[i];
      }
      if (!offer) { node.hidden = true; return; }
      var link = el("a", null, "Offer: " + product.name + " now " + S.money(offer.price) + ", was " + S.money(offer.was));
      link.href = product.url;
      node.textContent = "";
      node.appendChild(link);
      node.hidden = false;
    });
  }

  /* ---- Reviews: rendered only from approved entries ---- */
  function initReviews() {
    var section = document.querySelector("[data-home-reviews]");
    if (!section) return;
    var list = section.querySelector("[data-home-reviews-list]");
    var reviews = (S.home.reviews || []).filter(function (r) {
      return r && r.approved === true && typeof r.text === "string" && r.text.trim() && r.name;
    });
    if (!list || !reviews.length) { section.hidden = true; return; }

    reviews.forEach(function (r) {
      var slide = el("li", "swiper-slide");
      var figure = el("figure", "voice");
      var mark = el("div", "voice__mark", "“");
      mark.setAttribute("aria-hidden", "true");
      figure.appendChild(mark);
      figure.appendChild(el("blockquote", "voice__text", r.text.trim()));

      var who = el("figcaption", "voice__who");
      var avatar = el("span", "voice__avatar", r.name.charAt(0).toUpperCase());
      avatar.setAttribute("aria-hidden", "true");
      var meta = el("span");
      meta.appendChild(el("strong", null, r.name));
      var details = [];
      if (r.verified === true) details.push("Verified purchase");
      else if (r.source) details.push(r.source);
      if (r.product) details.push(r.product);
      var line = el("span", null, details.join(" · "));
      var rating = Math.round(Number(r.rating));
      if (rating >= 1 && rating <= 5) {
        if (details.length) line.appendChild(document.createTextNode(" · "));
        var stars = el("span", null, "★★★★★".slice(0, rating) + "☆☆☆☆☆".slice(0, 5 - rating));
        stars.setAttribute("role", "img");
        stars.setAttribute("aria-label", "Rated " + rating + " out of 5");
        line.appendChild(stars);
      }
      meta.appendChild(line);
      who.appendChild(avatar);
      who.appendChild(meta);
      figure.appendChild(who);
      slide.appendChild(figure);
      list.appendChild(slide);
    });
    section.hidden = false;
  }

  /* ---- Hide a section when every card in it is still pending ---- */
  function initEmptySections() {
    document.querySelectorAll("[data-hide-if-empty]").forEach(function (section) {
      var items = section.querySelectorAll("[data-item]");
      var visible = Array.prototype.filter.call(items, function (item) { return !item.hidden; });
      if (!visible.length) section.hidden = true;
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initProducts();
    initPromo();
    initReviews();
    initEmptySections();
  });
})();
