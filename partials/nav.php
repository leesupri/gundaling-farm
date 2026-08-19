<?php
/**
 * Shared header nav — single source of truth for both languages and all 10 pages.
 * Rendered by build.php; see README.md for the edit → `php build.php` workflow.
 */

function gf_nav_items(string $lang): array
{
    if ($lang === 'id') {
        return [
            'home'       => ['label' => 'Beranda',        'file' => 'index.html'],
            'products'   => ['label' => 'Produk',          'file' => 'produk.html'],
            'experience' => ['label' => 'Pengalaman Farm', 'file' => 'pengalaman-farm.html'],
            'about'      => ['label' => 'Tentang Kami',    'file' => 'tentang-kami.html'],
            'contact'    => ['label' => 'Kontak',          'file' => 'kontak.html'],
        ];
    }
    return [
        'home'       => ['label' => 'Home',            'file' => 'index.html'],
        'products'   => ['label' => 'Products',        'file' => 'products.html'],
        'experience' => ['label' => 'Farm Experience', 'file' => 'farm-experience.html'],
        'about'      => ['label' => 'About',           'file' => 'about.html'],
        'contact'    => ['label' => 'Contact',         'file' => 'contact.html'],
    ];
}

/**
 * $opts keys: lang ('en'|'id'), active (home|products|experience|about|contact), farmstead_url
 */
function gf_render_nav(array $opts): string
{
    $lang         = $opts['lang'];
    $active       = $opts['active'];
    $farmsteadUrl = $opts['farmstead_url'];

    $items      = gf_nav_items($lang);
    $otherItems = gf_nav_items($lang === 'id' ? 'en' : 'id');

    $selfFile    = $items[$active]['file'];
    $homeFile    = $items['home']['file'];
    $otherPrefix = $lang === 'id' ? '../' : 'id/';
    $otherHref   = $otherPrefix . $otherItems[$active]['file'];
    $logoSrc     = ($lang === 'id' ? '../' : '') . 'logo_gundaling.png';

    $navAria   = $lang === 'id' ? 'Utama' : 'Main';
    $homeAria  = $lang === 'id' ? 'Beranda Gundaling Farm' : 'Gundaling Farm home';
    $menuAria  = $lang === 'id' ? 'Buka menu' : 'Toggle menu';
    $bookLabel = $lang === 'id' ? 'Pesan Kunjungan Farm' : 'Book a Field Trip';
    $waHref    = $lang === 'id'
        ? 'https://wa.me/6281269669280?text=Halo+Gundaling+Farm%2C+saya+ingin+memesan+kunjungan+farm'
        : "https://wa.me/6281269669280?text=Hi+Gundaling+Farm%2C+I%27d+like+to+book+a+field+trip";

    $activeCls   = 'font-body font-bold text-sm tracking-wide uppercase text-white border-b-2 border-gold pb-0.5 transition-colors';
    $inactiveCls = 'nav-link-ltr font-body font-bold text-sm tracking-wide uppercase text-white/80 hover:text-white transition-colors';

    ob_start(); ?>
<!-- NAV:START -->
<style>
  /* Nav link hover underline — sweeps in from whichever edge the cursor
     entered, and back out toward whichever edge it left from. Only on
     inactive links (the active link already shows a static underline via
     border-bottom). gfSweep() below sets --underline-origin per link. */
  .nav-link-ltr { position: relative; }
  .nav-link-ltr::before {
    content: '';
    position: absolute;
    left: 0;
    bottom: -5px;
    height: 2px;
    width: 100%;
    background-color: #F5C542;
    transform: scaleX(0);
    transform-origin: var(--underline-origin, left);
    transition: transform 0.25s ease;
  }
  .nav-link-ltr:hover::before {
    transform: scaleX(1);
  }
</style>
<script>
  window.gfSweep = function (el, evt) {
    var rect = el.getBoundingClientRect();
    var fromLeft = (evt.clientX - rect.left) < rect.width / 2;
    el.style.setProperty('--underline-origin', fromLeft ? 'left' : 'right');
  };
</script>
<nav
  x-data="{
    scrolled: false,
    open: false,
    init() {
      window.addEventListener('scroll', () => { this.scrolled = window.scrollY > 60 }, { passive: true })
    }
  }"
  :class="scrolled ? 'bg-farm-900/95 backdrop-blur-md shadow-lg py-3' : 'bg-transparent py-5'"
  class="fixed top-0 inset-x-0 z-50 transition-all duration-300 px-6 lg:px-12 flex items-center justify-between"
  aria-label="<?= $navAria ?>"
>
  <a href="<?= $homeFile ?>" aria-label="<?= $homeAria ?>">
    <img src="<?= $logoSrc ?>" alt="Gundaling Farm" class="h-12 w-auto brightness-0 invert">
  </a>

  <ul class="hidden lg:flex items-center gap-8 list-none">
<?php foreach ($items as $key => $item): $isActive = $key === $active; ?>
    <li><a href="<?= $item['file'] ?>" class="<?= $isActive ? $activeCls : $inactiveCls ?>"<?= $isActive ? '' : ' @mouseenter="gfSweep($el, $event)" @mouseleave="gfSweep($el, $event)"' ?>><?= $item['label'] ?></a></li>
<?php endforeach; ?>
    <li class="flex items-center gap-1 text-white/50 text-sm font-body">
<?php if ($lang === 'en'): ?>
      <a href="<?= $selfFile ?>" class="font-bold text-white border-b-2 border-gold pb-0.5">EN</a>
      <span>/</span>
      <a href="<?= $otherHref ?>" class="nav-link-ltr hover:text-white transition-colors" @mouseenter="gfSweep($el, $event)" @mouseleave="gfSweep($el, $event)">ID</a>
<?php else: ?>
      <a href="<?= $otherHref ?>" class="nav-link-ltr hover:text-white transition-colors" @mouseenter="gfSweep($el, $event)" @mouseleave="gfSweep($el, $event)">EN</a>
      <span>/</span>
      <a href="<?= $selfFile ?>" class="font-bold text-white border-b-2 border-gold pb-0.5">ID</a>
<?php endif; ?>
    </li>
    <li>
      <a href="<?= $farmsteadUrl ?>" target="_blank" rel="noopener"
         class="text-sm font-bold text-amber hover:text-gold transition-colors">🍽️ Farmstead Restaurant ↗</a>
    </li>
    <li>
      <a href="<?= $waHref ?>"
         target="_blank" rel="noopener"
         class="bg-gold text-farm-900 font-body font-extrabold text-sm px-5 py-2 rounded-full hover:bg-amber transition-all cursor-pointer">
        <?= $bookLabel . "\n" ?>
      </a>
    </li>
  </ul>

  <button class="lg:hidden text-white p-2 cursor-pointer" @click="open = !open" aria-label="<?= $menuAria ?>">
    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
      <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
    </svg>
  </button>

  <!-- Mobile overlay menu -->
  <div x-show="open" x-transition x-cloak
       class="fixed inset-0 z-40 bg-farm-900/95 flex flex-col items-center justify-center gap-8 lg:hidden">
<?php foreach ($items as $key => $item): ?>
    <a href="<?= $item['file'] ?>" @click="open=false" class="text-white text-2xl font-display"><?= $item['label'] ?></a>
<?php endforeach; ?>
    <div class="flex gap-4 text-white/60 font-body">
<?php if ($lang === 'en'): ?>
      <a href="<?= $selfFile ?>" class="text-white font-bold">EN</a>
      <span>/</span>
      <a href="<?= $otherHref ?>" @click="open=false" class="hover:text-white">ID</a>
<?php else: ?>
      <a href="<?= $otherHref ?>" @click="open=false" class="hover:text-white">EN</a>
      <span>/</span>
      <a href="<?= $selfFile ?>" class="text-white font-bold">ID</a>
<?php endif; ?>
    </div>
  </div>
</nav>
<!-- NAV:END -->
<?php
    return ob_get_clean();
}
