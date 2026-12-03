# Hearthpost

Cairo is where Hearthpost put Audit Log Farm. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Hearthpost](docs/screenshots/dashboard.svg)

Audit Log Farm is the agriculture desk Hearthpost runs in Cairo, Egypt. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EGP. Tax is seeded as VAT at 14%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Hearthpost
- Admin at `/admin` with a dashboard that counts every book in EGP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HEAR-0534`
- Three roles: owner, lead, and floor
- Sample rows that name Hearthpost and are not the rows of another app
- Chat on the public site
- Egypt profile: EGP, VAT 14%, timezone Africa/Cairo, locale ar_EG, address 634 Talaat Harb
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Hearthpost uses Audit Log Farm to keep the day's work in Cairo: the main record, the people who pay, the money in EGP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HEAR-0534`

This copy is seeded for Egypt (EGP, VAT 14%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Hearthpost only.

## Books

### Audit Log Farm

Table `b0534_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Field note** (`field_note`, text)
- **Reference** (`reference_code`, string)
- **Quantity** (`quantity_count`, int)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Audit Log Farm record 1 · Omar Hassan Hearthpost · Hearthpost · 586.00
- Audit Log Farm record 2 · Layla Aziz Hearthpost · Hearthpost · 610.00
- Audit Log Farm record 3 · Hassan Hassan Hearthpost · Hearthpost · 634.00
- Audit Log Farm record 4 · Yara Aziz Hearthpost · Hearthpost · 658.00

### Accounts · Audit Log Farm

Table `b0534_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Account note** (`account_note`, text)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Audit Log Farm party 1 · Karim Hassan Hearthpost · Hearthpost · 597.00
- Audit Log Farm party 2 · Hiba Aziz Hearthpost · Hearthpost · 621.00
- Audit Log Farm party 3 · Samir Hassan Hearthpost · Hearthpost · 645.00
- Audit Log Farm party 4 · Dina Aziz Hearthpost · Hearthpost · 669.00

### Money · Hearthpost

Table `b0534_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Audit Log Farm cash 1 · Rashid Hassan Hearthpost · Hearthpost · 608.00
- Audit Log Farm cash 2 · Salma Aziz Hearthpost · Hearthpost · 632.00
- Audit Log Farm cash 3 · Farid Hassan Hearthpost · Hearthpost · 656.00
- Audit Log Farm cash 4 · Amira Aziz Hearthpost · Hearthpost · 680.00

### Crew · Cairo

Table `b0534_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Audit Log Farm crew 1 · Omar Hassan Hearthpost · Hearthpost · 619.00
- Audit Log Farm crew 2 · Layla Aziz Hearthpost · Hearthpost · 643.00
- Audit Log Farm crew 3 · Hassan Hassan Hearthpost · Hearthpost · 667.00
- Audit Log Farm crew 4 · Yara Aziz Hearthpost · Hearthpost · 691.00

### Suppliers · Audit Log Farm

Table `b0534_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Audit Log Farm supply 1 · Karim Hassan Hearthpost · Hearthpost · 630.00
- Audit Log Farm supply 2 · Hiba Aziz Hearthpost · Hearthpost · 654.00
- Audit Log Farm supply 3 · Samir Hassan Hearthpost · Hearthpost · 678.00
- Audit Log Farm supply 4 · Dina Aziz Hearthpost · Hearthpost · 702.00

### Diary · Hearthpost

Table `b0534_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Audit Log Farm diary 1 · Rashid Hassan Hearthpost · Hearthpost · 641.00
- Audit Log Farm diary 2 · Salma Aziz Hearthpost · Hearthpost · 665.00
- Audit Log Farm diary 3 · Farid Hassan Hearthpost · Hearthpost · 689.00
- Audit Log Farm diary 4 · Amira Aziz Hearthpost · Hearthpost · 713.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Hearthpost Owner | admin@example.com | password | Every book, settings, and users |
| Omar Hassan Hearthpost | manager@audit-log-farm.test | password | Money, crew, and suppliers |
| Layla Aziz Hearthpost | staff@audit-log-farm.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Audit Log Farm**. The first sample already there is “Audit Log Farm record 1 · Omar Hassan Hearthpost · Hearthpost”.
3. The lead checks **Money · Hearthpost** and marks what was paid.
4. Crew changes go on **Crew · Cairo**. Supplier changes go on **Suppliers · Audit Log Farm**.
5. The day closes with a line on **Diary · Hearthpost**.
6. Settings is where the owner changes the logo, the Egypt tax, or the EGP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Hearthpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Hearthpost uses it for the desk assistant: draft a reply, summarize **Diary · Hearthpost**, or turn a agriculture note into a customer message in the language of Egypt.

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

Hearthpost uses it when a EGP document has to print in the script Cairo actually uses. An invoice prefix `HEAR-0534`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Audit Log Farm stay readable in the local script. A post, a knowledge article, or a record title from **Audit Log Farm** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Hearthpost in Cairo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in EGP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Egypt and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

