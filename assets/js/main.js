// ===== Menu mobilne =====
(function () {
    const toggle = document.getElementById('navToggle');
    const nav = document.getElementById('nav');
    if (!toggle || !nav) return;
    toggle.addEventListener('click', () => {
        const open = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', open);
        toggle.setAttribute('aria-label', open ? 'Zamknij menu' : 'Otwórz menu');
    });
    nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
    }));
})();

// ===== Cień nagłówka przy przewijaniu =====
(function () {
    const header = document.getElementById('header');
    if (!header) return;
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 10);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();

// ===== Animacje przy przewijaniu =====
(function () {
    const els = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
        els.forEach(el => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('is-visible');
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });
    els.forEach(el => io.observe(el));
})();


// ===== Podświetlanie zakładek usług =====
(function () {
    const links = document.querySelectorAll('.service-nav a');
    if (!links.length) return;
    const map = new Map();
    links.forEach(l => {
        const t = document.querySelector(l.getAttribute('href'));
        if (t) map.set(t, l);
    });
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                links.forEach(l => l.classList.remove('is-active'));
                const link = map.get(e.target);
                link.classList.add('is-active');
                link.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' });
            }
        });
    }, { rootMargin: '-45% 0px -50% 0px' });
    map.forEach((_, t) => io.observe(t));
})();

// ===== Hero „pod spodem” – treść nasuwa się przy przewijaniu =====
(function () {
    const hero = document.querySelector('.page-index .hero');
    const header = document.getElementById('header');
    if (!hero || !header) return;
    function setTop() {
        const h = header.offsetHeight;
        // jeśli hero nie mieści się na ekranie, najpierw przewija się do końca, potem staje
        hero.style.top = Math.min(h, window.innerHeight - hero.offsetHeight) + 'px';
    }
    window.addEventListener('resize', setTop);
    window.addEventListener('load', setTop);
    setTop();
})();

// ===== Powiększanie zdjęć z galerii =====
(function () {
    const items = [...document.querySelectorAll('[data-lightbox]')];
    if (!items.length) return;
    const box = document.createElement('div');
    box.className = 'lightbox';
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-modal', 'true');
    box.setAttribute('aria-label', 'Powiększone zdjęcie');
    box.innerHTML =
        '<button class="lightbox__btn lightbox__close" aria-label="Zamknij">×</button>' +
        '<button class="lightbox__btn lightbox__prev" aria-label="Poprzednie zdjęcie">‹</button>' +
        '<button class="lightbox__btn lightbox__next" aria-label="Następne zdjęcie">›</button>' +
        '<figure><img alt=""><figcaption></figcaption></figure>';
    document.body.appendChild(box);
    const img = box.querySelector('img');
    const cap = box.querySelector('figcaption');
    let i = 0, last = null;

    function show(n) {
        i = (n + items.length) % items.length;
        img.src = items[i].getAttribute('href');
        img.alt = items[i].dataset.caption || '';
        cap.textContent = items[i].dataset.caption || '';
    }
    function open(n) {
        last = document.activeElement;
        show(n);
        box.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        box.querySelector('.lightbox__close').focus();
    }
    function close() {
        box.classList.remove('is-open');
        document.body.style.overflow = '';
        if (last) last.focus();
    }
    items.forEach((a, n) => a.addEventListener('click', e => { e.preventDefault(); open(n); }));
    box.querySelector('.lightbox__close').addEventListener('click', close);
    box.querySelector('.lightbox__prev').addEventListener('click', () => show(i - 1));
    box.querySelector('.lightbox__next').addEventListener('click', () => show(i + 1));
    box.addEventListener('click', e => { if (e.target === box) close(); });
    document.addEventListener('keydown', e => {
        if (!box.classList.contains('is-open')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') show(i - 1);
        if (e.key === 'ArrowRight') show(i + 1);
    });
    // przesuwanie palcem na telefonie
    let x0 = null;
    box.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, { passive: true });
    box.addEventListener('touchend', e => {
        if (x0 === null) return;
        const dx = e.changedTouches[0].clientX - x0;
        if (Math.abs(dx) > 50) show(dx < 0 ? i + 1 : i - 1);
        x0 = null;
    });
})();
