# Silverforge

Taipei is where Silverforge put Job Costing App. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Silverforge](docs/screenshots/dashboard.svg)

Job Costing App is the construction desk Silverforge runs in Taipei, Taiwan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TWD. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Silverforge
- Admin at `/admin` with a dashboard that counts every book in TWD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SILV-0222`
- Three roles: owner, lead, and floor
- Sample rows that name Silverforge and are not the rows of another app
- Chat on the public site
- Taiwan profile: TWD, VAT 5%, timezone Asia/Taipei, locale zh_TW, address 322 Zhongxiao East Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Silverforge uses Job Costing App to keep the day's work in Taipei: the main record, the people who pay, the money in TWD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SILV-0222`

This copy is seeded for Taiwan (TWD, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Silverforge only.

## Books

### Job Costing App

Table `b0222_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Percent done** (`percent_done`, int)
- **Due** (`due_on`, date)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Job Costing App record 1 · Hana Nguyen Silverforge · Silverforge · 4258.00
- Job Costing App record 2 · Kenji Tran Silverforge · Silverforge · 4282.00
- Job Costing App record 3 · Mei Nguyen Silverforge · Silverforge · 4306.00
- Job Costing App record 4 · Sora Tran Silverforge · Silverforge · 4330.00

### Accounts · Job Costing App

Table `b0222_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Job Costing App party 1 · Minh Nguyen Silverforge · Silverforge · 4269.00
- Job Costing App party 2 · Aya Tran Silverforge · Silverforge · 4293.00
- Job Costing App party 3 · Wei Nguyen Silverforge · Silverforge · 4317.00
- Job Costing App party 4 · Haruto Tran Silverforge · Silverforge · 4341.00

### Money · Silverforge

Table `b0222_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Job Costing App cash 1 · Linh Nguyen Silverforge · Silverforge · 4280.00
- Job Costing App cash 2 · Jiwoo Tran Silverforge · Silverforge · 4304.00
- Job Costing App cash 3 · An Nguyen Silverforge · Silverforge · 4328.00
- Job Costing App cash 4 · Riku Tran Silverforge · Silverforge · 4352.00

### Crew · Taipei

Table `b0222_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Job Costing App crew 1 · Hana Nguyen Silverforge · Silverforge · 4291.00
- Job Costing App crew 2 · Kenji Tran Silverforge · Silverforge · 4315.00
- Job Costing App crew 3 · Mei Nguyen Silverforge · Silverforge · 4339.00
- Job Costing App crew 4 · Sora Tran Silverforge · Silverforge · 4363.00

### Suppliers · Job Costing App

Table `b0222_supply`.

- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Job Costing App supply 1 · Minh Nguyen Silverforge · Silverforge · 4302.00
- Job Costing App supply 2 · Aya Tran Silverforge · Silverforge · 4326.00
- Job Costing App supply 3 · Wei Nguyen Silverforge · Silverforge · 4350.00
- Job Costing App supply 4 · Haruto Tran Silverforge · Silverforge · 4374.00

### Diary · Silverforge

Table `b0222_diary`.

- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Job Costing App diary 1 · Linh Nguyen Silverforge · Silverforge · 4313.00
- Job Costing App diary 2 · Jiwoo Tran Silverforge · Silverforge · 4337.00
- Job Costing App diary 3 · An Nguyen Silverforge · Silverforge · 4361.00
- Job Costing App diary 4 · Riku Tran Silverforge · Silverforge · 4385.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Silverforge Owner | admin@example.com | password | Every book, settings, and users |
| Hana Nguyen Silverforge | manager@job-costing-app.test | password | Money, crew, and suppliers |
| Kenji Tran Silverforge | staff@job-costing-app.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Job Costing App**. The first sample already there is “Job Costing App record 1 · Hana Nguyen Silverforge · Silverforge”.
3. The lead checks **Money · Silverforge** and marks what was paid.
4. Crew changes go on **Crew · Taipei**. Supplier changes go on **Suppliers · Job Costing App**.
5. The day closes with a line on **Diary · Silverforge**.
6. Settings is where the owner changes the logo, the Taiwan tax, or the TWD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Silverforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Silverforge uses it for the desk assistant: draft a reply, summarize **Diary · Silverforge**, or turn a construction note into a customer message in the language of Taiwan.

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

Silverforge uses it when a TWD document has to print in the script Taipei actually uses. An invoice prefix `SILV-0222`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Job Costing App stay readable in the local script. A post, a knowledge article, or a record title from **Job Costing App** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Silverforge in Taipei
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in TWD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Taiwan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

