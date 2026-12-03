# Esguerra – Tapero Wedding RSVP (Laravel 11)

Wedding website + RSVP para sa **December 23, 2026, 9:30 AM** — Ibaan, Batangas.

## Setup (local)

Kailangan: **PHP 8.2+** (may `sqlite` at `mbstring` extensions) at **Composer**.
Walang Node/npm na kailangan.

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Buksan: <http://127.0.0.1:8000>
Admin: <http://127.0.0.1:8000/admin> (password = `ADMIN_PASSWORD` sa `.env`)

## Saan i-eedit ang content?

`config/wedding.php` — pangalan, venue, entourage, dress code, RSVP limit.
Mga larawan: `public/images/`. Kulay at design: `public/css/wedding.css`.

## Paalala sa deploy

Sa `.env` ng server: `APP_ENV=production`, `APP_DEBUG=false`, tamang `APP_URL`,
at **malakas na `ADMIN_PASSWORD`**. I-point ang web root sa `public/` folder.
I-back-up ang `database/database.sqlite` — nandoon ang lahat ng RSVP.
