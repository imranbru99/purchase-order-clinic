# Brightandco

In Nairobi, Brightandco runs Purchase Order Clinic as the daily book of the clinic, from the first quote to the paid invoice.

![Dashboard of Brightandco](docs/screenshots/dashboard.svg)

Purchase Order Clinic is the healthcare desk Brightandco runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Brightandco
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BRIG-0306`
- Three roles: owner, lead, and floor
- Sample rows that name Brightandco and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 406 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Brightandco uses Purchase Order Clinic to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BRIG-0306`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Brightandco only.

## Books

### Purchase Order Clinic

Table `b0306_record`.

- **Purchase order number** (`po_number`, string)
- **Vendor** (`vendor_name`, string)
- **Needed by** (`needed_by`, date)
- **Quantity** (`quantity_count`, int)
- **Handler** (`handler_name`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Purchase Order Clinic record 1 · Amara Mwangi Brightandco · Brightandco · 1054.00
- Purchase Order Clinic record 2 · Chika Okeke Brightandco · Brightandco · 1078.00
- Purchase Order Clinic record 3 · Kwame Mwangi Brightandco · Brightandco · 1102.00
- Purchase Order Clinic record 4 · Amina Okeke Brightandco · Brightandco · 1126.00

### Accounts · Purchase Order Clinic

Table `b0306_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Channel** (`channel_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Purchase Order Clinic party 1 · Jelani Mwangi Brightandco · Brightandco · 1065.00
- Purchase Order Clinic party 2 · Zuri Okeke Brightandco · Brightandco · 1089.00
- Purchase Order Clinic party 3 · Kofi Mwangi Brightandco · Brightandco · 1113.00
- Purchase Order Clinic party 4 · Ayo Okeke Brightandco · Brightandco · 1137.00

### Money · Brightandco

Table `b0306_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Purchase Order Clinic cash 1 · Imani Mwangi Brightandco · Brightandco · 1076.00
- Purchase Order Clinic cash 2 · Thabo Okeke Brightandco · Brightandco · 1100.00
- Purchase Order Clinic cash 3 · Nia Mwangi Brightandco · Brightandco · 1124.00
- Purchase Order Clinic cash 4 · Sefu Okeke Brightandco · Brightandco · 1148.00

### Crew · Nairobi

Table `b0306_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Purchase Order Clinic crew 1 · Amara Mwangi Brightandco · Brightandco · 1087.00
- Purchase Order Clinic crew 2 · Chika Okeke Brightandco · Brightandco · 1111.00
- Purchase Order Clinic crew 3 · Kwame Mwangi Brightandco · Brightandco · 1135.00
- Purchase Order Clinic crew 4 · Amina Okeke Brightandco · Brightandco · 1159.00

### Suppliers · Purchase Order Clinic

Table `b0306_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Purchase Order Clinic supply 1 · Jelani Mwangi Brightandco · Brightandco · 1098.00
- Purchase Order Clinic supply 2 · Zuri Okeke Brightandco · Brightandco · 1122.00
- Purchase Order Clinic supply 3 · Kofi Mwangi Brightandco · Brightandco · 1146.00
- Purchase Order Clinic supply 4 · Ayo Okeke Brightandco · Brightandco · 1170.00

### Diary · Brightandco

Table `b0306_diary`.

- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Purchase Order Clinic diary 1 · Imani Mwangi Brightandco · Brightandco · 1109.00
- Purchase Order Clinic diary 2 · Thabo Okeke Brightandco · Brightandco · 1133.00
- Purchase Order Clinic diary 3 · Nia Mwangi Brightandco · Brightandco · 1157.00
- Purchase Order Clinic diary 4 · Sefu Okeke Brightandco · Brightandco · 1181.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Brightandco Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mwangi Brightandco | manager@purchase-order-clinic.test | password | Money, crew, and suppliers |
| Chika Okeke Brightandco | staff@purchase-order-clinic.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Purchase Order Clinic**. The first sample already there is “Purchase Order Clinic record 1 · Amara Mwangi Brightandco · Brightandco”.
3. The lead checks **Money · Brightandco** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Purchase Order Clinic**.
5. The day closes with a line on **Diary · Brightandco**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Brightandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Brightandco uses it for the desk assistant: draft a reply, summarize **Diary · Brightandco**, or turn a healthcare note into a customer message in the language of Kenya.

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

Brightandco uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `BRIG-0306`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Purchase Order Clinic stay readable in the local script. A post, a knowledge article, or a record title from **Purchase Order Clinic** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Brightandco in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in KES
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Kenya and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

