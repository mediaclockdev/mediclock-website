/* ============================================================
   landing-v2.js
   Advertisement landing pages, version 2 — only what its own sections
   need. Loaded after main.js and landing.js, which already handle the
   quote modal, the forms and the sticky button.
   ============================================================ */
(function () {
  /* * Reveal on scroll — elements marked data-lp2-reveal fade up the first
     time they come into view. .lp2-js on <html> is what hides them first,
     so nothing is ever hidden unless this script is here to show it again.
     Cards in the same row are staggered by their position in it. */
  (function () {
    const els = document.querySelectorAll("[data-lp2-reveal]");
    if (!els.length || !("IntersectionObserver" in window)) return;
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

    document.documentElement.classList.add("lp2-js");
    const io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          io.unobserve(entry.target);
          entry.target.classList.add("is-in");
        });
      },
      { threshold: 0.15, rootMargin: "0px 0px -40px 0px" },
    );
    els.forEach(function (el) {
      const i = Array.prototype.indexOf.call(el.parentElement.children, el);
      el.style.transitionDelay = Math.min(i, 3) * 0.12 + "s";
      io.observe(el);
    });
  })();

  /* * Sticky quote button — kept out of the way while the hero (which has
     its own button) is on screen; see .lp2-at-hero in landing-v2.css. */
  (function () {
    /* the headline and button, not the whole hero: the reel of numbers
       below them is long, and the button belongs there */
    const hero = document.querySelector(".lp2-hero-copy");
    if (!hero || !("IntersectionObserver" in window)) return;
    document.documentElement.classList.add("lp2-at-hero");
    new IntersectionObserver(
      function (entries) {
        document.documentElement.classList.toggle("lp2-at-hero", entries[0].isIntersecting);
      },
      { rootMargin: "0px 0px -40% 0px" },
    ).observe(hero);
  })();

  /* * Reel — the hero phones stay pinned while the numbers scroll up over
     them. Every number reads clearly (0.75), the one at the middle of the
     screen at full strength, and the phones dim to an eighth as the first
     number rises from the bottom of the screen to two-thirds of the way up,
     so the numbers are always the brightest thing on screen. Pure CSS does the pinning; this only sets
     the two opacities from the scroll position. Off for reduced motion,
     where the numbers simply sit under the phones. */
  (function () {
    const reel = document.querySelector("[data-lp2-reel]");
    if (!reel || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    const apps = reel.querySelector(".lp2-apps"),
      pin = reel.querySelector(".lp2-reel-pin"),
      stats = reel.querySelectorAll(".lp2-reel-stat");
    if (!apps || !stats.length) return;
    document.documentElement.classList.add("lp2-reel-on");

    let ticking = false;
    function update() {
      ticking = false;
      const vh = window.innerHeight,
        top = pin.getBoundingClientRect().top,
        /* the middle of the pinned area, under the header */
        mid = Math.max(top, 0) + pin.offsetHeight / 2;
      stats.forEach(function (s) {
        const r = s.getBoundingClientRect(),
          k = Math.max(0, 1 - Math.abs(r.top + r.height / 2 - mid) / (vh * 0.32));
        s.style.opacity = (0.75 + 0.25 * k).toFixed(3);
      });
      /* dimming starts as the first number crosses the bottom of the
         screen, or of the phones when the pin is shorter than the screen
         (on a phone, where the number waits just under them) */
      const first = stats[0].getBoundingClientRect().top,
        start = Math.min(vh * 0.95, pin.getBoundingClientRect().bottom),
        dim = Math.min(1, Math.max(0, (start - first) / (vh * 0.35)));
      /* down to 0.12 (was 0.25, with a dark blob behind the numbers too) */
      apps.style.opacity = (1 - 0.88 * dim).toFixed(3);
      pin.style.setProperty("--scrim", dim.toFixed(3));
    }
    function onScroll() {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(update);
    }
    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll);
    update();
  })();

  /* * Swipe rows (.lp2-swipe) — on a phone, pillars, features and pricing
     scroll sideways (pure CSS). This adds a dot per card under each row and
     keeps the one in view lit. The dots are hidden above phone width. */
  document.querySelectorAll(".lp2-swipe").forEach(function (row) {
    const cards = row.children;
    if (cards.length < 2) return;
    const dots = document.createElement("div");
    dots.className = "lp2-swipe-dots";
    dots.setAttribute("aria-hidden", "true");
    for (let i = 0; i < cards.length; i++) dots.appendChild(document.createElement("span"));
    row.after(dots);

    /* counted by position on screen, not in the HTML: pricing moves its
       popular card first with CSS order */
    function sync() {
      const mid = row.scrollLeft + row.clientWidth / 2;
      let on = 0;
      for (let i = 0; i < cards.length; i++) {
        if (cards[i].offsetLeft - row.offsetLeft > mid) continue;
        on = Math.max(on, Array.prototype.filter.call(cards, function (c) {
          return c.offsetLeft < cards[i].offsetLeft;
        }).length);
      }
      Array.prototype.forEach.call(dots.children, function (d, i) {
        d.classList.toggle("is-on", i === on);
      });
    }
    row.addEventListener("scroll", sync, { passive: true });
    sync();
  });

  /* * Carousels (Our work) — each row is native scroll-snap, so swiping and
     trackpads already work. This wires the arrows to step one card at a
     time, keeps the dots on the card in view, and greys out an arrow at
     either end. With data-lp2-autoplay it also moves on by itself (below). */
  document.querySelectorAll("[data-lp2-carousel]").forEach(function (root) {
    const track = root.querySelector("[data-lp2-track]"),
      cards = track ? track.children : [],
      dots = root.querySelectorAll(".lp2-dots span"),
      prev = root.querySelector("[data-lp2-prev]"),
      next = root.querySelector("[data-lp2-next]"),
      stage = root.querySelector(".lp2-work-stage");
    let arrowY = "";
    if (!track || !cards.length) return;

    /* distance from one card to the next, read live so it follows resizes */
    function step() {
      return cards.length > 1 ? cards[1].offsetLeft - cards[0].offsetLeft : track.clientWidth;
    }
    function current() {
      return Math.max(0, Math.min(cards.length - 1, Math.round(track.scrollLeft / step())));
    }
    function sync() {
      const i = current();
      dots.forEach(function (d, n) {
        d.classList.toggle("is-on", n === i);
      });
      if (prev) prev.disabled = track.scrollLeft < 4;
      if (next) next.disabled = track.scrollLeft > track.scrollWidth - track.clientWidth - 4;
      /* the arrows sit level with the middle of the current card's phone */
      const phone = stage && cards[i].querySelector(".lp2-case-phone");
      if (phone) {
        const s = stage.getBoundingClientRect(),
          p = phone.getBoundingClientRect();
        const y = Math.round(p.top - s.top + p.height / 2) + "px";
        /* only when it changes: this runs on every frame of a slide */
        if (y !== arrowY) {
          arrowY = y;
          stage.style.setProperty("--lp2-arrow-y", y);
        }
      }
    }
    function go(delta) {
      track.scrollTo({ left: (current() + delta) * step() });
    }

    /* * Autoplay — every data-lp2-autoplay milliseconds the row moves on one
       card, and from the last card back to the first. The very first move
       comes sooner (firstDelay), so it is clear the row moves. The wait
       restarts whenever the row moves, so each card gets its full time, and
       is twice as long after a visitor swipes or uses an arrow. Scrolling
       down the page with a finger on the row is not a swipe and does not
       restart it. It holds still, checking again every half second, while
       - the row is off screen, or the tab is in the background
       - a finger is on it
       - the mouse is over one of its buttons, so none moves as it is clicked
         (not the whole row: it fills the screen, so it would hardly ever move)
       - keyboard focus is inside it, or the quote pop-up is open
       - the next card's phone has not loaded, so no card slides in empty
       and never runs for visitors who ask for reduced motion. */
    const delay = parseInt(root.getAttribute("data-lp2-autoplay"), 10) || 0,
      firstDelay = Math.min(delay, 1200),
      recheck = 500,
      autoplay = delay > 0 && cards.length > 1 && "IntersectionObserver" in window,
      reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)"),
      canHover = window.matchMedia("(hover: hover)");
    let timer = 0, wait = firstDelay, onScreen = false, held = false, keyboard = false, touchX = 0, touchY = 0;

    function schedule(ms) {
      if (!autoplay) return;
      clearTimeout(timer);
      if (onScreen) timer = setTimeout(tick, ms || wait);
    }
    function blocked() {
      return held || document.hidden || reduceMotion.matches ||
        document.documentElement.classList.contains("lp2-modal-lock") ||
        (keyboard && root.contains(document.activeElement)) ||
        /* touch screens keep :hover on the last thing tapped, so mouse only */
        (canHover.matches && root.querySelector("button:hover"));
    }
    function tick() {
      const i = current(),
        to = i >= cards.length - 1 ? 0 : i + 1,
        img = cards[to].querySelector(".lp2-case-phone img");
      if (blocked() || (img && !img.complete)) {
        schedule(recheck);
        return;
      }
      wait = delay;
      track.scrollTo({ left: to * step() });
      schedule();
    }
    /* the visitor took over: give them longer before it moves again */
    function handled() {
      wait = delay * 2;
      schedule();
    }

    if (autoplay) {
      new IntersectionObserver(function (entries) {
        /* the share showing, not isIntersecting: some browsers set that as
           soon as any of the row shows, whatever the threshold */
        const now = entries[entries.length - 1].intersectionRatio >= 0.29;
        if (now === onScreen) return;
        onScreen = now;
        schedule();
      }, { threshold: 0.3 }).observe(track);

      /* the screens load lazily, only once their card is scrolled to, so a
         card could slide in with its phone missing: load them all as soon as
         the rest of the page has (or the row is nearly on screen, if that is
         sooner), and decode them, so each is ready to draw when it slides in */
      const preload = new IntersectionObserver(function (entries) {
        if (entries[entries.length - 1].isIntersecting) loadAll();
      }, { rootMargin: "800px 0px" });
      function loadAll() {
        preload.disconnect();
        root.querySelectorAll('img[loading="lazy"]').forEach(function (img) {
          img.loading = "eager";
          if (img.decode) img.decode().catch(function () {});
        });
      }
      preload.observe(root);
      if (document.readyState === "complete") loadAll();
      else window.addEventListener("load", loadAll);

      /* touch events, not pointer ones: a pointer is cancelled as soon as a
         swipe starts scrolling, while the finger is still down */
      track.addEventListener("touchstart", function (e) {
        touchX = e.touches[0].clientX;
        touchY = e.touches[0].clientY;
        held = true;
      }, { passive: true });
      ["touchend", "touchcancel"].forEach(function (type) {
        track.addEventListener(type, function (e) {
          held = e.touches.length > 0;
          /* only a sideways swipe counts: scrolling down the page starts
             with a finger on the row too, as a card nearly fills a phone.
             Judged by the finger, as the row may be moving by itself */
          const dx = Math.abs(e.changedTouches[0].clientX - touchX),
            dy = Math.abs(e.changedTouches[0].clientY - touchY);
          if (dx > 10 && dx > dy) handled();
        }, { passive: true });
      });
      track.addEventListener("wheel", function (e) {
        /* a real sideways swipe, not the sideways drift in a scroll down */
        if (Math.abs(e.deltaX) > 10 && Math.abs(e.deltaX) > Math.abs(e.deltaY)) handled();
      }, { passive: true });

      /* focus only counts when it came from the keyboard: a clicked button
         keeps its focus too, and would stop the row for good */
      document.addEventListener("keydown", function () { keyboard = true; }, true);
      document.addEventListener("pointerdown", function () { keyboard = false; }, true);
    }

    if (prev) prev.addEventListener("click", function () { go(-1); handled(); });
    if (next) next.addEventListener("click", function () { go(1); handled(); });

    let ticking = false;
    track.addEventListener("scroll", function () {
      schedule();
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () {
        ticking = false;
        sync();
      });
    }, { passive: true });
    window.addEventListener("resize", sync);
    /* web fonts can rewrap a name onto two lines and move the phone down */
    window.addEventListener("load", sync);
    if (document.fonts) document.fonts.ready.then(sync);
    /* the screens load lazily, and the phone takes its final height then */
    root.querySelectorAll(".lp2-case-phone img").forEach(function (img) {
      img.addEventListener("load", sync);
    });
    sync();
  });

  /* * Stats — count each number up from zero the first time the row is
     seen. The real figure is already in the HTML, so with no
     IntersectionObserver, or with reduced motion, nothing is touched and the
     row reads as written. */
  (function () {
    const nums = document.querySelectorAll("[data-lp2-count]");
    if (!nums.length || !("IntersectionObserver" in window)) return;
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

    function run(el) {
      const raw = el.getAttribute("data-lp2-count"),
        target = parseFloat(raw),
        decimals = (raw.split(".")[1] || "").length,
        duration = 1400;
      if (isNaN(target)) return;
      let start = null;
      function frame(now) {
        if (start === null) start = now;
        const t = Math.min((now - start) / duration, 1),
          /* ease-out: fast at first, settling onto the figure */
          eased = 1 - Math.pow(1 - t, 3);
        el.textContent = (target * eased).toFixed(decimals);
        if (t < 1) requestAnimationFrame(frame);
        else el.textContent = raw;
      }
      requestAnimationFrame(frame);
    }

    const io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          io.unobserve(entry.target);
          run(entry.target);
        });
      },
      { threshold: 0.6 },
    );
    nums.forEach(function (el) {
      /* only start from zero if the number is not already on screen — one
         that is visible at load would flash its figure and then drop to 0 */
      const r = el.getBoundingClientRect();
      if (r.top > window.innerHeight) el.textContent = (0).toFixed((el.getAttribute("data-lp2-count").split(".")[1] || "").length);
      io.observe(el);
    });
  })();

  /* * FAQ — the <details> open and close smoothly instead of snapping. The
     height is animated from where it is to where it is going, so a second
     tap mid-way simply turns it round. The script runs the one-open-at-a-
     time rule itself (the name="…" that does it in HTML closes the other
     answer instantly, which jolted the page), animating the closing answer
     too, and while one above closes it holds the tapped question still on
     screen instead of letting it slide up from under the finger. Each
     question that opens then glides up to just under the sticky header, so
     its answer can always be read below it. Without
     the script, or with reduced motion, the plain <details> behaviour stays. */
  /* Switched off: the FAQ is now plain <details> (open and close at once,
     each on its own, nothing scrolls). The old code is kept below; delete
     this return to bring it back. It holds comments of its own, so it is
     turned off here rather than commented out. */
  (function () {
    return;
    const list = document.querySelector(".lp2-faq-list");
    if (!list || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    const items = Array.prototype.slice.call(list.querySelectorAll("details"));
    const DUR = 420,
      EASE = "cubic-bezier(0.25, 0.8, 0.25, 1)";

    function animate(d, open) {
      /* the height right now, mid-animation or not, before stopping it */
      const from = d.getBoundingClientRect().height;
      if (d._anim) d._anim.cancel();
      d.classList.toggle("is-closing", !open);
      d.open = open;
      const to = d.getBoundingClientRect().height;
      d.open = true; /* stays open while it closes, so the answer shows */
      d.style.overflow = "hidden";
      d._anim = d.animate([{ height: from + "px" }, { height: to + "px" }], { duration: DUR, easing: EASE });
      const answer = d.querySelector("p");
      if (d._fade) d._fade.cancel();
      if (answer) d._fade = answer.animate([{ opacity: open ? 0 : 1 }, { opacity: open ? 1 : 0 }], { duration: DUR * 0.8, easing: "ease", fill: "both" });
      d._anim.onfinish = function () {
        d._anim = null;
        d.open = open;
        d.classList.remove("is-closing");
        d.style.overflow = "";
      };
      return to;
    }

    /* keep el at the same place on screen while the list above it moves */
    /* function hold(el) {
      const top = el.getBoundingClientRect().top,
        end = performance.now() + DUR + 60;
      (function frame() {
        const dy = el.getBoundingClientRect().top - top;
        if (Math.abs(dy) > 0.5) window.scrollBy({ top: dy, behavior: "instant" });
        if (performance.now() < end) requestAnimationFrame(frame);
      })();
    } */

    /* hold the tapped question (el) still while the list above it moves, and
       ease the page by `extra` so it ends just under the header (`height`,
       the opened item's full height, was used by the fit-only version). The browser's own scroll anchoring is
       paused meanwhile, or it corrects the same shift twice and the page
       jumps up. */
    function hold(el, height) {
      const root = document.documentElement,
        header = document.querySelector(".lp-header"),
        top = el.getBoundingClientRect().top,
        roof = (header ? header.getBoundingClientRect().height : 0) + 16,
        /* was: scroll only as far as needed to fit the answer on screen
        extra = Math.max(0, Math.min(top + height - (window.innerHeight - 24), top - roof)), */
        /* every opened question glides up to just under the header, so the
           answer always has the screen below it to read */
        extra = top - roof,
        start = performance.now();
      /* the page's smooth scrolling (main.css) is paused too, so each nudge
         lands at once; the scroll is set directly, as older Safari throws on
         scrollBy({ behavior: "instant" }) and the page was left to jump */
      root.style.overflowAnchor = "none";
      root.style.scrollBehavior = "auto";
      (function frame(now) {
        const t = Math.min(1, (now - start) / DUR),
          ease = 1 - Math.pow(1 - t, 3),
          dy = el.getBoundingClientRect().top - (top - extra * ease);
        /* if (Math.abs(dy) > 0.5) window.scrollBy({ top: dy, behavior: "instant" }); */
        if (Math.abs(dy) > 0.5) window.scrollTo(0, window.pageYOffset + dy);
        if (now < start + DUR + 60) requestAnimationFrame(frame);
        else root.style.overflowAnchor = root.style.scrollBehavior = "";
      })(start);
    }

    items.forEach(function (d) {
      d.removeAttribute("name");
      d.querySelector("summary").addEventListener("click", function (e) {
        e.preventDefault();
        const opening = !d.open || d.classList.contains("is-closing");
        if (opening) {
          items.forEach(function (o) {
            if (o !== d && o.open && !o.classList.contains("is-closing")) animate(o, false);
          });
          /* hold(this); */
          hold(this, animate(d, true));
        } else animate(d, false);
        /* animate(d, opening); */
      });
    });
  })();

  /* * FAQ — each question opens and closes on its own over 400ms instead of
     snapping. The height is animated; a second tap mid-way turns it round.
     The answer always opens downward and nothing above it moves; if it would
     end below the screen, the page glides down just enough to show it.
     Without the script (or with reduced motion) it is plain <details>. */
  (function () {
    const items = Array.prototype.slice.call(document.querySelectorAll(".lp2-faq-item"));
    if (!items.length || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    const DUR = 400,
      root = document.documentElement;

    function toggle(d, open) {
      const from = d.getBoundingClientRect().height;
      if (d._anim) d._anim.cancel();
      d.open = open;
      const to = d.getBoundingClientRect().height;
      d.open = true; /* stays open while it closes, so the answer shows */
      d.classList.toggle("is-closing", !open);
      d.style.overflow = "hidden";
      d._anim = d.animate({ height: [from + "px", to + "px"] }, { duration: DUR, easing: "ease" });
      d._anim.onfinish = function () {
        d._anim = null;
        d.open = open;
        d.classList.remove("is-closing");
        d.style.overflow = "";
      };
      return to - from; /* how much taller (or, closing, shorter) it ends up */
    }

    /* Was: the page moved with the answer closing above, frame by frame, so
       the tapped question stayed still. That scrolled the page UP every time
       (by the closed answer's height) and left the new answer below the
       screen. Now nothing holds the question: the answer above closes and
       the list moves up as it would, and if the new answer would end below
       the screen the page glides DOWN just enough to show it (never so far
       that the question goes under the sticky header). */
    function roof() {
      const header = document.querySelector(".lp-header");
      return (header ? header.getBoundingClientRect().height : 0) + 16;
    }

    items.forEach(function (d) {
      d.removeAttribute("name"); /* each opens on its own (faq.php has no name now; kept for an older cached page) */
      const summary = d.querySelector("summary");
      summary.addEventListener("click", function (e) {
        e.preventDefault();
        const open = !d.open || d.classList.contains("is-closing"),
          // top = summary.getBoundingClientRect().top,
          // end = performance.now() + DUR + 50;
          box = d.getBoundingClientRect(),
          start = performance.now(),
          y0 = window.pageYOffset;
        /* how far the tapped item moves up as an answer above it closes */
        let shift = 0;
        /* Was: one answer open at a time, so opening a question closed the
           open answer. When that answer was above, the tapped question slid
           up while the new one opened ("opens up"), or, held still, the
           page jumped up. Now each question opens and closes on its own:
           nothing above moves and the answer always opens downward.
        if (open) {
          items.forEach(function (o) {
            if (o !== d && o.open && !o.classList.contains("is-closing")) {
              const change = toggle(o, false);
              if (o.compareDocumentPosition(d) & Node.DOCUMENT_POSITION_FOLLOWING) shift += change;
            }
          });
        } */
        // toggle(d, open);
        const grow = toggle(d, open);
        /* where the item ends up on screen, and how far to scroll for it */
        let extra = 0;
        if (open) {
          const top = box.top + shift,
            bottom = top + box.height + grow,
            limit = roof();
          if (top < limit) extra = top - limit; /* would be under the header */
          else extra = Math.max(0, Math.min(bottom - (window.innerHeight - 24), top - limit));
        }
        /* the browser's own scroll anchoring and smooth scrolling are paused
           meanwhile, so they do not move the page as well */
        root.style.overflowAnchor = "none";
        root.style.scrollBehavior = "auto";
        // (function frame() {
        //   const dy = summary.getBoundingClientRect().top - top;
        //   if (Math.abs(dy) > 0.5) window.scrollTo(0, window.pageYOffset + dy);
        //   if (performance.now() < end) requestAnimationFrame(frame);
        //   else root.style.overflowAnchor = root.style.scrollBehavior = "";
        // })();
        (function frame() {
          const t = Math.min(1, (performance.now() - start) / DUR),
            ease = 1 - Math.pow(1 - t, 3);
          /* the scroll is set directly, as older Safari throws on scrollBy({ behavior: "instant" }) */
          if (extra) window.scrollTo(0, y0 + extra * ease);
          if (t < 1) requestAnimationFrame(frame);
          else root.style.overflowAnchor = root.style.scrollBehavior = "";
        })();
      });
    });
  })();

  /* * Quote pop-up — the page behind stays still while it is open.
     landing.js (shared with the original ad pages, left as it is) passes a
     wheel or swipe over the pop-up on to the page; here those events are
     stopped on their way in, before they reach its listeners, and the page
     itself is locked (lp2-modal-lock in landing-v2.css) for as long as the
     pop-up has is-open. The form inside still scrolls on a short screen. */
  (function () {
    const modal = document.getElementById("lpQuoteModal");
    if (!modal) return;
    const root = document.documentElement;

    function stop(e) {
      if (modal.classList.contains("is-open") && modal.contains(e.target)) e.stopPropagation();
    }
    window.addEventListener("wheel", stop, { capture: true, passive: true });
    window.addEventListener("touchmove", stop, { capture: true, passive: true });

    function sync() {
      root.classList.toggle("lp2-modal-lock", modal.classList.contains("is-open"));
    }
    new MutationObserver(sync).observe(modal, { attributes: true, attributeFilter: ["class"] });
    sync();
  })();
  /* * Reviews — previous / next arrows on the Google review slider
     (sections/reviews.php). main.js's shared [data-slider] already does the
     sliding, dots and autoplay; this moves the track one page at a time.
     "Next" on the last page goes back to the first; "Previous" hides on
     the first page, as the slider opens there. */
  (function () {
    const slider = document.querySelector(".lp2-review-slider");
    if (!slider) return;
    const track = slider.querySelector(".mc-slider-track");
    const prev = slider.querySelector("[data-lp2-review-prev]");
    const next = slider.querySelector("[data-lp2-review-next]");
    if (!track || !prev || !next) return;
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

    function pageWidth() {
      const s = track.children;
      const step = s[1] ? s[1].offsetLeft - s[0].offsetLeft : track.clientWidth;
      const perView = parseInt(getComputedStyle(slider).getPropertyValue("--cur"), 10) || 1;
      return step * perView;
    }
    function go(dir) {
      const atEnd = track.scrollLeft >= track.scrollWidth - track.clientWidth - 2;
      const behavior = reduceMotion.matches ? "auto" : "smooth";
      if (dir > 0 && atEnd) track.scrollTo({ left: 0, behavior: behavior });
      else track.scrollBy({ left: dir * pageWidth(), behavior: behavior });
    }
    function sync() {
      prev.hidden = track.scrollLeft < 2;
    }
    prev.addEventListener("click", function () { go(-1); });
    next.addEventListener("click", function () { go(1); });
    track.addEventListener("scroll", sync, { passive: true });
    sync();

    /* "Read more" — the CSS folds each review at seven lines once
       .is-ready is on; the button shows only where that fold hides words,
       so it is checked again when fonts load or the width changes */
    const folds = [...slider.querySelectorAll(".lp2-review")]
      .map(function (slide) {
        return {
          text: slide.querySelector(".lp2-review-text"),
          more: slide.querySelector(".lp2-review-more"),
        };
      })
      .filter(function (f) { return f.text && f.more; });
    if (!folds.length) return;
    slider.classList.add("is-ready");

    function measure() {
      folds.forEach(function (f) {
        if (f.text.classList.contains("is-open")) return;
        f.more.hidden = f.text.scrollHeight <= f.text.clientHeight + 1;
      });
    }
    folds.forEach(function (f) {
      f.more.addEventListener("click", function () {
        const open = f.text.classList.toggle("is-open");
        f.more.setAttribute("aria-expanded", open ? "true" : "false");
        f.more.textContent = open ? "Read less" : "Read more";
      });
    });
    let resizeTimer = 0;
    window.addEventListener("resize", function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(measure, 150);
    });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(measure);
    measure();
  })();
})();
