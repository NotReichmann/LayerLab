# LayerLab

LayerLab is a responsive 3D-print studio built with Laravel, Blade, CSS, and vanilla JavaScript. It includes a print workspace, searchable model library, printer comparison, print guide, regional pricing, and a database-backed print-quote flow.

## Database setup

The application uses MySQL by default. To use a managed MySQL database, set `DB_URL` to its connection URL in your local environment or deployment platform's secret store. For local MySQL, create a database and set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`. The local MySQL database can be created with:

```sql
CREATE DATABASE layerlab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Run the schema migrations and load the starter model library and regional price catalog:

```sh
php artisan migrate --seed
```

Print quotes are calculated from the selected region's database rates and saved with a price and currency snapshot. The public quote endpoint accepts 1–25 items per request and is rate limited. The current workflow records quote requests; it does not yet connect customers with a provider, accept payments, or place a production print order.

## Run locally

```sh
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
```

If you already have a `.env` file, keep it and set its database values instead of overwriting it. Run `php artisan serve` in another terminal and open the local URL shown by Artisan. The workspace previews ASCII and binary STL files in your browser and keeps the selected source file local. Preview rotation and zoom do not modify mesh geometry; OBJ and 3MF previews are not supported yet. Quote requests save to the configured database, but do not upload models or submit paid print orders.

## Languages and regions

Use the header menus to switch between English, Indonesian, and Spanish, and to choose a region. The region selection updates the currency and indicative prices across the page and quote calculator.

| Region | Currency | Standard PLA estimate | Resin estimate | SLS estimate |
| --- | --- | ---: | ---: | ---: |
| United States | USD | $8.00 | $14.00 | $22.00 |
| Indonesia | IDR | Rp125,000 | Rp220,000 | Rp340,000 |
| European Union | EUR | €7.50 | €13.00 | €20.00 |
| United Kingdom | GBP | £6.50 | £11.50 | £18.00 |
| Singapore | SGD | S$10.90 | S$19.00 | S$30.00 |
| Australia | AUD | A$12.00 | A$21.00 | A$33.00 |

These are illustrative starting estimates, not live service-provider offers. The quote calculator uses the selected database rate and quantity; shipping and taxes are not included. Final pricing should be confirmed with a print provider.
