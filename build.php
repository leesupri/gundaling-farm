<?php
/**
 * build.php — regenerates the shared header nav and footer (+ floating
 * WhatsApp button) across all 10 content pages from partials/nav.php and
 * partials/footer.php.
 *
 * Run this after editing partials/nav.php or partials/footer.php:
 *
 *   php build.php
 *
 * Pages stay plain, directly-previewable static HTML — this script just
 * overwrites the nav/footer regions in place, the same way sync-config.php
 * overwrites config values in place. It also rebuilds dist/.
 *
 * NOTE: farmstead_url is intentionally hardcoded per page below (not read
 * from site.config.json) so this script never overwrites in-progress edits
 * to that URL. If you've edited it in site.config.json, run sync-config.php
 * first (or after) to reconcile every occurrence, including these.
 */

$root = __DIR__;

require_once $root . '/partials/nav.php';
require_once $root . '/partials/footer.php';
require_once $root . '/partials/dist.php';

$fs = 'https://nutten-scheduling-skirts-outline.trycloudflare.com/'; // current farmstead_url per site.config.json
$tunnel = 'http://127.0.0.1:8000/'; // in-progress local edit, see README note below

$pages = [
    ['file' => 'index.html',           'lang' => 'en', 'active' => 'home',       'nav_url' => $fs, 'dine_url' => $fs, 'bottom_url' => $fs],
    ['file' => 'products.html',        'lang' => 'en', 'active' => 'products',   'nav_url' => $fs, 'dine_url' => $fs, 'bottom_url' => $fs],
    ['file' => 'farm-experience.html', 'lang' => 'en', 'active' => 'experience', 'nav_url' => $tunnel, 'dine_url' => $tunnel, 'bottom_url' => $tunnel],
    ['file' => 'about.html',           'lang' => 'en', 'active' => 'about',      'nav_url' => $fs, 'dine_url' => $fs, 'bottom_url' => $fs],
    ['file' => 'contact.html',         'lang' => 'en', 'active' => 'contact',    'nav_url' => $fs, 'dine_url' => $fs, 'bottom_url' => $tunnel],
    ['file' => 'id/index.html',            'lang' => 'id', 'active' => 'home',       'nav_url' => $fs, 'dine_url' => $fs, 'bottom_url' => $fs],
    ['file' => 'id/produk.html',           'lang' => 'id', 'active' => 'products',   'nav_url' => $fs, 'dine_url' => $fs, 'bottom_url' => $fs],
    ['file' => 'id/pengalaman-farm.html',  'lang' => 'id', 'active' => 'experience', 'nav_url' => $fs, 'dine_url' => $fs, 'bottom_url' => $fs],
    ['file' => 'id/tentang-kami.html',     'lang' => 'id', 'active' => 'about',      'nav_url' => $fs, 'dine_url' => $fs, 'bottom_url' => $fs],
    ['file' => 'id/kontak.html',           'lang' => 'id', 'active' => 'contact',    'nav_url' => $fs, 'dine_url' => $fs, 'bottom_url' => $fs],
];

// Whole rendered nav block, markers to EOL inclusive — matching only "<nav>"
// would leave the CSS/JS gf_render_nav() now emits ahead of it orphaned (and
// re-duplicated) on every rebuild, since that content sits outside the tag.
const NAV_PATTERN = '/<!-- NAV:START -->[\s\S]*?<!-- NAV:END -->\n/';

// Footer through the floating WhatsApp button: id="waFloat" is unique per
// page, so this always closes on the right </a>.
const FOOTER_PATTERN = '/<footer class="bg-farm-900 overflow-hidden">[\s\S]*?<a\b[^>]*id="waFloat"[\s\S]*?<\/a>\n/';

$totalFiles = 0;
foreach ($pages as $page) {
    $path = $root . '/' . $page['file'];
    if (!file_exists($path)) {
        fwrite(STDERR, "Missing: {$page['file']}\n");
        exit(1);
    }

    $raw = file_get_contents($path);
    $usesCrlf = strpos($raw, "\r\n") !== false;
    $content = $usesCrlf ? str_replace("\r\n", "\n", $raw) : $raw;

    $nav = gf_render_nav([
        'lang' => $page['lang'],
        'active' => $page['active'],
        'farmstead_url' => $page['nav_url'],
    ]);
    $footer = gf_render_footer([
        'lang' => $page['lang'],
        'farmstead_dine_url' => $page['dine_url'],
        'farmstead_bottom_url' => $page['bottom_url'],
    ]);

    $updated = preg_replace(NAV_PATTERN, $nav, $content, 1, $navCount);
    $updated = preg_replace(FOOTER_PATTERN, $footer, $updated, 1, $footerCount);

    if ($navCount !== 1 || $footerCount !== 1) {
        fwrite(STDERR, "  {$page['file']}: expected 1 nav + 1 footer match, got nav={$navCount} footer={$footerCount} — skipped, check partials/build.php patterns.\n");
        continue;
    }

    if ($updated !== $content) {
        file_put_contents($path, $usesCrlf ? str_replace("\n", "\r\n", $updated) : $updated);
        $totalFiles++;
        echo "  updated: {$page['file']}\n";
    }
}

echo "\n$totalFiles file(s) updated.\n";

gf_rebuild_dist($root);
