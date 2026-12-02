/* ============================================================
   * US mobile app development ad page — script
   Used only by includes/landing-us/page.php (/mobile-app-development-usa/).
   Loaded with defer, so the page is already parsed when this runs.
   The words it shows come from data-* attributes printed by the PHP
   (data/landing-us/common.php), with the same English as a fallback.
   ============================================================ */
/* Controls row under a slider (phones and tablets, landing-us.css
   ".slide-bar"): back arrow, the dots, next arrow. The two buttons are
   copies of the slider's own arrows and simply press them, so each slider
   keeps one set of rules for stepping, looping and autoplay. */
function usSlideBar(box, dots) {
  "use strict";
  var prev = box.querySelector("[data-prev]"), next = box.querySelector("[data-next]");
  if (!prev || !next) return;
  var bar = document.createElement("div");
  bar.className = "slide-bar";
  dots.replaceWith(bar);
  var copy = function (btn) {
    var b = btn.cloneNode(true);
    b.removeAttribute("data-prev");
    b.removeAttribute("data-next");
    b.classList.add("slide-bar-btn");
    b.addEventListener("click", function () { btn.click(); });
    return b;
  };
  bar.append(copy(prev), dots, copy(next));
}

(function () {
  "use strict";
  const $ = (s, r) => (r || document).querySelector(s);
  const $$ = (s, r) => Array.from((r || document).querySelectorAll(s));
  const calm = window.matchMedia("(prefers-reduced-motion: reduce)");

  /* Projects and reviews: sliding rows, built on the v2 page's portfolio
     carousel (landing-v2.js) so they behave the same way.
     - Native scroll-snap does the moving, so swipes and trackpads just work.
     - The arrows step one card. With data-autoplay="<ms>" the row loops:
       "next" on the last stop goes back to the first, "previous" on the
       first goes to the last, so the arrows are never greyed out.
     - Dots under the row, one per stop, the current one lit.
     - Autoplay (data-autoplay): the first move comes sooner, so it is clear
       the row moves; after that each stop gets the full time, as the wait
       restarts whenever the row moves. After a visitor swipes or uses an
       arrow it waits twice as long. It holds still, checking again every
       half second, while the row is mostly off screen, the tab is hidden, a
       finger is on it, the mouse is over it, keyboard focus is in it, or the
       next card's image has not loaded, and never runs for visitors who ask
       for reduced motion. Scrolling down the page with a finger on the row
       is not a swipe and does not count. */
  $$("[data-rail]").forEach((box) => {
    const rail = $(".rail", box), prev = $("[data-prev]", box), next = $("[data-next]", box);
    const cards = rail ? rail.children : [];
    if (!rail || !prev || !next || !cards.length) return;
    const delay = parseInt(box.dataset.autoplay, 10) || 0;
    const loop = delay > 0;
    const canHover = window.matchMedia("(hover: hover)");

    /* distance from one card to the next, and the last stop, read live so
       they follow the layout (one, two or three cards across) */
    const step = () => (cards.length > 1 ? cards[1].offsetLeft - cards[0].offsetLeft : rail.clientWidth) || 1;
    const last = () => Math.max(0, Math.ceil((rail.scrollWidth - rail.clientWidth) / step() - 0.05));
    const atEnd = () => rail.scrollLeft + rail.clientWidth > rail.scrollWidth - 8;
    const current = () => (atEnd() ? last() : Math.min(last(), Math.round(rail.scrollLeft / step())));
    const go = (i) => rail.scrollTo({ left: i * step(), behavior: calm.matches ? "auto" : "smooth" });
    const slide = (dir) => {
      const i = current(), end = last();
      if (loop && dir > 0 && i >= end) return go(0);
      if (loop && dir < 0 && i <= 0) return go(end);
      go(Math.max(0, Math.min(end, i + dir)));
    };

    /* dots: built here, as their number depends on the layout */
    const dots = document.createElement("div");
    dots.className = "rail-dots";
    dots.setAttribute("aria-hidden", "true");
    box.after(dots);
    usSlideBar(box, dots);
    let dotCount = -1;
    const sync = () => {
      const n = last() + 1, i = current();
      if (n !== dotCount) {
        dotCount = n;
        dots.textContent = "";
        for (let k = 0; k < n; k++) dots.appendChild(document.createElement("span"));
        dots.hidden = n < 2;
      }
      Array.from(dots.children).forEach((d, k) => d.classList.toggle("is-on", k === i));
      if (!loop) {
        prev.disabled = rail.scrollLeft < 8;
        next.disabled = atEnd();
      }
    };

    /* autoplay */
    const firstDelay = Math.min(delay, 1500), recheck = 500;
    let timer = 0, wait = firstDelay, onScreen = false, held = false, keyboard = false, touchX = 0, touchY = 0;
    const schedule = (ms) => {
      if (!loop) return;
      clearTimeout(timer);
      if (onScreen) timer = setTimeout(tick, ms || wait);
    };
    const blocked = () =>
      held || document.hidden || calm.matches ||
      (keyboard && box.contains(document.activeElement)) ||
      /* touch screens keep :hover on the last thing tapped, so mouse only */
      (canHover.matches && box.matches(":hover"));
    function tick() {
      const i = current(), to = i >= last() ? 0 : i + 1;
      const img = cards[to] && cards[to].querySelector("img");
      if (blocked() || (img && !img.complete)) return schedule(recheck);
      wait = delay;
      go(to);
      schedule();
    }
    /* the visitor took over: give them longer before it moves again */
    const handled = () => {
      wait = delay * 2;
      schedule();
    };

    if (loop && "IntersectionObserver" in window) {
      new IntersectionObserver((entries) => {
        /* the share showing, not isIntersecting: some browsers set that as
           soon as any of the row shows, whatever the threshold */
        const now = entries[entries.length - 1].intersectionRatio >= 0.29;
        if (now === onScreen) return;
        onScreen = now;
        schedule();
      }, { threshold: 0.3 }).observe(rail);

      /* the images load lazily, only once their card is scrolled to, so a
         card could slide in empty: load them all once the page has (or the
         row is nearly on screen, if that is sooner) */
      const preload = new IntersectionObserver((entries) => {
        if (entries[entries.length - 1].isIntersecting) loadAll();
      }, { rootMargin: "800px 0px" });
      function loadAll() {
        preload.disconnect();
        $$('img[loading="lazy"]', rail).forEach((img) => {
          img.loading = "eager";
          if (img.decode) img.decode().catch(() => {});
        });
      }
      preload.observe(rail);
      if (document.readyState === "complete") loadAll();
      else window.addEventListener("load", loadAll);

      /* touch events, not pointer ones: a pointer is cancelled as soon as a
         swipe starts scrolling, while the finger is still down */
      rail.addEventListener("touchstart", (e) => {
        touchX = e.touches[0].clientX;
        touchY = e.touches[0].clientY;
        held = true;
      }, { passive: true });
      ["touchend", "touchcancel"].forEach((type) => {
        rail.addEventListener(type, (e) => {
          held = e.touches.length > 0;
          /* only a sideways swipe counts, judged by the finger */
          const dx = Math.abs(e.changedTouches[0].clientX - touchX);
          const dy = Math.abs(e.changedTouches[0].clientY - touchY);
          if (dx > 10 && dx > dy) handled();
        }, { passive: true });
      });
      rail.addEventListener("wheel", (e) => {
        /* a real sideways swipe, not the sideways drift in a scroll down */
        if (Math.abs(e.deltaX) > 10 && Math.abs(e.deltaX) > Math.abs(e.deltaY)) handled();
      }, { passive: true });
      /* focus only counts when it came from the keyboard: a clicked arrow
         keeps its focus too, and would stop the row for good */
      document.addEventListener("keydown", () => { keyboard = true; }, true);
      document.addEventListener("pointerdown", () => { keyboard = false; }, true);
    }

    prev.addEventListener("click", () => { slide(-1); handled(); });
    next.addEventListener("click", () => { slide(1); handled(); });

    let ticking = false;
    rail.addEventListener("scroll", () => {
      schedule();
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(() => {
        ticking = false;
        sync();
      });
    }, { passive: true });
    window.addEventListener("resize", sync);
    if (document.fonts) document.fonts.ready.then(sync);
    sync();
  });

  /* Services: what the visitor picks is added to the form */
  const brief = $(".brief");
  const picks = $$(".service input"), picked = $("#picked"), interest = $("#interest");
  if (brief && picked && interest) {
    const say = brief.dataset;
    const updateBrief = () => {
      const names = picks.filter((p) => p.checked).map((p) => p.value);
      interest.value = names.join(", ");
      $("#brief-count").textContent = names.length
        ? (say.count || "{n} selected").replace("{n}", names.length)
        : say.emptyCount || "Choose what you need";
      $("#brief-text").textContent = names.length
        ? say.text || "We’ve added this to your request."
        : say.emptyText || "Select one or more services above, or tell us in your own words.";
      picked.hidden = !names.length;
      brief.classList.toggle("is-picked", names.length > 0);
      $("#picked-list").textContent = names.join(", ");
    };
    picks.forEach((p) => p.addEventListener("change", updateBrief));
    updateBrief();
  }

  /* What-if tabs. Without JavaScript every answer is visible. */
  const tablist = $("#tabs");
  if (tablist) {
    const tabs = $$('[role="tab"]', tablist);
    const pick = (i, focus) => {
      tabs.forEach((tab, n) => {
        tab.setAttribute("aria-selected", String(n === i));
        tab.tabIndex = n === i ? 0 : -1;
        document.getElementById(tab.getAttribute("aria-controls")).hidden = n !== i;
      });
      if (focus) tabs[i].focus();
    };
    tabs.forEach((tab, i) => {
      tab.addEventListener("click", () => pick(i));
      tab.addEventListener("keydown", (ev) => {
        const n = tabs.length;
        const to = { ArrowRight: (i + 1) % n, ArrowLeft: (i + n - 1) % n, Home: 0, End: n - 1 }[ev.key];
        if (to === undefined) return;
        ev.preventDefault();
        pick(to, true);
      });
    });
    tablist.hidden = false;
    if (tabs.length) pick(0);
  }

  /* Phone-size button: shows after the hero, hides at the form */
  const stick = $("#stick");
  if (stick && "IntersectionObserver" in window) {
    const seen = { hero: true, contact: false };
    const watch = new IntersectionObserver((entries) => {
      entries.forEach((e) => { seen[e.target.id] = e.isIntersecting; });
      stick.classList.toggle("is-on", !seen.hero && !seen.contact);
    });
    watch.observe($("#hero"));
    watch.observe($("#contact"));
  }

  /* Form: the same checks as the v2 ad pages' form (main.js), sent to
     send-contact.php in the background. On success the visitor goes to
     /thank-you/, as on v2: that URL is what ad conversions are counted on.
     - name: letters, spaces, ' ’ . - only, at least 2 characters
     - email: name@domain.tld (v2's pattern)
     - phone: digits, spaces, + - ( ) . only, 8–15 digits
     - characters a field can't hold are dropped as they're typed or pasted
     - a field is checked when the visitor leaves it, then live while it
       shows an error; everything is checked again on Send */
  const form = $("#lead-form");
  if (!form) return;
  const status = $("#form-status"), send = $("#send");
  const say = form.dataset;
  const label = send.innerHTML;
  const EMAIL = /^[A-Za-z0-9!#$%&'*+/=?^_`{|}~-]+(\.[A-Za-z0-9!#$%&'*+/=?^_`{|}~-]+)*@[^\s@.]+(\.[^\s@.]+)*\.[a-z]{2,}$/i;
  /* ’ as well as ': phones swap in a typographic apostrophe (O’Brien) */
  const PERSON = /^[\p{L}][\p{L}\s'\u2019.-]*$/u;
  const collapse = (v) => v.replace(/\s{2,}/g, " ").replace(/^\s+/, "");
  const clean = {
    name: (v) => collapse(v.replace(/[^\p{L}\s'\u2019.-]/gu, "")),
    phone: (v) => collapse(v.replace(/[^\d\s()+.-]/g, "")),
    email: (v) => v.replace(/\s+/g, ""),
  };
  const rules = {
    name: (v) =>
      !v ? say.errorName || "Please enter your name."
      : v.length < 2 ? say.errorNameShort || "Name must be at least 2 characters."
      : PERSON.test(v) ? "" : say.errorNameChars || "Name can only contain letters, spaces, apostrophes and hyphens.",
    email: (v) =>
      !v ? say.errorEmailEmpty || "Please enter your email address."
      : EMAIL.test(v) ? "" : say.errorEmail || "Please enter a valid email address, e.g. name@company.com.",
    phone: (v) => {
      if (!v) return say.errorPhoneEmpty || "Please enter your phone number.";
      if (/[^\d\s()+.-]/.test(v)) return say.errorPhoneChars || "Phone number can only contain digits, spaces, +, - and brackets.";
      const digits = v.replace(/\D/g, "").length;
      return digits >= 8 && digits <= 15 ? "" : say.errorPhone || "Please enter a valid phone number (8–15 digits).";
    },
  };
  const check = (key) => {
    const el = form.elements[key], msg = rules[key](el.value.trim());
    if (msg) el.setAttribute("aria-invalid", "true");
    else el.removeAttribute("aria-invalid");
    $("#" + key + "-error").textContent = msg;
    return !msg;
  };
  Object.keys(rules).forEach((key) => {
    const el = form.elements[key];
    el.addEventListener("input", () => {
      const next = clean[key](el.value);
      if (next !== el.value) {
        /* keep the caret where the visitor left it, not at the end */
        const at = Math.max(0, (el.selectionStart || 0) - (el.value.length - next.length));
        el.value = next;
        try {
          el.setSelectionRange(at, at);
        } catch (err) {
          /* email inputs refuse the selection API in some browsers */
        }
      }
      if (el.hasAttribute("aria-invalid")) check(key);
    });
    el.addEventListener("blur", () => {
      if (el.value.trim() || el.hasAttribute("aria-invalid")) check(key);
    });
  });
  form.addEventListener("submit", async (ev) => {
    ev.preventDefault();
    if (send.disabled) return;
    status.textContent = "";
    const bad = Object.keys(rules).filter((key) => !check(key));
    if (bad.length) {
      form.elements[bad[0]].focus();
      return;
    }
    /* the shared copy (us-app-development.html opened as a file) has no
       server to send to: everything is checked as usual, then it says so */
    if (location.protocol === "file:") {
      status.textContent = say.preview || "This is a preview copy, so the form doesn’t send. On the live page it sends your details to our team.";
      return;
    }
    form.elements.page_url.value = location.href;
    send.disabled = true;
    send.textContent = say.sending || "Sending…";
    try {
      const res = await fetch(form.getAttribute("action"), {
        method: "POST",
        body: new FormData(form),
        headers: { "X-Requested-With": "XMLHttpRequest", Accept: "application/json" },
      });
      const data = await res.json();
      /* the server's own reason (e.g. "Please enter a valid email address.")
         is clearer than the general message, so it is shown when there is one */
      if (!data.success) throw Object.assign(new Error("rejected"), { say: data.message });
      /* Conversion event for the ad tag: use "us_app_lead" as the trigger */
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({ event: "us_app_lead" });
      send.textContent = say.redirecting || "Redirecting…";
      const to = (say.thankYou || "/thank-you/") + "?form=" + encodeURIComponent(data.kind || "enquiry");
      try {
        window.location.replace(to);
      } catch (e) {
        window.location.href = to;
      }
      /* if the browser hasn't moved on after 2.5s, thank them here (as v2) */
      setTimeout(() => {
        $("#form-area").hidden = true;
        const done = $("#form-done");
        done.hidden = false;
        done.focus();
      }, 2500);
    } catch (err) {
      status.textContent = (err && err.say) || say.errorSend || "We couldn’t send your request. Your details are still here, so please try again.";
      send.disabled = false;
      send.innerHTML = label;
    }
  });
})();

/* Swipe rows (.swipe): on phones and tablets the problem cards and the
   "What if" cards scroll sideways (landing-us.css). This adds a dot per
   card under the row and lights the one in view, as the v2 page does
   (landing-v2.js). The dots are hidden on desktop, where the cards sit in
   a grid. */
(function () {
  "use strict";
  document.querySelectorAll(".swipe").forEach(function (row) {
    var cards = row.children;
    if (cards.length < 2) return;
    var dots = document.createElement("div");
    dots.className = "swipe-dots";
    dots.setAttribute("aria-hidden", "true");
    for (var i = 0; i < cards.length; i++) dots.appendChild(document.createElement("span"));
    /* dots (and the arrows, in .slide-bar) under the whole box */
    var box = row.closest(".swipe-box") || row;
    box.after(dots);
    usSlideBar(box, dots);
    var sync = function () {
      var step = cards[1].offsetLeft - cards[0].offsetLeft || row.clientWidth;
      var on = Math.round(row.scrollLeft / step);
      /* the last card can't scroll to the left edge: at the end, it's lit */
      if (row.scrollLeft + row.clientWidth >= row.scrollWidth - 2) on = cards.length - 1;
      Array.prototype.forEach.call(dots.children, function (d, n) {
        d.classList.toggle("is-on", n === Math.min(on, cards.length - 1));
      });
    };
    row.addEventListener("scroll", sync, { passive: true });
    window.addEventListener("resize", sync);
    sync();

    /* arrows: one card at a time, and round the ends like the other
       sliders ("next" on the last card goes back to the first) */
    var calm = window.matchMedia("(prefers-reduced-motion: reduce)");
    /* worked out in whole cards, so a second tap while the row is still
       moving goes on to the next card rather than somewhere in between */
    var go = function (dir) {
      var step = cards[1].offsetLeft - cards[0].offsetLeft || row.clientWidth;
      var max = row.scrollWidth - row.clientWidth, last = cards.length - 1;
      var at = row.scrollLeft >= max - 2 ? last : Math.round(row.scrollLeft / step);
      var to = at + dir;
      if (to > last) to = 0;
      else if (to < 0) to = last;
      row.scrollTo({ left: to === last ? max : Math.min(to * step, max), behavior: calm.matches ? "auto" : "smooth" });
    };
    var prev = box.querySelector("[data-prev]"), next = box.querySelector("[data-next]");
    if (prev) prev.addEventListener("click", function () { go(-1); });
    if (next) next.addEventListener("click", function () { go(1); });
  });
})();

/* Gentle entrances: section headings and cards fade up as they come on
   screen (the look is in landing-us.css, "Motion"). Cards that arrive
   together go one after another, 90ms apart, at most 4 steps. Anything
   already above the screen (a reload half way down, a link to #faq) is
   shown straight away, so scrolling back up never finds an empty gap.
   Skipped for reduced motion and old browsers: everything stays visible. */
(function () {
  "use strict";
  if (!("IntersectionObserver" in window)) return;
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  var targets = document.querySelectorAll(
    ".section .intro, .facts > li, .problems > li, .rail-box, .services > .service, .brief, " +
    ".stages, .process > li, .whatif > li, .faq > details, .faq-more, .contact"
  );
  var waiting = new Set();
  var reveal = function (el, delay) {
    el.style.setProperty("--delay", delay);
    el.classList.add("is-in");
    waiting.delete(el);
    watch.unobserve(el);
  };
  var watch = new IntersectionObserver(function (entries) {
    var step = 0;
    entries.forEach(function (entry) {
      var above = entry.boundingClientRect.bottom <= 0;
      if (!entry.isIntersecting && !above) return;
      reveal(entry.target, above ? "0ms" : Math.min(step++, 4) * 90 + "ms");
    });
  }, { rootMargin: "0px 0px -8% 0px", threshold: 0.1 });
  targets.forEach(function (el) {
    el.classList.add("reveal");
    waiting.add(el);
    watch.observe(el);
  });
  /* a jump far down the page (End key, a long fling) can carry a card from
     below the screen to above it without it ever being on screen, which
     the observer never reports: those are shown on the next scroll */
  var queued = false;
  var catchUp = function () {
    queued = false;
    waiting.forEach(function (el) {
      if (el.getBoundingClientRect().bottom <= 0) reveal(el, "0ms");
    });
    if (!waiting.size) window.removeEventListener("scroll", onScroll);
  };
  var onScroll = function () {
    if (!queued) { queued = true; requestAnimationFrame(catchUp); }
  };
  window.addEventListener("scroll", onScroll, { passive: true });
})();

/* FAQ: one answer open at a time. New browsers do this themselves from
   <details name="faq">; this covers older ones (Safari before 17.2,
   Firefox before 130). Opening one closes any other in the same group. */
(function () {
  "use strict";
  document.addEventListener("toggle", function (event) {
    var opened = event.target;
    if (!opened.matches || !opened.matches("details[name]") || !opened.open) return;
    var name = opened.getAttribute("name");
    document.querySelectorAll("details[name]").forEach(function (other) {
      if (other !== opened && other.open && other.getAttribute("name") === name) other.open = false;
    });
  }, true);
})();
