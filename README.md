# The Green Basket

The Green Basket is a Laravel marketplace MVP for connecting buyers with local
farmers, producers, and independent sellers. Sellers register a digital stall,
submit products for the catalog, and manage fulfillment. Buyers can discover
approved stalls, maintain a browser-based basket, and place orders. Admins
approve stalls and monitor marketplace activity.

## Stack

- Laravel 12 / PHP 8.2+
- Blade views with lightweight browser JavaScript
- SQLite for local development (PostgreSQL/MySQL can be configured through `.env`)
- Vite for the application asset build

## MVP modules

- Role-aware buyer, seller, and admin authentication
- Seller stall registration and admin approval/rejection
- Approved-stall product catalog with search, category, price, and sort filters
- Seller product creation, listing, deletion, stock, units, categories, and images
- Browser basket with quantity aggregation and transactional checkout
- One order per seller stall, stock validation/decrement, buyer order history
- Seller order status management and stock restoration on cancellation
- Admin statistics, pending approvals, and recent activity

## Local setup

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

The seeded development accounts use the password `password`:

| Role | Email |
|---|---|
| Buyer | `buyer@example.com` |
| Seller | `seller@example.com` |
| Admin | `admin@example.com` |

Change or remove these accounts before deploying. Product image uploads use the
public filesystem, so run `php artisan storage:link` when developing with local
uploads.

## Verification

```bash
php artisan test
npm run build
```

The browser basket is intentionally stored in local storage for this MVP. The
checkout endpoint remains authoritative: it rechecks product availability and
stock inside a database transaction before creating orders.
