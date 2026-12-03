<?php
$pageTitle  = 'Cennik odśnieżania i zamiatania';
$activePage = 'cennik';
$pageDesc   = 'Orientacyjny cennik odśnieżania i zamiatania mechanicznego. Umowy sezonowe i zlecenia na wezwanie.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/icons.php';
?>

<section class="page-hero">
    <div class="page-hero__mark" aria-hidden="true">G<span class="page-hero__ring"></span>MI</div>
    <div class="container">
        <div class="breadcrumbs"><a href="./">Strona główna</a> / Cennik</div>
        <h1>Cennik</h1>
        <p>Ceny orientacyjne netto. Ostateczna wycena zależy od powierzchni, ukształtowania terenu i częstotliwości wyjazdów – po oględzinach podajemy stałą stawkę.</p>
    </div>
</section>

<!-- PAKIETY -->
<section class="section">
    <div class="container">
        <div class="section__head section__head--center reveal">
            <span class="eyebrow">Formy współpracy</span>
            <h2>Wybierz wariant</h2>
        </div>
        <div class="plans">
            <div class="plan reveal">
                <h3 class="plan__name">Na wezwanie</h3>
                <p class="plan__desc">Jednorazowe zlecenia, gdy potrzebujesz pomocy od czasu do czasu.</p>
                <div class="plan__price">od 180 zł <small>/ h netto</small></div>
                <div class="plan__note">min. 1 h pracy + dojazd</div>
                <ul>
                    <li>Bez umowy i zobowiązań</li>
                    <li>Realizacja w miarę dostępności sprzętu</li>
                    <li>Rozliczenie za faktyczny czas pracy</li>
                    <li>Faktura VAT</li>
                </ul>
                <a href="kontakt?pakiet=wezwanie#formularz" class="btn btn--outline btn--block">Zamów wyjazd</a>
            </div>

            <div class="plan plan--featured reveal">
                <span class="plan__ribbon">Najczęściej wybierany</span>
                <h3 class="plan__name">Umowa sezonowa</h3>
                <p class="plan__desc">Zimowe utrzymanie od listopada do marca. Pierwszeństwo wyjazdu.</p>
                <div class="plan__price">od 1 200 zł <small>/ mies.</small></div>
                <div class="plan__note">ryczałt lub stała stawka godzinowa</div>
                <ul>
                    <li>Automatyczny wyjazd od ustalonej grubości śniegu</li>
                    <li>Gwarantowany czas reakcji</li>
                    <li>Miesięczny raport wyjazdów</li>
                </ul>
                <a href="kontakt?pakiet=sezon#formularz" class="btn btn--accent btn--block">Zapytaj o ofertę</a>
            </div>

            <div class="plan reveal">
                <h3 class="plan__name">Całoroczna</h3>
                <p class="plan__desc">Dla zakładów: odśnieżanie zimą i zamiatanie przez cały rok w jednej umowie.</p>
                <div class="plan__price">wycena <small>indywidualna</small></div>
                <div class="plan__note">po oględzinach terenu</div>
                <ul>
                    <li>Wszystko z umowy sezonowej</li>
                    <li>Zamiatanie wg harmonogramu</li>
                    <li>Sprzątanie po zimie w cenie</li>
                    <li>Jeden opiekun i jedna faktura</li>
                </ul>
                <a href="kontakt?pakiet=caloroczna#formularz" class="btn btn--outline btn--block">Umów oględziny</a>
            </div>
        </div>
    </div>
</section>

<!-- TABELA -->
<section class="section section--ice">
    <div class="container">
        <div class="section__head reveal">
            <span class="eyebrow">Stawki</span>
            <h2>Cennik usług</h2>
            <p>Orientacyjne stawki netto. Dokładną cenę podajemy po oględzinach terenu.</p>
        </div>
        <div class="price-table-wrap reveal">
            <table class="price-table price-table--stack">
                <thead>
                    <tr><th>Usługa</th><th>Jednostka</th><th>Cena netto</th></tr>
                </thead>
                <tbody>
                    <tr class="group"><td colspan="3">Zima</td></tr>
                    <tr><td data-label="Usługa"><strong>Odśnieżanie ciągnikiem z pługiem</strong><small>place, parkingi, drogi wewnętrzne</small></td><td data-label="Jednostka">1 h</td><td data-label="Cena netto">180 – 250 zł</td></tr>
                    <tr><td data-label="Usługa"><strong>Gotowość / dyżur zimowy</strong><small>ryczałt za pozostawanie w gotowości</small></td><td data-label="Jednostka">miesiąc</td><td data-label="Cena netto">od 300 zł</td></tr>

                    <tr class="group"><td colspan="3">Cały rok</td></tr>
                    <tr><td data-label="Usługa"><strong>Zamiatanie mechaniczne</strong><small>zamiatarka ciągnikowa z koszem</small></td><td data-label="Jednostka">1 h</td><td data-label="Cena netto">160 – 220 zł</td></tr>


                    <tr class="group"><td colspan="3">Dodatkowe</td></tr>
                    <tr><td data-label="Usługa"><strong>Dojazd</strong><small>do 15 km od bazy – gratis</small></td><td data-label="Jednostka">1 km</td><td data-label="Cena netto">3 zł</td></tr>
                    <tr><td data-label="Usługa"><strong>Dopłata nocna / świąteczna</strong><small>22:00–6:00, niedziele i święta</small></td><td data-label="Jednostka" class="no-unit">—</td><td data-label="Cena netto">+20%</td></tr>
                </tbody>
            </table>
        </div>
        <div class="notice reveal">
            <strong>!</strong>
            <span>Podane ceny są przykładowe i nie stanowią oferty handlowej w rozumieniu Kodeksu cywilnego. Do cen należy doliczyć VAT.</span>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
