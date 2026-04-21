# Axon Technical Task

Laravel app that lists phone numbers from the provided SQLite dataset, categorizes them by country, validates them using the required regex rules, and supports server-side filtering + pagination.

## Quick Start

```bash
composer install
npm install
php artisan migrate --seed
npm run dev
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Notes

- Main UI: `/`
- API: `GET /api/phone-numbers`
- Filters: `country`, `state`, `page`, `per_page`
- Source DB: `database/axon-sample.db`

If SQLite driver is missing, enable `pdo_sqlite` and `sqlite3` in `php.ini`.
