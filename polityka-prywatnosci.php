<?php
$pageTitle  = 'Polityka prywatności';
$activePage = 'polityka';
$pageDesc   = 'Polityka prywatności i informacja o przetwarzaniu danych osobowych (RODO).';
require __DIR__ . '/includes/header.php';
$kontaktAdm = $firma['email'] !== '' ? 'e-mailem: ' . $firma['email'] . ', ' : '';
?>

<section class="page-hero">
    <div class="page-hero__mark" aria-hidden="true">G<span class="page-hero__ring"></span>MI</div>
    <div class="container">
        <div class="breadcrumbs"><a href="./">Strona główna</a> / Polityka prywatności</div>
        <h1>Polityka prywatności</h1>
        <p>Informacja o tym, jakie dane zbieramy przez stronę i co z nimi robimy.</p>
    </div>
</section>

<section class="section">
    <div class="container prose">
        <h2>1. Administrator danych</h2>
        <p>Administratorem danych osobowych jest <strong><?= e($firma['wlasciciel']) ?></strong>, prowadzący działalność gospodarczą pod nazwą <strong><?= e($firma['nazwa']) ?></strong>, <?= e($firma['adres']) ?>, <?= e($firma['miasto']) ?>, NIP <?= e($firma['nip']) ?>.</p>
        <p>W sprawach dotyczących danych osobowych można kontaktować się <?= e($kontaktAdm) ?>telefonicznie: <?= e($firma['telefon']) ?> lub listownie na adres firmy.</p>

        <h2>2. Jakie dane zbieramy</h2>
        <p>Przez formularz kontaktowy zbieramy dane, które sam podajesz: imię i nazwisko, nazwę firmy, numer telefonu, adres e-mail, adres terenu, powierzchnię oraz treść wiadomości. Podanie danych jest dobrowolne, ale bez imienia i telefonu nie możemy odpowiedzieć na zapytanie.</p>

        <h2>3. Cel i podstawa przetwarzania</h2>
        <ul>
            <li>odpowiedź na zapytanie i przygotowanie wyceny – art. 6 ust. 1 lit. b RODO (działania przed zawarciem umowy),</li>
            <li>kontakt w sprawie zapytania oraz ewentualna obrona przed roszczeniami – art. 6 ust. 1 lit. f RODO (prawnie uzasadniony interes administratora).</li>
        </ul>

        <h2>4. Jak długo przechowujemy dane</h2>
        <p>Dane z zapytań przechowujemy do czasu udzielenia odpowiedzi, a jeśli nie dojdzie do zawarcia umowy – nie dłużej niż 12 miesięcy. Jeżeli zawrzemy umowę, dane przechowujemy przez okres jej trwania oraz przez czas wymagany przepisami (np. podatkowymi).</p>

        <h2>5. Komu przekazujemy dane</h2>
        <p>Dane nie są sprzedawane ani udostępniane innym firmom w celach marketingowych. Mogą mieć do nich dostęp wyłącznie podmioty, które technicznie obsługują stronę i pocztę (firma hostingowa), na podstawie umowy powierzenia. Dane nie są przekazywane poza Europejski Obszar Gospodarczy.</p>

        <h2>6. Twoje prawa</h2>
        <p>Masz prawo do: dostępu do swoich danych, ich sprostowania, usunięcia, ograniczenia przetwarzania, przeniesienia danych oraz wniesienia sprzeciwu wobec przetwarzania. Masz też prawo złożyć skargę do Prezesa Urzędu Ochrony Danych Osobowych (ul. Stawki 2, 00-193 Warszawa).</p>

        <h2>7. Pliki cookies i usługi zewnętrzne</h2>
        <p>Strona nie używa plików cookies do śledzenia ani reklam i nie korzysta z narzędzi analitycznych. Na stronie Kontakt wyświetlana jest mapa z serwisu OpenStreetMap – podczas jej ładowania Twoja przeglądarka łączy się z serwerami OpenStreetMap, które mogą odczytać Twój adres IP.</p>

        <h2>8. Zmiany polityki</h2>
        <p>Polityka może być aktualizowana. Aktualna wersja jest zawsze dostępna na tej stronie.</p>
        <p class="prose__date">Ostatnia aktualizacja: <?= date('d.m.Y', filemtime(__FILE__)) ?></p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
