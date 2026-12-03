# Pebbleyard

Staff Scheduler Clinic at Pebbleyard is how a Paris clinic opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Pebbleyard](docs/screenshots/dashboard.svg)

Staff Scheduler Clinic is the healthcare desk Pebbleyard runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pebbleyard
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PEBB-0292`
- Three roles: owner, lead, and floor
- Sample rows that name Pebbleyard and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 392 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pebbleyard uses Staff Scheduler Clinic to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PEBB-0292`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pebbleyard only.

## Books

### Staff Scheduler Clinic

Table `b0292_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Note** (`clinical_note`, text)
- **External reference** (`external_ref`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Staff Scheduler Clinic record 1 · Elena Novak Pebbleyard · Pebbleyard · 788.00
- Staff Scheduler Clinic record 2 · Jonas Vogel Pebbleyard · Pebbleyard · 812.00
- Staff Scheduler Clinic record 3 · Ines Novak Pebbleyard · Pebbleyard · 836.00
- Staff Scheduler Clinic record 4 · Hugo Vogel Pebbleyard · Pebbleyard · 860.00

### Accounts · Staff Scheduler Clinic

Table `b0292_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)

Sample rows already loaded:

- Staff Scheduler Clinic party 1 · Greta Novak Pebbleyard · Pebbleyard · 799.00
- Staff Scheduler Clinic party 2 · Luca Vogel Pebbleyard · Pebbleyard · 823.00
- Staff Scheduler Clinic party 3 · Freya Novak Pebbleyard · Pebbleyard · 847.00
- Staff Scheduler Clinic party 4 · Mateo Vogel Pebbleyard · Pebbleyard · 871.00

### Money · Pebbleyard

Table `b0292_cash`.

- **Currency** (`currency_code`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Staff Scheduler Clinic cash 1 · Clara Novak Pebbleyard · Pebbleyard · 810.00
- Staff Scheduler Clinic cash 2 · Soren Vogel Pebbleyard · Pebbleyard · 834.00
- Staff Scheduler Clinic cash 3 · Petra Novak Pebbleyard · Pebbleyard · 858.00
- Staff Scheduler Clinic cash 4 · Nolan Vogel Pebbleyard · Pebbleyard · 882.00

### Crew · Paris

Table `b0292_crew`.

- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- Staff Scheduler Clinic crew 1 · Elena Novak Pebbleyard · Pebbleyard · 821.00
- Staff Scheduler Clinic crew 2 · Jonas Vogel Pebbleyard · Pebbleyard · 845.00
- Staff Scheduler Clinic crew 3 · Ines Novak Pebbleyard · Pebbleyard · 869.00
- Staff Scheduler Clinic crew 4 · Hugo Vogel Pebbleyard · Pebbleyard · 893.00

### Suppliers · Staff Scheduler Clinic

Table `b0292_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Staff Scheduler Clinic supply 1 · Greta Novak Pebbleyard · Pebbleyard · 832.00
- Staff Scheduler Clinic supply 2 · Luca Vogel Pebbleyard · Pebbleyard · 856.00
- Staff Scheduler Clinic supply 3 · Freya Novak Pebbleyard · Pebbleyard · 880.00
- Staff Scheduler Clinic supply 4 · Mateo Vogel Pebbleyard · Pebbleyard · 904.00

### Diary · Pebbleyard

Table `b0292_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Staff Scheduler Clinic diary 1 · Clara Novak Pebbleyard · Pebbleyard · 843.00
- Staff Scheduler Clinic diary 2 · Soren Vogel Pebbleyard · Pebbleyard · 867.00
- Staff Scheduler Clinic diary 3 · Petra Novak Pebbleyard · Pebbleyard · 891.00
- Staff Scheduler Clinic diary 4 · Nolan Vogel Pebbleyard · Pebbleyard · 915.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pebbleyard Owner | admin@example.com | password | Every book, settings, and users |
| Elena Novak Pebbleyard | manager@staff-scheduler-clinic.test | password | Money, crew, and suppliers |
| Jonas Vogel Pebbleyard | staff@staff-scheduler-clinic.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Staff Scheduler Clinic**. The first sample already there is “Staff Scheduler Clinic record 1 · Elena Novak Pebbleyard · Pebbleyard”.
3. The lead checks **Money · Pebbleyard** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · Staff Scheduler Clinic**.
5. The day closes with a line on **Diary · Pebbleyard**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pebbleyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pebbleyard uses it for the desk assistant: draft a reply, summarize **Diary · Pebbleyard**, or turn a healthcare note into a customer message in the language of France.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Pebbleyard uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `PEBB-0292`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Staff Scheduler Clinic stay readable in the local script. A post, a knowledge article, or a record title from **Staff Scheduler Clinic** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pebbleyard in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for France and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

