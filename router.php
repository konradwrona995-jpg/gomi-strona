<?php
// Tylko do testów lokalnych: php -S localhost:8096 router.php
// Udaje reguły z .htaccess (czyste adresy, sitemap.xml, robots.txt, blokada includes/ i data/).
if (PHP_SAPI !== 'cli-server') { http_response_code(404); exit; }
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/(includes|data)(/|$)#', $path)) { http_response_code(403); exit('403'); }
if ($path === '/sitemap.xml') { require __DIR__ . '/sitemap.php'; return true; }
if ($path === '/robots.txt')  { require __DIR__ . '/robots.php';  return true; }
if (preg_match('#^/([a-z0-9-]+)\.php$#i', $path, $m) && !in_array($m[1], ['index', '404', 'robots', 'sitemap'])) {
    $q = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: /' . $m[1] . ($q !== '' ? '?' . $q : ''), true, 301); exit;
}
if (is_file(__DIR__ . $path)) return false;
if (preg_match('#^/([a-z0-9-]+)$#i', $path, $m) && is_file(__DIR__ . '/' . $m[1] . '.php')) {
    $_SERVER['SCRIPT_NAME'] = '/' . $m[1] . '.php';
    require __DIR__ . '/' . $m[1] . '.php'; return true;
}
if ($path === '/') { $_SERVER['SCRIPT_NAME'] = '/index.php'; require __DIR__ . '/index.php'; return true; }
$_SERVER['SCRIPT_NAME'] = '/404.php';
require __DIR__ . '/404.php'; return true;
