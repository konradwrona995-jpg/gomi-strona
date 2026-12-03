</main>


<footer class="footer">
    <div class="container footer__grid">
        <div>
            <div class="footer__brand"><?= e($firma['nazwa']) ?></div>
            <p class="footer__muted">Odśnieżanie i oczyszczanie terenów zakładów, placów i parkingów ciągnikami z osprzętem komunalnym.</p>
        </div>
        <div>
            <h3>Nawigacja</h3>
            <ul class="footer__list">
                <?php foreach ($menu as [$label, $href]): ?>
                    <li><a href="<?= $href ?>"><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h3>Kontakt</h3>
            <ul class="footer__list">
                <li><a href="<?= tel_link($firma['telefon']) ?>"><?= e($firma['telefon']) ?></a></li>
                <?php if ($firma['email'] !== ''): ?>
                <li><a href="mailto:<?= e($firma['email']) ?>"><?= e($firma['email']) ?></a></li>
                <?php endif; ?>
                <li><?= e($firma['adres']) ?>, <?= e($firma['miasto']) ?></li>
                <li>Właściciel: <?= e($firma['wlasciciel']) ?></li>
            </ul>
        </div>
        <div>
            <h3>Godziny</h3>
            <ul class="footer__list">
                <li><?= e($firma['godziny']) ?></li>
                <li>NIP: <?= e($firma['nip']) ?></li>
            </ul>
        </div>
    </div>
    <div class="container footer__bottom">
        <span>© <?= $firma['rok'] ?> <?= e($firma['nazwa']) ?>. Wszelkie prawa zastrzeżone.</span>
        <a href="https://dim-dg.pl/" class="dim-sign" target="_blank" rel="noopener" title="Strona wykonana przez DIM" aria-label="Strona wykonana przez DIM – strony internetowe i marketing">
            <span class="dim-sign-pill"><img src="assets/img/dim-podpis.png" alt="DIM" width="80" height="40"></span>
            <span class="dim-sign-text">production</span>
        </a>
        <a href="polityka-prywatnosci.php">Polityka prywatności</a>
    </div>
</footer>

<a href="<?= tel_link($firma['telefon']) ?>" class="call-fab" aria-label="Zadzwoń">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z" fill="currentColor"/></svg>
</a>

<script src="assets/js/main.js"></script>
</body>
</html>
