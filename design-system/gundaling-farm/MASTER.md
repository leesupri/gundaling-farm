Read design-system/MASTER.md and ALL installed SKILL.md files before
writing a single line of code.

Apply:
  UI UX Pro Max: ORGANIC BIOPHILIC #24 (farm/wellness/nature brands)
  Emil Design Eng: animation timing, easing correctness, no anti-patterns
  Taste Skill: HIGH variance between sections, no two adjacent sections alike
  Impeccable: production-grade motion choreography

Taste-skill brief:
  industry:    dairy cow farm, agritourism, fresh dairy products
  vibe:        friendly, warm, energetic, open-air, joyful
  audience:    Indonesian families, school groups, dairy product buyers
  mascot:      Holstein cow (7_-_Copy.png) is the HERO — featured prominently
  motion:      HIGH — mascot floats, bounces, walks; scenes reveal on scroll
  layout:      bold, product-led, approachable (NOT refined like Farmstead)
  variance:    HIGH — dark hero → cream products → green farm → dark cheese

Build: Complete Gundaling Farm website — static HTML, FTP-deployable.

====================================================================
CONFIRMED BRAND
====================================================================
Name:        Gundaling Farm
Domain:      gundalingfarm.com
Hub:         pimsgundaling.com (parent)
Sister:      gundalingfarmstead.com (restaurant — cross-link everywhere)
Company:     PT. Putra Indo Mandiri Sejahtera
Address:     Jl. Jamin Ginting, Desa Jaranguda, Simpang Pelawi,
             Kabupaten Karo, Berastagi 22158, North Sumatra, Indonesia
Phone:       +62 812-6966-9280 (placeholder — update before go-live)
Email:       info@pimsgundaling.com
WA:          https://wa.me/6281269669280
Hours:       Farm Shop 09:00–17:00 daily
Primary:     English
Secondary:   Indonesian (static copies in /id/ subfolder)

COLORS (Tailwind inline config — paste after Tailwind CDN script):
tailwind.config = {
  theme: { extend: {
    colors: {
      farm: {
        50:'#f0f7ef', 100:'#d8ecda', 200:'#b3d9b7', 300:'#82be89',
        400:'#4a9c56', 500:'#2C5F2D', 600:'#1E4B1F', 700:'#1E2F1C',
        800:'#162318', 900:'#0e1810',
      },
      earth: {
        50:'#fdf8f3', 100:'#f9f1e7', 200:'#F9F6EF', 300:'#E6D5B8',
        400:'#c4a882', 500:'#a0845e', 600:'#7B4B2D', 700:'#5c3620',
      },
      gold: '#F5C542',
      amber: '#E8943A',
    },
    fontFamily: {
      display: ['"Playfair Display"', 'Georgia', 'serif'],
      body:    ['Nunito', 'sans-serif'],
    },
  }}
}

FONTS:
  Playfair Display — all headings, pull quotes, hero titles
  Nunito — body text, labels, prices, UI elements, buttons

====================================================================
ALL CONFIRMED PHOTO ASSETS
====================================================================
Copy all to root of project folder. Reference as relative paths.

wINdownhoUSe_PIMS-1.JPG
  → HOME hero background
  → Farm at blue hour: lit barns glowing, Sinabung silhouette,
    city lights below, dramatic layered sky
  → Cover, center 40%, dark overlay farm-900/65

DJI_0026.JPG
  → HOME Scene 4 "Restaurant Bridge" background
  → FARM EXPERIENCE page hero background
  → Wide aerial daytime: BOTH farm barns AND Farmstead restaurant
    red roof visible in same frame + Sinabung backdrop
  → Perfect for "see the whole connected operation" story

supriadi-lee-pims-9_orig.jpg
  → HOME Scene 1 "The Herd" right column image
  → ABOUT page header background
  → Aerial: Sinabung actively erupting over farm barns
  → Most iconic shot — use sparingly for maximum impact

DJI_0016-1.jpg
  → PRODUCTS page header background
  → Drone close-up: vegetable garden rows clearly visible,
    koi pond, organized farm grounds, mountains behind

promo-cheese.jpg
  → PRODUCTS cheese vault section image
  → Artisan cheese platter: multiple varieties, passionfruit,
    strawberries, jam jar on wooden board

7_-_Copy.png  (rename to: cow_mascot.png)
  → PRIMARY mascot for ALL pages
  → Waving Holstein cow, transparent background
  → Hero (large, h-96), products (h-48), footer walk strip (h-16)
  → 404 error page

PLACEHOLDERS (design with placeholder divs, client will provide):
  farm-cows.jpg       → Holstein herd on highland pasture
  farm-milking.jpg    → Milking barn interior
  products-dairy.jpg  → Fresh milk products display
  cheese-room.jpg     → Cheese aging room
  fieldtrip-kids.jpg  → Children on school field trip

====================================================================
SPICE SVG ASSETS (for Products + About page decorative backgrounds)
====================================================================
Copy to /spices/ subfolder. Use ONLY as <img> external files.
NEVER inline. NEVER animate individual paths.

Files: Asam-Gelugur.svg, andaliman.svg, cikala.svg,
       galangal.svg, kecombrang.svg, lemongrass.svg, turmeric.svg

Use on: Products cheese vault section as subtle floating decorations
  position: absolute, opacity: 0.06–0.10, pointer-events: none
  GSAP: gentle float y:0↔-8px, 4–6s, infinite, ease:"sine.inOut"

====================================================================
FILE STRUCTURE TO CREATE
====================================================================

/
├── index.html              ← Home (EN)
├── products.html           ← Products (EN)
├── farm-experience.html    ← Farm Experience (EN)
├── about.html              ← About (EN)
├── contact.html            ← Contact (EN)
├── contact.php             ← PHP mail handler
├── 404.html                ← Error page (self-contained)
├── .htaccess               ← Gzip + SVG cache + 404 redirect
│
├── id/                     ← Indonesian versions
│   ├── index.html
│   ├── produk.html
│   ├── pengalaman-farm.html
│   ├── tentang-kami.html
│   └── kontak.html
│
├── cow_mascot.png          ← renamed from 7_-_Copy.png
├── logo_gundaling.png      ← Farm logo
├── wINdownhoUSe_PIMS-1.JPG
├── DJI_0026.JPG
├── supriadi-lee-pims-9_orig.jpg
├── DJI_0016-1.jpg
├── promo-cheese.jpg
│
└── spices/
    ├── Asam-Gelugur.svg
    ├── andaliman.svg
    ├── cikala.svg
    ├── galangal.svg
    ├── kecombrang.svg
    ├── lemongrass.svg
    └── turmeric.svg

====================================================================
SHARED HEAD SNIPPET (copy exactly into EVERY page)
====================================================================

```html
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,500&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: { extend: {
    colors: {
      farm: { 50:'#f0f7ef',100:'#d8ecda',200:'#b3d9b7',300:'#82be89',
              400:'#4a9c56',500:'#2C5F2D',600:'#1E4B1F',700:'#1E2F1C',
              800:'#162318',900:'#0e1810' },
      earth: { 50:'#fdf8f3',100:'#f9f1e7',200:'#F9F6EF',300:'#E6D5B8',
               400:'#c4a882',500:'#a0845e',600:'#7B4B2D',700:'#5c3620' },
      gold:'#F5C542', amber:'#E8943A',
    },
    fontFamily: {
      display:['"Playfair Display"','Georgia','serif'],
      body:['Nunito','sans-serif'],
    },
  }}
}
</script>

<!-- Alpine.js (Intersect plugin MUST load before Alpine) -->
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- GSAP + ScrollTrigger + SplitText -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<!-- SplitText is GSAP Club — use this free community version: -->
<script src="https://cdn.jsdelivr.net/npm/split-type@0.3.4/umd/index.min.js"></script>
```

====================================================================
SHARED NAVIGATION (identical on all 5 English pages)
====================================================================

Alpine.js pattern — transparent → solid on scroll:

```html
<nav
  x-data="{
    scrolled: false,
    open: false,
    init() {
      window.addEventListener('scroll', () => {
        this.scrolled = window.scrollY > 60
      }, { passive: true })
    }
  }"
  :class="scrolled
    ? 'bg-farm-900/96 backdrop-blur-md shadow-lg py-3'
    : 'bg-transparent py-5'"
  class="fixed top-0 inset-x-0 z-50 transition-all duration-300 px-6 lg:px-12
         flex items-center justify-between"
>
  <!-- Logo -->
  <a href="../index.html">
    <img src="../logo_gundaling.png" alt="Gundaling Farm"
         class="h-12 brightness-0 invert">
  </a>

  <!-- Desktop nav links -->
  <ul class="hidden lg:flex items-center gap-8 list-none">
    <li><a href="../index.html"
           class="font-body font-700 text-sm tracking-wide uppercase
                  text-white/80 hover:text-white transition-colors">
      Home</a></li>
    <li><a href="../products.html"        class="[same classes]">Products</a></li>
    <li><a href="../farm-experience.html" class="[same classes]">Farm Experience</a></li>
    <li><a href="../about.html"           class="[same classes]">About</a></li>
    <li><a href="../contact.html"         class="[same classes]">Contact</a></li>

    <!-- Language switcher -->
    <li class="flex items-center gap-1 text-white/50 text-sm font-body">
      <a href="#" class="font-700 text-white">EN</a>
      <span>/</span>
      <a href="../id/index.html" class="hover:text-white transition-colors">ID</a>
    </li>

    <!-- Sister site link -->
    <li>
      <a href="https://interactive-era-packing-camel.trycloudflare.com/" target="_blank" rel="noopener"
         class="text-sm font-700 text-amber hover:text-gold transition-colors">
        🍽️ Farmstead Restaurant ↗
      </a>
    </li>

    <!-- CTA -->
    <li>
      <a href="https://wa.me/6281269669280?text=Hi+Gundaling+Farm%2C+I%27d+like+to+book+a+field+trip"
         target="_blank" rel="noopener"
         class="bg-gold text-farm-900 font-body font-800 text-sm
                px-5 py-2 rounded-full hover:bg-amber transition-all">
        Book a Field Trip
      </a>
    </li>
  </ul>

  <!-- Mobile hamburger -->
  <button class="lg:hidden text-white p-2"
          @click="open = !open" aria-label="Toggle menu">
    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path x-show="!open" stroke-linecap="round" stroke-linejoin="round"
            stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
      <path x-show="open" stroke-linecap="round" stroke-linejoin="round"
            stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
    </svg>
  </button>
</nav>

<!-- Mobile overlay menu -->
<div x-show="open" x-transition
     class="fixed inset-0 z-40 bg-farm-900/97 flex flex-col items-center
            justify-center gap-8 lg:hidden">
  <a href="../index.html"           @click="open=false" class="text-white text-2xl font-display">Home</a>
  <a href="../products.html"        @click="open=false" class="text-white text-2xl font-display">Products</a>
  <a href="../farm-experience.html" @click="open=false" class="text-white text-2xl font-display">Farm Experience</a>
  <a href="../about.html"           @click="open=false" class="text-white text-2xl font-display">About</a>
  <a href="../contact.html"         @click="open=false" class="text-white text-2xl font-display">Contact</a>
  <div class="flex gap-4 text-white/60 font-body">
    <a href="#" class="text-white font-700">EN</a>
    <span>/</span>
    <a href="../id/index.html" @click="open=false" class="hover:text-white">ID</a>
  </div>
</div>
```

NOTE: On /id/ pages, adjust href paths to match:
  Home → ../id/index.html (or index.html from within /id/)
  Active page link: add border-b-2 border-gold text-white to the active <a>

====================================================================
SHARED FOOTER (identical on all pages)
====================================================================

```html
<footer class="bg-farm-900 overflow-hidden">

  <!-- Walking mascot strip -->
  <div class="relative h-20 bg-black/15 border-y border-white/[0.07] overflow-hidden">
    <!-- Grass line -->
    <div class="absolute bottom-0 inset-x-0 h-1
                bg-gradient-to-r from-farm-400 via-farm-500 to-farm-400"></div>
    <!-- Walking cow -->
    <img id="walkMascot" src="../cow_mascot.png" alt=""
         role="presentation" aria-hidden="true"
         class="absolute bottom-1.5 h-16 w-auto"
         style="left: -80px">
  </div>

  <!-- Main grid -->
  <div class="max-w-6xl mx-auto px-6 lg:px-12 py-12
              grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

    <!-- Brand col -->
    <div class="lg:col-span-1">
      <img src="../logo_gundaling.png" alt="Gundaling Farm"
           class="h-14 brightness-0 invert opacity-85 mb-4">
      <p class="font-body text-sm text-white/50 leading-relaxed max-w-[260px]">
        Fresh Holstein dairy, artisan cheese, and agritourism
        in the highlands of Berastagi, North Sumatra. Est. 2005.
      </p>
      <div class="flex flex-wrap gap-2 mt-4">
        <span class="text-xs font-700 px-3 py-1 rounded-full
                     bg-farm-700/30 border border-farm-500/30 text-farm-300">
          🌱 Organic
        </span>
        <span class="text-xs font-700 px-3 py-1 rounded-full
                     bg-gold/10 border border-gold/20 text-gold">
          ⭐ Est. 2005
        </span>
        <span class="text-xs font-700 px-3 py-1 rounded-full
                     bg-amber/10 border border-amber/20 text-amber">
          🐄 Holstein
        </span>
      </div>
    </div>

    <!-- Farm links -->
    <div>
      <h5 class="font-body font-800 text-xs tracking-widest uppercase text-gold mb-4">
        The Farm
      </h5>
      <ul class="space-y-2.5 list-none">
        <li><a href="../products.html" class="font-body text-sm text-white/50 hover:text-white transition-colors">Products</a></li>
        <li><a href="../farm-experience.html" class="font-body text-sm text-white/50 hover:text-white transition-colors">Farm Experience</a></li>
        <li><a href="../farm-experience.html#fieldtrip" class="font-body text-sm text-white/50 hover:text-white transition-colors">Field Trips</a></li>
        <li><a href="../about.html" class="font-body text-sm text-white/50 hover:text-white transition-colors">Our Story</a></li>
        <li><a href="../contact.html" class="font-body text-sm text-white/50 hover:text-white transition-colors">Contact</a></li>
      </ul>
    </div>

    <!-- Products quick links -->
    <div>
      <h5 class="font-body font-800 text-xs tracking-widest uppercase text-gold mb-4">
        Our Products
      </h5>
      <ul class="space-y-2.5 list-none">
        <li><a href="../products.html#milk" class="font-body text-sm text-white/50 hover:text-white transition-colors">Fresh Milk</a></li>
        <li><a href="../products.html#flavour" class="font-body text-sm text-white/50 hover:text-white transition-colors">Flavour Milk</a></li>
        <li><a href="../products.html#yogurt" class="font-body text-sm text-white/50 hover:text-white transition-colors">Yogurt Drink</a></li>
        <li><a href="../products.html#gelato" class="font-body text-sm text-white/50 hover:text-white transition-colors">Farm Gelato</a></li>
        <li><a href="../products.html#cheese" class="font-body text-sm text-white/50 hover:text-white transition-colors">Artisan Cheese</a></li>
      </ul>
    </div>

    <!-- Find us -->
    <div>
      <h5 class="font-body font-800 text-xs tracking-widest uppercase text-gold mb-4">
        Find Us
      </h5>
      <div class="space-y-3">
        <p class="font-body text-sm text-white/50 leading-relaxed">
          📍 Jl. Jamin Ginting, Desa Jaranguda,<br>
          Berastagi 22158, North Sumatra
        </p>
        <p class="font-body text-sm text-white/50">🕐 09:00–17:00 Daily</p>
        <p class="font-body text-sm text-white/50">📞 +62 812-6966-9280</p>
        <p class="font-body text-sm text-white/50">✉️ info@pimsgundaling.com</p>
        <a href="https://interactive-era-packing-camel.trycloudflare.com/" target="_blank" rel="noopener"
           class="block font-body font-700 text-sm text-amber hover:text-gold transition-colors mt-2">
          🍽️ Dine at Farmstead Restaurant →
        </a>
      </div>
    </div>
  </div>

  <!-- Bottom bar -->
  <div class="border-t border-white/[0.07] max-w-6xl mx-auto px-6 lg:px-12 py-4
              flex flex-col sm:flex-row justify-between items-center gap-3">
    <p class="font-body text-xs text-white/25">
      © 2025 Gundaling Farm · PT. Putra Indo Mandiri Sejahtera
    </p>
    <div class="flex gap-4">
      <a href="https://pimsgundaling.com" class="font-body text-xs text-white/25 hover:text-white/50 transition-colors">pimsgundaling.com</a>
      <a href="https://interactive-era-packing-camel.trycloudflare.com/" class="font-body text-xs text-white/25 hover:text-white/50 transition-colors">gundalingfarmstead.com</a>
    </div>
  </div>
</footer>

<!-- WhatsApp float -->
<a href="https://wa.me/6281269669280?text=Hi+Gundaling+Farm%2C+saya+tertarik+dengan+produk+%2F+kunjungan+farm"
   target="_blank" rel="noopener"
   id="waFloat" aria-label="Chat on WhatsApp"
   class="fixed bottom-8 right-8 z-50 w-14 h-14 rounded-full bg-[#25D366]
          flex items-center justify-center shadow-xl opacity-0 scale-0"
   style="will-change: transform">
  <svg class="w-7 h-7 fill-white" viewBox="0 0 24 24">
    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
  </svg>
</a>

<!-- GSAP animations — place before </body> on every page -->
<script>
gsap.registerPlugin(ScrollTrigger);

// ── REDUCED MOTION GATE (wrap ALL animations) ──────────────────
const mm = gsap.matchMedia();
mm.add("(prefers-reduced-motion: no-preference)", () => {

  // WA float spring entrance
  gsap.to("#waFloat", {
    opacity: 1, scale: 1, duration: 0.5,
    ease: "back.out(1.7)", delay: 3
  });

  // Walking mascot in footer
  const wm = document.getElementById("walkMascot");
  if (wm) {
    const walk = () => {
      gsap.fromTo(wm,
        { x: -80 },
        {
          x: window.innerWidth + 80,
          duration: 14, ease: "none",
          onComplete: walk
        }
      );
    };
    walk();
    // Body bob
    gsap.to(wm, {
      y: -4, repeat: -1, yoyo: true,
      duration: 0.42, ease: "sine.inOut"
    });
  }

  // Scroll reveal — all .rv elements on the page
  gsap.utils.toArray(".rv").forEach((el, i) => {
    const delay = parseFloat(el.dataset.delay || 0);
    gsap.from(el, {
      y: 36, opacity: 0, duration: 0.8,
      ease: "power2.out", delay,
      scrollTrigger: {
        trigger: el,
        start: "top 82%",
        toggleActions: "play none none none",
      }
    });
  });

  // Stagger groups — all .stagger-grid: animate children
  gsap.utils.toArray(".stagger-grid").forEach(grid => {
    gsap.from(grid.querySelectorAll(".stagger-item"), {
      y: 28, opacity: 0, stagger: 0.1, duration: 0.65,
      ease: "power2.out",
      scrollTrigger: {
        trigger: grid, start: "top 80%",
        toggleActions: "play none none none",
      }
    });
  });

  // After all ScrollTriggers created — must call after window.load
  window.addEventListener("load", () => {
    ScrollTrigger.refresh();
  }, { once: true });

}); // end matchMedia
</script>
```

====================================================================
PAGE 1: index.html — HOME
====================================================================

SEO:
  <html lang="en">
  <title>Gundaling Farm | Holstein Dairy, Artisan Cheese & Field Trips · Berastagi</title>
  <meta name="description" content="Visit Gundaling Farm in Berastagi, North Sumatra.
    Fresh Holstein milk, artisan cheese, yogurt, gelato & farm field trips. Est. 2005.">
  <link rel="alternate" hreflang="en" href="https://gundalingfarm.com/">
  <link rel="alternate" hreflang="id" href="https://gundalingfarm.com/id/">
  Schema.org JSON-LD (index.html only — see bottom of this prompt)

─── SECTION 1: HERO ────────────────────────────────────────────────
  Background: wINdownhoUSe_PIMS-1.JPG
    position: fixed? No — use background-attachment:fixed causes iOS issues
    Use: CSS background-size:cover, GSAP translateY parallax on scroll
  Overlay: linear-gradient(to top, rgba(14,24,16,0.8) 0%, rgba(14,24,16,0.45) 60%, transparent 100%)

  Hero skeleton div (shows while image loads):
    id="heroSkeleton"
    class: absolute inset-0 z-10 bg-farm-900
    Optional: thin gold shimmer line at bottom (CSS animation)
    Remove via GSAP onComplete when hero img fires onload

  Layout: lg:grid-cols-2, items-center, min-height 100vh

  LEFT COLUMN (text):
    Eyebrow: "Est. 2005 · Berastagi, North Sumatra" + pulse dot (#F5C542)
    H1 (Playfair, clamp 2.8rem→5rem, white):
      "Fresh milk.<br>Artisan cheese.<br>Straight from our herd."
    GSAP: SplitType word reveal after fonts.ready
      (SplitType is the free alternative to GSAP SplitText)
      const split = new SplitType(".hero-h1", { types: "words" })
      gsap.from(split.words, { y:60, opacity:0, duration:0.75,
        stagger:0.06, ease:"power3.out", delay:0.3 })
    Subtext (Nunito, white/70):
      "200+ Holstein cows. 1,400m elevation. Cool highland air.
       Every product you taste starts just steps from where we stand."
    CTAs (stagger delay 0.1s each):
      [See Our Products →] bg-farm-500, Nunito font-800
      [Book a Field Trip] white outline, Nunito font-700
    Stats strip: 200+ Cows · 5 Cheeses · 20+ Years · 1,400m

  RIGHT COLUMN (mascot):
    <img id="heroMascot" src="cow_mascot.png" alt="Gundaling Farm cow mascot"
         class="h-96 w-auto object-contain opacity-0" loading="eager"
         style="transform: translateX(60px) scale(0.85)">

    Ground glow: absolute div below mascot
      background: radial-gradient(ellipse, rgba(245,197,66,0.2) 0%, transparent 65%)
      GSAP: opacity 0→1 pulse animation

    Speech bubble (Alpine, appears 2s after mascot entry):
      x-data="{show:false}" x-init="setTimeout(()=>show=true,2000)"
      x-show="show" x-transition:enter="transition ease-out duration-300"
      Content: "Moooo! Our milk is fresh today! 🥛"
      Style: bg-earth-200, border-2 border-gold, rounded, Nunito font-800

  GSAP INIT ORDER (critical — wrong order breaks all animations):
    Step 1: document.fonts.ready → init SplitType + hero text reveals
    Step 2: heroMascotImg.onload → fade skeleton, spring mascot entry
    Step 3: window.load → ScrollTrigger.refresh() then all scene anims

    const heroMascotImg = document.getElementById("heroMascot");
    const heroSkeleton  = document.getElementById("heroSkeleton");

    document.fonts.ready.then(() => {
      // SplitType title reveal (runs even before image loads)
      const split = new SplitType(".hero-h1", { types: "words" });
      mm.add("(prefers-reduced-motion: no-preference)", () => {
        gsap.from(split.words, {
          y:60, opacity:0, duration:0.75, stagger:0.06,
          ease:"power3.out", delay:0.3
        });
        gsap.to([".hero-eyebrow",".hero-sub",".hero-btns",".hero-stats"], {
          opacity:1, y:0, duration:0.7, stagger:0.15,
          ease:"power2.out", delay:0.6
        });
      });
    });

    function onHeroReady() {
      mm.add("(prefers-reduced-motion: no-preference)", () => {
        // Fade skeleton
        gsap.to(heroSkeleton, {
          opacity:0, duration:0.6, ease:"power2.out",
          onComplete: () => heroSkeleton.remove()
        });
        // Mascot spring entry
        gsap.to(heroMascotImg, {
          opacity:1, x:0, scale:1, duration:0.9,
          ease:"back.out(1.7)", delay:0.1
        });
        // Idle float after entry settles
        gsap.to(heroMascotImg, {
          y:-12, repeat:-1, yoyo:true,
          duration:3.6, ease:"sine.inOut", delay:1.1
        });
        // Ground glow pulse
        gsap.to(".mascot-glow", {
          opacity:1, scale:1.15, repeat:-1, yoyo:true,
          duration:3, ease:"sine.inOut"
        });
      });
    }

    if (heroMascotImg.complete && heroMascotImg.naturalWidth > 0) {
      onHeroReady();
    } else {
      heroMascotImg.addEventListener("load",  onHeroReady);
      heroMascotImg.addEventListener("error", onHeroReady); // graceful fallback
    }

    window.addEventListener("load", () => {
      // Hero parallax (only after stable layout)
      mm.add("(prefers-reduced-motion: no-preference)", () => {
        gsap.to(".hero-bg", {
          y: "20%", ease:"none",
          scrollTrigger: {
            trigger:"#hero", start:"top top",
            end:"bottom top", scrub:true
          }
        });
      });
      ScrollTrigger.refresh();
    }, { once:true });

  Scroll cue: animated chevron at bottom center
    GSAP: y:0→8→0 repeat infinite, ease:"sine.inOut", duration:0.8

─── SECTION 2: "MEET OUR HERD" ─────────────────────────────────────
  Layout: lg:grid-cols-2, bg-farm-800, py-24
  Photo LEFT: supriadi-lee-pims-9_orig.jpg
    rounded-3xl, shadow-2xl, aspect-[4/3], object-cover
    class="rv" (scroll reveal from left: x:-60→0)
  Text RIGHT: class="rv" data-delay="0.15" (reveal from right: x:60→0)
    Label: "The Herd" (gold, 0.7rem, tracking-widest, uppercase, Nunito)
    H2 (Playfair, white, 2.5rem):
      "200+ Holstein cows.<br>Cool highlands. Happy life."
    Body (white/65, Nunito):
      Our cows graze freely at 1,400m elevation. Cool volcanic air,
      rich soil. No hormones. No shortcuts. Just happy cows and great dairy.
    Pills (stagger-grid → stagger-items):
      [🌿 Free Grazing] [🚫 No Hormones] [🏔️ Highland Bred]
    Link: "→ See all our products" → products.html

─── SECTION 3: PRODUCTS PREVIEW ─────────────────────────────────────
  bg: earth-200 (cream), py-24
  H2 centered: "From Milk to Mozzarella and Beyond" (Playfair, farm-600)
  Sub: centered, Nunito, earth-600

  6-card stagger grid (grid-cols-2 lg:grid-cols-3, class="stagger-grid"):
    Each card class="stagger-item":
      bg-white, rounded-2xl, p-6, shadow-sm, hover:shadow-md transition
      hover:translateY(-6px) — GSAP on mouseenter/mouseleave
      Icon (emoji, text-4xl), name (Playfair, farm-800), 1-line desc (Nunito)

    Cards:
      🥛 Fresh Milk       — Plain, honey, ginger, cinnamon
      🍫 Flavour Milk     — Chocolate, strawberry, mocha
      🫙 Yogurt Drink     — Vanilla, strawberry, mango, blueberry
      🍦 Farm Gelato      — 12+ flavours made fresh daily
      🧀 Artisan Cheese   — 5 varieties, aged on-farm
      🥩 Farm Provisions  — Sausages, smoked meats, jams

  CTA below grid: [View All Products →] → products.html

─── SECTION 4: FIELD TRIP TEASER ────────────────────────────────────
  bg: farm-800 (dark green), py-24
  Layout: lg:grid-cols-2, gap-16
  LEFT — 3 step preview:
    Step 1: Arrive & Meet Your Guide
    Step 2: Watch the Milking
    Step 3: Taste & Take Home
    Each: gold number circle + bold title + short description
    class="rv" with data-delay stagger
  RIGHT:
    H2 (white Playfair): "Come see where your food is born."
    Body (white/65): Bring the whole family...
    Mascot image (cow_mascot.png, h-48, class="rv")
      GSAP: gentle rotation -3→3deg repeat, ease:"sine.inOut"
    [📱 Book a Field Trip via WhatsApp →] → wa.me

─── SECTION 5: RESTAURANT BRIDGE ────────────────────────────────────
  Background: DJI_0026.JPG (aerial showing BOTH farm + restaurant)
    Cover, center, dark overlay farm-900/65
    GSAP parallax: y:"15%" scrub:true on scrollTrigger
  Center content (max-w-2xl, mx-auto, text-center):
    Label: "Our Sister" (gold, 0.7rem, uppercase, Nunito)
    H2 (white Playfair, 2.8rem):
      "From our farm to our kitchen."
    Body (white/70, Nunito):
      Every dish at Gundaling Farmstead Restaurant starts here.
      Farm to fork — metres apart.
    [🍽️ Visit Farmstead Restaurant ↗] (large gold pill)
      → https://interactive-era-packing-camel.trycloudflare.com/ target="_blank" rel="noopener"

─── SECTION 6: TESTIMONIAL ──────────────────────────────────────────
  bg: farm-500, py-16, text-center
  Blockquote (Playfair italic, white, 1.2rem, max-w-2xl, mx-auto):
    "The entire restaurant is surrounded by gardens.
     All ingredients come from their own farm and ranch."
  Cite (Nunito, white/70): — Travel Blogger, 2025
  GSAP: fadeUp + opacity 0→1 on scrollTrigger

====================================================================
PAGE 2: products.html — PRODUCTS
====================================================================

SEO:
  <html lang="en">
  <title>Farm Products | Fresh Milk, Cheese & Gelato · Gundaling Farm Berastagi</title>
  <meta name="description" content="Fresh Holstein dairy products from Gundaling Farm
    Berastagi. Fresh milk, flavour milk, yogurt drink, artisan cheese & gelato.
    Order via WhatsApp.">

─── PAGE HERO ───────────────────────────────────────────────────────
  Background: DJI_0016-1.jpg (drone close-up: gardens + farm grounds)
  Height: 60vh, cover, center 60%
  Dark overlay: farm-900/60
  Centered: "Our Products" (Playfair, white, 3rem)
  Sub: "Straight from our Holstein herd to you." (Nunito, white/70)
  Breadcrumb: Home → Products

─── STICKY PRODUCT TAB NAV ──────────────────────────────────────────
  Alpine.js:
    x-data="{ active: 'milk' }"
    Tabs: Fresh Milk | Flavour Milk | Yogurt | Gelato | Cheese | Provisions
    Each: @click="active='milk'" :class="active==='milk' ? 'bg-farm-500 text-white' : ''"
  Position: sticky top-[68px] z-40, bg-white/95 backdrop-blur
  Tab switch GSAP: fade out content 0.2s, swap, fade in 0.25s

─── FRESH MILK SECTION (id="milk") ─────────────────────────────────
  Layout: lg:grid-cols-2, cream bg, py-20
  LEFT: cow_mascot.png (h-64, idle float animation)
  RIGHT: 4 product cards (stagger-grid)
    Plain · Honey · Ginger · Cinnamon
    Each card: bg-white, rounded-xl, border border-earth-200
    Bottom: [Order via WhatsApp →] per card

─── FLAVOUR MILK (id="flavour") ────────────────────────────────────
  bg: farm-800, py-20
  3 cards, color-coded:
    Chocolate: earth-700 bg accent
    Strawberry: pink accent
    Mocha: amber accent
  GSAP stagger from y:30

─── YOGURT DRINK (id="yogurt") ─────────────────────────────────────
  bg: earth-200, py-20
  4 variant cards: Vanilla · Strawberry · Mango · Blueberry
  Feature note: "Live cultures. No artificial flavours."

─── FARM GELATO (id="gelato") ──────────────────────────────────────
  bg: farm-900, py-20
  Hero card: "Made fresh each morning from our own milk"
    bg: farm-800, border border-gold/20, rounded-2xl, p-8
  Flavour pills (flex-wrap, stagger entrance):
    Chocolate · Strawberry · Milk Honey · Matcha · Sweet Potato
    Corn · Cheese · Peanut Butter · Coffee · Passion Fruit
  Note: "Available at farm shop & Gundaling Farmstead Restaurant"
  CTA: → gundalingfarmstead.com

─── ARTISAN CHEESE VAULT (id="cheese") ─────────────────────────────
  bg: farm-900, py-24, position:relative
  Image: promo-cheese.jpg as background at 15% opacity (overlay)
  Floating spice decorations (2–3 spice SVGs, absolute positioned):
    lemongrass.svg, andaliman.svg at opacity 0.07
    GSAP: slow float y:0↔-8px, 5–6s each, ease:"sine.inOut"

  H2 (Playfair, white, 2.8rem, text-center): "Five cheeses. All made here."

  5 cards (stagger-grid, grid-cols-1 md:grid-cols-2 lg:grid-cols-3):
    1. Mozzarella — Fresh. Mild. Used on every pizza at our restaurant.
    2. Curd — Young. Creamy. Pure.
    3. Gundaling Cheese — Semi-soft. Buttery. Our house style.
    4. Sinabung Tomme — Aged. Named for the volcano. Nutty & complex.
    5. Andaliman Tomme — Aged with Karo pepper. Unique to Gundaling.
    Each card: dark bg farm-800, gold top border, name (Playfair),
    type/aging line, flavor descriptor line, cta on hover

─── FARM PROVISIONS (id="provisions") ──────────────────────────────
  bg: earth-200, py-20
  "Our zero-waste promise" subtitle
  Items grid: Artisan Sausages · Smoked Ham · Farm-cured Beef
    + Jams: Strawberry · Passionfruit · Tamarillo · Pineapple
    + Pastes: Cikala · Arsik
  WA order CTA

====================================================================
PAGE 3: farm-experience.html — FARM EXPERIENCE
====================================================================

SEO:
  <title>Farm Field Trips & Agritourism | Gundaling Farm Berastagi</title>
  <meta name="description" content="Book a farm field trip at Gundaling Farm Berastagi.
    Watch Holstein cows being milked, see cheese-making live, taste fresh dairy products.">

─── PAGE HERO ───────────────────────────────────────────────────────
  Background: DJI_0026.JPG (aerial — shows entire operation)
  Height: 65vh
  "Experience the Farm" (Playfair, white, 3rem)
  "Bring the whole family. See where your food is born." (Nunito, white/70)

─── FIELD TRIP STEPS ───────────────────────────────────────────────
  id="fieldtrip", py-24, bg-earth-200

  H2 (Playfair, farm-600): "Come see where your food is born."
  Sub (Nunito, earth-600): ...

  4-step horizontal timeline (desktop), vertical (mobile):
    Connector line: absolute, h-1, bg-farm-300
    GSAP: scaleX 0→1 on scrollTrigger scrub:1
          transformOrigin:"left center"

    Step 1: 🚗 Arrive & Meet Your Guide
    Step 2: 🐄 Watch the Milking (viewing barrier, all ages safe)
    Step 3: 🧪 See the Dairy in Action
    Step 4: 🧀 Taste & Take Home

    Each step: gold circle number (Playfair bold), title, description
    GSAP dots: scale 0.5→1 + opacity 0→1, stagger 0.3s (starts at scrub 0.5)

─── MASCOT BOOKING CTA ─────────────────────────────────────────────
  bg: farm-800, py-20, text-center
  cow_mascot.png (h-40, idle float)
  GSAP: rotation -3→3deg yoyo, 2.5s, ease:"sine.inOut"
  Speech bubble: "Let me show you around! 🐄"
  H3 (Playfair, white): "Book a Field Trip"
  "Available for schools, families & corporate groups."
  Info: Min 10 pax · 2–3 hours · Contact for date
  [📱 Book via WhatsApp →]

─── AGRITOURISM ACTIVITIES ─────────────────────────────────────────
  bg: earth-200, py-20
  4 cards (stagger-grid):
    Farm Tour · Milking Experience · Cheese Workshop · Garden Walk
    Each: Tabler icon SVG (not emoji — per design-taste skill), title, duration, desc

─── WHAT TO EXPECT ────────────────────────────────────────────────
  bg: farm-800, py-16
  Grid of practical info (grid-cols-2 md:grid-cols-3):
    Duration: 2–3 hours | Group size: 10–100 pax
    Best time: 09:00–12:00 | Wear: Comfortable shoes
    Photography: ✓ Encouraged | Parking: ✓ Available
    Halal: ✓ Certified | Age: All ages welcome

─── FAQ (Alpine.js accordion) ─────────────────────────────────────
  x-data="{open:null}"
  7 questions:
    Can we watch the cows being milked?
    Is it safe for young children?
    Do you have parking?
    Is the farm halal?
    Minimum group size?
    What can we buy at the farm shop?
    How far from Berastagi town centre?

  GSAP accordion animation:
    On open: gsap.to(answer, {height:"auto", duration:0.35, ease:"power2.out"})
    On close: gsap.to(answer, {height:0, duration:0.3, ease:"power2.in"})
    Use gsap.set(answer, {height:0, overflow:"hidden"}) as default

─── SCHOOL PROGRAMS ───────────────────────────────────────────────
  bg: earth-200, py-16
  "Curriculum-aligned farm visits for primary & secondary schools."
  [Get Info Pack via WhatsApp →]

====================================================================
PAGE 4: about.html — ABOUT US
====================================================================

SEO:
  <title>Our Story | Gundaling Farm Est. 2005 · Berastagi, North Sumatra</title>

─── PAGE HERO ───────────────────────────────────────────────────────
  Background: supriadi-lee-pims-9_orig.jpg (Sinabung erupting over farm)
  Height: 65vh
  "Our Story" (Playfair, white, 3rem)
  "Est. 2005 · Berastagi, North Sumatra" (Nunito, white/70)
  GSAP: SplitType title reveal on page load

─── TIMELINE ───────────────────────────────────────────────────────
  bg: earth-200, py-24
  Horizontal desktop (flex + relative position), vertical mobile (flex-col)

  Connector line: absolute, bg-farm-300, h-0.5 (desktop) / w-0.5 (mobile)
  GSAP: scaleX 0→1 on scrollTrigger scrub:1 (desktop)

  4 milestones (stagger-grid):
    2005 — Gold circle, Playfair bold year
           "Farm established. The cows planned it for us."
    2018 — "Cheese production begins. First Tomme aged on-site."
    2019 — "Gundaling Farmstead Restaurant opens."
    Now  — "Working farm + restaurant + agritourism destination."

  Each dot: GSAP scale 0→1 + opacity 0→1, stagger 0.35s

─── FOUNDER STORY ──────────────────────────────────────────────────
  bg: farm-800, py-24
  H2 (Playfair, white): "A Journey That Started with Fertilizer"
  Story paragraphs (Nunito, white/65):
    Andreas returns to Tanah Karo from Jakarta.
    Plans fertilizer business — buys cows for manure.
    Cows thrive. Milk is exceptional. Pivot to dairy.

  Large quote block:
    SVG decorative quotation marks (farm-400, 6rem, opacity 0.4)
    Playfair italic, white/90:
    "We did not plan to become a restaurant. The cows planned it for us."
  GSAP: fadeUp + scale 0.8→1 on scrollTrigger

─── MASCOT + SPEECH ─────────────────────────────────────────────────
  bg: earth-200, py-16, text-center
  cow_mascot.png (h-48, idle float)
  Speech bubble: "Every drop of milk is our pride! 🥛"
  "Friendly · Fresh · Farm to Table · Made with Love" (Nunito, earth-500)

─── VALUES ─────────────────────────────────────────────────────────
  bg: earth-200, py-20
  4-card grid (stagger-grid):
    Fresh · Quality · Natural · Made With Love
    Each: SVG icon (Tabler), title (Playfair), 2-line description (Nunito)

─── RESTAURANT BRIDGE ──────────────────────────────────────────────
  Background: DJI_0016-1.jpg (drone — restaurant + farm)
  Dark overlay, py-24
  "From our farm to our kitchen"
  [🍽️ Dine at Farmstead Restaurant →] → gundalingfarmstead.com

====================================================================
PAGE 5: contact.html — CONTACT
====================================================================

SEO:
  <title>Contact Gundaling Farm | Berastagi, North Sumatra</title>

─── PAGE HERO ───────────────────────────────────────────────────────
  bg: farm-800 (no background photo needed — keep it clean)
  py-24, text-center
  H1: "Get in Touch" (Playfair, white, 2.8rem)
  Sub: "We'd love to welcome you to the farm." (Nunito, white/65)

─── MAIN CONTENT ───────────────────────────────────────────────────
  bg: earth-200, py-16
  Layout: lg:grid-cols-2, gap-16

  LEFT — Info + map:
    [💬 Chat on WhatsApp ↗] (large, farm-500 bg, Nunito font-800)
    📍 Jl. Jamin Ginting, Desa Jaranguda, Berastagi 22158
    🕐 Farm Shop: 09:00–17:00 daily
    📞 +62 812-6966-9280
    ✉️ info@pimsgundaling.com
    Instagram: @gundaling_farmstead

    OpenStreetMap embed (no API key needed):
    <iframe
      src="https://www.openstreetmap.org/export/embed.html?bbox=98.504%2C3.184%2C98.514%2C3.193&layer=mapnik&marker=3.1885%2C98.5092"
      class="w-full h-64 rounded-2xl border-0 mt-6"
      loading="lazy"
      title="Gundaling Farm location on map">
    </iframe>

  RIGHT — Contact form (Alpine.js):
    x-data="{
      form: { name:'', email:'', subject:'', message:'' },
      sending: false,
      sent: false,
      error: false,
      async submit() {
        this.sending = true;
        this.error = false;
        try {
          const r = await fetch('contact.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(this.form)
          });
          const d = await r.json();
          this.sent = d.ok;
          if (!d.ok) this.error = true;
        } catch(e) {
          this.error = true;
        }
        this.sending = false;
      }
    }"

    Fields: Name (required), Email (required),
      Subject (select: Field Trip / Products / General Enquiry / Other),
      Message (textarea, 5 rows, required)

    Submit: @submit.prevent="submit()" :disabled="sending"
    Loading state: spinner + "Sending..."
    Success (x-show="sent"): ✓ green + "Message sent! We'll reply within 24 hours."
    Error (x-show="error"): ✗ "Something went wrong. Please WhatsApp us directly."
    NO alert() calls anywhere

─── SISTER SITE CROSSLINK ──────────────────────────────────────────
  bg: farm-800, py-16
  "Ready to taste everything we grow?"
  H3 (Playfair, white): "Dine at Gundaling Farmstead Restaurant"
  Body (white/65): Open kitchen. Wood-fire pizza. Farm ingredients.
  [🍽️ Visit Farmstead Restaurant ↗] (gold pill)

====================================================================
CONTACT.PHP — PHP MAIL HANDLER
====================================================================

```php
<?php
// contact.php — Simple mail handler for Rumahweb FTP hosting
// No framework, no dependencies — works on any PHP 7.4+ host

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

// Parse JSON body
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

// Validate required fields
$name    = trim($data['name']    ?? '');
$email   = trim($data['email']   ?? '');
$subject = trim($data['subject'] ?? 'General Enquiry');
$message = trim($data['message'] ?? '');

if (empty($name) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Missing required fields']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid email']);
    exit;
}

// Sanitize
$name    = htmlspecialchars($name,    ENT_QUOTES, 'UTF-8');
$subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// Send
$to      = 'info@pimsgundaling.com';
$subLine = "Gundaling Farm Enquiry: {$subject} — from {$name}";
$body    = "Name: {$name}\nEmail: {$email}\nSubject: {$subject}\n\n{$message}";
$headers = implode("\r\n", [
    "From: noreply@gundalingfarm.com",
    "Reply-To: {$email}",
    "X-Mailer: PHP/" . phpversion(),
    "Content-Type: text/plain; charset=UTF-8",
]);

$sent = mail($to, $subLine, $body, $headers);

echo json_encode(['ok' => $sent]);
?>
```

====================================================================
404.html — ERROR PAGE (fully self-contained)
====================================================================

NO @extends, NO external CSS files, NO Tailwind CDN, NO GSAP
Self-contained HTML with inline styles only — must work even if
app assets fail to load.

```html
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Page Not Found · Gundaling Farm</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body {
      background: #0e1810;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      font-family: 'Nunito', sans-serif;
      color: #FFF7ED;
      text-align: center;
      padding: 2rem;
    }
    .logo { height: 48px; filter: brightness(0) invert(1); opacity: 0.8; margin-bottom: 2rem; }
    .mascot { height: 200px; width: auto; margin-bottom: 1.5rem;
      animation: float 3.6s ease-in-out infinite; }
    @keyframes float {
      0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)}
    }
    .code { font-size: 0.8rem; letter-spacing: 0.15em; text-transform: uppercase;
      color: #F5C542; margin-bottom: 0.75rem; }
    h1 { font-family: 'Playfair Display', serif; font-size: 2rem;
      color: #FFF7ED; margin-bottom: 0.75rem; }
    p { font-size: 0.95rem; color: rgba(255,247,237,0.55);
      max-width: 400px; margin: 0 auto 2rem; line-height: 1.7; }
    .btns { display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; }
    .btn-g { background: #2C5F2D; color: #FFF7ED; padding: 0.75rem 1.8rem;
      border-radius: 50px; text-decoration: none; font-weight: 700;
      font-size: 0.9rem; transition: background 0.2s; }
    .btn-g:hover { background: #1E4B1F; }
    .btn-o { background: transparent; color: #FFF7ED; padding: 0.75rem 1.8rem;
      border-radius: 50px; text-decoration: none; font-weight: 700;
      font-size: 0.9rem; border: 1.5px solid rgba(255,247,237,0.3); }
    .btn-o:hover { border-color: #FFF7ED; }
  </style>
</head>
<body>
  <img src="logo_gundaling.png" alt="Gundaling Farm" class="logo"
       onerror="this.style.display='none'">
  <img src="cow_mascot.png" alt="" class="mascot" role="presentation"
       onerror="this.style.display='none'">
  <div class="code">404</div>
  <h1>This pasture doesn't exist.</h1>
  <p>The page you're looking for has wandered off into the highland fields. Let's get you back on track.</p>
  <div class="btns">
    <a href="index.html" class="btn-g">🏡 Home</a>
    <a href="products.html" class="btn-g">🧀 Products</a>
    <a href="https://wa.me/6281269669280" class="btn-o" target="_blank">💬 WhatsApp</a>
  </div>
</body>
</html>
```

====================================================================
.HTACCESS — APACHE CONFIG (Rumahweb)
====================================================================

```apache
# Gzip compression
<IfModule mod_deflate.c>
  AddOutputFilterByType DEFLATE text/html text/css application/javascript
  AddOutputFilterByType DEFLATE image/svg+xml
</IfModule>

# Cache SVGs aggressively (never change)
<FilesMatch "\.(svg)$">
  Header set Cache-Control "public, max-age=31536000, immutable"
</FilesMatch>

# Cache images for 30 days
<FilesMatch "\.(jpg|jpeg|png|webp)$">
  Header set Cache-Control "public, max-age=2592000"
</FilesMatch>

# Custom 404
ErrorDocument 404 /404.html

# Force HTTPS (uncomment after SSL active on Rumahweb)
# RewriteEngine On
# RewriteCond %{HTTPS} off
# RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

====================================================================
INDONESIAN VERSION — /id/ FOLDER
====================================================================

Build the /id/ folder AFTER all English pages are complete.
Each Indonesian page is a full HTML copy with:

1. <html lang="id">
2. All user-facing text translated to Indonesian
3. href paths updated for /id/ context (e.g., href="../index.html")
4. hreflang links updated in <head>
5. Language switcher: [EN] links to English version, [ID] = active
6. WA pre-fill message in Indonesian

FILE MAPPING:
  index.html          → id/index.html       (Beranda)
  products.html       → id/produk.html      (Produk)
  farm-experience.html → id/pengalaman-farm.html (Pengalaman Farm)
  about.html          → id/tentang-kami.html (Tentang Kami)
  contact.html        → id/kontak.html      (Kontak)

KEY TRANSLATIONS:
  "Our Products"       → "Produk Kami"
  "Fresh Milk"         → "Susu Segar"
  "Artisan Cheese"     → "Keju Artisan"
  "Farm Experience"    → "Pengalaman Farm"
  "Book a Field Trip"  → "Pesan Kunjungan Farm"
  "Our Story"          → "Cerita Kami"
  "Contact"            → "Kontak"
  "Open Kitchen"       → "Dapur Terbuka"
  "Farm to Table"      → "Farm to Table" (keep EN — widely understood)

hreflang in <head> of Indonesian pages:
  <link rel="alternate" hreflang="en" href="https://gundalingfarm.com/index.html"/>
  <link rel="alternate" hreflang="id" href="https://gundalingfarm.com/id/index.html"/>

NAV on /id/ pages — adjust hrefs (no leading ../):
  Home → index.html (within /id/)
  Products → produk.html
  Farm Experience → pengalaman-farm.html
  About → tentang-kami.html
  Contact → kontak.html
  Mascot walk strip image: src="../cow_mascot.png"
  Logo: src="../logo_gundaling.png"
  Language switch: [EN] → ../index.html | [ID] = active (text-white)

====================================================================
SCHEMA.ORG JSON-LD (index.html only — inside <head>)
====================================================================

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "Gundaling Farm",
  "description": "Holstein dairy farm producing fresh milk, artisan cheese, yogurt and gelato in Berastagi, North Sumatra. Field trips and agritourism available.",
  "url": "https://gundalingfarm.com",
  "logo": "https://gundalingfarm.com/logo_gundaling.png",
  "telephone": "+6281269669280",
  "email": "info@pimsgundaling.com",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Jl. Jamin Ginting, Desa Jaranguda, Simpang Pelawi",
    "addressLocality": "Berastagi",
    "addressRegion": "Sumatera Utara",
    "postalCode": "22158",
    "addressCountry": "ID"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 3.1885,
    "longitude": 98.5092
  },
  "openingHoursSpecification": [{
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"],
    "opens": "09:00",
    "closes": "17:00"
  }],
  "sameAs": [
    "https://interactive-era-packing-camel.trycloudflare.com/",
    "https://pimsgundaling.com"
  ]
}
</script>

====================================================================
QUALITY CHECKLIST — verify before pushing to GitHub Pages / Render
====================================================================
[ ] Skills read before ANY code: MASTER.md, emil-design-eng, taste-skill
[ ] ALL 5 English pages complete
[ ] /id/ folder: all 5 Indonesian copies complete
[ ] GSAP init order respected on index.html:
    fonts.ready → SplitType title → heroImg.onload → window.load → ScrollTrigger.refresh()
[ ] Hero skeleton: id="heroSkeleton" exists, fades out after heroImg loads
[ ] Mascot: <img src="cow_mascot.png"> only — never inline SVG
[ ] All spice SVGs: <img src="spices/..."> only — never inline
[ ] Mascot idle float: GSAP y:-12↔0 AFTER entry animation completes (delay:1.1s)
[ ] Walking mascot in footer: x:-80→windowWidth+80, 14s, repeat loop
[ ] WhatsApp float: spring entrance after 3s delay (back.out(1.7))
[ ] gsap.matchMedia() wraps ALL animation code
[ ] prefers-reduced-motion: fallback shows content statically (opacity:1)
[ ] contact.php: exists in root folder, returns JSON {ok: true/false}
[ ] Form: NO alert() — Alpine x-show for success/error states
[ ] OpenStreetMap: no API key, iframe loads lazily
[ ] 404.html: fully self-contained, no external CSS/JS dependencies
[ ] .htaccess: gzip + SVG cache + ErrorDocument 404 /404.html
[ ] Sister site links: target="_blank" rel="noopener" on ALL external links
[ ] hreflang: both en and id on every page
[ ] Language switcher: correct href on all pages in both /root/ and /id/
[ ] Nav active state: correct page highlighted with border-b-2 border-gold
[ ] Schema JSON-LD: index.html only
[ ] SplitType used (free) — NOT GSAP SplitText (paid GSAP Club)
[ ] No alert() anywhere in project
[ ] Footer copyright: © 2025 Gundaling Farm · PT. Putra Indo Mandiri Sejahtera
[ ] Photo paths: relative paths, no leading slash (FTP compatibility)
[ ] Spice SVGs: pointer-events:none, aria-hidden="true" on wrapper
[ ] All images: descriptive alt text (EN), loading="lazy" except hero
[ ] Hero image (wINdownhoUSe_PIMS-1.JPG): loading="eager" fetchpriority="high"
[ ] Mobile: hamburger nav works on all 10 pages (5 EN + 5 ID)
[ ] Responsive: tested at 375px, 768px, 1024px, 1440px