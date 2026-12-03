<?php
http_response_code(404);
$pageTitle  = 'Nie znaleziono strony';
$activePage = '404';
$noindex    = true;
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="page-hero__mark" aria-hidden="true">G<span class="page-hero__ring"></span>MI</div>
    <div class="container">
        <h1>404 – nie ma takiej strony</h1>
        <p>Strona mogła zostać przeniesiona albo adres jest błędny.</p>
    </div>
</section>

<section class="section">
    <div class="container prose">
        <p>Przejdź na <a href="./">stronę główną</a>, zobacz <a href="uslugi.php">nasze usługi</a> albo zadzwoń: <a href="<?= tel_link($firma['telefon']) ?>"><?= e($firma['telefon']) ?></a>.</p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
