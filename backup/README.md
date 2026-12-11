# Backups — not part of the website

Copies kept for restoring, never served. `/backup/` returns **403 Forbidden**
on Apache (root `.htaccess` and `backup/.htaccess`) and on the local dev
server (`router.php`). There is no URL for anything in here.

Each folder mirrors the site root, so a file's path inside the folder is the
path it goes back to (`backup/ads-original/includes/landing/page.php` →
`includes/landing/page.php`).

## `ads-original/` — the original ad landing pages
`/mobile-app-development-perth/` and `/mobile-app-development-melbourne/` as
they ran before they moved to the v2 design (taken from git tag
`ads-v1-backup`, 28 Nov 2026).

- The pages: `mobile-app-development-perth.php`, `mobile-app-development-melbourne.php`
- Their template, copy and styles: `includes/landing/`, `data/landing/`,
  `assets/css/landing.css`, `assets/js/landing.js`, `assets/images/landing/`
- Site-wide files they also load, for reference: `assets/css/main.css`,
  `assets/js/main.js`, `includes/img.php`, `data/shared/contact.php`

**To bring the old design back:** the old template is still on the site
(`includes/landing/` — the v2 pages reuse its header, footer and contact
form), so usually only the two page files need copying back over the live
ones. If `includes/landing/`, `data/landing/` or `landing.css`/`landing.js`
have changed since, copy those back too. Do **not** copy the site-wide files
back without checking: they will have moved on and are used by every page.

Git has the same state: `git checkout ads-v1-backup -- <path>`.

## `mobile-adv-test/` — the test (preproduction) ad page
`/mobile-adv-test/` as it stood when its design went live on the Perth and
Melbourne ad pages (28 Nov 2026): the v2 design, with the reviews under the
client logos, the new portfolio mockups and the alternating grey/white
sections.

- The page: `mobile-adv-test.php`
- Its own copy of the v2 design: `includes/landing-v2-test/`,
  `data/landing-v2-test/`, `assets/css/landing-v2-test.css`,
  `assets/js/landing-v2-test.js`
- Images: `assets/images/landing-v2/` (shared with the live v2 pages)

It also borrows the original ad page's header, footer, contact form and
`landing.css`/`landing.js` — the same files as in `ads-original/`.

**To restore it:** copy the files back to the same paths.

## `us-landing/` — the original US ad page design
`us-app-development.html` as it was first designed: one self-contained file,
before it was rebuilt from the PHP page (`/mobile-app-development-usa/`) on
2 Dec 2026. It still has the five FAQ answers taken off the page (see the
`faq` comment in `data/landing-us/common.php`).

## `home-original/` — the original homepage
`/` as it ran before the new design (home-new) went live, 11 Dec 2026
(git tag `home-v1-backup`).

- The page: `index.php`
- Its own sections, styles, script and pictures: `includes/sections/home/`,
  `assets/css/home.css`, `assets/js/home.js`, `assets/images/home/`,
  `assets/images/partners/`
- Shared parts it also loads, for reference: `includes/components/`
  (logo-slider, intro, why-us, testimonials, contact),
  `data/shared/clients.php`, `data/shared/testimonials.php`

**To bring the old homepage back:** its sections, CSS, JS and pictures are
still on the site, so copy `backup/home-original/index.php` over the live
`index.php`. That is all, unless the files above have changed since; then
copy those back too (not the shared components or data without checking:
other pages use them).

Git has the same state: `git checkout home-v1-backup -- index.php`.
