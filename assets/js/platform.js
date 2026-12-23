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
  /* * What we do, roadmap design (services.php) — one service open at a
     time. A mouse opens one on hover (after a moment, so passing over the
     list doesn't flick through them); a click or tap opens one anywhere;
     its title is a button, and the up/down arrow keys move between them.
     Stacked (tablets, phones), the tapped service is held where it was
     while the one above closes, then brought fully into view. */
  document.querySelectorAll("[data-pf-services]").forEach(function (root) {
    const items = [...root.querySelectorAll(".pf-svc-item")];
    const panels = [...root.querySelectorAll(".pf-svc-panel")];
    if (!items.length) return;
    const hoverWide = matchMedia("(hover: hover) and (min-width: 992px)");
    const stacked = matchMedia("(max-width: 991.98px)");
    const still = matchMedia("(prefers-reduced-motion: reduce)");
    const open = function (index) {
      items.forEach(function (item, i) {
        const on = i === index;
        item.classList.toggle("is-active", on);
        const btn = item.querySelector(".pf-svc-btn");
        if (btn) btn.setAttribute("aria-expanded", on ? "true" : "false");
      });
      panels.forEach(function (panel, i) {
        panel.classList.toggle("is-active", i === index);
      });
    };
    let holding = 0;
    const tap = function (index) {
      const item = items[index];
      if (item.classList.contains("is-active")) return;
      const startTop = item.getBoundingClientRect().top;
      const until = performance.now() + 560;
      open(index);
      cancelAnimationFrame(holding);
      (function hold() {
        const drift = item.getBoundingClientRect().top - startTop;
        if (Math.abs(drift) > 0.5) window.scrollBy({ top: drift, behavior: "instant" });
        if (performance.now() < until) {
          holding = requestAnimationFrame(hold);
          return;
        }
        const r = item.getBoundingClientRect();
        const below = r.bottom - (window.innerHeight - 16);
        if (below > 0) window.scrollBy({ top: Math.min(below, r.top - 90), behavior: still.matches ? "instant" : "smooth" });
      })();
    };
    let hoverTimer = 0;
    items.forEach(function (item, index) {
      const btn = item.querySelector(".pf-svc-btn");
      item.addEventListener("pointerenter", function (ev) {
        if (ev.pointerType !== "mouse" || !hoverWide.matches) return;
        clearTimeout(hoverTimer);
        hoverTimer = setTimeout(function () {
          open(index);
        }, 90);
      });
      item.addEventListener("pointerleave", function () {
        clearTimeout(hoverTimer);
      });
      if (!btn) return;
      btn.addEventListener("click", function () {
        clearTimeout(hoverTimer);
        if (stacked.matches) tap(index);
        else open(index);
      });
      btn.addEventListener("keydown", function (ev) {
        let next = -1;
        if (ev.key === "ArrowDown") next = (index + 1) % items.length;
        if (ev.key === "ArrowUp") next = (index - 1 + items.length) % items.length;
        if (next < 0) return;
        ev.preventDefault();
        const nb = items[next].querySelector(".pf-svc-btn");
        if (nb) nb.focus();
        if (!stacked.matches) open(next);
      });
    });
  });

  /* * What you can build, AppSheet page (usecases.php) — one row chosen at a
     time: its picture fades in and the line under it names it. Hover (after
     a moment), click/tap, or the up/down arrow keys. Phones: the picture sits
     inside the chosen row, under its text (below the whole list, a tap changed
     it off screen); the tapped row is held where it was, then the picture is
     brought fully into view. */
  document.querySelectorAll("[data-pf-usecases]").forEach(function (root) {
    const items = [...root.querySelectorAll(".pf-uc-item")];
    const btns = [...root.querySelectorAll(".pf-uc-btn")];
    const pics = [...root.querySelectorAll(".pf-uc-pic")];
    const count = root.querySelector(".pf-uc-count");
    const name = root.querySelector(".pf-uc-name");
    if (!items.length || btns.length !== items.length) return;
    const hover = matchMedia("(hover: hover)");
    const phone = matchMedia("(max-width: 767.98px)");
    const still = matchMedia("(prefers-reduced-motion: reduce)");
    const visual = root.querySelector(".pf-uc-visual");
    let current = 0;
    const place = function () {
      if (!visual) return;
      const home = phone.matches ? items[current] : root;
      if (visual.parentElement !== home) home.appendChild(visual);
    };
    const choose = function (index) {
      current = index;
      items.forEach(function (item, i) {
        item.classList.toggle("is-active", i === index);
        btns[i].setAttribute("aria-pressed", i === index ? "true" : "false");
        if (pics[i]) pics[i].classList.toggle("is-active", i === index);
      });
      if (count) count.textContent = String(index + 1).padStart(2, "0");
      if (name) name.textContent = btns[index].textContent;
      place();
    };
    let holding = 0;
    const tap = function (index) {
      const item = items[index];
      if (!phone.matches || index === current) {
        choose(index);
        return;
      }
      const startTop = item.getBoundingClientRect().top;
      const until = performance.now() + 120;
      choose(index);
      cancelAnimationFrame(holding);
      (function hold() {
        const drift = item.getBoundingClientRect().top - startTop;
        if (Math.abs(drift) > 0.5) window.scrollBy({ top: drift, behavior: "instant" });
        if (performance.now() < until) {
          holding = requestAnimationFrame(hold);
          return;
        }
        const r = item.getBoundingClientRect();
        const below = r.bottom - (window.innerHeight - 16);
        if (below > 0) window.scrollBy({ top: Math.min(below, r.top - 90), behavior: still.matches ? "instant" : "smooth" });
      })();
    };
    place();
    phone.addEventListener("change", place);
    let timer = 0;
    items.forEach(function (item, index) {
      item.addEventListener("pointerenter", function (ev) {
        if (ev.pointerType !== "mouse" || !hover.matches || phone.matches) return;
        clearTimeout(timer);
        timer = setTimeout(function () {
          choose(index);
        }, 90);
      });
      item.addEventListener("pointerleave", function () {
        clearTimeout(timer);
      });
      btns[index].addEventListener("click", function () {
        clearTimeout(timer);
        tap(index);
      });
      btns[index].addEventListener("keydown", function (ev) {
        const step = { ArrowDown: 1, ArrowUp: -1 }[ev.key];
        if (!step) return;
        ev.preventDefault();
        const next = (index + step + items.length) % items.length;
        btns[next].focus({ preventScroll: phone.matches });
        tap(next);
      });
    });
  });
})();
