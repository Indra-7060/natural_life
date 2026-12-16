/* SUGARLIF — navigation.js
   Sticky header, mega menu, mobile menu and search overlay. */
(function () {
  "use strict";

  var S = (window.Sugarlif = window.Sugarlif || {});

  function lockScroll(lock) {
    document.body.classList.toggle("is-locked", lock);
    if (S.lenis) { if (lock) S.lenis.stop(); else S.lenis.start(); }
  }

  /* ---- Sticky header: shrink shadow on scroll, hide on scroll down ---- */
  function initSticky() {
    var header = document.querySelector(".site-header");
    if (!header) return;
    var last = window.scrollY;
    var ticking = false;
    function update() {
      var y = window.scrollY;
      header.classList.toggle("is-scrolled", y > 12);
      var busy = document.body.classList.contains("menu-open") || header.querySelector(".mega.is-open");
      if (!busy) header.classList.toggle("is-hidden", y > last && y > 420);
      last = y;
      ticking = false;
    }
    window.addEventListener("scroll", function () {
      if (!ticking) { window.requestAnimationFrame(update); ticking = true; }
    }, { passive: true });
    update();
  }

  /* ---- Mega menu ---- */
  function initMega() {
    var triggers = document.querySelectorAll("[data-mega-trigger]");
    if (!triggers.length) return;
    var closeTimer;

    function panelFor(trigger) { return document.getElementById(trigger.getAttribute("aria-controls")); }

    function closeAll(except) {
      triggers.forEach(function (t) {
        if (t === except) return;
        t.setAttribute("aria-expanded", "false");
        var p = panelFor(t);
        if (p) p.classList.remove("is-open");
      });
    }

    function open(trigger) {
      window.clearTimeout(closeTimer);
      closeAll(trigger);
      var panel = panelFor(trigger);
      if (!panel) return;
      trigger.setAttribute("aria-expanded", "true");
      panel.classList.add("is-open");
      if (window.gsap && !S.reduceMotion) {
        window.gsap.fromTo(panel.querySelectorAll("[data-mega-item]"),
          { y: 16, opacity: 0 },
          { y: 0, opacity: 1, duration: 0.5, stagger: 0.04, ease: "power3.out", overwrite: true });
      }
    }

    function scheduleClose() {
      window.clearTimeout(closeTimer);
      closeTimer = window.setTimeout(function () { closeAll(null); }, 180);
    }

    triggers.forEach(function (trigger) {
      var panel = panelFor(trigger);
      var item = trigger.parentElement;
      trigger.addEventListener("click", function (event) {
        event.preventDefault();
        if (trigger.getAttribute("aria-expanded") === "true") closeAll(null);
        else open(trigger);
      });
      item.addEventListener("mouseenter", function () { open(trigger); });
      item.addEventListener("mouseleave", scheduleClose);
      if (panel) {
        panel.addEventListener("mouseenter", function () { window.clearTimeout(closeTimer); });
        panel.addEventListener("mouseleave", scheduleClose);
      }
    });

    document.addEventListener("keydown", function (event) {
      if (event.key !== "Escape") return;
      triggers.forEach(function (t) {
        if (t.getAttribute("aria-expanded") === "true") { closeAll(null); t.focus(); }
      });
    });
    document.addEventListener("click", function (event) {
      if (!event.target.closest(".site-header")) closeAll(null);
    });
    document.addEventListener("focusin", function (event) {
      if (!event.target.closest(".site-header")) closeAll(null);
    });
  }

  /* ---- Mobile menu ---- */
  function initMobileMenu() {
    var toggle = document.querySelector(".menu-toggle");
    var menu = document.getElementById("mobile-menu");
    if (!toggle || !menu) return;

    function setOpen(open) {
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
      menu.classList.toggle("is-open", open);
      document.body.classList.toggle("menu-open", open);
      if (open) menu.removeAttribute("inert"); else menu.setAttribute("inert", "");
      lockScroll(open);
      if (open) {
        var first = menu.querySelector("a");
        if (first) window.setTimeout(function () { first.focus(); }, 350);
      }
    }

    menu.setAttribute("inert", "");
    toggle.addEventListener("click", function () {
      setOpen(toggle.getAttribute("aria-expanded") !== "true");
    });
    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && toggle.getAttribute("aria-expanded") === "true") { setOpen(false); toggle.focus(); }
    });
    window.matchMedia("(min-width: 1025px)").addEventListener("change", function (mq) {
      if (mq.matches) setOpen(false);
    });
  }

  /* ---- Search overlay ---- */
  function initSearch() {
    var panel = document.getElementById("search-panel");
    var openers = document.querySelectorAll("[data-search-open]");
    if (!panel || !openers.length) return;
    var input = panel.querySelector("input[type='search']");
    var results = panel.querySelector(".search-results");
    var lastFocus = null;

    var pages = [
      { title: "Low GI Science", note: "What glycemic index means", href: "/glycemic-index", words: "science gi glycemic index research low" },
      { title: "Our Story", note: "The Sugarlif journey", href: "/our-story", words: "story journey history nandagopalan" },
      { title: "Recipes & Lifestyle", note: "Everyday cooking ideas", href: "/recipes", words: "recipes cooking chapati chai halwa ladoo breakfast" },
      { title: "FAQ", note: "Common questions", href: "/faq", words: "faq questions help shipping" },
      { title: "Contact Us", note: "Pune, Maharashtra", href: "/contact-us", words: "contact phone address pune" }
    ];

    function render(query) {
      var q = query.trim().toLowerCase();
      results.textContent = "";
      var products = (S.products || []).filter(function (p) {
        return !q || (p.name + " " + p.category + " " + p.keywords).toLowerCase().indexOf(q) !== -1;
      });
      var pageHits = pages.filter(function (p) {
        return q && (p.title + " " + p.words).toLowerCase().indexOf(q) !== -1;
      });
      products.slice(0, 6).forEach(function (p) {
        var a = document.createElement("a");
        a.className = "search-result";
        a.href = p.url;
        var img = document.createElement("img");
        img.src = p.image; img.alt = ""; img.loading = "lazy"; img.width = 64; img.height = 64;
        var box = document.createElement("div");
        var strong = document.createElement("strong"); strong.textContent = p.name;
        var span = document.createElement("span"); span.textContent = p.category + " · " + S.priceLabel(p);
        box.appendChild(strong); box.appendChild(span);
        a.appendChild(img); a.appendChild(box);
        results.appendChild(a);
      });
      pageHits.forEach(function (p) {
        var a = document.createElement("a");
        a.className = "search-result";
        a.href = p.href;
        a.style.gridTemplateColumns = "1fr";
        var strong = document.createElement("strong"); strong.textContent = p.title;
        var span = document.createElement("span"); span.textContent = p.note;
        a.appendChild(strong); a.appendChild(span);
        results.appendChild(a);
      });
      if (!results.children.length) {
        var p = document.createElement("p");
        p.className = "muted";
        p.textContent = "Nothing matched “" + query + "”. Try sugar, atta, jaggery or honey.";
        results.appendChild(p);
      }
    }

    function setOpen(open) {
      panel.classList.toggle("is-open", open);
      if (open) panel.removeAttribute("inert"); else panel.setAttribute("inert", "");
      lockScroll(open);
      if (open) {
        lastFocus = document.activeElement;
        render(input.value);
        window.setTimeout(function () { input.focus(); }, 200);
      } else if (lastFocus) {
        lastFocus.focus();
      }
    }

    panel.setAttribute("inert", "");
    openers.forEach(function (btn) { btn.addEventListener("click", function () { setOpen(true); }); });
    panel.addEventListener("click", function (event) {
      if (event.target === panel || event.target.closest("[data-search-close]")) setOpen(false);
      var chip = event.target.closest("[data-search-term]");
      if (chip) { input.value = chip.getAttribute("data-search-term"); render(input.value); input.focus(); }
    });
    input.addEventListener("input", function () { render(input.value); });
    panel.querySelector("form").addEventListener("submit", function (event) {
      event.preventDefault();
      var first = results.querySelector("a");
      if (first) window.location.href = first.getAttribute("href");
    });
    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && panel.classList.contains("is-open")) setOpen(false);
      if (event.key === "/" && !/input|textarea|select/i.test(document.activeElement.tagName) && !panel.classList.contains("is-open")) {
        event.preventDefault();
        setOpen(true);
      }
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initSticky();
    initMega();
    initMobileMenu();
    initSearch();
  });
})();
