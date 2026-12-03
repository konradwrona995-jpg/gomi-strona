<?php
$pageTitle  = 'Odśnieżanie placów i terenów zakładów – Dąbrowa Górnicza';
$pageDesc   = 'GOMI – odśnieżanie placów, parkingów i terenów zakładów ciągnikami z pługami oraz zamiatanie mechaniczne. Dąbrowa Górnicza i Zagłębie. Czynne 24/7, tel. 504 672 747.';
$activePage = 'index';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/icons.php';
?>

<section class="hero">
    <div class="container hero__inner">
        <?php $sy = (int)date('n') >= 7 ? (int)date('Y') : (int)date('Y') - 1; ?>
        <span class="hero__badge">Sezon zimowy <?= $sy ?>/<?= substr((string)($sy + 1), 2) ?> – przyjmujemy zlecenia</span>
        <h1>Odśnieżanie placów <span>i terenów zakładów</span></h1>
        <p class="hero__lead">Ciągniki z pługami i zamiatarkami. Utrzymujemy w czystości place, parkingi, drogi wewnętrzne i tereny przemysłowe – zimą i latem.</p>
        <div class="hero__actions">
            <a href="kontakt.php#formularz" class="btn btn--dark btn--lg">Skontaktuj się z nami</a>
            <a href="cennik.php" class="btn btn--ghost btn--lg">Zobacz cennik</a>
        </div>
        <div class="hero__stats">
            <div><strong>24/7</strong><span>czynne całą dobę</span></div>
            <div><strong>100%</strong><span>własny sprzęt</span></div>
            <div><strong>25</strong><span>lat doświadczenia</span></div>
        </div>
    </div>
</section>

<!-- USŁUGI -->
<section class="section">
    <div class="container">
        <div class="section__head reveal">
            <span class="eyebrow">Co robimy</span>
            <h2>Nasze usługi</h2>
            <p>Własny sprzęt i doświadczeni operatorzy. Pracujemy jednorazowo na wezwanie albo na podstawie umowy sezonowej.</p>
        </div>
        <div class="grid grid--3">
            <article class="card reveal">
                <span class="tag tag--winter">Zima</span>
                <div class="card__icon"><?= icon('plow') ?></div>
                <h3>Odśnieżanie pługiem</h3>
                <p>Place, parkingi, drogi dojazdowe i tereny zakładów. Pług lemieszowy lub wielopozycyjny na ciągniku.</p>
                <a class="card__link" href="uslugi.php#odsniezanie">Szczegóły →</a>
            </article>
            <article class="card reveal">
                <span class="tag tag--all">Cały rok</span>
                <div class="card__icon"><?= icon('broom') ?></div>
                <h3>Zamiatanie mechaniczne</h3>
                <p>Zamiatarka ciągnikowa z koszem – piasek, błoto, liście, resztki po budowie. Place, hale, drogi.</p>
                <a class="card__link" href="uslugi.php#zamiatanie">Szczegóły →</a>
            </article>
            <article class="card reveal">
                <span class="tag tag--all">Cały rok</span>
                <div class="card__icon"><?= icon('factory') ?></div>
                <h3>Oczyszczanie terenów zakładów</h3>
                <p>Kompleksowe utrzymanie terenów przemysłowych, magazynów i baz logistycznych według harmonogramu.</p>
                <a class="card__link" href="uslugi.php#zaklady">Szczegóły →</a>
            </article>
        </div>
    </div>
</section>

<!-- DLACZEGO MY -->
<section class="section">
    <div class="container">
        <div class="section__head reveal">
            <span class="eyebrow">Dlaczego my</span>
            <h2>Teren czysty, zanim zacznie się zmiana</h2>
            <p>Dla zakładu zasypany plac to stojące dostawy i ryzyko wypadku. Dlatego pracujemy szybko i według ustalonych priorytetów.</p>
        </div>
        <div class="features">
            <div class="feature reveal">
                <div class="feature__num">01</div>
                <h3>Własny sprzęt</h3>
                <p>Ciągniki z pługami i zamiatarkami – bez podwykonawców.</p>
            </div>
            <div class="feature reveal">
                <div class="feature__num">02</div>
                <h3>Czynne 24/7</h3>
                <p>Monitorujemy prognozy i wyjeżdżamy nocą, żeby rano wszystko było przejezdne.</p>
            </div>
            <div class="feature reveal">
                <div class="feature__num">03</div>
                <h3>Umowa i faktura</h3>
                <p>Jasne warunki, stała stawka lub ryczałt, raport z każdego wyjazdu. Faktura VAT.</p>
            </div>
            <div class="feature reveal">
                <div class="feature__num">04</div>
                <h3>OC i bezpieczeństwo</h3>
                <p>Ubezpieczenie OC działalności, przeszkoleni operatorzy, oznakowane pojazdy.</p>
            </div>
        </div>
    </div>
</section>

<!-- JAK DZIAŁAMY -->
<section class="section">
    <div class="container">
        <div class="section__head reveal">
            <span class="eyebrow">Jak to działa</span>
            <h2>Od telefonu do czystego placu</h2>
        </div>
        <div class="steps">
            <div class="step reveal">
                <h3>Kontakt</h3>
                <p>Dzwonisz lub wypełniasz formularz. Podajesz adres i przybliżoną powierzchnię.</p>
            </div>
            <div class="step reveal">
                <h3>Oględziny i wycena</h3>
                <p>Przyjeżdżamy, mierzymy teren, ustalamy miejsca na pryzmy i priorytety.</p>
            </div>
            <div class="step reveal">
                <h3>Umowa</h3>
                <p>Wybierasz: na wezwanie, ryczałt miesięczny lub umowa całoroczna.</p>
            </div>
            <div class="step reveal">
                <h3>Realizacja</h3>
                <p>Wyjeżdżamy przy opadach od ustalonej grubości śniegu – bez dodatkowych telefonów.</p>
            </div>
        </div>
    </div>
</section>

<!-- GALERIA -->
<section class="section section--ice" id="galeria">
    <div class="container">
        <div class="section__head reveal">
            <span class="eyebrow">Realizacje</span>
            <h2>Nasz sprzęt w pracy</h2>
            <p>Ciągniki z pługami i zamiatarkami na placach, parkingach i terenach zakładów. Kliknij zdjęcie, aby je powiększyć.</p>
        </div>
        <?php
        $galeria = [
            ['odsniezanie-plug-ursus',        'Ursus z pługiem SaMASZ – odśnieżanie nocą', 'gallery__item--big'],
            ['zamiatanie-placu-zakladu',      'Zamiatarka BEMAB na placu zakładu', ''],
            ['ciagnik-case-zamiatarka-bemab', 'Case ze szczotką czołową i zamiatarką', ''],
            ['plug-samasz-zetor-zima',        'Zetor z pługiem w gotowości zimowej', ''],
            ['zamiatanie-hala-zakladu',       'Zamiatanie przy hali składowej', ''],
            ['zamiatarka-ursus-ulica',        'Zamiatarka czołowa na drodze', ''],
            ['zamiatarka-case-plac-budowy',   'Sprzątanie terenu budowy', ''],
            ['zamiatarka-bemab-case-tyl',     'Zamiatarka BEMAB z ciągnikiem Case', 'gallery__item--wide'],
        ];
        ?>
        <div class="gallery reveal">
            <?php foreach ($galeria as [$plik, $opis, $kl]): ?>
                <a class="gallery__item <?= $kl ?>" href="assets/img/realizacje/<?= $plik ?>.jpg" data-lightbox data-caption="<?= e($opis) ?>">
                    <?= foto($plik, $opis, $kl !== 'gallery__item--big') ?>
                    <span class="gallery__caption"><?= e($opis) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- DLA KOGO -->
<section class="section">
    <div class="container">
        <div class="section__head section__head--center reveal">
            <span class="eyebrow">Dla kogo</span>
            <h2>Pracujemy dla</h2>
        </div>
        <div class="clients reveal">
            <span>Zakłady produkcyjne</span>
            <span>Magazyny i centra logistyczne</span>
            <span>Sklepy i parkingi handlowe</span>
            <span>Wspólnoty i spółdzielnie</span>
            <span>Gminy i jednostki publiczne</span>
            <span>Firmy transportowe</span>
        </div>
    </div>
</section>


<?php require __DIR__ . '/includes/footer.php'; ?>
