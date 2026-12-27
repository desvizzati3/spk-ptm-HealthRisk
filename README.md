# HealthRisk

A decision support system that estimates a person's risk of four non-communicable diseases (diabetes, hypertension, heart disease, and stroke) from their lifestyle habits, using **Fuzzy AHP** weights.

Built as my final-year thesis.

![HealthRisk landing page](docs/screenshots/landing.webp)

## How it works

1. **Answer 4 questions** about the past week: diet, physical activity, smoking, and alcohol. Each answer is scored 1 (lowest risk) to 5 (highest risk). No sign-up needed.
2. **Each disease has its own weights** for the four habits, derived with Fuzzy AHP (Buckley's method).
3. **The risk score** for each disease is the weighted sum of the answers, converted to a percentage:

   ```
   V = Σ (score × weight)
   Risk % = (V − 1) / 4 × 100
   ```

4. **The result page** ranks all four diseases, highest risk first, with a risk level. It is clearly marked as a prediction, not a medical diagnosis.

| Questionnaire | Results |
|---|---|
| ![Questionnaire](docs/screenshots/questionnaire.webp) | ![Results](docs/screenshots/results.webp) |

## Features

**Public**
- Four-question lifestyle questionnaire, one question at a time
- Ranked risk result for four diseases

**Admin area**
- Dashboard
- View result data, export to CSV or PDF, and delete records
- Manage the Fuzzy AHP weights for each disease
- Activity log
- Two roles: **admin** and **superadmin** (the superadmin also manages admin accounts)
- `php artisan hasil:delete-old` removes results older than 90 days

## System design

![Use case diagram](docs/screenshots/use-case-diagram.webp)

## Tech stack

- Laravel 12 (PHP 8.2)
- MySQL
- Blade + Tailwind CSS 4, built with Vite

## Run it locally

Requirements: PHP 8.2+, Composer, Node.js, and MySQL.

```bash
git clone https://github.com/desvizzati3/spk-ptm-HealthRisk.git
cd spk-ptm-HealthRisk

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Create a MySQL database named `spk_ptm` (or change `DB_DATABASE` in `.env`), then:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Open http://127.0.0.1:8000. The admin area is at `/admin/login`.

The seeder creates a superadmin and an admin account and fills in the Fuzzy AHP weights. Set `SEED_SUPERADMIN_PASSWORD` and `SEED_ADMIN_PASSWORD` in `.env` before seeding; if they are empty, a random password is generated and printed once in the console.

## Disclaimer

HealthRisk gives a lifestyle-based risk estimate for educational purposes. It is not a medical diagnosis.
