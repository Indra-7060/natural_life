/* SUGARLIF — animations.js
   GSAP + ScrollTrigger (+ optional Lenis). Everything here is progressive
   enhancement: if GSAP is missing or the visitor prefers reduced motion, the
   page stays fully visible and usable. */
(function () {
  "use strict";

  var S = (window.Sugarlif = window.Sugarlif || {});
  var root = document.documentElement;

  function boot() {
    var gsap = window.gsap;
    var ScrollTrigger = window.ScrollTrigger;
    if (!gsap || !ScrollTrigger || S.reduceMotion) return;

    try {
      gsap.registerPlugin(ScrollTrigger);
      gsap.defaults({ ease: "power3.out", duration: 0.9 });
      splitHeadings();
      root.classList.add("gsap-on");
      initLenis(gsap, ScrollTrigger);
      initReveals(gsap, ScrollTrigger);
      initImageReveals(gsap);
      initParallax(gsap);
      initScrollProgress(gsap);
      initTimeline(gsap);
      initCurves(gsap);
      initHorizontal(gsap, ScrollTrigger);
      if (S.ready) playHero(gsap); else document.addEventListener("sugarlif:ready", function () { playHero(gsap); }, { once: true });
      window.addEventListener("load", function () { ScrollTrigger.refresh(); });
    } catch (error) {
      /* Never leave content hidden because an animation failed. */
      root.classList.remove("gsap-on");
      if (window.console) console.warn("Sugarlif animations disabled:", error);
    }
  }

  /* Wrap each word of [data-split] headings so lines can rise into view. */
  function splitHeadings() {
    document.querySelectorAll("[data-split]").forEach(function (heading) {
      if (heading.dataset.splitDone) return;
      heading.dataset.splitDone = "1";
      heading.setAttribute("aria-label", heading.textContent.replace(/\s+/g, " ").trim());
      var walk = function (node, parent) {
        Array.prototype.slice.call(node.childNodes).forEach(function (child) {
          if (child.nodeType === 3) {
            var parts = child.textContent.split(/(\s+)/);
            var frag = document.createDocumentFragment();
            parts.forEach(function (part) {
              if (!part) return;
              if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(" ")); return; }
              var word = document.createElement("span");
              word.className = "word";
              word.setAttribute("aria-hidden", "true");
              var inner = document.createElement("span");
              inner.textContent = part;
              word.appendChild(inner);
              frag.appendChild(word);
            });
            parent.replaceChild(frag, child);
          } else if (child.nodeType === 1 && child.tagName !== "BR") {
            walk(child, child);
          }
        });
      };
      walk(heading, heading);
    });
  }

  function initLenis(gsap, ScrollTrigger) {
    var coarse = window.matchMedia("(pointer: coarse)").matches;
    if (!window.Lenis || coarse) return; /* native touch scrolling is already smooth */
    var lenis = new window.Lenis({ duration: 1.05, smoothWheel: true });
    S.lenis = lenis;
    lenis.on("scroll", ScrollTrigger.update);
    gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);
  }

  function initReveals(gsap, ScrollTrigger) {
    /* Single elements */
    var singles = gsap.utils.toArray("[data-reveal]").filter(function (el) { return !el.closest("[data-hero]"); });
    gsap.set(singles, { y: 32 });
    ScrollTrigger.batch(singles, {
      start: "top 88%",
      once: true,
      onEnter: function (batch) { gsap.to(batch, { opacity: 1, y: 0, stagger: 0.09, overwrite: true }); }
    });

    /* Split headings outside the hero */
    gsap.utils.toArray("[data-split]").forEach(function (heading) {
      if (heading.closest("[data-hero]")) return;
      var words = heading.querySelectorAll(".word > span");
      gsap.set(words, { yPercent: 110 });
      ScrollTrigger.create({
        trigger: heading,
        start: "top 88%",
        once: true,
        onEnter: function () { gsap.to(words, { yPercent: 0, duration: 1, stagger: 0.035, ease: "power4.out" }); }
      });
    });

    /* Staggered groups: product cards, reasons, editorial cards */
    gsap.utils.toArray("[data-stagger]").forEach(function (group) {
      var items = Array.prototype.slice.call(group.children);
      gsap.set(items, { y: 44 });
      ScrollTrigger.create({
        trigger: group,
        start: "top 85%",
        once: true,
        onEnter: function () {
          gsap.to(items, { opacity: 1, y: 0, duration: 0.95, stagger: 0.09, clearProps: "transform" });
        }
      });
    });
  }

  function initImageReveals(gsap) {
    gsap.utils.toArray("[data-img-reveal]").forEach(function (frame) {
      if (frame.closest("[data-hero]")) return;
      var img = frame.querySelector("img");
      var tl = gsap.timeline({ scrollTrigger: { trigger: frame, start: "top 85%", once: true } });
      tl.to(frame, { clipPath: "inset(0% 0 0 0)", duration: 1.3, ease: "power4.inOut" });
      if (img) tl.to(img, { scale: 1, duration: 1.6, ease: "power3.out" }, 0);
    });
  }

  function initParallax(gsap) {
    gsap.utils.toArray("[data-parallax]").forEach(function (frame) {
      var target = frame.querySelector("img") || frame;
      var amount = parseFloat(frame.getAttribute("data-parallax")) || 8;
      gsap.fromTo(target, { yPercent: -amount }, {
        yPercent: amount,
        ease: "none",
        scrollTrigger: { trigger: frame, start: "top bottom", end: "bottom top", scrub: true }
      });
    });
    gsap.utils.toArray("[data-float]").forEach(function (el) {
      gsap.to(el, {
        y: -parseFloat(el.getAttribute("data-float") || 40),
        ease: "none",
        scrollTrigger: { trigger: el.parentElement, start: "top bottom", end: "bottom top", scrub: 0.6 }
      });
    });
  }

  function initScrollProgress(gsap) {
    var bar = document.querySelector(".scroll-progress");
    if (!bar) return;
    gsap.to(bar, {
      scaleX: 1,
      ease: "none",
      scrollTrigger: { trigger: document.body, start: "top top", end: "bottom bottom", scrub: 0.3 }
    });
  }

  function initTimeline(gsap) {
    gsap.utils.toArray(".timeline").forEach(function (timeline) {
      var progress = timeline.querySelector(".timeline__progress");
      if (!progress) return;
      gsap.to(progress, {
        scaleY: 1,
        ease: "none",
        scrollTrigger: { trigger: timeline, start: "top 70%", end: "bottom 60%", scrub: 0.5 }
      });
    });
  }

  /* Draw the blood-glucose response curves in the science diagram. */
  function initCurves(gsap) {
    gsap.utils.toArray(".gi-curve").forEach(function (svg) {
      var curves = svg.querySelectorAll(".curve");
      curves.forEach(function (path) {
        var length = path.getTotalLength();
        gsap.set(path, { strokeDasharray: length, strokeDashoffset: length });
      });
      gsap.to(curves, {
        strokeDashoffset: 0,
        duration: 2,
        stagger: 0.35,
        ease: "power2.inOut",
        scrollTrigger: { trigger: svg, start: "top 80%", once: true }
      });
    });
    gsap.utils.toArray(".gi-bar").forEach(function (bar) {
      gsap.from(bar.children, {
        scaleX: 0,
        transformOrigin: "left center",
        duration: 1,
        stagger: 0.15,
        ease: "power3.inOut",
        scrollTrigger: { trigger: bar, start: "top 85%", once: true }
      });
    });
  }

  /* Pinned horizontal scroll for editorial rails, desktop only. */
  function initHorizontal(gsap, ScrollTrigger) {
    var mm = gsap.matchMedia();
    mm.add("(min-width: 1025px)", function () {
      gsap.utils.toArray("[data-hscroll]").forEach(function (section) {
        var track = section.querySelector(".hscroll__track");
        if (!track) return;
        var distance = function () { return Math.max(0, track.scrollWidth - window.innerWidth); };
        if (distance() < 80) return;
        gsap.to(track, {
          x: function () { return -distance(); },
          ease: "none",
          scrollTrigger: {
            trigger: section,
            start: "center center",
            end: function () { return "+=" + distance(); },
            pin: true,
            scrub: 0.6,
            invalidateOnRefresh: true,
            anticipatePin: 1
          }
        });
      });
    });
  }

  /* Hero entrance, played once the loader has cleared. */
  function playHero(gsap) {
    var hero = document.querySelector("[data-hero]");
    if (!hero) return;
    var words = hero.querySelectorAll("[data-split] .word > span");
    var fades = hero.querySelectorAll("[data-reveal]");
    var frame = hero.querySelector("[data-img-reveal]");
    var photo = frame ? frame.querySelector("img") : null;
    var pops = hero.querySelectorAll("[data-pop]");

    var tl = gsap.timeline({ defaults: { ease: "power4.out" } });
    gsap.set(words, { yPercent: 110 });
    gsap.set(fades, { y: 26 });
    gsap.set(pops, { scale: 0.6, opacity: 0, rotate: -8 });

    if (frame) tl.to(frame, { clipPath: "inset(0% 0 0 0)", duration: 1.5, ease: "power4.inOut" }, 0);
    if (photo) tl.to(photo, { scale: 1.08, duration: 2, ease: "power3.out" }, 0);
    tl.to(words, { yPercent: 0, duration: 1.15, stagger: 0.07 }, 0.15);
    tl.to(fades, { opacity: 1, y: 0, duration: 0.9, stagger: 0.1 }, 0.6);
    tl.to(pops, { scale: 1, opacity: 1, rotate: 0, duration: 0.9, stagger: 0.12, ease: "back.out(1.6)" }, 0.95);
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot);
  else boot();
})();
