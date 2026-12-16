/* SUGARLIF — interactions.js
   Accordions, tabs, quantity steppers, product gallery, variant pricing,
   sliders and forms. */
(function () {
  "use strict";

  var S = (window.Sugarlif = window.Sugarlif || {});

  /* ---- Accordions ---- */
  function initAccordions() {
    document.querySelectorAll(".accordion__btn").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var open = btn.getAttribute("aria-expanded") === "true";
        var group = btn.closest("[data-accordion-single]");
        if (group && !open) {
          group.querySelectorAll(".accordion__btn[aria-expanded='true']").forEach(function (other) {
            other.setAttribute("aria-expanded", "false");
            other.closest(".accordion__item").classList.remove("is-open");
          });
        }
        btn.setAttribute("aria-expanded", String(!open));
        btn.closest(".accordion__item").classList.toggle("is-open", !open);
        window.setTimeout(function () { if (window.ScrollTrigger) window.ScrollTrigger.refresh(); }, 520);
      });
    });
  }

  /* ---- Tabs (arrow-key navigable) ---- */
  function initTabs() {
    document.querySelectorAll("[data-tabs]").forEach(function (tabs) {
      var tabEls = Array.prototype.slice.call(tabs.querySelectorAll("[role='tab']"));
      function select(tab, focus) {
        tabEls.forEach(function (t) {
          var on = t === tab;
          t.setAttribute("aria-selected", String(on));
          t.tabIndex = on ? 0 : -1;
          var panel = document.getElementById(t.getAttribute("aria-controls"));
          if (panel) panel.hidden = !on;
        });
        if (focus) tab.focus();
        if (window.ScrollTrigger) window.ScrollTrigger.refresh();
      }
      tabEls.forEach(function (tab, i) {
        tab.addEventListener("click", function () { select(tab, false); });
        tab.addEventListener("keydown", function (event) {
          var next = null;
          if (event.key === "ArrowRight") next = tabEls[(i + 1) % tabEls.length];
          if (event.key === "ArrowLeft") next = tabEls[(i - 1 + tabEls.length) % tabEls.length];
          if (event.key === "Home") next = tabEls[0];
          if (event.key === "End") next = tabEls[tabEls.length - 1];
          if (next) { event.preventDefault(); select(next, true); }
        });
      });
    });
  }

  /* ---- Quantity steppers (product page) ---- */
  function initQty() {
    document.querySelectorAll("[data-qty]").forEach(function (box) {
      var input = box.querySelector("input");
      box.addEventListener("click", function (event) {
        var btn = event.target.closest("button[data-step]");
        if (!btn) return;
        var value = (parseInt(input.value, 10) || 1) + parseInt(btn.getAttribute("data-step"), 10);
        input.value = String(Math.min(20, Math.max(1, value)));
      });
      input.addEventListener("change", function () {
        input.value = String(Math.min(20, Math.max(1, parseInt(input.value, 10) || 1)));
      });
    });
  }

  /* ---- Product gallery ---- */
  function initGallery() {
    document.querySelectorAll("[data-gallery]").forEach(function (gallery) {
      var stage = gallery.querySelector("[data-gallery-stage]");
      var thumbs = gallery.querySelectorAll("[data-gallery-thumb]");
      thumbs.forEach(function (thumb) {
        thumb.addEventListener("click", function () {
          if (thumb.getAttribute("aria-current") === "true") return;
          thumbs.forEach(function (t) { t.removeAttribute("aria-current"); });
          thumb.setAttribute("aria-current", "true");
          stage.classList.add("is-swapping");
          window.setTimeout(function () {
            stage.src = thumb.getAttribute("data-full");
            stage.alt = thumb.getAttribute("data-alt") || stage.alt;
            stage.onload = function () { stage.classList.remove("is-swapping"); };
            window.setTimeout(function () { stage.classList.remove("is-swapping"); }, 600);
          }, 200);
        });
      });
    });
  }

  /* ---- Variant pricing on the product page ---- */
  function initVariants() {
    document.querySelectorAll("[data-product-form]").forEach(function (form) {
      var priceEl = form.querySelector("[data-variant-price]");
      var noteEl = form.querySelector("[data-variant-note]");
      var id = form.getAttribute("data-product-form");
      if (!priceEl || !S.findProduct) return;
      var product = S.findProduct(id);
      if (!product) return;
      function update() {
        var checked = form.querySelector("input[name='variant']:checked");
        var variant = S.findVariant(product, checked ? checked.value : null);
        priceEl.textContent = "";
        if (variant.was) {
          var del = document.createElement("del");
          del.textContent = S.money(variant.was);
          priceEl.appendChild(del);
        }
        priceEl.appendChild(document.createTextNode(S.money(variant.price)));
        if (noteEl) noteEl.textContent = variant.label + " pack";
      }
      form.addEventListener("change", function (event) {
        if (event.target.name === "variant") update();
      });
      update();
    });
  }

  /* ---- Sliders (Swiper, with a native scroll-snap fallback in CSS) ---- */
  function initSliders() {
    if (!window.Swiper) return;
    document.querySelectorAll(".testimonial-swiper").forEach(function (el) {
      var section = el.closest("section") || document;
      new window.Swiper(el, {
        slidesPerView: 1.08,
        spaceBetween: 16,
        grabCursor: true,
        keyboard: { enabled: true, onlyInViewport: true },
        a11y: { enabled: true },
        navigation: {
          prevEl: section.querySelector("[data-slider-prev]"),
          nextEl: section.querySelector("[data-slider-next]")
        },
        breakpoints: {
          720: { slidesPerView: 2, spaceBetween: 24 },
          1180: { slidesPerView: 3, spaceBetween: 28 }
        }
      });
    });
  }

  function initForms() {
    document.querySelectorAll("form[data-form]").forEach(form => {
      const msg = form.parentElement.querySelector(".form-msg");
      const submit = form.querySelector("button[type=submit]");
      form.addEventListener("submit", async event => {
        event.preventDefault();
        submit.disabled = true;
        try {
          const result = await S.post(form.action, new FormData(form));
          msg.classList.remove("is-error");
          msg.textContent = result.message;
          form.reset();
        } catch (error) {
          msg.classList.add("is-error");
          msg.textContent = error instanceof SyntaxError ? "Refresh the page and try again." : error.message;
        } finally { submit.disabled = false; }
      });
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initAccordions();
    initTabs();
    initQty();
    initGallery();
    initVariants();
    initSliders();
    initForms();
  });
})();
