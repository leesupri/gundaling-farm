<?php
/**
 * Shared footer + floating WhatsApp button — single source of truth for both
 * languages and all 10 pages. Rendered by build.php.
 */

require_once __DIR__ . '/nav.php';

/**
 * $opts keys: lang ('en'|'id'), farmstead_dine_url, farmstead_bottom_url
 * (kept separate because two pages currently point them at different URLs —
 * see build.php's page registry.)
 */
function gf_render_footer(array $opts): string
{
    $lang            = $opts['lang'];
    $dineUrl         = $opts['farmstead_dine_url'];
    $bottomUrl       = $opts['farmstead_bottom_url'];
    $assetPrefix     = $lang === 'id' ? '../' : '';
    $items           = gf_nav_items($lang);

    $waFloatAria = $lang === 'id' ? 'Chat via WhatsApp' : 'Chat on WhatsApp';
    $waFloatHref = $lang === 'id'
        ? 'https://wa.me/6281269669280?text=Halo+Gundaling+Farm%2C+saya+tertarik+dengan+produk+%2F+kunjungan+farm'
        : "https://wa.me/6281269669280?text=Hi+Gundaling+Farm%2C+saya+tertarik+dengan+produk+%2F+kunjungan+farm";

    if ($lang === 'id') {
        $tagline    = "Susu Holstein segar, keju artisan, dan agrowisata\n        di dataran tinggi Berastagi, Sumatera Utara. Sejak 2005.";
        $badges     = ['🌱 Organik', '⭐ Sejak 2005', '🐄 Holstein'];
        $hFarm      = 'Farm Kami';
        $hProducts  = 'Produk Kami';
        $hFind      = 'Temukan Kami';
        $lFieldtrip = 'Kunjungan Farm';
        $lStory     = 'Cerita Kami';
        $lContact   = 'Kontak';
        $lMilk      = 'Susu Segar';
        $lFlavour   = 'Susu Rasa';
        $lYogurt    = 'Yogurt Drink';
        $lGelato    = 'Gelato Farm';
        $lCheese    = 'Keju Artisan';
        $address    = '📍 Jl. Jamin Ginting, Desa Jaranguda,<br>Berastagi 22158, Sumatera Utara';
        $hours      = '🕐 09:00–17:00 Setiap Hari';
        $dineLabel  = '🍽️ Makan di Farmstead Restaurant →';
    } else {
        $tagline    = "Fresh Holstein dairy, artisan cheese, and agritourism\n        in the highlands of Berastagi, North Sumatra. Est. 2005.";
        $badges     = ['🌱 Organic', '⭐ Est. 2005', '🐄 Holstein'];
        $hFarm      = 'The Farm';
        $hProducts  = 'Our Products';
        $hFind      = 'Find Us';
        $lFieldtrip = 'Field Trips';
        $lStory     = 'Our Story';
        $lContact   = 'Contact';
        $lMilk      = 'Fresh Milk';
        $lFlavour   = 'Flavour Milk';
        $lYogurt    = 'Yogurt Drink';
        $lGelato    = 'Farm Gelato';
        $lCheese    = 'Artisan Cheese';
        $address    = '📍 Jl. Jamin Ginting, Desa Jaranguda,<br>Berastagi 22158, North Sumatra';
        $hours      = '🕐 09:00–17:00 Daily';
        $dineLabel  = '🍽️ Dine at Farmstead Restaurant →';
    }

    $linkCls = 'font-body text-sm text-white/50 hover:text-white transition-colors';

    ob_start(); ?>
<footer class="bg-farm-900 overflow-hidden">

  <!-- Walking mascot strip -->
  <div class="relative h-20 bg-black/15 border-y border-white/[0.07] overflow-hidden">
    <div class="absolute bottom-0 inset-x-0 h-1 bg-gradient-to-r from-farm-400 via-farm-500 to-farm-400"></div>
    <img id="walkMascot" src="<?= $assetPrefix ?>cow_mascot.png" alt="" role="presentation" aria-hidden="true"
         loading="lazy" class="absolute bottom-1.5 h-16 w-auto" style="left:-80px">
  </div>

  <div class="max-w-6xl mx-auto px-6 lg:px-12 py-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
    <div class="lg:col-span-1">
      <img src="<?= $assetPrefix ?>logo_gundaling.png" alt="Gundaling Farm" loading="lazy" class="h-14 w-auto brightness-0 invert opacity-85 mb-4">
      <p class="font-body text-sm text-white/50 leading-relaxed max-w-[260px]">
        <?= $tagline . "\n" ?>
      </p>
      <div class="flex flex-wrap gap-2 mt-4">
        <span class="text-xs font-bold px-3 py-1 rounded-full bg-farm-700/30 border border-farm-500/30 text-farm-300"><?= $badges[0] ?></span>
        <span class="text-xs font-bold px-3 py-1 rounded-full bg-gold/10 border border-gold/20 text-gold"><?= $badges[1] ?></span>
        <span class="text-xs font-bold px-3 py-1 rounded-full bg-amber/10 border border-amber/20 text-amber"><?= $badges[2] ?></span>
      </div>
    </div>

    <div>
      <h5 class="font-body font-extrabold text-xs tracking-widest uppercase text-gold mb-4"><?= $hFarm ?></h5>
      <ul class="space-y-2.5 list-none">
        <li><a href="<?= $items['products']['file'] ?>" class="<?= $linkCls ?>"><?= $items['products']['label'] ?></a></li>
        <li><a href="<?= $items['experience']['file'] ?>" class="<?= $linkCls ?>"><?= $items['experience']['label'] ?></a></li>
        <li><a href="<?= $items['experience']['file'] ?>#fieldtrip" class="<?= $linkCls ?>"><?= $lFieldtrip ?></a></li>
        <li><a href="<?= $items['about']['file'] ?>" class="<?= $linkCls ?>"><?= $lStory ?></a></li>
        <li><a href="<?= $items['contact']['file'] ?>" class="<?= $linkCls ?>"><?= $lContact ?></a></li>
      </ul>
    </div>

    <div>
      <h5 class="font-body font-extrabold text-xs tracking-widest uppercase text-gold mb-4"><?= $hProducts ?></h5>
      <ul class="space-y-2.5 list-none">
        <li><a href="<?= $items['products']['file'] ?>#milk" class="<?= $linkCls ?>"><?= $lMilk ?></a></li>
        <li><a href="<?= $items['products']['file'] ?>#flavour" class="<?= $linkCls ?>"><?= $lFlavour ?></a></li>
        <li><a href="<?= $items['products']['file'] ?>#yogurt" class="<?= $linkCls ?>"><?= $lYogurt ?></a></li>
        <li><a href="<?= $items['products']['file'] ?>#gelato" class="<?= $linkCls ?>"><?= $lGelato ?></a></li>
        <li><a href="<?= $items['products']['file'] ?>#cheese" class="<?= $linkCls ?>"><?= $lCheese ?></a></li>
      </ul>
    </div>

    <div>
      <h5 class="font-body font-extrabold text-xs tracking-widest uppercase text-gold mb-4"><?= $hFind ?></h5>
      <div class="space-y-3">
        <p class="font-body text-sm text-white/50 leading-relaxed"><?= $address ?></p>
        <p class="font-body text-sm text-white/50"><?= $hours ?></p>
        <p class="font-body text-sm text-white/50">📞 +62 812-6966-9280</p>
        <p class="font-body text-sm text-white/50">✉️ info@pimsgundaling.com</p>
        <a href="<?= $dineUrl ?>" target="_blank" rel="noopener"
           class="block font-body font-bold text-sm text-amber hover:text-gold transition-colors mt-2">
          <?= $dineLabel . "\n" ?>
        </a>
      </div>
    </div>
  </div>

  <div class="border-t border-white/[0.07] max-w-6xl mx-auto px-6 lg:px-12 py-4 flex flex-col sm:flex-row justify-between items-center gap-3">
    <p class="font-body text-xs text-white/25">© 2025 Gundaling Farm · PT. Putra Indo Mandiri Sejahtera</p>
    <div class="flex gap-4">
      <a href="https://pimsgundaling.com" target="_blank" rel="noopener" class="font-body text-xs text-white/25 hover:text-white/50 transition-colors">pimsgundaling.com</a>
      <a href="<?= $bottomUrl ?>" target="_blank" rel="noopener" class="font-body text-xs text-white/25 hover:text-white/50 transition-colors">gundalingfarmstead.com</a>
    </div>
  </div>
</footer>

<a href="<?= $waFloatHref ?>"
   target="_blank" rel="noopener" id="waFloat" aria-label="<?= $waFloatAria ?>"
   class="fixed bottom-8 right-8 z-50 w-14 h-14 rounded-full bg-[#25D366] flex items-center justify-center shadow-xl opacity-0 scale-0 cursor-pointer"
   style="will-change:transform">
  <svg class="w-7 h-7 fill-white" viewBox="0 0 24 24" aria-hidden="true">
    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
  </svg>
</a>
<?php
    return ob_get_clean();
}
