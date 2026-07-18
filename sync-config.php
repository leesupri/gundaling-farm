<?php
/**
 * sync-config.php — single source of truth for repeated site-wide info.
 *
 * Edit site.config.json (WhatsApp number, Farmstead Restaurant URL, PIMS hub
 * URL, email, Instagram, company legal name), then run:
 *
 *   php sync-config.php
 *
 * This finds every value that changed since the last run (tracked in
 * .site.config.lock.json), replaces the old value with the new one across
 * every page, rebuilds dist/, and updates the lock file. Re-running with an
 * unchanged config is a safe no-op.
 */

$root = __DIR__;

$configPath = $root . '/site.config.json';
$lockPath   = $root . '/.site.config.lock.json';

if (!file_exists($configPath)) {
    fwrite(STDERR, "Missing site.config.json\n");
    exit(1);
}

$config = json_decode(file_get_contents($configPath), true);
if ($config === null) {
    fwrite(STDERR, "site.config.json is not valid JSON\n");
    exit(1);
}

$lock = file_exists($lockPath) ? json_decode(file_get_contents($lockPath), true) : [];

// Files that may contain the shared values.
$targets = [
    'index.html', 'products.html', 'farm-experience.html', 'about.html',
    'contact.html', '404.html', 'contact.php',
    'id/index.html', 'id/produk.html', 'id/pengalaman-farm.html',
    'id/tentang-kami.html', 'id/kontak.html',
    'design-system/gundaling-farm/MASTER.md',
];

// Derived replacements: tel: links use the digits with a leading +, no spaces.
$replacements = [];
foreach ($config as $key => $newValue) {
    $oldValue = $lock[$key] ?? null;
    if ($oldValue !== null && $oldValue !== $newValue) {
        $replacements[$oldValue] = $newValue;
    }
}
if (isset($config['whatsapp_digits'], $lock['whatsapp_digits'])
    && $config['whatsapp_digits'] !== $lock['whatsapp_digits']) {
    $replacements['+' . $lock['whatsapp_digits']] = '+' . $config['whatsapp_digits'];
}

if (empty($replacements)) {
    echo "No config changes since last sync. Nothing to do.\n";
    rebuildDist($root);
    exit(0);
}

echo "Applying " . count($replacements) . " changed value(s):\n";
foreach ($replacements as $old => $new) {
    echo "  \"$old\" -> \"$new\"\n";
}
echo "\n";

$totalFiles = 0;
foreach ($targets as $rel) {
    $path = $root . '/' . $rel;
    if (!file_exists($path)) {
        continue;
    }
    $content = file_get_contents($path);
    $updated = strtr($content, $replacements);
    if ($updated !== $content) {
        file_put_contents($path, $updated);
        $totalFiles++;
        echo "  updated: $rel\n";
    }
}

echo "\n$totalFiles file(s) updated.\n";

file_put_contents($lockPath, json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");

rebuildDist($root);

function rebuildDist(string $root): void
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
