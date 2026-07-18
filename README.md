# Gundaling Farm

Static, FTP-deployable website for Gundaling Farm — a Holstein dairy farm, artisan cheese room, and agritourism destination in Berastagi, North Sumatra, Indonesia.

No build step, no framework, no dependencies to install. Tailwind CSS, Alpine.js and GSAP are loaded from CDN.

## Structure

```
/
├── index.html              Home (EN)
├── products.html           Products (EN)
├── farm-experience.html    Farm Experience / field trips (EN)
├── about.html               Our Story (EN)
├── contact.html             Contact (EN)
├── contact.php               PHP mail handler for the contact form
├── 404.html                  Self-contained error page
├── .htaccess                  Gzip, image/SVG caching, custom 404
├── id/                        Indonesian versions of all 5 pages
├── spices/                    Decorative SVG assets
├── *.jpg / *.png              Photos, logo, cow mascot
├── dist/                      Deploy-ready copy (gitignored — see below)
└── design-system/             MASTER.md build spec and design notes
```

`design-system/`, `.claude/`, `.agents/`, `.codex/`, `.impeccable/` and `skills-lock.json` are development tooling only — not part of the deployed site.

## Shared info (WhatsApp, Farmstead link, email, etc.)

`site.config.json` is the single source of truth for values repeated across every page — the WhatsApp number, the Farmstead Restaurant and PIMS hub URLs, the contact email, Instagram, and the legal company name. Edit a value there, then run:

```
php sync-config.php
```

This finds whatever changed since the last run (tracked in `.site.config.lock.json`), replaces the old value with the new one across all 11 HTML pages, `contact.php`, and `MASTER.md`, and rebuilds `dist/` automatically. Re-running with no changes is a safe no-op. Values that vary in phrasing per sentence (the street address, opening hours) are not templated — edit those directly where they appear.

## Local preview

No server-side features are needed to preview the site except the contact form, which requires PHP. From the project root:

```
php -S localhost:8000
```

Then open `http://localhost:8000`. Static file servers (e.g. `python -m http.server`) also work for browsing everything except the contact form submission.

## Deploying

Upload the contents of `dist/` to the web root (e.g. `public_html` on Rumahweb). `dist/` is a flat copy of only the files needed in production, rebuilt from the root files — see the deployment section in `design-system/gundaling-farm/MASTER.md` for the full checklist before go-live.

**Before going live:** confirm the contact phone number, email, and hours in `contact.html` / `id/kontak.html` and the footer of every page are correct.
