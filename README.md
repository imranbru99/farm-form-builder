# Beaconpost

For agriculture in Oslo, Beaconpost uses Farm Form Builder instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Beaconpost](docs/screenshots/dashboard.svg)

Farm Form Builder is the agriculture desk Beaconpost runs in Oslo, Norway. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NOK. Tax is seeded as MVA at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Beaconpost
- Admin at `/admin` with a dashboard that counts every book in NOK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BEAC-0528`
- Three roles: owner, lead, and floor
- Sample rows that name Beaconpost and are not the rows of another app
- Chat on the public site
- Norway profile: NOK, MVA 25%, timezone Europe/Oslo, locale nb_NO, address 628 Karl Johans gate
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Beaconpost uses Farm Form Builder to keep the day's work in Oslo: the main record, the people who pay, the money in NOK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BEAC-0528`

This copy is seeded for Norway (NOK, MVA 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Beaconpost only.

## Books

### Farm Form Builder

Table `b0528_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Irrigated** (`irrigated`, bool)
- **External reference** (`external_ref`, string)
- **Renewal** (`renewal_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Farm Form Builder record 1 · Elena Lind Beaconpost · Beaconpost · 472.00
- Farm Form Builder record 2 · Jonas Keller Beaconpost · Beaconpost · 496.00
- Farm Form Builder record 3 · Ines Lind Beaconpost · Beaconpost · 520.00
- Farm Form Builder record 4 · Hugo Keller Beaconpost · Beaconpost · 544.00

### Accounts · Farm Form Builder

Table `b0528_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Account note** (`account_note`, text)
- **Reference** (`reference_code`, string)
- **Handler** (`handler_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Farm Form Builder party 1 · Greta Lind Beaconpost · Beaconpost · 483.00
- Farm Form Builder party 2 · Luca Keller Beaconpost · Beaconpost · 507.00
- Farm Form Builder party 3 · Freya Lind Beaconpost · Beaconpost · 531.00
- Farm Form Builder party 4 · Mateo Keller Beaconpost · Beaconpost · 555.00

### Money · Beaconpost

Table `b0528_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Farm Form Builder cash 1 · Clara Lind Beaconpost · Beaconpost · 494.00
- Farm Form Builder cash 2 · Soren Keller Beaconpost · Beaconpost · 518.00
- Farm Form Builder cash 3 · Petra Lind Beaconpost · Beaconpost · 542.00
- Farm Form Builder cash 4 · Nolan Keller Beaconpost · Beaconpost · 566.00

### Crew · Oslo

Table `b0528_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Farm Form Builder crew 1 · Elena Lind Beaconpost · Beaconpost · 505.00
- Farm Form Builder crew 2 · Jonas Keller Beaconpost · Beaconpost · 529.00
- Farm Form Builder crew 3 · Ines Lind Beaconpost · Beaconpost · 553.00
- Farm Form Builder crew 4 · Hugo Keller Beaconpost · Beaconpost · 577.00

### Suppliers · Farm Form Builder

Table `b0528_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Farm Form Builder supply 1 · Greta Lind Beaconpost · Beaconpost · 516.00
- Farm Form Builder supply 2 · Luca Keller Beaconpost · Beaconpost · 540.00
- Farm Form Builder supply 3 · Freya Lind Beaconpost · Beaconpost · 564.00
- Farm Form Builder supply 4 · Mateo Keller Beaconpost · Beaconpost · 588.00

### Diary · Beaconpost

Table `b0528_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Farm Form Builder diary 1 · Clara Lind Beaconpost · Beaconpost · 527.00
- Farm Form Builder diary 2 · Soren Keller Beaconpost · Beaconpost · 551.00
- Farm Form Builder diary 3 · Petra Lind Beaconpost · Beaconpost · 575.00
- Farm Form Builder diary 4 · Nolan Keller Beaconpost · Beaconpost · 599.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Beaconpost Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Beaconpost | manager@farm-form-builder.test | password | Money, crew, and suppliers |
| Jonas Keller Beaconpost | staff@farm-form-builder.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Form Builder**. The first sample already there is “Farm Form Builder record 1 · Elena Lind Beaconpost · Beaconpost”.
3. The lead checks **Money · Beaconpost** and marks what was paid.
4. Crew changes go on **Crew · Oslo**. Supplier changes go on **Suppliers · Farm Form Builder**.
5. The day closes with a line on **Diary · Beaconpost**.
6. Settings is where the owner changes the logo, the Norway tax, or the NOK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Beaconpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Beaconpost uses it for the desk assistant: draft a reply, summarize **Diary · Beaconpost**, or turn a agriculture note into a customer message in the language of Norway.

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

Beaconpost uses it when a NOK document has to print in the script Oslo actually uses. An invoice prefix `BEAC-0528`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Form Builder stay readable in the local script. A post, a knowledge article, or a record title from **Farm Form Builder** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Beaconpost in Oslo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in NOK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Norway and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

