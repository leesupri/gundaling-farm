# Gundaling Farm

Static, FTP-deployable website for Gundaling Farm — a Holstein dairy farm, artisan cheese room, and agritourism destination in Berastagi, North Sumatra, Indonesia.

No runtime build step, no framework, no dependencies to install — the deployed pages are plain static HTML. Tailwind CSS, Alpine.js and GSAP are loaded from CDN. `build.php` and `sync-config.php` are optional editing-time tools (see below) that regenerate the shared nav/footer and repeated config values across pages; the site works fine without ever running them.

## Structure

```
/
├── index.html              Home (EN)
├── products.html           Products (EN)
├── farm-experience.html    Farm Experience / field trips (EN)
├── about.html               Our Story (EN)
├── contact.html             Contact (EN)
├── contact.php               PHP mail handler for the contact form
├── 404.html                  Self-contained error page (no shared nav/footer)
├── .htaccess                  Gzip, image/SVG caching, custom 404
├── id/                        Indonesian versions of all 5 pages
├── partials/                  Shared nav.php, footer.php + build.php's dist helper
├── build.php                  Regenerates nav/footer across all 10 pages — see below
├── spices/                    Decorative SVG assets
├── *.jpg / *.png              Photos, logo, cow mascot
├── dist/                      Deploy-ready copy (gitignored — see below)
└── design-system/             MASTER.md build spec and design notes
```

`design-system/`, `.claude/`, `.agents/`, `.codex/`, `.impeccable/`, `partials/`, `build.php`, `sync-config.php` and `skills-lock.json` are development tooling only — not part of the deployed site (`dist/` never includes them).

## Shared nav & footer

Every page's header nav, footer, and floating WhatsApp button are generated from `partials/nav.php` and `partials/footer.php` — the single source of truth for that markup across all 10 content pages (5 EN + 5 ID; `404.html` is intentionally self-contained). To change a label, link, or style in the nav or footer, edit the partial, then run:

```
php build.php
```

This re-renders the nav/footer region of every page in place and rebuilds `dist/`. Pages remain plain, directly-previewable static HTML — nothing is served through PHP at runtime; `build.php` is an editing-time tool only, the same as `sync-config.php` below. Per-page state that isn't derivable from the partials (which nav item is active, the Farmstead Restaurant URL currently in each page) lives in the `$pages` registry at the top of `build.php`.

## Shared info (WhatsApp, Farmstead link, email, etc.)

`site.config.json` is the single source of truth for values repeated across every page — the WhatsApp number, the Farmstead Restaurant and PIMS hub URLs, the contact email, Instagram, and the legal company name. Edit a value there, then run:

```
php sync-config.php
```

This finds whatever changed since the last run (tracked in `.site.config.lock.json`), replaces the old value with the new one across all 11 HTML pages, `contact.php`, and `MASTER.md`, and rebuilds `dist/` automatically. Re-running with no changes is a safe no-op. Values that vary in phrasing per sentence (the street address, opening hours) are not templated — edit those directly where they appear.

Note: `build.php`'s Farmstead Restaurant URLs are set independently (see above) so it never clobbers an in-progress `site.config.json` edit. If you change `farmstead_url` in the config, also update the matching values in `build.php`'s `$pages` registry (or just run `sync-config.php`, then re-run `build.php`).

## Local preview

No server-side features are needed to preview the site except the contact form, which requires PHP. From the project root:

```
php -S localhost:8000
```

Then open `http://localhost:8000`. Static file servers (e.g. `python -m http.server`) also work for browsing everything except the contact form submission.

## Deploying

Upload the contents of `dist/` to the web root (e.g. `public_html` on Rumahweb). `dist/` is a flat copy of only the files needed in production, rebuilt from the root files — see the deployment section in `design-system/gundaling-farm/MASTER.md` for the full checklist before go-live.

**Before going live:** confirm the contact phone number, email, and hours in `contact.html` / `id/kontak.html` and the footer of every page are correct.
