# Timberloft

In Medellin, Timberloft runs Supplier Manager Auto as the daily book of the garage, from the first quote to the paid invoice.

![Dashboard of Timberloft](docs/screenshots/dashboard.svg)

Supplier Manager Auto is the automotive desk Timberloft runs in Medellin, Colombia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in COP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Timberloft
- Admin at `/admin` with a dashboard that counts every book in COP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `TIMB-0746`
- Three roles: owner, lead, and floor
- Sample rows that name Timberloft and are not the rows of another app
- Chat on the public site
- Colombia profile: COP, IVA 19%, timezone America/Bogota, locale es_CO, address 846 Carrera 70
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Timberloft uses Supplier Manager Auto to keep the day's work in Medellin: the main record, the people who pay, the money in COP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `TIMB-0746`

This copy is seeded for Colombia (COP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Timberloft only.

## Books

### Supplier Manager Auto

Table `b0746_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **External reference** (`external_ref`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Supplier Manager Auto record 1 · Mateo Pereira Timberloft · Timberloft · 4614.00
- Supplier Manager Auto record 2 · Sofia Silva Timberloft · Timberloft · 4638.00
- Supplier Manager Auto record 3 · Camila Pereira Timberloft · Timberloft · 4662.00
- Supplier Manager Auto record 4 · Andre Silva Timberloft · Timberloft · 4686.00

### Accounts · Supplier Manager Auto

Table `b0746_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Location** (`location_name`, string)
- **Handler** (`handler_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Supplier Manager Auto party 1 · Lucia Pereira Timberloft · Timberloft · 4625.00
- Supplier Manager Auto party 2 · Diego Silva Timberloft · Timberloft · 4649.00
- Supplier Manager Auto party 3 · Valentina Pereira Timberloft · Timberloft · 4673.00
- Supplier Manager Auto party 4 · Noah Silva Timberloft · Timberloft · 4697.00

### Money · Timberloft

Table `b0746_cash`.

- **Payer** (`payer_name`, string)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Supplier Manager Auto cash 1 · Isabella Pereira Timberloft · Timberloft · 4636.00
- Supplier Manager Auto cash 2 · Leo Silva Timberloft · Timberloft · 4660.00
- Supplier Manager Auto cash 3 · Maya Pereira Timberloft · Timberloft · 4684.00
- Supplier Manager Auto cash 4 · Owen Silva Timberloft · Timberloft · 4708.00

### Crew · Medellin

Table `b0746_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Supplier Manager Auto crew 1 · Mateo Pereira Timberloft · Timberloft · 4647.00
- Supplier Manager Auto crew 2 · Sofia Silva Timberloft · Timberloft · 4671.00
- Supplier Manager Auto crew 3 · Camila Pereira Timberloft · Timberloft · 4695.00
- Supplier Manager Auto crew 4 · Andre Silva Timberloft · Timberloft · 4719.00

### Suppliers · Supplier Manager Auto

Table `b0746_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Supplier Manager Auto supply 1 · Lucia Pereira Timberloft · Timberloft · 4658.00
- Supplier Manager Auto supply 2 · Diego Silva Timberloft · Timberloft · 4682.00
- Supplier Manager Auto supply 3 · Valentina Pereira Timberloft · Timberloft · 4706.00
- Supplier Manager Auto supply 4 · Noah Silva Timberloft · Timberloft · 4730.00

### Diary · Timberloft

Table `b0746_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Supplier Manager Auto diary 1 · Isabella Pereira Timberloft · Timberloft · 4669.00
- Supplier Manager Auto diary 2 · Leo Silva Timberloft · Timberloft · 4693.00
- Supplier Manager Auto diary 3 · Maya Pereira Timberloft · Timberloft · 4717.00
- Supplier Manager Auto diary 4 · Owen Silva Timberloft · Timberloft · 4741.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Timberloft Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Pereira Timberloft | manager@supplier-manager-auto.test | password | Money, crew, and suppliers |
| Sofia Silva Timberloft | staff@supplier-manager-auto.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Supplier Manager Auto**. The first sample already there is “Supplier Manager Auto record 1 · Mateo Pereira Timberloft · Timberloft”.
3. The lead checks **Money · Timberloft** and marks what was paid.
4. Crew changes go on **Crew · Medellin**. Supplier changes go on **Suppliers · Supplier Manager Auto**.
5. The day closes with a line on **Diary · Timberloft**.
6. Settings is where the owner changes the logo, the Colombia tax, or the COP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Timberloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Timberloft uses it for the desk assistant: draft a reply, summarize **Diary · Timberloft**, or turn a automotive note into a customer message in the language of Colombia.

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

Timberloft uses it when a COP document has to print in the script Medellin actually uses. An invoice prefix `TIMB-0746`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Supplier Manager Auto stay readable in the local script. A post, a knowledge article, or a record title from **Supplier Manager Auto** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Timberloft in Medellin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in COP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Colombia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

