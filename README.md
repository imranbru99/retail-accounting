# Orchardlane

Retail Accounting is the operating desk Orchardlane uses in Jakarta for retail work: customers, stock, money, and the people on the shop.

![Dashboard of Orchardlane](docs/screenshots/dashboard.svg)

Retail Accounting is the retail desk Orchardlane runs in Jakarta, Indonesia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in IDR. Tax is seeded as PPN at 11%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Orchardlane
- Admin at `/admin` with a dashboard that counts every book in IDR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ORCH-0041`
- Three roles: owner, lead, and floor
- Sample rows that name Orchardlane and are not the rows of another app
- Chat on the public site
- Indonesia profile: IDR, PPN 11%, timezone Asia/Jakarta, locale id_ID, address 141 Jalan Sudirman
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Orchardlane uses Retail Accounting to keep the day's work in Jakarta: the main record, the people who pay, the money in IDR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, PPN, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ORCH-0041`

This copy is seeded for Indonesia (IDR, PPN 11%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Orchardlane only.

## Books

### Retail Accounting

Table `b0041_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Sold on** (`sold_on`, date)
- **Location** (`location_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Retail Accounting record 1 · Hana Sato · Orchardlane · 819.00
- Retail Accounting record 2 · Kenji Suzuki · Orchardlane · 843.00
- Retail Accounting record 3 · Mei Sato · Orchardlane · 867.00
- Retail Accounting record 4 · Sora Suzuki · Orchardlane · 891.00

### Accounts · Retail Accounting

Table `b0041_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Opened** (`opened_on`, date)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Retail Accounting party 1 · Minh Sato · Orchardlane · 830.00
- Retail Accounting party 2 · Aya Suzuki · Orchardlane · 854.00
- Retail Accounting party 3 · Wei Sato · Orchardlane · 878.00
- Retail Accounting party 4 · Haruto Suzuki · Orchardlane · 902.00

### Money · Orchardlane

Table `b0041_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Retail Accounting cash 1 · Linh Sato · Orchardlane · 841.00
- Retail Accounting cash 2 · Jiwoo Suzuki · Orchardlane · 865.00
- Retail Accounting cash 3 · An Sato · Orchardlane · 889.00
- Retail Accounting cash 4 · Riku Suzuki · Orchardlane · 913.00

### Crew · Jakarta

Table `b0041_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)

Sample rows already loaded:

- Retail Accounting crew 1 · Hana Sato Orchardlane · Orchardlane · 852.00
- Retail Accounting crew 2 · Kenji Suzuki Orchardlane · Orchardlane · 876.00
- Retail Accounting crew 3 · Mei Sato Orchardlane · Orchardlane · 900.00
- Retail Accounting crew 4 · Sora Suzuki Orchardlane · Orchardlane · 924.00

### Suppliers · Retail Accounting

Table `b0041_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Retail Accounting supply 1 · Minh Sato Orchardlane · Orchardlane · 863.00
- Retail Accounting supply 2 · Aya Suzuki Orchardlane · Orchardlane · 887.00
- Retail Accounting supply 3 · Wei Sato Orchardlane · Orchardlane · 911.00
- Retail Accounting supply 4 · Haruto Suzuki Orchardlane · Orchardlane · 935.00

### Diary · Orchardlane

Table `b0041_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Retail Accounting diary 1 · Linh Sato Orchardlane · Orchardlane · 874.00
- Retail Accounting diary 2 · Jiwoo Suzuki Orchardlane · Orchardlane · 898.00
- Retail Accounting diary 3 · An Sato Orchardlane · Orchardlane · 922.00
- Retail Accounting diary 4 · Riku Suzuki Orchardlane · Orchardlane · 946.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Orchardlane Owner | admin@example.com | password | Every book, settings, and users |
| Hana Sato Orchardlane | manager@retail-accounting.test | password | Money, crew, and suppliers |
| Kenji Suzuki Orchardlane | staff@retail-accounting.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Accounting**. The first sample already there is “Retail Accounting record 1 · Hana Sato · Orchardlane”.
3. The lead checks **Money · Orchardlane** and marks what was paid.
4. Crew changes go on **Crew · Jakarta**. Supplier changes go on **Suppliers · Retail Accounting**.
5. The day closes with a line on **Diary · Orchardlane**.
6. Settings is where the owner changes the logo, the Indonesia tax, or the IDR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Orchardlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Orchardlane uses it for the desk assistant: draft a reply, summarize **Diary · Orchardlane**, or turn a retail note into a customer message in the language of Indonesia.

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

Orchardlane uses it when a IDR document has to print in the script Jakarta actually uses. An invoice prefix `ORCH-0041`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Accounting stay readable in the local script. A post, a knowledge article, or a record title from **Retail Accounting** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Orchardlane in Jakarta
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in IDR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Indonesia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

