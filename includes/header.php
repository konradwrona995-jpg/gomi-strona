<?php
require_once __DIR__ . '/config.php';
$pageTitle  = $pageTitle  ?? $firma['podtytul'];
$activePage = $activePage ?? 'index';
$pageDesc   = $pageDesc   ?? 'Odśnieżanie placów, parkingów i terenów zakładów ciągnikami z osprzętem. Zamiatanie mechaniczne.';
$plik       = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$canonical  = base_url() . '/' . ($plik === 'index.php' ? '' : preg_replace('/\.php$/', '', $plik));
$noindex    = $noindex ?? false;

// Dane firmy dla Google (schema.org / LocalBusiness)
$schema = [
    '@context'  => 'https://schema.org',
    '@type'     => 'LocalBusiness',
    'name'      => $firma['nazwa'] . ' ' . $firma['podtytul'],
    'description' => 'Odśnieżanie i oczyszczanie terenów zakładów, placów i parkingów ciągnikami z pługami i zamiatarkami.',
    'url'       => base_url() . '/',
    'telephone' => preg_replace('/[^0-9+]/', '', $firma['telefon']),
    'taxID'     => $firma['nip'],
    'founder'   => ['@type' => 'Person', 'name' => $firma['wlasciciel']],
    'address'   => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => preg_replace('/^ul\.\s*/', '', $firma['adres']),
        'postalCode'      => substr($firma['miasto'], 0, 6),
        'addressLocality' => trim(substr($firma['miasto'], 6)),
        'addressCountry'  => 'PL',
    ],
    'image'     => base_url() . '/assets/img/og-image.png',
    'logo'      => base_url() . '/assets/img/apple-touch-icon.png',
    'areaServed' => [$firma['obszar'], 'Zagłębie Dąbrowskie'],
    'openingHoursSpecification' => [[
        '@type'     => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],
        'opens'     => '00:00',
        'closes'    => '23:59',
    ]],
];
if ($firma['email'] !== '') $schema['email'] = $firma['email'];
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <?php if ($activePage === '404'): ?><base href="/"><?php endif; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e($firma['nazwa']) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <?php if ($noindex): ?><meta name="robots" content="noindex"><?php endif; ?>
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta name="theme-color" content="#f58220">
    <link rel="icon" href="favicon.ico" sizes="any">
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="assets/img/favicon-48.png" type="image/png" sizes="48x48">
    <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pl_PL">
    <meta property="og:site_name" content="<?= e($firma['nazwa']) ?> <?= e($firma['podtytul']) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?> | <?= e($firma['nazwa']) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e(base_url()) ?>/assets/img/og-image.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
    <link rel="preload" href="assets/fonts/barlow-400-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/css/fonts.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-<?= e($activePage) ?>">

<div class="topbar">
    <div class="container topbar__inner">
        <span class="topbar__item"><span class="dot dot--live"></span><?= e($firma['dyzur']) ?></span>
        <span class="topbar__item topbar__hide-sm"><?= e($firma['obszar']) ?></span>
        <a class="topbar__item topbar__phone" href="<?= tel_link($firma['telefon']) ?>"><?= e($firma['telefon']) ?></a>
    </div>
</div>

<header class="header" id="header">
    <div class="container header__inner">
        <a href="./" class="logo" aria-label="<?= e($firma['nazwa']) ?> – strona główna">
            <span class="logo__text">
                <strong><?= e($firma['nazwa']) ?></strong>
                <small><?= e($firma['podtytul']) ?></small>
            </span>
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Otwórz menu" aria-expanded="false" aria-controls="nav">
            <span></span><span></span><span></span>
        </button>

        <nav class="nav" id="nav">
            <?php foreach ($menu as $key => [$label, $href]): ?>
                <a href="<?= $href ?>" class="nav__link<?= $key === $activePage ? ' is-active' : '' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>

<main>
