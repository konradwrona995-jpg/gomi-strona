<?php
// robots.txt – dostępny pod adresem /robots.txt (patrz .htaccess)
require __DIR__ . '/includes/config.php';
header('Content-Type: text/plain; charset=UTF-8');
echo "User-agent: *\n";
echo "Disallow: /data/\n";
echo "Disallow: /includes/\n";
echo "\n";
echo 'Sitemap: ' . base_url() . "/sitemap.xml\n";
