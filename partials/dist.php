<?php
/**
 * Rebuilds dist/ — the flat, deploy-ready copy of the site — from the root
 * source files. Shared by sync-config.php and build.php so both tools keep
 * dist/ in sync the same way.
 */

function gf_rebuild_dist(string $root): void
{
    $dist = $root . '/dist';
    $files = [
        'index.html', 'products.html', 'farm-experience.html', 'about.html',
        'contact.html', 'contact.php', '404.html', '.htaccess',
        'cow_mascot.png', 'logo_gundaling.png', 'wINdownhoUSe_PIMS-1.JPG',
        'DJI_0026.JPG', 'supriadi-lee-pims-9_orig.jpg', 'DJI_0016-1.jpg',
        'promo-cheese.jpg',
    ];
    $idFiles = ['index.html', 'produk.html', 'pengalaman-farm.html', 'tentang-kami.html', 'kontak.html'];
    $spiceFiles = ['Asam-Gelugur.svg', 'andaliman.svg', 'cikala.svg', 'galangal.svg',
        'kecombrang.svg', 'lemongrass.svg', 'turmeric.svg'];

    @mkdir($dist, 0777, true);
    @mkdir($dist . '/id', 0777, true);
    @mkdir($dist . '/spices', 0777, true);

    foreach ($files as $f) {
        if (file_exists($root . '/' . $f)) {
            copy($root . '/' . $f, $dist . '/' . $f);
        }
    }
    foreach ($idFiles as $f) {
        if (file_exists($root . '/id/' . $f)) {
            copy($root . '/id/' . $f, $dist . '/id/' . $f);
        }
    }
    foreach ($spiceFiles as $f) {
        if (file_exists($root . '/spices/' . $f)) {
            copy($root . '/spices/' . $f, $dist . '/spices/' . $f);
        }
    }

    echo "dist/ rebuilt.\n";
}
