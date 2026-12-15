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
  var prev = box.querySelector("[data-prev]"),
    next = box.querySelector("[data-next]");
  if (!prev || !next) return;
  var bar = document.createElement("div");
  bar.className = "slide-bar";
  dots.replaceWith(bar);
  var copy = function (btn) {
    var b = btn.cloneNode(true);
    b.removeAttribute("data-prev");
    b.removeAttribute("data-next");
    b.classList.add("slide-bar-btn");
    b.addEventListener("click", function () {
      btn.click();
    });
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
    const rail = $(".rail", box),
      prev = $("[data-prev]", box),
      next = $("[data-next]", box);
    const cards = rail ? rail.children : [];
    if (!rail || !prev || !next || !cards.length) return;
    const delay = parseInt(box.dataset.autoplay, 10) || 0;
    const loop = delay > 0;
    const canHover = window.matchMedia("(hover: hover)");

    /* distance from one card to the next, and the last stop, read live so
       they follow the layout (one, two or three cards across) */
    const step = () =>
      (cards.length > 1
        ? cards[1].offsetLeft - cards[0].offsetLeft
        : rail.clientWidth) || 1;
    const last = () =>
      Math.max(
        0,
        Math.ceil((rail.scrollWidth - rail.clientWidth) / step() - 0.05),
      );
    const atEnd = () =>
      rail.scrollLeft + rail.clientWidth > rail.scrollWidth - 8;
    const current = () =>
      atEnd() ? last() : Math.min(last(), Math.round(rail.scrollLeft / step()));
    const go = (i) =>
      rail.scrollTo({
        left: i * step(),
        behavior: calm.matches ? "auto" : "smooth",
      });
    const slide = (dir) => {
      const i = current(),
        end = last();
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
      const n = last() + 1,
        i = current();
      if (n !== dotCount) {
        dotCount = n;
        dots.textContent = "";
        for (let k = 0; k < n; k++)
          dots.appendChild(document.createElement("span"));
        dots.hidden = n < 2;
      }
      Array.from(dots.children).forEach((d, k) =>
        d.classList.toggle("is-on", k === i),
      );
      if (!loop) {
        prev.disabled = rail.scrollLeft < 8;
        next.disabled = atEnd();
      }
    };

    /* autoplay */
    const firstDelay = Math.min(delay, 1500),
      recheck = 500;
    let timer = 0,
      wait = firstDelay,
      onScreen = false,
      held = false,
      keyboard = false,
      touchX = 0,
      touchY = 0;
    const schedule = (ms) => {
      if (!loop) return;
      clearTimeout(timer);
      if (onScreen) timer = setTimeout(tick, ms || wait);
    };
    const blocked = () =>
      held ||
      document.hidden ||
      calm.matches ||
      (keyboard && box.contains(document.activeElement)) ||
      /* touch screens keep :hover on the last thing tapped, so mouse only */
      (canHover.matches && box.matches(":hover"));
    function tick() {
      const i = current(),
        to = i >= last() ? 0 : i + 1;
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
      new IntersectionObserver(
        (entries) => {
          /* the share showing, not isIntersecting: some browsers set that as
           soon as any of the row shows, whatever the threshold */
          const now = entries[entries.length - 1].intersectionRatio >= 0.29;
          if (now === onScreen) return;
          onScreen = now;
          schedule();
        },
        { threshold: 0.3 },
      ).observe(rail);

      /* the images load lazily, only once their card is scrolled to, so a
         card could slide in empty: load them all once the page has (or the
         row is nearly on screen, if that is sooner) */
      const preload = new IntersectionObserver(
        (entries) => {
          if (entries[entries.length - 1].isIntersecting) loadAll();
        },
        { rootMargin: "800px 0px" },
      );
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
      rail.addEventListener(
        "touchstart",
        (e) => {
          touchX = e.touches[0].clientX;
          touchY = e.touches[0].clientY;
          held = true;
        },
        { passive: true },
      );
      ["touchend", "touchcancel"].forEach((type) => {
        rail.addEventListener(
          type,
          (e) => {
            held = e.touches.length > 0;
            /* only a sideways swipe counts, judged by the finger */
            const dx = Math.abs(e.changedTouches[0].clientX - touchX);
            const dy = Math.abs(e.changedTouches[0].clientY - touchY);
            if (dx > 10 && dx > dy) handled();
          },
          { passive: true },
        );
      });
      rail.addEventListener(
        "wheel",
        (e) => {
          /* a real sideways swipe, not the sideways drift in a scroll down */
          if (
            Math.abs(e.deltaX) > 10 &&
            Math.abs(e.deltaX) > Math.abs(e.deltaY)
          )
            handled();
        },
        { passive: true },
      );
      /* focus only counts when it came from the keyboard: a clicked arrow
         keeps its focus too, and would stop the row for good */
      document.addEventListener(
        "keydown",
        () => {
          keyboard = true;
        },
        true,
      );
      document.addEventListener(
        "pointerdown",
        () => {
          keyboard = false;
        },
        true,
      );
    }

    prev.addEventListener("click", () => {
      slide(-1);
      handled();
    });
    next.addEventListener("click", () => {
      slide(1);
      handled();
    });

    let ticking = false;
    rail.addEventListener(
      "scroll",
      () => {
        schedule();
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
          ticking = false;
          sync();
        });
      },
      { passive: true },
    );
    window.addEventListener("resize", sync);
    if (document.fonts) document.fonts.ready.then(sync);
    sync();
  });

  /* Services: what the visitor picks is added to the form, and the bar
     under the cards shows it: a count beside its title (read out as
     "2 selected"), its line changes and each pick becomes a chip */
  const brief = $(".brief");
  const picks = $$(".service input"),
    picked = $("#picked"),
    interest = $("#interest");
  if (brief && picked && interest) {
    const say = brief.dataset,
      count = $("#brief-count"),
      line = $("#brief-text"),
      chips = $("#brief-picks");
    let shown = 0;
    const updateBrief = () => {
      const names = picks.filter((p) => p.checked).map((p) => p.value);
      interest.value = names.join(", ");
      picked.hidden = !names.length;
      $("#picked-list").textContent = names.join(", ");
      brief.classList.toggle("is-picked", names.length > 0);
      line.textContent = names.length ? say.text : say.emptyText;
      // the count: the number for the eye, "2 selected" for screen readers
      count.hidden = chips.hidden = !names.length;
      if (names.length !== shown) {
        const n = document.createElement("span"),
          sr = document.createElement("span");
        n.textContent = names.length;
        n.setAttribute("aria-hidden", "true");
        sr.className = "sr";
        sr.textContent = (say.count || "{n} selected").replace("{n}", names.length);
        count.replaceChildren(n, sr);
        // replay the pop on each change
        count.style.animation = "none";
        void count.offsetWidth;
        count.style.animation = "";
        shown = names.length;
      }
      // keep the chips already there, so only a new one pops in
      const have = new Map($$("li", chips).map((li) => [li.textContent, li]));
      chips.replaceChildren(
        ...names.map((name) => {
          if (have.has(name)) return have.get(name);
          const li = document.createElement("li");
          li.textContent = name;
          return li;
        }),
      );
    };
    picks.forEach((p) => p.addEventListener("change", updateBrief));
    updateBrief();
  }

  /* Service cards: the soft glow follows the mouse (--x / --y); mouse and
     pen only, so a tap never leaves it behind */
  if (window.matchMedia("(hover: hover)").matches) {
    $$(".service").forEach((card) => {
      card.addEventListener("pointermove", (ev) => {
        const r = card.getBoundingClientRect();
        card.style.setProperty("--x", ev.clientX - r.left + "px");
        card.style.setProperty("--y", ev.clientY - r.top + "px");
      });
    });
  }

  /* Phone-size button: shows after the hero, hides at the form */
  const stick = $("#stick");
  if (stick && "IntersectionObserver" in window) {
    const seen = { hero: true, contact: false };
    const watch = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        seen[e.target.id] = e.isIntersecting;
      });
      stick.classList.toggle("is-on", !seen.hero && !seen.contact);
    });
    watch.observe($("#hero"));
    watch.observe($("#contact"));
  }

  /* Form: the same checks and error handling as the Melbourne / Perth form
     (main.js validator, landing.js send), sent to send-contact.php in the
     background. On success the visitor goes to /thank-you/, as on v2: that
     URL is what ad conversions are counted on.
     - name: letters, spaces, ' ’ . - only, at least 2 characters
     - email: name@domain.tld (v2's pattern)
     - phone: digits, spaces, + - ( ) . only, and a number from the page's
       country (data-phone-country on the form): US — 10 digits, area code
       not starting 0 / 1, +1 / 1 in front allowed; UK — 0 then
       10 digits (9 for a few 01 areas), +44 / 44 in front allowed. (Was: 8–15 digits of anything.)
     - app idea: optional; if filled in, at least 10 characters
     - characters a field can't hold are dropped as they're typed or pasted
       (not in the idea box)
     - a field is checked when the visitor leaves it, then live while it
       shows an error; everything is checked again on Send
     - a send that fails is reported in a pop-up (alert), as on v2 */
  const form = $("#lead-form");
  if (!form) return;
  const status = $("#form-status"),
    send = $("#send");
  const say = form.dataset;
  const label = send.innerHTML;
  const EMAIL =
    /^[A-Za-z0-9!#$%&'*+/=?^_`{|}~-]+(\.[A-Za-z0-9!#$%&'*+/=?^_`{|}~-]+)*@[^\s@.]+(\.[^\s@.]+)*\.[a-z]{2,}$/i;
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
      !v
        ? say.errorName || "Please enter your name."
        : v.length < 2
          ? say.errorNameShort || "Name must be at least 2 characters."
          : PERSON.test(v)
            ? ""
            : say.errorNameChars ||
              "Name can only contain letters, spaces, apostrophes and hyphens.",
    email: (v) =>
      !v
        ? say.errorEmailEmpty || "Please enter your email address."
        : EMAIL.test(v)
          ? ""
          : say.errorEmail ||
            "Please enter a valid email address, e.g. name@company.com.",
    phone: (v) => {
      if (!v) return say.errorPhoneEmpty || "Please enter your phone number.";
      if (/[^\d\s()+.-]/.test(v))
        return (
          say.errorPhoneChars ||
          "Phone number can only contain digits, spaces, +, - and brackets."
        );
      // const digits = v.replace(/\D/g, "").length;
      // return digits >= 8 && digits <= 15
      //   ? ""
      //   : say.errorPhone || "Please enter a valid phone number (8–15 digits).";
      let d = v.replace(/\D/g, "");
      let ok;
      if (say.phoneCountry === "us") {
        if (d.length === 11 && d[0] === "1") d = d.slice(1);
        // ok = /^[2-9]\d{2}[2-9]\d{6}$/.test(d);
        /* 10 digits, the area code not starting 0 / 1 (the middle three
           may start with 1, so the box's own example, +1 555 123 4567,
           is accepted) */
        ok = /^[2-9]\d{9}$/.test(d);
      } else if (say.phoneCountry === "uk") {
        /* +44 7700 900123, or the +44 (0)7700 900123 people often type */
        if (d.startsWith("44")) d = "0" + d.slice(2).replace(/^0/, "");
        /* 0 + 10 digits; a few 01 areas have 0 + 9 (so an Australian
           04xx xxx xxx, also 10 digits, is refused) */
        ok = /^0(?:[1-9]\d{9}|1\d{8})$/.test(d);
      } else {
        ok = d.length >= 8 && d.length <= 15;
      }
      return ok
        ? ""
        : say.errorPhone || "Please enter a valid phone number (8–15 digits).";
    },
    message: (v) =>
      !v || v.length >= 10
        ? ""
        : say.errorMessage ||
          "Please add a little more detail (at least 10 characters).",
  };
  const check = (key) => {
    const el = form.elements[key],
      msg = rules[key](el.value.trim());
    if (msg) el.setAttribute("aria-invalid", "true");
    else el.removeAttribute("aria-invalid");
    $("#" + key + "-error").textContent = msg;
    return !msg;
  };
  Object.keys(rules).forEach((key) => {
    const el = form.elements[key];
    el.addEventListener("input", () => {
      const next = clean[key] ? clean[key](el.value) : el.value;
      if (next !== el.value) {
        /* keep the caret where the visitor left it, not at the end */
        const at = Math.max(
          0,
          (el.selectionStart || 0) - (el.value.length - next.length),
        );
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
      status.textContent =
        say.preview ||
        "This is a preview copy, so the form doesn’t send. On the live page it sends your details to our team.";
      return;
    }
    form.elements.page_url.value = location.href;
    send.disabled = true;
    send.textContent = say.sending || "Sending…";
    try {
      const res = await fetch(form.getAttribute("action"), {
        method: "POST",
        body: new FormData(form),
        headers: {
          "X-Requested-With": "XMLHttpRequest",
          Accept: "application/json",
        },
      });
      const data = await res.json();
      /* refused by the server: its own reason (e.g. "Please enter a valid
         email address.") in a pop-up, else the general line, as on v2 */
      if (!data || !data.success) {
        alert(
          (data && data.message) ||
            say.errorFailed ||
            "Failed to send request. Please try again.",
        );
        send.disabled = false;
        send.innerHTML = label;
        return;
      }
      /* Conversion event for the ad tag, from the form's data-lead-event
         ("us_app_lead" on the US page, "uk_app_lead" on the UK page) */
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({ event: say.leadEvent || "us_app_lead" });
      send.textContent = say.redirecting || "Redirecting…";
      const to =
        (say.thankYou || "/thank-you/") +
        "?form=" +
        encodeURIComponent(data.kind || "enquiry");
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
      /* no answer, or not one we can read (e.g. the host's 409 check page) */
      console.error("Form error:", err);
      alert(
        say.errorSend ||
          "Sorry, an error occurred while sending your request. Please try again.",
      );
      send.disabled = false;
      send.innerHTML = label;
    }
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
    ".section .intro, .facts > li, .problem-row, .rail-box, .services > .service, .brief, " +
      ".road-intro, .whatif-chat, .faq > details, .faq-more, .contact",
  );
  var waiting = new Set();
  var reveal = function (el, delay) {
    el.style.setProperty("--delay", delay);
    el.classList.add("is-in");
    waiting.delete(el);
    watch.unobserve(el);
  };
  var watch = new IntersectionObserver(
    function (entries) {
      var step = 0;
      entries.forEach(function (entry) {
        var above = entry.boundingClientRect.bottom <= 0;
        if (!entry.isIntersecting && !above) return;
        reveal(entry.target, above ? "0ms" : Math.min(step++, 4) * 90 + "ms");
      });
    },
    { rootMargin: "0px 0px -8% 0px", threshold: 0.1 },
  );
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
    if (!queued) {
      queued = true;
      requestAnimationFrame(catchUp);
    }
  };
  window.addEventListener("scroll", onScroll, { passive: true });
})();

/* FAQ: one answer open at a time. New browsers do this themselves from
   <details name="faq">; this covers older ones (Safari before 17.2,
   Firefox before 130). Opening one closes any other in the same group. */
(function () {
  "use strict";
  document.addEventListener(
    "toggle",
    function (event) {
      var opened = event.target;
      if (!opened.matches || !opened.matches("details[name]") || !opened.open)
        return;
      var name = opened.getAttribute("name");
      document.querySelectorAll("details[name]").forEach(function (other) {
        if (
          other !== opened &&
          other.open &&
          other.getAttribute("name") === name
        )
          other.open = false;
      });
    },
    true,
  );
})();

/* Header: home-new's header turns from see-through to a solid dark bar once
   the page has scrolled 60px (main.js does the same for .site-header) */
(function () {
  "use strict";
  var top = document.querySelector(".top");
  if (!top) return;
  var on = false,
    queued = false;
  function update() {
    queued = false;
    var next = window.scrollY > 60;
    if (next !== on) {
      on = next;
      top.classList.toggle("is-scrolled", on);
    }
  }
  window.addEventListener(
    "scroll",
    function () {
      if (!queued) {
        queued = true;
        requestAnimationFrame(update);
      }
    },
    { passive: true },
  );
  update();
})();

/* Hero: home-new's typed headline (home-new.js), with this page's one
   slide. It types the two lines letter by letter, shows the intro, holds,
   hides the intro, clears the lines and starts again; each new start
   plays the soft orange sweep and nudges the words. With reduced motion
   the headline and intro simply stay as they are in the HTML. */
(function () {
  "use strict";
  var hero = document.querySelector(".hero");
  var data = hero && hero.querySelector(".hero-data");
  if (!data) return;
  var slides;
  try {
    slides = JSON.parse(data.textContent);
  } catch (err) {
    return;
  }
  if (!slides.length) return;
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  var t1 = hero.querySelector(".hero-t1"),
    t2 = hero.querySelector(".hero-t2"),
    caret = hero.querySelector(".hero-caret"),
    lead = hero.querySelector(".hero-lead"),
    sweep = hero.querySelector(".hero-sweep");
  if (!t1 || !t2 || !caret || !lead) return;
  var wait = function (ms) {
    return new Promise(function (r) {
      setTimeout(r, ms);
    });
  };
  // n letters of the slide, spread over the two lines; the caret follows
  function render(d, n) {
    var n1 = Math.min(n, d.a.length),
      n2 = Math.max(0, n - d.a.length);
    t1.textContent = d.a.slice(0, n1);
    t2.textContent = d.b.slice(0, n2);
    (n2 > 0 ? t2 : t1).parentNode.appendChild(caret);
  }
  var started = false;
  function begin() {
    if (started && sweep) {
      hero.classList.add("is-shifting");
      sweep.classList.remove("is-playing");
      void sweep.offsetWidth; // restart the animation
      sweep.classList.add("is-playing");
      setTimeout(function () {
        hero.classList.remove("is-shifting");
      }, 520);
    }
    started = true;
  }
  lead.classList.remove("is-shown");
  (async function loop() {
    for (var i = 0; ; i = (i + 1) % slides.length) {
      begin();
      var d = slides[i],
        len = d.a.length + d.b.length,
        c;
      for (c = 1; c <= len; c++) {
        render(d, c);
        await wait(55); /* was 40: typed a little slower */
      }
      lead.classList.add("is-shown");
      await wait(4000); /* was 2500: the full headline stays 4 seconds before it clears */
      lead.classList.remove("is-shown");
      await wait(400);
      for (c = len; c >= 0; c--) {
        render(d, c);
        await wait(28); /* was 20: cleared a little slower */
      }
      await wait(220);
    }
  })();
})();

/* * Stages roadmap — /home-new/'s "Our process" route. A line a little
   below the middle of the screen is the "now": the orange route is drawn
   down to it (each stage's piece of the route gets --fill, 0 → 1, from
   its point to the next), every point above it is reached, and the last
   of those is the stage in focus. Runs only while the list is near the
   screen; skipped for reduced motion, which leaves every stage in full. */
(function () {
  "use strict";
  var road = document.querySelector("[data-road]");
  if (!road || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  var steps = Array.prototype.slice.call(road.children),
    dots = steps.map(function (s) {
      return s.querySelector(".road-dot");
    });
  road.classList.add("is-live");
  var queued = false;
  function update() {
    queued = false;
    var now = window.innerHeight * 0.58,
      active = 0;
    var ys = dots.map(function (d) {
      var r = d.getBoundingClientRect();
      return r.top + r.height / 2;
    });
    ys.forEach(function (y, i) {
      if (y <= now) active = i;
    });
    steps.forEach(function (step, i) {
      var fill = i < ys.length - 1 ? (now - ys[i]) / (ys[i + 1] - ys[i]) : 0;
      step.style.setProperty("--fill", Math.max(0, Math.min(1, fill)).toFixed(3));
      step.classList.toggle("is-active", i === active);
      step.classList.toggle("is-done", i < active);
      step.classList.toggle("is-reached", i <= active);
    });
  }
  function queue() {
    if (!queued) {
      queued = true;
      requestAnimationFrame(update);
    }
  }
  update();
  var on = false;
  function listen(yes) {
    if (yes === on) return;
    on = yes;
    window[yes ? "addEventListener" : "removeEventListener"]("scroll", queue, { passive: true });
    window[yes ? "addEventListener" : "removeEventListener"]("resize", queue);
    if (yes) queue();
  }
  if ("IntersectionObserver" in window) {
    new IntersectionObserver(
      function (entries) {
        listen(entries[0].isIntersecting);
      },
      { rootMargin: "200px 0px" },
    ).observe(road);
  } else {
    listen(true);
  }
})();

/* * Process road — "From first call to launch" (includes/landing-us/
   sections/process.php). Desktop: puts each step's pin on the road at its
   distance along it (data-at, 0 → 1), its card above or below depending on
   which half of the road the pin is in, and measures the room the cards
   need above and below the road. As the page scrolls, the road fills with
   orange, the rocket rides its front (turned along the road) and every
   pin it has passed lights up. Smaller screens: the steps are a list, and
   each pin lights as it passes a line a little below the middle of the
   screen. Reduced motion: everything lit, the road full. Runs only while
   the section is near the screen. */
(function () {
  "use strict";
  var journey = document.querySelector("[data-journey]");
  if (!journey) return;
  var box = journey.querySelector(".journey-box"),
    path = journey.querySelector(".journey-base"),
    fill = journey.querySelector(".journey-fill"),
    car = journey.querySelector(".journey-car"),
    steps = Array.prototype.slice.call(journey.querySelectorAll(".journey-step"));
  if (!box || !path || !path.getTotalLength) return;
  var calm = window.matchMedia("(prefers-reduced-motion: reduce)").matches,
    wide = window.matchMedia("(min-width: 992px)"),
    total = path.getTotalLength();
  journey.classList.add("is-live");

  // a point on the road, in the road's own units (1000 × 240)
  function at(t) {
    return path.getPointAtLength(total * Math.max(0, Math.min(1, t)));
  }
  steps.forEach(function (step) {
    var q = at(+step.dataset.at);
    step.style.setProperty("--x", (q.x / 10).toFixed(2) + "%");
    step.style.setProperty("--y", (q.y / 2.4).toFixed(2) + "%");
    step.classList.add(q.y < 120 ? "is-up" : "is-down");
  });

  // room above and below the road for the tallest card on each side, and
  // a sideways nudge (--shift) for a card that would stick out past the
  // road's ends (its pointer stays on the pin)
  function measure() {
    journey.classList.toggle("is-road", wide.matches);
    if (!wide.matches) return;
    var height = box.offsetHeight,
      width = box.offsetWidth,
      top = 0,
      bottom = 0;
    steps.forEach(function (step) {
      var card = step.querySelector(".journey-card"),
        pin = step.querySelector(".journey-pin"),
        x = (parseFloat(step.style.getPropertyValue("--x")) / 100) * width,
        y = (parseFloat(step.style.getPropertyValue("--y")) / 100) * height,
        half = card.offsetWidth / 2,
        shift = Math.max(0, half - x) - Math.max(0, x + half - width);
      step.style.setProperty("--shift", Math.round(shift) + "px");
      // the card, its 18px gap, half the (slightly enlarged) pin, its lift
      var need = card.offsetHeight + 18 + pin.offsetHeight * 0.54 + 4;
      if (step.classList.contains("is-up")) top = Math.max(top, need - y);
      else bottom = Math.max(bottom, need - (height - y));
    });
    journey.style.setProperty("--room-top", Math.ceil(top + 2) + "px");
    journey.style.setProperty("--room-bottom", Math.ceil(bottom + 2) + "px");
  }

  var queued = false;
  function update() {
    queued = false;
    var vh = window.innerHeight;
    if (wide.matches) {
      var r = box.getBoundingClientRect(),
        p = calm ? 1 : (vh * 0.75 - r.top) / (r.height + vh * 0.35);
      p = Math.max(0, Math.min(1, p));
      fill.style.strokeDashoffset = (100 - p * 100).toFixed(2);
      var c = at(Math.max(0.002, p)),
        a = at(p - 0.004),
        b = at(p + 0.004),
        // the rocket icon points up and to the right (-45°)
        turn = (Math.atan2(b.y - a.y, b.x - a.x) * 180) / Math.PI + 45;
      car.style.setProperty("--car-x", (c.x / 10).toFixed(2) + "%");
      car.style.setProperty("--car-y", (c.y / 2.4).toFixed(2) + "%");
      car.style.setProperty("--car-turn", turn.toFixed(1) + "deg");
      steps.forEach(function (step) {
        step.classList.toggle("is-on", p >= +step.dataset.at - 0.02);
      });
    } else {
      var now = vh * 0.7;
      steps.forEach(function (step) {
        var pin = step.querySelector(".journey-pin").getBoundingClientRect();
        step.classList.toggle("is-on", calm || pin.top + pin.height / 2 <= now);
      });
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
  measure();
  update();
  if (document.fonts) document.fonts.ready.then(resized);
  if (wide.addEventListener) wide.addEventListener("change", resized);

  var on = false;
  function listen(yes) {
    if (yes === on) return;
    on = yes;
    var how = yes ? "addEventListener" : "removeEventListener";
    window[how]("scroll", queue, { passive: true });
    window[how]("resize", resized);
    if (yes) resized();
  }
  if ("IntersectionObserver" in window) {
    new IntersectionObserver(
      function (entries) {
        listen(entries[0].isIntersecting);
      },
      { rootMargin: "300px 0px" },
    ).observe(journey);
  } else {
    listen(true);
  }
})();
