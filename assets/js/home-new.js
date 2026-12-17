/* ============================================================
   home-new.js — the new homepage (home-new.php)
   Hero typing slides, scroll progress, reveal-on-scroll, the
   services picture switcher, the process roadmap and the enquiry form.
   Every block bails out quietly if its markup is missing.
   ============================================================ */
(function () {
  const page = document.querySelector(".hn-page");
  if (!page) return;
  const reduced = matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* * Scroll progress bar along the top of the window */
  (function () {
    const bar = page.querySelector(".hn-progress");
    if (!bar) return;
    let queued = false;
    const update = () => {
      queued = false;
      const h = document.documentElement;
      const max = h.scrollHeight - h.clientHeight;
      bar.style.transform = "scaleX(" + (max > 0 ? Math.min(1, scrollY / max) : 0) + ")";
    };
    const queue = () => {
      if (!queued) {
        queued = true;
        requestAnimationFrame(update);
      }
    };
    addEventListener("scroll", queue, { passive: true });
    addEventListener("resize", queue);
    // update();
    queue(); /* first reading on the next frame, not while the page is still
                being laid out (Lighthouse: forced reflow, ~46ms) */
  })();

  /* * Reveal on scroll — fade up once, the first time each block is seen */
  (function () {
    const items = page.querySelectorAll(".hn-reveal");
    if (reduced || !("IntersectionObserver" in window)) {
      items.forEach((el) => el.classList.add("is-in"));
      return;
    }
    const io = new IntersectionObserver(
      (entries) =>
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add("is-in");
          io.unobserve(entry.target);
        }),
      { threshold: 0.12 },
    );
    items.forEach((el) => io.observe(el));
  })();

  /* * Hero background — the globe video behind every slide (hero.php).
     Never starts for readers who ask for less motion or save data (no
     autoplay attribute, so it never downloads and the poster stays);
     otherwise it plays while the hero is on screen and the tab is in front. */
  (function () {
    const video = page.querySelector(".hn-hero-video");
    if (!video) return;
    const saveData = !!(navigator.connection && navigator.connection.saveData);
    if (reduced || saveData) return;
    let onScreen = true;
    /* Speed: start the video only after the page has finished loading, so it
       never competes with the text, styles and pictures people see first */
    let ready = document.readyState === "complete";
    const sync = () => (ready && onScreen && !document.hidden ? video.play().catch(() => {}) : video.pause());
    if (!ready) {
      window.addEventListener("load", () => {
        ready = true;
        setTimeout(sync, 300);
      }, { once: true });
    }
    if ("IntersectionObserver" in window) {
      new IntersectionObserver((entries) => {
        onScreen = entries[0].isIntersecting;
        sync();
      }).observe(video);
    } else {
      sync();
    }
    document.addEventListener("visibilitychange", sync);
  })();

  /* * Hero — types each slide's two-line headline, shows its lead, erases it,
     then moves on; the background picture and the dots follow the slide */
  (function () {
    const hero = page.querySelector(".hn-hero");
    const data = hero && hero.querySelector(".hn-hero-data");
    if (!data) return;
    let slides;
    try {
      slides = JSON.parse(data.textContent);
    } catch (err) {
      return;
    }
    if (!slides.length) return;
    const t1 = hero.querySelector(".hn-t1"),
      t2 = hero.querySelector(".hn-t2"),
      caret = hero.querySelector(".hn-caret"),
      lead = hero.querySelector(".hn-hero-lead"),
      tag = hero.querySelector(".hn-hero-tag"),
      srTitle = hero.querySelector(".hn-hero-title .visually-hidden"),
      title = hero.querySelector(".hn-hero-title"),
      sweep = hero.querySelector(".hn-hero-sweep"),
      bgs = [...hero.querySelectorAll(".hn-hero-bg")],
      dots = [...hero.querySelectorAll(".hn-hero-dots i")];
    const wait = (ms) => new Promise((r) => setTimeout(r, ms));

    /* the lead keeps the height of the longest slide's lead, so the buttons
       and figures below never move as the slides change (feedback 17 Dec);
       the first slide's lead is the longest, so nothing moves on load */
    function fitLead() {
      const c = lead.cloneNode();
      c.style.cssText =
        "position:absolute;visibility:hidden;left:0;top:0;margin:0;min-height:0;width:" +
        lead.getBoundingClientRect().width + "px";
      lead.parentNode.appendChild(c);
      let max = 0;
      slides.forEach((s) => {
        c.textContent = s.sub;
        max = Math.max(max, c.getBoundingClientRect().height);
      });
      c.remove();
      lead.style.minHeight = Math.ceil(max) + "px";
    }
    fitLead();
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitLead);
    let fitTimer = 0;
    window.addEventListener("resize", () => {
      clearTimeout(fitTimer);
      fitTimer = setTimeout(fitLead, 150);
    });

    // n characters of the slide, spread over the two lines; the caret follows
    function render(d, n) {
      const n1 = Math.min(n, d.a.length),
        n2 = Math.max(0, n - d.a.length);
      t1.textContent = d.a.slice(0, n1);
      t2.textContent = d.b.slice(0, n2);
      (n2 > 0 ? t2 : t1).parentNode.appendChild(caret);
    }

    let started = false;
    function setSlide(i) {
      const d = slides[i];
      if (started && !reduced) {
        hero.classList.add("is-shifting");
        /* the orange sweep went with the per-slide pictures; with the one
           globe video behind every slide it is commented out in hero.php */
        if (sweep) {
          sweep.classList.remove("is-playing");
          void sweep.offsetWidth; // restart the animation
          sweep.classList.add("is-playing");
        }
        setTimeout(() => hero.classList.remove("is-shifting"), 520);
      }
      bgs.forEach((b, k) => b.classList.toggle("is-on", k === i));
      dots.forEach((b, k) => b.classList.toggle("is-on", k === i));
      tag.textContent = d.tag;
      lead.textContent = d.sub;
      if (srTitle) srTitle.textContent = d.a + " " + d.b;
      /* the slide's type scale (a longer headline is set smaller); the
         title is empty at this moment, so the change can't be seen
      if (title) title.style.setProperty("--hn-title-k", d.k || 1);
         — one size for every slide now (home-new.css) */
      started = true;
    }

    if (reduced) {
      setSlide(0);
      render(slides[0], 99);
      lead.classList.add("is-shown");
      return;
    }

    // lead.classList.remove("is-shown");
    /* Speed: the first slide arrives finished in the HTML and stays as it is
       (no wiping and re-typing on load), so the page counts as loaded as soon
       as it paints. Re-typing it pushed Lighthouse's LCP past 10s. Typing
       starts with the second slide. */
    let first = true;
    (async function loop() {
      for (let i = 0; ; i = (i + 1) % slides.length) {
        const d = slides[i],
          len = d.a.length + d.b.length;
        if (first) {
          first = false;
          started = true; // the HTML already shows slide 1
          render(d, len);
        } else {
        setSlide(i);
        lead.classList.remove("is-shown");
        /* slowed to match the US ad page: typing 40 -> 55ms a letter,
           erasing 20 -> 28ms, and the finished line stays 4s (was 2.5s) */
        for (let c = 1; c <= len; c++) {
          render(d, c);
          // await wait(40);
          await wait(55);
        }
        }
        lead.classList.add("is-shown");
        // await wait(2500);
        await wait(4000);
        lead.classList.remove("is-shown");
        await wait(400);
        for (let c = len; c >= 0; c--) {
          render(d, c);
          // await wait(20);
          await wait(28);
        }
        await wait(220);
      }
    })();
  })();

  /* * What we do — hovering, focusing or tapping a service shows its picture */
  (function () {
    const root = page.querySelector(".hn-services");
    if (!root) return;
    const choices = [...root.querySelectorAll(".hn-service-choice")],
      bgs = [...root.querySelectorAll(".hn-service-bg")];
    if (!choices.length || bgs.length !== choices.length) return;
    // phones (home-new.css): an accordion under each button, opened by tapping only
    const phone = matchMedia("(max-width: 767.98px)");
    let current = 0;
    const activate = (index) => {
      current = index;
      choices.forEach((c, i) => {
        c.classList.toggle("is-active", i === index);
        c.setAttribute("aria-pressed", i === index ? "true" : "false");
      });
      bgs.forEach((b, i) => {
        b.classList.toggle("is-active", i === index);
        b.setAttribute("aria-hidden", i === index ? "false" : "true");
      });
    };
    /* phone tap: open this one and close the other (or close it if it's
       open). While the panels slide, the tapped button is held where it was
       on screen, so a panel closing above it doesn't pull it up and away. */
    let holding = 0;
    const tap = (i) => {
      const btn = choices[i],
        opening = current !== i;
      /* the same as the FAQ (main.js): opens smoothly and in view, even near
         the bottom of the screen */
      const before = current;
      if (window.mcSmoothToggle)
        return window.mcSmoothToggle(btn, bgs[i], opening, () => activate(opening ? i : -1), () => activate(before), root);
      activate(opening ? i : -1);
      const startTop = btn.getBoundingClientRect().top,
        until = performance.now() + 480;
      cancelAnimationFrame(holding);
      (function hold() {
        const drift = btn.getBoundingClientRect().top - startTop;
        if (Math.abs(drift) > 0.5) window.scrollBy({ top: drift, behavior: "instant" });
        if (performance.now() < until) holding = requestAnimationFrame(hold);
      })();
    };
    choices.forEach((c, i) => {
      // c.addEventListener("mouseenter", () => activate(i));
      // c.addEventListener("focus", () => activate(i));
      // c.addEventListener("click", () => activate(i));
      c.addEventListener("mouseenter", () => {
        if (!phone.matches) activate(i);
      });
      c.addEventListener("focus", () => {
        if (!phone.matches) activate(i);
      });
      c.addEventListener("click", () => (phone.matches ? tap(i) : activate(i)));
    });
    // back to tablet/desktop with every panel closed: show the first again
    const toWide = () => {
      if (!phone.matches && current < 0) activate(0);
    };
    if (phone.addEventListener) phone.addEventListener("change", toWide);

    /* every description band as tall as the longest one (--hn-service-band
       in home-new.css), so each picture starts at the same height and
       nothing jumps when switching. Measured again when the width changes
       and once the web fonts have loaded (they change the line breaks). */
    const spot = root.querySelector(".hn-spotlight"),
      infos = [...root.querySelectorAll(".hn-service-info")];
    if (!spot || !infos.length) return;
    let lastWidth = 0;
    const fit = () => {
      spot.style.removeProperty("--hn-service-band");
      const tallest = Math.max(...infos.map((el) => el.offsetHeight));
      if (tallest) spot.style.setProperty("--hn-service-band", tallest + "px");
    };
    /* fit();
       measured at once, it forced an early layout while the page was still
       loading (Lighthouse: ~50ms). The ResizeObserver below reports the
       starting size by itself, after the layout; without one, fit() runs
       straight away as before. */
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fit);
    if ("ResizeObserver" in window) {
      new ResizeObserver((entries) => {
        const w = Math.round(entries[0].contentRect.width);
        if (w === lastWidth) return; // only width changes the line breaks
        lastWidth = w;
        fit();
      }).observe(spot);
    } else {
      fit();
      addEventListener("resize", fit);
    }
  })();

  /* * Our process — one rule drives everything: a "reading line" 55% down the
     screen. The orange line runs from the first dot down to that line; a dot
     lights the moment the line reaches it, and its step becomes the current
     one (the ones above it are done). The dots sit in their steps, so they are
     always beside their titles. Updated every frame while scrolling, with no
     CSS easing on the line, so it never lags behind the page.
     Smooth on phones (tester: the line was not smooth on mobile):
     - the line is stretched with a transform (scaleY) and its bright head
       moved with one, so the phone never redoes the page layout mid-scroll
       (it used to change the line's height every frame)
     - the reading line uses a screen height that ignores the browser's
       address bar sliding in and out, which made the line jump */
  (function () {
    const map = page.querySelector(".hn-roadmap"),
      road = map && map.querySelector(".hn-road"),
      fill = road && road.querySelector(".hn-road-fill");
    if (!fill) return;
    const steps = [...map.querySelectorAll(".hn-step")],
      points = steps.map((step) => step.querySelector(".hn-road-point"));
    if (!steps.length || points.includes(null)) return;
    let dots = [], // each dot's centre, from the top of the roadmap
      first = 0,
      length = 0,
      current = -2,
      queued = false;
    // the line's bright head, moved on its own (was the fill's ::after)
    const head = document.createElement("span");
    head.className = "hn-road-head";
    road.appendChild(head);
    /* the screen height the reading line is measured on: kept while only
       the height changes on a touch screen (the address bar showing or
       hiding), updated when the width changes (turning the phone) */
    const touch = matchMedia("(pointer: coarse)").matches;
    let viewW = innerWidth,
      viewH = innerHeight;
    function view() {
      if (!touch || innerWidth !== viewW) {
        viewW = innerWidth;
        viewH = innerHeight;
      }
    }
    // where the dots are: only changes when the layout does
    function measure() {
      dots = points.map((pt, i) => steps[i].offsetTop + pt.offsetTop);
      first = dots[0];
      length = dots[dots.length - 1] - first;
      road.style.top = first + "px";
      road.style.height = length + "px";
      fill.style.height = length + "px"; // full length, scaled down to what is drawn
    }
    function update() {
      queued = false;
      // const reading = innerHeight * 0.55 - map.getBoundingClientRect().top; // the reading line, in roadmap terms
      const reading = viewH * 0.55 - map.getBoundingClientRect().top; // the reading line, in roadmap terms
      const drawn = Math.max(0, Math.min(length, reading - first));
      // fill.style.height = drawn + "px";
      // fill.classList.toggle("is-empty", drawn <= 0);
      fill.style.transform = "scaleY(" + (length ? drawn / length : 0) + ")";
      head.style.transform = "translate(-50%, " + drawn + "px) translateY(-50%)";
      head.classList.toggle("is-empty", drawn <= 0);
      // the current step: the last dot the line has reached
      let active = -1;
      dots.forEach((y, i) => {
        if (reading >= y - 1) active = i;
      });
      if (active === current) return;
      current = active;
      steps.forEach((step, i) => {
        step.classList.toggle("is-active", i === active);
        step.classList.toggle("is-done", i < active);
        points[i].classList.toggle("is-active", i === active);
        points[i].classList.toggle("is-done", i < active);
      });
    }
    const queue = () => {
      if (!queued) {
        queued = true;
        requestAnimationFrame(update);
      }
    };
    const relayout = () => {
      view();
      measure();
      update();
    };
    // measure();
    // update();
    requestAnimationFrame(relayout); /* the first measuring on the next frame,
                                        once the page is laid out (as above) */
    addEventListener("scroll", queue, { passive: true });
    addEventListener("resize", relayout);
    addEventListener("load", relayout); // fonts and pictures above can move things
    if ("ResizeObserver" in window) new ResizeObserver(relayout).observe(map);
  })();

  /* (was, until 11 Dec: the line and the lit dot followed two different rules,
     and the dots sat at fixed percentages, so they drifted from their steps)
  (function () {
    const map = page.querySelector(".hn-roadmap"),
      glow = map && map.querySelector(".hn-road-glow");
    if (!glow) return;
    const steps = [...map.querySelectorAll(".hn-step")],
      points = [...map.querySelectorAll(".hn-road-point")];
    const length = glow.getTotalLength();
    glow.style.strokeDasharray = length;
    glow.style.strokeDashoffset = length;
    let queued = false;
    function update() {
      queued = false;
      const r = map.getBoundingClientRect(),
        vh = innerHeight;
      const travel = Math.max(0, Math.min(1, (vh * 0.68 - r.top) / (r.height - vh * 0.12)));
      glow.style.strokeDashoffset = length * (1 - travel);
      const focusY = vh * 0.57;
      let active = 0,
        best = Infinity;
      steps.forEach((step, i) => {
        const sr = step.getBoundingClientRect(),
          d = Math.abs(sr.top + sr.height / 2 - focusY);
        if (d < best && sr.top < vh * 0.88 && sr.bottom > vh * 0.1) {
          best = d;
          active = i;
        }
      });
      steps.forEach((step, i) => {
        step.classList.toggle("is-active", i === active);
        step.classList.toggle("is-done", i < active);
        if (points[i]) {
          points[i].classList.toggle("is-active", i === active);
          points[i].classList.toggle("is-done", i < active);
        }
      });
    }
    const queue = () => {
      if (!queued) {
        queued = true;
        requestAnimationFrame(update);
      }
    };
    addEventListener("scroll", queue, { passive: true });
    addEventListener("resize", queue);
    update();
  })();

  */

  /* * Client perspective — review carousel. The row slides by a CSS
     transform (--hn-i = the card in view), so every move takes the same
     0.6s however far it goes. Arrows, dots, ← → keys and swipe; loops at
     both ends; moves on by itself every few seconds. Autoplay waits while
     the mouse is over it or it has keyboard focus, when it's off screen,
     and never runs for reduced motion. */
  (function () {
    const box = page.querySelector(".hn-reviews"),
      view = box && box.querySelector(".hn-reviews-view"),
      track = box && box.querySelector(".hn-reviews-track");
    if (!track || !view) return;
    const slides = [...track.children],
      dots = [...box.querySelectorAll(".hn-reviews-dots button")];
    if (slides.length < 2) return;
    let current = 0;
    const go = (i) => {
      current = (i + slides.length) % slides.length;
      track.style.setProperty("--hn-i", current);
      track.style.removeProperty("translate");
      dots.forEach((d, k) => (k === current ? d.setAttribute("aria-current", "true") : d.removeAttribute("aria-current")));
      // only the card in view is read out by screen readers
      slides.forEach((s, k) => s.setAttribute("aria-hidden", k === current ? "false" : "true"));
    };
    go(0);

    box.querySelectorAll(".hn-reviews-arrow").forEach((b) => b.addEventListener("click", () => go(current + Number(b.dataset.dir))));
    dots.forEach((d, i) => d.addEventListener("click", () => go(i)));
    track.addEventListener("keydown", (e) => {
      if (e.key === "ArrowRight" || e.key === "ArrowLeft") {
        e.preventDefault();
        go(current + (e.key === "ArrowRight" ? 1 : -1));
      }
    });

    /* swipe: the row follows the finger, then settles on the next card if
       it moved far enough (a sixth of the card), otherwise springs back */
    let startX = null,
      dx = 0;
    view.addEventListener("pointerdown", (e) => {
      if (e.pointerType === "mouse") return; // a mouse uses the arrows
      startX = e.clientX;
      dx = 0;
    });
    view.addEventListener("pointermove", (e) => {
      if (startX === null) return;
      dx = e.clientX - startX;
      if (Math.abs(dx) < 6) return;
      track.classList.add("is-dragging");
      track.style.translate = dx + "px 0";
    });
    const end = () => {
      if (startX === null) return;
      startX = null;
      track.classList.remove("is-dragging");
      const far = Math.abs(dx) > view.clientWidth / 6;
      go(far ? current + (dx < 0 ? 1 : -1) : current);
      dx = 0;
    };
    view.addEventListener("pointerup", end);
    view.addEventListener("pointercancel", end);

    // previous autoplay (setInterval, paused while the mouse was over the card), kept for reference:
    // const every = Number(box.dataset.autoplay) || 0;
    // if (!every || reduced) return;
    // let held = false,
    //   seen = false,
    //   timer = null;
    // const tick = () => {
    //   if (!held && seen && !document.hidden && startX === null) go(current + 1);
    // };
    // const restart = () => {
    //   clearInterval(timer);
    //   timer = setInterval(tick, every);
    // };
    // /* hover holds it only when the mouse really moves over the card: the
    //    page scrolling under a resting cursor also fires pointerenter, which
    //    used to pause it on arrival until the mouse was moved off */
    // // box.addEventListener("pointerenter", (e) => e.pointerType === "mouse" && (held = true));
    // let scrolledAt = 0;
    // window.addEventListener("scroll", () => (scrolledAt = performance.now()), { passive: true });
    // box.addEventListener("pointermove", (e) => {
    //   if (e.pointerType === "mouse" && !held && performance.now() - scrolledAt > 300) held = true;
    // });
    // box.addEventListener("pointerleave", () => ((held = false), restart()));
    // /* only keyboard focus holds it: a clicked arrow keeps focus, and
    //    autoplay shouldn't stop for good after one click */
    // box.addEventListener("focusin", (e) => (held = e.target.matches(":focus-visible")));
    // box.addEventListener("focusout", () => ((held = false), restart()));
    // // any press or swipe starts the wait again, so it doesn't jump straight on
    // box.addEventListener("pointerdown", restart);
    // box.addEventListener("click", restart);
    // // new IntersectionObserver((entries) => (seen = entries[0].isIntersecting), { threshold: 0.4 }).observe(box);
    // /* the countdown starts when the reviews come into view, so the first
    //    move always comes a full interval after they appear */
    // new IntersectionObserver(
    //   (entries) => {
    //     const now = entries[0].isIntersecting;
    //     if (now && !seen) restart();
    //     seen = now;
    //   },
    //   { threshold: 0.4 }
    // ).observe(box);
    // restart();
    /* autoplay, the same way as the site's other carousels (landing-us.js):
       the first move comes 1.5s after the reviews are on screen, so it is
       clear they move; then every data-autoplay ms. After an arrow, dot or
       swipe it waits twice as long. It holds (checking again every half
       second) while the reviews are mostly off screen, the tab is hidden, a
       finger is on it or keyboard focus is in it, and never runs for
       reduced motion. It does not stop for the mouse: the card fills the
       width, so a resting cursor kept it paused for good. */
    const every = Number(box.dataset.autoplay) || 0;
    if (!every || reduced) return;
    const firstDelay = Math.min(every, 1500),
      recheck = 500;
    let timer = 0,
      wait = firstDelay,
      onScreen = false,
      keyboard = false;
    const schedule = (ms) => {
      clearTimeout(timer);
      if (onScreen) timer = setTimeout(tick, ms || wait);
    };
    const blocked = () => document.hidden || startX !== null || (keyboard && box.contains(document.activeElement));
    function tick() {
      if (blocked()) return schedule(recheck);
      wait = every;
      go(current + 1);
      schedule();
    }
    // the visitor took over: give them longer before it moves again
    const handled = () => {
      wait = every * 2;
      schedule();
    };
    box.addEventListener("click", (e) => e.target.closest("button") && handled());
    view.addEventListener("pointerup", handled);
    track.addEventListener("keydown", (e) => (e.key === "ArrowRight" || e.key === "ArrowLeft") && handled());
    // only keyboard focus holds it: a clicked arrow keeps focus too
    box.addEventListener("focusin", (e) => (keyboard = e.target.matches(":focus-visible")));
    box.addEventListener("focusout", () => (keyboard = false));
    new IntersectionObserver(
      (entries) => {
        // the share showing, not isIntersecting, which some browsers set as soon as any shows
        const now = entries[entries.length - 1].intersectionRatio >= 0.29;
        if (now === onScreen) return;
        onScreen = now;
        if (now) wait = firstDelay;
        schedule();
      },
      { threshold: 0.3 }
    ).observe(box);
  })();

  /* * Enquiry form — sends to send-contact.php in the background, then opens
     the thank-you page (main.js mcThankYou), like every other form on the site */
  (function () {
    const form = document.getElementById("hnContactForm");
    if (!form) return;
    const status = form.querySelector(".hn-form-status"),
      btn = form.querySelector('button[type="submit"]');
    // phone = form.querySelector('[name="phone"]');
    const say = (msg, isError) => {
      status.textContent = msg;
      status.classList.toggle("is-error", !!isError);
    };
    /* every field (phone included) is now checked by main.js's shared
       validator, which stops an invalid form before this handler runs */
    // the handler wants at least 8 digits
    // const checkPhone = () =>
    //   phone.setCustomValidity(
    //     phone.value.trim() && phone.value.replace(/\D/g, "").length < 8
    //       ? "Please enter a valid phone number (at least 8 digits)."
    //       : "",
    //   );
    // phone.addEventListener("input", checkPhone);

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      // checkPhone();
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      const label = btn.innerHTML;
      btn.disabled = true;
      btn.textContent = "Sending...";
      say("");
      const reset = () => {
        btn.disabled = false;
        btn.innerHTML = label;
      };
      fetch(form.getAttribute("action"), {
        method: "POST",
        body: new FormData(form),
        headers: { "X-Requested-With": "XMLHttpRequest", Accept: "application/json" },
      })
        .then((res) => res.json())
        .then((data) => {
          if (data && data.success) {
            btn.textContent = "Enquiry sent ✓";
            say("Thanks — your project brief has been sent. Taking you to the next step…");
            if (typeof window.mcThankYou === "function") window.mcThankYou(data.kind || "enquiry");
          } else {
            say((data && data.message) || "Failed to send your enquiry. Please try again.", true);
            reset();
          }
        })
        .catch((err) => {
          console.error("Enquiry form error:", err);
          say("Sorry, something went wrong while sending your enquiry. Please try again.", true);
          reset();
        });
    });
  })();
  /* * "#contact" links land on the form itself on phones and tablets
     (tester: on a phone, "Book a Zoho Scoping Call" stopped at the section's
     heading, with the form a screen further down). When the section is one
     column, the links scroll to the form, just below the site header; on
     desktop the form sits beside the heading, so the jump is unchanged. */
  (function () {
    const form = document.getElementById("hnContactForm");
    if (!form) return;
    const stacked = matchMedia("(max-width: 991.98px)");
    const header = document.querySelector(".site-header");
    function toForm(smooth) {
      const gap = (header ? header.offsetHeight : 80) + 16;
      /* the form may still be sliding up into place (reveal-on-scroll):
         aim for where it ends up, not where it is mid-slide */
      const slide = new DOMMatrixReadOnly(getComputedStyle(form).transform).m42;
      window.scrollTo({
        top: form.getBoundingClientRect().top - slide + window.scrollY - gap,
        behavior: smooth && !reduced ? "smooth" : "auto",
      });
    }
    document.addEventListener("click", (ev) => {
      const link = ev.target.closest && ev.target.closest('a[href="#contact"]');
      if (!link || !stacked.matches || ev.defaultPrevented) return;
      ev.preventDefault();
      if (location.hash !== "#contact") history.pushState(null, "", "#contact");
      toForm(true);
    });
    // arriving from another page at …/#contact
    if (location.hash === "#contact" && stacked.matches)
      addEventListener("load", () => setTimeout(() => toForm(false), 60));
  })();
})();
