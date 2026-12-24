/* ============================================================
   ai.js — the AI Automation Services page's own sections
   (includes/sections/ai/): "What we build" and "Responsible AI" (rows, one
   open at a time).
   ============================================================ */
(function () {
  const still = matchMedia("(prefers-reduced-motion: reduce)");
  const phone = matchMedia("(max-width: 767.98px)");

  /* * Rows — [data-ai-rows] holds [data-ai-row]s, each with an .ai-row-btn.
     Hover (after a moment, and only when the mouse itself moved, not when a
     row slid under it), click/tap or the up/down arrow keys open one.
     Phones: the tapped row is held where it was while the one above closes,
     then brought fully into view; "What we build" has one picture frame
     ([data-ai-visual]), which moves into the open row there. */
  document.querySelectorAll("[data-ai-rows]").forEach(function (root) {
    const rows = [...root.querySelectorAll("[data-ai-row]")];
    const btns = rows.map((r) => r.querySelector(".ai-row-btn"));
    const pics = [...root.querySelectorAll("[data-ai-pic]")];
    const visual = root.querySelector("[data-ai-visual]");
    const hover = matchMedia("(hover: hover) and (min-width: 768px)");
    let current = 0;
    const place = function () {
      if (!visual) return;
      const home = phone.matches ? rows[current].querySelector(".ai-build-in") : root;
      if (visual.parentElement !== home) home.appendChild(visual);
    };
    const open = function (index) {
      current = index;
      rows.forEach(function (row, i) {
        row.classList.toggle("is-active", i === index);
        btns[i].setAttribute("aria-expanded", i === index ? "true" : "false");
        if (pics[i]) pics[i].classList.toggle("is-active", i === index);
      });
      place();
    };
    let holding = 0;
    const tap = function (index) {
      if (index === current) return;
      if (!phone.matches) {
        open(index);
        return;
      }
      const row = rows[index];
      const startTop = row.getBoundingClientRect().top;
      const until = performance.now() + (still.matches ? 60 : 620);
      open(index);
      cancelAnimationFrame(holding);
      (function hold() {
        const drift = row.getBoundingClientRect().top - startTop;
        if (Math.abs(drift) > 0.5) window.scrollBy({ top: drift, behavior: "instant" });
        if (performance.now() < until) {
          holding = requestAnimationFrame(hold);
          return;
        }
        const r = row.getBoundingClientRect();
        const below = r.bottom - (window.innerHeight - 16);
        if (below > 0) window.scrollBy({ top: Math.min(below, r.top - 90), behavior: still.matches ? "instant" : "smooth" });
      })();
    };
    /* a finger or wheel during the hold takes over from it */
    ["touchmove", "wheel"].forEach(function (type) {
      addEventListener(type, () => cancelAnimationFrame(holding), { passive: true });
    });
    place();
    phone.addEventListener("change", place);
    let timer = 0;
    let waiting = -1;
    rows.forEach(function (row, index) {
      row.addEventListener("pointermove", function (ev) {
        if (ev.pointerType !== "mouse" || !hover.matches || index === current || index === waiting) return;
        if (!ev.movementX && !ev.movementY) return;
        clearTimeout(timer);
        waiting = index;
        timer = setTimeout(function () {
          waiting = -1;
          open(index);
        }, 110);
      });
      row.addEventListener("pointerleave", function () {
        clearTimeout(timer);
        waiting = -1;
      });
      btns[index].addEventListener("click", function () {
        clearTimeout(timer);
        waiting = -1;
        tap(index);
      });
      btns[index].addEventListener("keydown", function (ev) {
        const step = { ArrowDown: 1, ArrowUp: -1 }[ev.key];
        if (!step) return;
        ev.preventDefault();
        const next = (index + step + rows.length) % rows.length;
        btns[next].focus({ preventScroll: phone.matches });
        tap(next);
      });
    });
  });

  /* * The workflow line (ai/flow.php), no longer used: the section is now the
     site's "Our process", run by home-new.js
  document.querySelectorAll("[data-ai-flow]").forEach(function (track) {
    if (still.matches || !("IntersectionObserver" in window)) return;
    track.classList.add("is-waiting");
    const io = new IntersectionObserver(
      function (entries) {
        if (!entries.some((en) => en.isIntersecting)) return;
        io.disconnect();
        track.classList.remove("is-waiting");
      },
      { threshold: 0.35 },
    );
    io.observe(track);
  });
  */
})();
