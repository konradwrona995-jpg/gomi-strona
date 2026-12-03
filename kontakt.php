<?php
$pageTitle  = 'Kontakt';
$activePage = 'kontakt';
$pageDesc   = 'Skontaktuj się z nami – wycena odśnieżania i oczyszczania terenu. Dąbrowa Górnicza, czynne 24/7.';
require_once __DIR__ . '/includes/config.php';

$uslugiOpcje = [
    'odsniezanie' => 'Odśnieżanie pługiem',
    'zamiatanie'  => 'Zamiatanie mechaniczne',
    'zaklady'     => 'Oczyszczanie terenu zakładu',
    'inne'        => 'Inne',
];
$pakiety = [
    'wezwanie'   => 'Na wezwanie',
    'sezon'      => 'Umowa sezonowa',
    'caloroczna' => 'Umowa całoroczna',
];

$dane   = ['imie' => '', 'firma' => '', 'telefon' => '', 'email' => '', 'adres' => '', 'powierzchnia' => '', 'usluga' => '', 'pakiet' => '', 'wiadomosc' => ''];
$bledy  = [];
$wyslano = false;

// wstępny wybór z linków ?usluga= / ?pakiet=
if (isset($_GET['usluga']) && isset($uslugiOpcje[$_GET['usluga']])) $dane['usluga'] = $_GET['usluga'];
if (isset($_GET['pakiet']) && isset($pakiety[$_GET['pakiet']]))     $dane['pakiet'] = $_GET['pakiet'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($dane as $k => $_) {
        $dane[$k] = trim((string)($_POST[$k] ?? ''));
    }

    // honeypot (pole niewidoczne dla ludzi) + zbyt szybkie wysłanie formularza (boty)
    $czas = (int)($_POST['t'] ?? 0);
    if (!empty($_POST['website']) || ($czas > 0 && time() - $czas < 3)) {
        $wyslano = true;
    } else {
        if (mb_strlen($dane['imie']) < 2)                 $bledy['imie'] = 'Podaj imię i nazwisko.';
        if (!preg_match('/^[0-9 +()-]{9,20}$/', $dane['telefon'])) $bledy['telefon'] = 'Podaj poprawny numer telefonu.';
        if ($dane['email'] !== '' && !filter_var($dane['email'], FILTER_VALIDATE_EMAIL)) $bledy['email'] = 'Niepoprawny adres e-mail.';
        if ($dane['usluga'] !== '' && !isset($uslugiOpcje[$dane['usluga']])) $dane['usluga'] = '';
        if ($dane['pakiet'] !== '' && !isset($pakiety[$dane['pakiet']]))     $dane['pakiet'] = '';
        if (mb_strlen($dane['wiadomosc']) > 3000)         $bledy['wiadomosc'] = 'Wiadomość jest za długa.';
        if (empty($_POST['zgoda']))                       $bledy['zgoda'] = 'Zgoda jest wymagana.';

        if (!$bledy) {
            // 1) Wysyłka na e-mail firmy – działa automatycznie, gdy w config.php jest wpisany adres
            if ($firma['email'] !== '') {
                $etykiety = ['imie' => 'Imię i nazwisko', 'firma' => 'Firma', 'telefon' => 'Telefon', 'email' => 'E-mail',
                             'adres' => 'Adres terenu', 'powierzchnia' => 'Powierzchnia', 'usluga' => 'Usługa',
                             'pakiet' => 'Forma współpracy', 'wiadomosc' => 'Wiadomość'];
                $tresc = "Nowe zapytanie ze strony internetowej:\n\n";
                foreach ($etykiety as $k => $lbl) {
                    $v = $dane[$k];
                    if ($k === 'usluga' && $v !== '') $v = $uslugiOpcje[$v];
                    if ($k === 'pakiet' && $v !== '') $v = $pakiety[$v];
                    if ($v !== '') $tresc .= "$lbl: $v\n";
                }
                $tresc .= "\nWysłano: " . date('Y-m-d H:i');
                $domena = preg_replace('/^www\./', '', preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? 'localhost'));
                $naglowki = [
                    'From: =?UTF-8?B?' . base64_encode($firma['nazwa'] . ' – strona') . '?= <noreply@' . $domena . '>',
                    'Content-Type: text/plain; charset=UTF-8',
                    'Content-Transfer-Encoding: 8bit',
                ];
                if ($dane['email'] !== '') $naglowki[] = 'Reply-To: ' . $dane['email'];
                $temat = '=?UTF-8?B?' . base64_encode('Zapytanie ze strony: ' . $dane['imie']) . '?=';
                if (!@mail($firma['email'], $temat, $tresc, implode("\r\n", $naglowki))) {
                    error_log('GOMI formularz: mail() nie wysłał zapytania na ' . $firma['email']);
                }
            }

            // 2) Kopia zapytania w pliku data/zapytania.csv (zawsze – na wypadek problemów z pocztą)
            $dir = __DIR__ . '/data';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $plik = $dir . '/zapytania.csv';
            $nowy = !file_exists($plik);
            $fh = fopen($plik, 'a');
            if ($fh) {
                if ($nowy) {
                    fwrite($fh, "\xEF\xBB\xBF");
                    fputcsv($fh, ['data', 'imie', 'firma', 'telefon', 'email', 'adres', 'powierzchnia', 'usluga', 'pakiet', 'wiadomosc'], ';');
                }
                // Ochrona przed formułami Excela (CSV injection): wartości zaczynające się od = + - @ dostają apostrof
                $bezpieczne = array_map(fn($v) => preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v, array_values($dane));
                fputcsv($fh, array_merge([date('Y-m-d H:i')], $bezpieczne), ';');
                fclose($fh);
                $wyslano = true;
                $dane = array_map(fn() => '', $dane);
            } else {
                $bledy['_'] = 'Nie udało się zapisać zapytania. Zadzwoń do nas.';
            }
        }
    }
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/icons.php';

function err(array $b, string $k): string {
    return isset($b[$k]) ? '<div class="err">' . e($b[$k]) . '</div>' : '';
}
function cls(array $b, string $k): string {
    return isset($b[$k]) ? ' has-error' : '';
}
?>

<section class="page-hero">
    <div class="page-hero__mark" aria-hidden="true">G<span class="page-hero__ring"></span>MI</div>
    <div class="container">
        <div class="breadcrumbs"><a href="./">Strona główna</a> / Kontakt</div>
        <h1>Kontakt</h1>
        <p>Zadzwoń lub zostaw zapytanie – oddzwonimy, umówimy oględziny i przygotujemy wycenę.</p>
    </div>
</section>

<section class="section">
    <div class="container contact">
        <div>
            <div class="contact__cards">
                <a class="contact-card contact-card--urgent" href="<?= tel_link($firma['telefon']) ?>">
                    <span class="contact-card__icon"><?= icon('phone') ?></span>
                    <span><small>Telefon – zlecenia i wyceny</small><strong><?= e($firma['telefon']) ?></strong></span>
                </a>
                <?php if ($firma['email'] !== ''): ?>
                <a class="contact-card" href="mailto:<?= e($firma['email']) ?>">
                    <span class="contact-card__icon"><?= icon('mail') ?></span>
                    <span><small>E-mail</small><strong><?= e($firma['email']) ?></strong></span>
                </a>
                <?php endif; ?>
                <div class="contact-card">
                    <span class="contact-card__icon"><?= icon('pin') ?></span>
                    <span><small>Baza sprzętowa</small><strong><?= e($firma['adres']) ?><br><?= e($firma['miasto']) ?></strong></span>
                </div>
                <div class="contact-card">
                    <span class="contact-card__icon"><?= icon('clock') ?></span>
                    <span><small>Godziny pracy</small><strong><?= e($firma['godziny']) ?></strong></span>
                </div>
                <div class="contact-card">
                    <span class="contact-card__icon"><?= icon('doc') ?></span>
                    <span><small>Dane firmy</small><strong><?= e($firma['nazwa']) ?> <?= e($firma['wlasciciel']) ?><br>NIP: <?= e($firma['nip']) ?></strong></span>
                </div>
            </div>
            <div class="map">
                <iframe
                    title="Mapa dojazdu"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=19.12%2C50.30%2C19.28%2C50.36&amp;layer=mapnik"></iframe>
            </div>
        </div>

        <div class="form-box" id="formularz">
            <h2 style="font-size:2rem">Zapytanie o wycenę</h2>
            <p style="color:var(--text-2)">Im więcej szczegółów podasz, tym szybciej przygotujemy wycenę.</p>

            <?php if ($wyslano): ?>
                <div class="alert alert--ok">Dziękujemy! Zapytanie zostało przyjęte – oddzwonimy najszybciej jak to możliwe.</div>
            <?php elseif ($bledy): ?>
                <div class="alert alert--err"><?= isset($bledy['_']) ? e($bledy['_']) : 'Popraw zaznaczone pola.' ?></div>
            <?php endif; ?>

            <form method="post" action="kontakt#formularz" novalidate>
                <div class="field--row">
                    <div class="field<?= cls($bledy, 'imie') ?>">
                        <label for="imie">Imię i nazwisko *</label>
                        <input id="imie" name="imie" required autocomplete="name" value="<?= e($dane['imie']) ?>">
                        <?= err($bledy, 'imie') ?>
                    </div>
                    <div class="field">
                        <label for="firma">Firma</label>
                        <input id="firma" name="firma" autocomplete="organization" value="<?= e($dane['firma']) ?>">
                    </div>
                </div>
                <div class="field--row">
                    <div class="field<?= cls($bledy, 'telefon') ?>">
                        <label for="telefon">Telefon *</label>
                        <input id="telefon" name="telefon" type="tel" required autocomplete="tel" value="<?= e($dane['telefon']) ?>">
                        <?= err($bledy, 'telefon') ?>
                    </div>
                    <div class="field<?= cls($bledy, 'email') ?>">
                        <label for="email">E-mail</label>
                        <input id="email" name="email" type="email" autocomplete="email" value="<?= e($dane['email']) ?>">
                        <?= err($bledy, 'email') ?>
                    </div>
                </div>
                <div class="field--row">
                    <div class="field">
                        <label for="adres">Adres terenu</label>
                        <input id="adres" name="adres" placeholder="Miejscowość, ulica" value="<?= e($dane['adres']) ?>">
                    </div>
                    <div class="field">
                        <label for="powierzchnia">Powierzchnia (m²)</label>
                        <input id="powierzchnia" name="powierzchnia" inputmode="numeric" placeholder="np. 5000" value="<?= e($dane['powierzchnia']) ?>">
                    </div>
                </div>
                <div class="field--row">
                    <div class="field">
                        <label for="usluga">Usługa</label>
                        <select id="usluga" name="usluga">
                            <option value="">– wybierz –</option>
                            <?php foreach ($uslugiOpcje as $k => $v): ?>
                                <option value="<?= $k ?>"<?= $dane['usluga'] === $k ? ' selected' : '' ?>><?= e($v) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="pakiet">Forma współpracy</label>
                        <select id="pakiet" name="pakiet">
                            <option value="">– wybierz –</option>
                            <?php foreach ($pakiety as $k => $v): ?>
                                <option value="<?= $k ?>"<?= $dane['pakiet'] === $k ? ' selected' : '' ?>><?= e($v) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="field<?= cls($bledy, 'wiadomosc') ?>">
                    <label for="wiadomosc">Wiadomość</label>
                    <textarea id="wiadomosc" name="wiadomosc" placeholder="Opisz teren: rodzaj nawierzchni, przeszkody, godziny ruchu, gdzie można składować śnieg…"><?= e($dane['wiadomosc']) ?></textarea>
                    <?= err($bledy, 'wiadomosc') ?>
                </div>
                <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
                <input type="hidden" name="t" value="<?= time() ?>">
                <div class="field<?= cls($bledy, 'zgoda') ?>">
                    <label class="checkbox">
                        <input type="checkbox" name="zgoda" value="1" required>
                        <span>Zapoznałem(-am) się z <a href="polityka-prywatnosci" target="_blank">polityką prywatności</a> i wyrażam zgodę na przetwarzanie moich danych w celu odpowiedzi na zapytanie. *</span>
                    </label>
                    <?= err($bledy, 'zgoda') ?>
                </div>
                <button type="submit" class="btn btn--accent btn--lg btn--block">Wyślij zapytanie</button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
