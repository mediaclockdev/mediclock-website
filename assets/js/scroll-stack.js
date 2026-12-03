/* ============================================================
   * Scroll stack — the depth for assets/css/scroll-stack.css
   For every list marked data-scroll-stack: numbers the cards (--stack-i)
   and, while the list is on screen, measures how far each card is
   covered by the next one, as --stack-p from 0 (open) to 1 (covered),
   and how deep in the pile it lies, as --stack-depth (1 under one card,
   2 under two…). The CSS turns the depth into a small shrink and a veil,
   so older cards sit further back. The stacking
   itself is plain CSS (position: sticky), so without this script, or
   with reduced motion, the cards still pile up, just without the depth.
   One read and one write per card per frame, only while it is visible.
   ============================================================ */
(function () {
  "use strict";
  var stacks = document.querySelectorAll("[data-scroll-stack]");
  if (!stacks.length) return;
  var calm = window.matchMedia("(prefers-reduced-motion: reduce)");

  stacks.forEach(function (list) {
    var cards = Array.prototype.slice.call(list.children);
    cards.forEach(function (card, i) {
      if (!card.style.getPropertyValue("--stack-i")) card.style.setProperty("--stack-i", i);
    });
    if (cards.length < 2 || calm.matches) return;
    list.classList.add("is-live");

    // how much lower each card sticks than the one before (--stack-step),
    // read again only when the window changes size
    var steps = [];
    function measure() {
      steps = cards.map(function (card) {
        return parseFloat(getComputedStyle(card).top) || 0;
      });
    }
    measure();

    var queued = false;
    function update() {
      queued = false;
      // p: how far each card is covered by the next one (0 → 1)
      var p = [];
      for (var i = 0; i < cards.length - 1; i++) {
        var top = cards[i].getBoundingClientRect().top,
          height = cards[i].offsetHeight,
          nextTop = cards[i + 1].getBoundingClientRect().top;
        // covered from the moment the next card reaches this card's foot
        // until it sits in its own place, one step lower than this card
        var travel = height - (steps[i + 1] - steps[i]);
        var v = travel > 0 ? (top + height - nextTop) / travel : 0;
        p.push(Math.max(0, Math.min(1, v)));
      }
      p.push(0);
      // depth: how many cards lie on top of it (the next card's share plus
      // everything piled on that one), so older cards sit further back
      var depth = 0;
      for (var j = cards.length - 1; j >= 0; j--) {
        depth = p[j] >= 1 ? 1 + depth : p[j];
        cards[j].style.setProperty("--stack-p", p[j].toFixed(3));
        cards[j].style.setProperty("--stack-depth", depth.toFixed(3));
      }
    }
    function queue() {
      if (!queued) {
        queued = true;
        requestAnimationFrame(update);
      }
    }
    function resized() {
      measure();
      queue();
    }
    // listen to scrolling only while the list is near the screen
    var on = false;
    function listen(yes) {
      if (yes === on) return;
      on = yes;
      if (yes) {
        window.addEventListener("scroll", queue, { passive: true });
        window.addEventListener("resize", resized);
        resized();
      } else {
        window.removeEventListener("scroll", queue);
        window.removeEventListener("resize", resized);
      }
    }
    if ("IntersectionObserver" in window) {
      new IntersectionObserver(
        function (entries) {
          listen(entries[0].isIntersecting);
        },
        { rootMargin: "200px 0px" },
      ).observe(list);
    } else {
      listen(true);
    }
  });
})();
