/* SUGARLIF — main.js
   Boot sequence: page loader, announcement bar, page transitions, small utilities.
   Exposes window.Sugarlif as the shared namespace for the other scripts. */
(function () {
  "use strict";

  var S = (window.Sugarlif = window.Sugarlif || {});
  var root = document.documentElement;
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  S.reduceMotion = reduceMotion;
  S.ready = false;

  S.store = {
    get: function (key, fallback) {
      try {
        var raw = window.localStorage.getItem(key);
        return raw ? JSON.parse(raw) : fallback;
      } catch (e) {
        return fallback;
      }
    },
    set: function (key, value) {
      try {
        window.localStorage.setItem(key, JSON.stringify(value));
      } catch (e) {
        /* storage unavailable: state lives in memory for this page only */
      }
    }
  };

  function markReady() {
    if (S.ready) return;
    S.ready = true;
    document.dispatchEvent(new CustomEvent("sugarlif:ready"));
  }

  /* ---- Page loader (first page of a visit only) ---- */
  function initLoader() {
    var loader = document.querySelector(".page-loader");
    var seen = false;
    try {
      seen = window.sessionStorage.getItem("sugarlif:seen") === "1";
      window.sessionStorage.setItem("sugarlif:seen", "1");
    } catch (e) {
      seen = false;
    }
    if (!loader || seen || reduceMotion) {
      if (loader) loader.remove();
      markReady();
      return;
    }
    var started = Date.now();
    var finished = false;
    function finish() {
      if (finished) return;
      finished = true;
      var wait = Math.max(0, 1000 - (Date.now() - started));
      window.setTimeout(function () {
        loader.classList.add("is-done");
        markReady();
        window.setTimeout(function () { loader.remove(); }, 1000);
      }, wait);
    }
    if (document.readyState === "complete") finish();
    else window.addEventListener("load", finish);
    window.setTimeout(finish, 3000); /* never hold the page hostage to a slow asset */
  }

  /* ---- Announcement bar ---- */
  function initAnnouncements() {
    var items = document.querySelectorAll(".announce__item");
    if (items.length < 2 || reduceMotion) return;
    var index = 0;
    window.setInterval(function () {
      items[index].classList.remove("is-active");
      items[index].setAttribute("aria-hidden", "true");
      index = (index + 1) % items.length;
      items[index].classList.add("is-active");
      items[index].removeAttribute("aria-hidden");
    }, 4500);
  }

  /* ---- Page transitions between internal pages ---- */
  function initPageTransitions() {
    var veil = document.querySelector(".page-veil");
    if (!veil || reduceMotion) return;
    document.addEventListener("click", function (event) {
      var link = event.target.closest("a[href]");
      if (!link || event.defaultPrevented) return;
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
      var href = link.getAttribute("href");
      if (!href || href.charAt(0) === "#" || link.target === "_blank" || link.hasAttribute("download")) return;
      if (/^(https?:|mailto:|tel:)/i.test(href)) return;
      var samePage = link.pathname === location.pathname && link.search === location.search;
      if (samePage && href.indexOf("#") !== -1) return;
      event.preventDefault();
      veil.classList.add("is-active");
      window.setTimeout(function () { window.location.href = href; }, 420);
    });
    window.addEventListener("pageshow", function () { veil.classList.remove("is-active"); });
  }

  /* ---- Utilities ---- */
  function initYear() {
    document.querySelectorAll("[data-year]").forEach(function (el) {
      el.textContent = String(new Date().getFullYear());
    });
  }

  function initAnchors() {
    document.addEventListener("click", function (event) {
      var link = event.target.closest('a[href^="#"]');
      if (!link) return;
      var id = link.getAttribute("href").slice(1);
      if (!id) { event.preventDefault(); return; }
      var target = document.getElementById(id);
      if (!target) return;
      event.preventDefault();
      if (S.lenis) S.lenis.scrollTo(target, { offset: -90 });
      else target.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "start" });
      if (!target.hasAttribute("tabindex")) target.setAttribute("tabindex", "-1");
      target.focus({ preventScroll: true });
    });
  }

  S.toast = function (message, linkHref, linkLabel) {
    var toast = document.querySelector(".toast");
    if (!toast) return;
    toast.textContent = "";
    var text = document.createElement("span");
    text.textContent = message;
    toast.appendChild(text);
    if (linkHref) {
      var a = document.createElement("a");
      a.href = linkHref;
      a.textContent = linkLabel || "View";
      toast.appendChild(a);
    }
    toast.classList.add("is-visible");
    window.clearTimeout(S._toastTimer);
    S._toastTimer = window.setTimeout(function () { toast.classList.remove("is-visible"); }, 3600);
  };

  // Native forms (e.g. account settings) can redirect back with a flash message.
  // Consume the position once, only on the same route. Leave navigation and anchors alone.
  function initFormPosition() {
    const key = "sugarlif:form-position";
    window.addEventListener("submit", event => {
      if (event.defaultPrevented || event.target.method !== "post" || event.target.target) return;
      try {
        sessionStorage.setItem(key, JSON.stringify({path: location.pathname, y: scrollY, time: Date.now()}));
      } catch (_) { /* Storage can be disabled. */ }
    });
    try {
      const saved = JSON.parse(sessionStorage.getItem(key));
      sessionStorage.removeItem(key);
      if (!saved || !saved.y || location.hash || saved.path !== location.pathname || Date.now() - saved.time > 60000) return;
      const flash = document.querySelector("main .flash");
      if (!flash) return;
      window.scrollTo({top: saved.y, behavior: "instant"});
      if (flash.getBoundingClientRect().bottom < 100) S.toast(flash.textContent.trim());
    } catch (_) { /* Keep native scrolling when storage is unavailable. */ }
  }

  document.addEventListener("DOMContentLoaded", function () {
    initFormPosition();
    initLoader();
    initAnnouncements();
    initPageTransitions();
    initYear();
    initAnchors();
  });
})();
