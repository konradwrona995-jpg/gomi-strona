# GOMI – strona usług komunalnych

Strona firmy **GOMI Michał Gawron** (Dąbrowa Górnicza): odśnieżanie i zamiatanie terenów zakładów, placów i parkingów.

Na żywo: https://gomi-uslugi.pl

## Technologia

- Zwykłe PHP 8 (bez frameworka i bez bazy danych), HTML, CSS, odrobina JavaScriptu.
- Hosting: SeoHost (DirectAdmin, LiteSpeed/Apache).

## Struktura

| Plik / folder | Co zawiera |
|---|---|
| `includes/config.php` | **Dane firmy** (nazwa, telefon, e-mail, adres, NIP, godziny) – zmiana tutaj zmienia je na całej stronie |
| `includes/header.php`, `footer.php` | Wspólny nagłówek (SEO, dane dla Google) i stopka |
| `index.php`, `uslugi.php`, `cennik.php`, `kontakt.php`, `polityka-prywatnosci.php`, `404.php` | Podstrony |
| `router.php` | Tylko do testów lokalnych z `php -S` |
| `sitemap.php`, `robots.php` | Mapa strony i robots.txt (podpięte pod `/sitemap.xml` i `/robots.txt` w `.htaccess`) |
| `assets/css/style.css` | Wygląd strony |
| `assets/js/main.js` | Menu mobilne, animacje, galeria z powiększaniem |
| `assets/img/realizacje/` | Zdjęcia sprzętu (JPG + WebP, duże i małe) |
| `data/` | Kopie zapytań z formularza (`zapytania.csv`, poza repozytorium) |

## Uruchomienie lokalnie

Z XAMPP-em: skopiuj folder do `htdocs` i wejdź na `http://localhost/<nazwa-folderu>/`.

Albo bez Apache:

```
php -S localhost:8096 router.php
```

`router.php` udaje reguły z `.htaccess` (czyste adresy `/uslugi`, `/cennik`…), więc lokalnie działa tak samo jak na serwerze. Na serwerze nie jest używany.

## Formularz kontaktowy

Wysyła zapytania na adres z `includes/config.php` (funkcja `mail()`) i zapisuje kopię w `data/zapytania.csv`.
