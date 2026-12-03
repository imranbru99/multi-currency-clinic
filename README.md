# Juniperandco

Juniperandco in Dublin: For healthcare in Dublin, Juniperandco uses Multi Currency Clinic instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Juniperandco](docs/screenshots/dashboard.svg)

Multi Currency Clinic is the healthcare desk Juniperandco runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Juniperandco
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `JUNI-0336`
- Three roles: owner, lead, and floor
- Sample rows that name Juniperandco and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 436 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Juniperandco uses Multi Currency Clinic to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `JUNI-0336`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Juniperandco only.

## Books

### Multi Currency Clinic

Table `b0336_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Channel** (`channel_name`, string)
- **Window end** (`window_end`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Multi Currency Clinic record 1 · Elena Rossi Juniperandco · Juniperandco · 1624.00
- Multi Currency Clinic record 2 · Jonas Berg Juniperandco · Juniperandco · 1648.00
- Multi Currency Clinic record 3 · Ines Rossi Juniperandco · Juniperandco · 1672.00
- Multi Currency Clinic record 4 · Hugo Berg Juniperandco · Juniperandco · 1696.00

### Accounts · Multi Currency Clinic

Table `b0336_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Consent** (`consent_on_file`, bool)
- **Patient note** (`patient_note`, text)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Multi Currency Clinic party 1 · Greta Rossi Juniperandco · Juniperandco · 1635.00
- Multi Currency Clinic party 2 · Luca Berg Juniperandco · Juniperandco · 1659.00
- Multi Currency Clinic party 3 · Freya Rossi Juniperandco · Juniperandco · 1683.00
- Multi Currency Clinic party 4 · Mateo Berg Juniperandco · Juniperandco · 1707.00

### Money · Juniperandco

Table `b0336_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Multi Currency Clinic cash 1 · Clara Rossi Juniperandco · Juniperandco · 1646.00
- Multi Currency Clinic cash 2 · Soren Berg Juniperandco · Juniperandco · 1670.00
- Multi Currency Clinic cash 3 · Petra Rossi Juniperandco · Juniperandco · 1694.00
- Multi Currency Clinic cash 4 · Nolan Berg Juniperandco · Juniperandco · 1718.00

### Crew · Dublin

Table `b0336_crew`.

- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Multi Currency Clinic crew 1 · Elena Rossi Juniperandco · Juniperandco · 1657.00
- Multi Currency Clinic crew 2 · Jonas Berg Juniperandco · Juniperandco · 1681.00
- Multi Currency Clinic crew 3 · Ines Rossi Juniperandco · Juniperandco · 1705.00
- Multi Currency Clinic crew 4 · Hugo Berg Juniperandco · Juniperandco · 1729.00

### Suppliers · Multi Currency Clinic

Table `b0336_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Multi Currency Clinic supply 1 · Greta Rossi Juniperandco · Juniperandco · 1668.00
- Multi Currency Clinic supply 2 · Luca Berg Juniperandco · Juniperandco · 1692.00
- Multi Currency Clinic supply 3 · Freya Rossi Juniperandco · Juniperandco · 1716.00
- Multi Currency Clinic supply 4 · Mateo Berg Juniperandco · Juniperandco · 1740.00

### Diary · Juniperandco

Table `b0336_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Multi Currency Clinic diary 1 · Clara Rossi Juniperandco · Juniperandco · 1679.00
- Multi Currency Clinic diary 2 · Soren Berg Juniperandco · Juniperandco · 1703.00
- Multi Currency Clinic diary 3 · Petra Rossi Juniperandco · Juniperandco · 1727.00
- Multi Currency Clinic diary 4 · Nolan Berg Juniperandco · Juniperandco · 1751.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Juniperandco Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Juniperandco | manager@multi-currency-clinic.test | password | Money, crew, and suppliers |
| Jonas Berg Juniperandco | staff@multi-currency-clinic.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Multi Currency Clinic**. The first sample already there is “Multi Currency Clinic record 1 · Elena Rossi Juniperandco · Juniperandco”.
3. The lead checks **Money · Juniperandco** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Multi Currency Clinic**.
5. The day closes with a line on **Diary · Juniperandco**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Juniperandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Juniperandco uses it for the desk assistant: draft a reply, summarize **Diary · Juniperandco**, or turn a healthcare note into a customer message in the language of Ireland.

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

Juniperandco uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `JUNI-0336`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Multi Currency Clinic stay readable in the local script. A post, a knowledge article, or a record title from **Multi Currency Clinic** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Juniperandco in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ireland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

