# Pebbledesk

Kathmandu is where Pebbledesk put Restaurant KPI. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Pebbledesk](docs/screenshots/dashboard.svg)

Restaurant KPI is the restaurant desk Pebbledesk runs in Kathmandu, Nepal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NPR. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pebbledesk
- Admin at `/admin` with a dashboard that counts every book in NPR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PEBB-0142`
- Three roles: owner, lead, and floor
- Sample rows that name Pebbledesk and are not the rows of another app
- Chat on the public site
- Nepal profile: NPR, VAT 13%, timezone Asia/Kathmandu, locale ne_NP, address 242 Durbar Marg
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pebbledesk uses Restaurant KPI to keep the day's work in Kathmandu: the main record, the people who pay, the money in NPR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PEBB-0142`

This copy is seeded for Nepal (NPR, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pebbledesk only.

## Books

### Restaurant KPI

Table `b0142_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Course** (`course_name`, string)
- **Bill** (`bill_total`, decimal)
- **Owner** (`owner_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Restaurant KPI record 1 · Amina Hossain Pebbledesk · Pebbledesk · 2738.00
- Restaurant KPI record 2 · Yusuf Sultana Pebbledesk · Pebbledesk · 2762.00
- Restaurant KPI record 3 · Noor Hossain Pebbledesk · Pebbledesk · 2786.00
- Restaurant KPI record 4 · Farid Sultana Pebbledesk · Pebbledesk · 2810.00

### Accounts · Restaurant KPI

Table `b0142_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Renewal** (`renewal_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Restaurant KPI party 1 · Hana Hossain Pebbledesk · Pebbledesk · 2749.00
- Restaurant KPI party 2 · Imran Sultana Pebbledesk · Pebbledesk · 2773.00
- Restaurant KPI party 3 · Sadia Hossain Pebbledesk · Pebbledesk · 2797.00
- Restaurant KPI party 4 · Rahim Sultana Pebbledesk · Pebbledesk · 2821.00

### Money · Pebbledesk

Table `b0142_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Restaurant KPI cash 1 · Lamia Hossain Pebbledesk · Pebbledesk · 2760.00
- Restaurant KPI cash 2 · Kabir Sultana Pebbledesk · Pebbledesk · 2784.00
- Restaurant KPI cash 3 · Nusrat Hossain Pebbledesk · Pebbledesk · 2808.00
- Restaurant KPI cash 4 · Tariq Sultana Pebbledesk · Pebbledesk · 2832.00

### Crew · Kathmandu

Table `b0142_crew`.

- **Person** (`crew_name`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Restaurant KPI crew 1 · Amina Hossain Pebbledesk · Pebbledesk · 2771.00
- Restaurant KPI crew 2 · Yusuf Sultana Pebbledesk · Pebbledesk · 2795.00
- Restaurant KPI crew 3 · Noor Hossain Pebbledesk · Pebbledesk · 2819.00
- Restaurant KPI crew 4 · Farid Sultana Pebbledesk · Pebbledesk · 2843.00

### Suppliers · Restaurant KPI

Table `b0142_supply`.

- **Supplier** (`supplier_name`, string)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Restaurant KPI supply 1 · Hana Hossain Pebbledesk · Pebbledesk · 2782.00
- Restaurant KPI supply 2 · Imran Sultana Pebbledesk · Pebbledesk · 2806.00
- Restaurant KPI supply 3 · Sadia Hossain Pebbledesk · Pebbledesk · 2830.00
- Restaurant KPI supply 4 · Rahim Sultana Pebbledesk · Pebbledesk · 2854.00

### Diary · Pebbledesk

Table `b0142_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Restaurant KPI diary 1 · Lamia Hossain Pebbledesk · Pebbledesk · 2793.00
- Restaurant KPI diary 2 · Kabir Sultana Pebbledesk · Pebbledesk · 2817.00
- Restaurant KPI diary 3 · Nusrat Hossain Pebbledesk · Pebbledesk · 2841.00
- Restaurant KPI diary 4 · Tariq Sultana Pebbledesk · Pebbledesk · 2865.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pebbledesk Owner | admin@example.com | password | Every book, settings, and users |
| Amina Hossain Pebbledesk | manager@restaurant-kpi.test | password | Money, crew, and suppliers |
| Yusuf Sultana Pebbledesk | staff@restaurant-kpi.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Restaurant KPI**. The first sample already there is “Restaurant KPI record 1 · Amina Hossain Pebbledesk · Pebbledesk”.
3. The lead checks **Money · Pebbledesk** and marks what was paid.
4. Crew changes go on **Crew · Kathmandu**. Supplier changes go on **Suppliers · Restaurant KPI**.
5. The day closes with a line on **Diary · Pebbledesk**.
6. Settings is where the owner changes the logo, the Nepal tax, or the NPR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pebbledesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pebbledesk uses it for the desk assistant: draft a reply, summarize **Diary · Pebbledesk**, or turn a restaurant note into a customer message in the language of Nepal.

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

Pebbledesk uses it when a NPR document has to print in the script Kathmandu actually uses. An invoice prefix `PEBB-0142`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Restaurant KPI stay readable in the local script. A post, a knowledge article, or a record title from **Restaurant KPI** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pebbledesk in Kathmandu
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in NPR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nepal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

