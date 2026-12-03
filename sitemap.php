<?php
// Mapa strony dla Google – dostępna pod adresem /sitemap.xml (patrz .htaccess)
require __DIR__ . '/includes/config.php';
header('Content-Type: application/xml; charset=UTF-8');
$base = base_url();
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($strony as $s):
    $plik = __DIR__ . '/' . ($s === '' ? 'index' : $s) . '.php'; ?>
    <url>
        <loc><?= htmlspecialchars($base . '/' . $s, ENT_XML1) ?></loc>
        <lastmod><?= date('Y-m-d', filemtime($plik)) ?></lastmod>
        <priority><?= $s === '' ? '1.0' : ($s === 'polityka-prywatnosci' ? '0.2' : '0.8') ?></priority>
    </url>
<?php endforeach; ?>
</urlset>
