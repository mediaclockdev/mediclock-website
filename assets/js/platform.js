/* ============================================================
   platform.js — the platform pages' own sections (Zoho, Salesforce)
   Loaded after home-new.js. Only the picture panels need a script; the
   other platform sections (includes/sections/platform/) move with CSS and
   home-new's reveal-on-scroll.
   ============================================================ */
(function () {
  "use strict";

  /* * Picture panels (clouds.php) — one panel open at a time. Hovering opens
     one on desktop (a mouse, wide screen); clicking or tapping anywhere on a
     panel opens it everywhere; its title is a button, so Tab + Enter works. */
  document.querySelectorAll("[data-pf-clouds]").forEach(function (root) {
    const panels = [...root.querySelectorAll(".pf-cloud")];
    if (!panels.length) return;
    const hoverWide = matchMedia("(hover: hover) and (min-width: 992px)");
    const open = function (panel) {
      panels.forEach(function (p) {
        const on = p === panel;
        p.classList.toggle("is-active", on);
        const btn = p.querySelector(".pf-cloud-toggle");
        if (btn) btn.setAttribute("aria-expanded", on ? "true" : "false");
      });
    };
    // panels.forEach(function (panel) {
    //   panel.addEventListener("mouseenter", function () {
    //     if (hoverWide.matches) open(panel);
    //   });
    //   panel.addEventListener("click", function () {
    //     open(panel);
    //   });
    /* hover waits a moment, so a mouse passing over the row on its way down
       the page doesn't flick every panel open in turn */
    let hoverTimer = 0;
    /* stacked (tablets, phones): while the panels slide, the tapped panel is
       held where it was on screen, so one closing above it doesn't pull it
       up and away; then, if its bottom is off screen, it glides into view */
    const stacked = matchMedia("(max-width: 991.98px)");
    const still = matchMedia("(prefers-reduced-motion: reduce)");
    let holding = 0;
    const tap = function (panel) {
      if (panel.classList.contains("is-active")) return;
      const startTop = panel.getBoundingClientRect().top;
      const until = performance.now() + 640;
      open(panel);
      cancelAnimationFrame(holding);
      (function hold() {
        const drift = panel.getBoundingClientRect().top - startTop;
        if (Math.abs(drift) > 0.5) window.scrollBy({ top: drift, behavior: "instant" });
        if (performance.now() < until) {
          holding = requestAnimationFrame(hold);
          return;
        }
        const r = panel.getBoundingClientRect();
        const below = r.bottom - (window.innerHeight - 16);
        if (below > 0) window.scrollBy({ top: Math.min(below, r.top - 90), behavior: still.matches ? "instant" : "smooth" });
      })();
    };
    panels.forEach(function (panel) {
      panel.addEventListener("mouseenter", function () {
        if (!hoverWide.matches) return;
        clearTimeout(hoverTimer);
        hoverTimer = setTimeout(function () {
          open(panel);
        }, 110);
      });
      panel.addEventListener("mouseleave", function () {
        clearTimeout(hoverTimer);
      });
      panel.addEventListener("click", function () {
        clearTimeout(hoverTimer);
        if (stacked.matches) tap(panel);
        else open(panel);
      });
      const btn = panel.querySelector(".pf-cloud-toggle");
      if (btn) btn.addEventListener("focus", function () {
        if (hoverWide.matches) open(panel);
      });
    });
  });
})();
