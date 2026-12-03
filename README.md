# Silverandco

In Auckland, Silverandco runs Invoice Clinic as the daily book of the clinic, from the first quote to the paid invoice.

![Dashboard of Silverandco](docs/screenshots/dashboard.svg)

Invoice Clinic is the healthcare desk Silverandco runs in Auckland, New Zealand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NZD. Tax is seeded as GST at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Silverandco
- Admin at `/admin` with a dashboard that counts every book in NZD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SILV-0322`
- Three roles: owner, lead, and floor
- Sample rows that name Silverandco and are not the rows of another app
- Chat on the public site
- New Zealand profile: NZD, GST 15%, timezone Pacific/Auckland, locale en_NZ, address 422 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Silverandco uses Invoice Clinic to keep the day's work in Auckland: the main record, the people who pay, the money in NZD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SILV-0322`

This copy is seeded for New Zealand (NZD, GST 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Silverandco only.

## Books

### Invoice Clinic

Table `b0322_record`.

- **Invoice number** (`invoice_no`, string)
- **Bill to** (`bill_to`, string)
- **Due** (`due_on`, date)
- **Paid** (`paid_in_full`, bool)
- **Consent** (`consent_on_file`, bool)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Invoice Clinic record 1 · Elena Novak Silverandco · Silverandco · 1358.00
- Invoice Clinic record 2 · Jonas Vogel Silverandco · Silverandco · 1382.00
- Invoice Clinic record 3 · Ines Novak Silverandco · Silverandco · 1406.00
- Invoice Clinic record 4 · Hugo Vogel Silverandco · Silverandco · 1430.00

### Accounts · Invoice Clinic

Table `b0322_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Customer since** (`since_on`, date)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Invoice Clinic party 1 · Greta Novak Silverandco · Silverandco · 1369.00
- Invoice Clinic party 2 · Luca Vogel Silverandco · Silverandco · 1393.00
- Invoice Clinic party 3 · Freya Novak Silverandco · Silverandco · 1417.00
- Invoice Clinic party 4 · Mateo Vogel Silverandco · Silverandco · 1441.00

### Money · Silverandco

Table `b0322_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Invoice Clinic cash 1 · Clara Novak Silverandco · Silverandco · 1380.00
- Invoice Clinic cash 2 · Soren Vogel Silverandco · Silverandco · 1404.00
- Invoice Clinic cash 3 · Petra Novak Silverandco · Silverandco · 1428.00
- Invoice Clinic cash 4 · Nolan Vogel Silverandco · Silverandco · 1452.00

### Crew · Auckland

Table `b0322_crew`.

- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Invoice Clinic crew 1 · Elena Novak Silverandco · Silverandco · 1391.00
- Invoice Clinic crew 2 · Jonas Vogel Silverandco · Silverandco · 1415.00
- Invoice Clinic crew 3 · Ines Novak Silverandco · Silverandco · 1439.00
- Invoice Clinic crew 4 · Hugo Vogel Silverandco · Silverandco · 1463.00

### Suppliers · Invoice Clinic

Table `b0322_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Invoice Clinic supply 1 · Greta Novak Silverandco · Silverandco · 1402.00
- Invoice Clinic supply 2 · Luca Vogel Silverandco · Silverandco · 1426.00
- Invoice Clinic supply 3 · Freya Novak Silverandco · Silverandco · 1450.00
- Invoice Clinic supply 4 · Mateo Vogel Silverandco · Silverandco · 1474.00

### Diary · Silverandco

Table `b0322_diary`.

- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Time** (`happened_at`, datetime)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Invoice Clinic diary 1 · Clara Novak Silverandco · Silverandco · 1413.00
- Invoice Clinic diary 2 · Soren Vogel Silverandco · Silverandco · 1437.00
- Invoice Clinic diary 3 · Petra Novak Silverandco · Silverandco · 1461.00
- Invoice Clinic diary 4 · Nolan Vogel Silverandco · Silverandco · 1485.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Silverandco Owner | admin@example.com | password | Every book, settings, and users |
| Elena Novak Silverandco | manager@invoice-clinic.test | password | Money, crew, and suppliers |
| Jonas Vogel Silverandco | staff@invoice-clinic.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Invoice Clinic**. The first sample already there is “Invoice Clinic record 1 · Elena Novak Silverandco · Silverandco”.
3. The lead checks **Money · Silverandco** and marks what was paid.
4. Crew changes go on **Crew · Auckland**. Supplier changes go on **Suppliers · Invoice Clinic**.
5. The day closes with a line on **Diary · Silverandco**.
6. Settings is where the owner changes the logo, the New Zealand tax, or the NZD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Silverandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Silverandco uses it for the desk assistant: draft a reply, summarize **Diary · Silverandco**, or turn a healthcare note into a customer message in the language of New Zealand.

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

Silverandco uses it when a NZD document has to print in the script Auckland actually uses. An invoice prefix `SILV-0322`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Invoice Clinic stay readable in the local script. A post, a knowledge article, or a record title from **Invoice Clinic** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Silverandco in Auckland
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in NZD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for New Zealand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

