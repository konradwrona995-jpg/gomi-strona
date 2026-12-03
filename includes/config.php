<?php
// ============================================================
//  DANE FIRMY – zmień tutaj, a zmiany pojawią się na całej stronie
// ============================================================
$firma = [
    'nazwa'      => 'GOMI',
    'podtytul'   => 'Usługi komunalne',
    'wlasciciel' => 'Michał Gawron',
    'telefon'    => '+48 504 672 747',
    'email'      => 'gomi.uslugi@gmail.com',
    'adres'      => 'ul. Artura Gruszeckiego 3A',
    'miasto'     => '42-520 Dąbrowa Górnicza',
    'nip'        => '629-230-71-67',
    'godziny'    => '24 h na dobę, 7 dni w tygodniu',
    'dyzur'      => 'Czynne 24 h / 7 dni',
    'obszar'     => 'Dąbrowa Górnicza',
    'rok'        => date('Y'),
];

// Adres strony wykrywany automatycznie (np. https://www.gomi.pl) – nic nie trzeba wpisywać
function base_url(): string {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host  = preg_replace('/[^a-z0-9.\-:]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    $dir   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return ($https ? 'https' : 'http') . '://' . $host . $dir;
}

// Podstrony do mapy strony (sitemap.xml)
$strony = ['', 'uslugi.php', 'cennik.php', 'kontakt.php', 'polityka-prywatnosci.php'];

function tel_link(string $tel): string {
    return 'tel:' . preg_replace('/[^0-9+]/', '', $tel);
}

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$menu = [
    'index'   => ['Strona główna', './'],
    'uslugi'  => ['Usługi', 'uslugi.php'],
    'cennik'  => ['Cennik', 'cennik.php'],
    'kontakt' => ['Kontakt', 'kontakt.php'],
];

// Zdjęcie z folderu assets/img/realizacje – WebP z zapasowym JPG, ładowane leniwie
function foto(string $nazwa, string $alt, bool $male = false, string $klasa = ''): string {
    $plik = 'assets/img/realizacje/' . $nazwa . ($male ? '-male' : '');
    $wym  = @getimagesize(__DIR__ . '/../' . $plik . '.jpg') ?: [800, 600];
    return '<picture><source srcset="' . $plik . '.webp" type="image/webp">'
         . '<img src="' . $plik . '.jpg" alt="' . e($alt) . '" width="' . $wym[0] . '" height="' . $wym[1] . '"'
         . ' loading="lazy" decoding="async"' . ($klasa ? ' class="' . $klasa . '"' : '') . '></picture>';
}
