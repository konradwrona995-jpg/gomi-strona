<?php
$pageTitle  = 'Usługi – odśnieżanie i zamiatanie mechaniczne';
$activePage = 'uslugi';
$pageDesc   = 'Odśnieżanie pługiem, zamiatanie mechaniczne i oczyszczanie terenów zakładów w Dąbrowie Górniczej i Zagłębiu. Własny sprzęt, umowy sezonowe, czynne 24/7.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/icons.php';

$uslugi = [
    [
        'id'    => 'odsniezanie',
        'icon'  => 'plow',
        'tag'   => ['winter', 'Zima'],
        'title' => 'Odśnieżanie pługiem',
        'lead'  => 'Szybkie usuwanie śniegu z dużych powierzchni ciągnikiem z pługiem lemieszowym lub wielopozycyjnym. Śnieg spychamy w ustalone miejsca, tak by nie blokował ruchu ani miejsc parkingowych.',
        'list'  => [
            'Place manewrowe, parkingi, drogi wewnętrzne',
            'Rampy i dojazdy do doków rozładunkowych',
            'Odśnieżanie nocne – przed rozpoczęciem zmiany',
            'Pryzmowanie śniegu w wyznaczonych miejscach',
        ],
        'price' => 'od 180 zł/h netto',
        'foto'  => ['odsniezanie-plug-ursus', 'Ciągnik Ursus z pługiem SaMASZ podczas odśnieżania placu w nocy'],
    ],
    [
        'id'    => 'zamiatanie',
        'icon'  => 'broom',
        'tag'   => ['all', 'Cały rok'],
        'title' => 'Zamiatanie mechaniczne',
        'lead'  => 'Zamiatarka ciągnikowa z koszem zbierającym usuwa piasek, błoto, liście i drobne odpady. Idealna do sprzątania po zimie, po budowie i do regularnego utrzymania placów.',
        'list'  => [
            'Sprzątanie piasku i soli po sezonie zimowym',
            'Place, drogi wewnętrzne, parkingi, hale',
            'Sprzątanie po budowie i remontach',
            'Zraszanie ograniczające pylenie',
        ],
        'price' => 'od 160 zł/h netto',
        'foto'  => ['zamiatarka-case-plac-budowy', 'Ciągnik Case z zamiatarką i zbiornikiem wody podczas sprzątania placu budowy'],
    ],
    [
        'id'    => 'zaklady',
        'icon'  => 'factory',
        'tag'   => ['all', 'Cały rok'],
        'title' => 'Oczyszczanie terenów zakładów',
        'lead'  => 'Kompleksowa opieka nad terenem zakładu produkcyjnego, magazynu lub bazy transportowej. Ustalamy harmonogram, a Ty nie musisz o niczym pamiętać.',
        'list'  => [
            'Stały harmonogram zamiatania i sprzątania',
            'Zimowe utrzymanie w ramach jednej umowy',
            'Raporty z wykonanych prac',
            'Jeden opiekun klienta i jedna faktura miesięcznie',
        ],
        'price' => 'wycena indywidualna',
        'foto'  => ['zamiatanie-hala-zakladu', 'Ciągnik Case z zamiatarką BEMAB na terenie zakładu przemysłowego'],
    ],
];
?>

<section class="page-hero">
    <div class="page-hero__mark" aria-hidden="true">G<span class="page-hero__ring"></span>MI</div>
    <div class="container">
        <div class="breadcrumbs"><a href="./">Strona główna</a> / Usługi</div>
        <h1>Usługi</h1>
        <p>Zimowe utrzymanie terenów i oczyszczanie przez cały rok. Pracujemy ciągnikami z osprzętem dobranym do Twojego terenu.</p>
    </div>
</section>


<div class="container">
    <?php foreach ($uslugi as $u): ?>
        <section class="service reveal" id="<?= $u['id'] ?>">
            <div>
                <div class="service__head">
                    <span class="service__icon"><?= icon($u['icon']) ?></span>
                    <span class="tag tag--<?= $u['tag'][0] ?>"><?= $u['tag'][1] ?></span>
                </div>
                <h2><?= e($u['title']) ?></h2>
                <p class="service__lead"><?= e($u['lead']) ?></p>
                <div class="service__meta">
                    <span class="service__price"><?= e($u['price']) ?></span>
                    <a href="kontakt?usluga=<?= urlencode($u['id']) ?>#formularz" class="btn btn--accent">Zapytaj o termin</a>
                </div>
            </div>
            <div class="service__side">
                <figure class="service__photo"><?= foto($u['foto'][0], $u['foto'][1]) ?></figure>
                <div class="service__box">
                    <h3>W ramach usługi</h3>
                    <ul class="service__list">
                        <?php foreach ($u['list'] as $li): ?>
                            <li><?= e($li) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
