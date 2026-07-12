# NextCart

A multi-vendor e-commerce platform built with core PHP and MySQL. Four separate portals — customer, seller, delivery, and admin — run against one shared database and one shared connection file.

## Roles / Portals

| Portal | Path | Purpose |
|---|---|---|
| Customer | `/customer` | Browse products, cart, checkout, orders, wishlist, addresses, disputes |
| Seller | `/seller` | Manage own products, coupons, orders, returns, reviews |
| Delivery | `/delivery` | Manage delivery agents, zones, dispatch, active deliveries, history, reports |
| Admin | `/admin` | Manage categories, products, sellers, users, coupons, announcements, featured items |

Login is unified through `login.php` and `controllers/AuthController.php`; each role has its own model/controller/view set nested under its portal folder.

## Tech Stack

- PHP (procedural + MVC-style controllers/models/views per portal), no framework
- MySQL / MariaDB (raw `mysqli`, no ORM)
- Plain CSS (`public/css`), no frontend build step

## Project Structure

```
Project-NextCart/
├── admin/            # Admin portal (controllers, models, views)
├── customer/          # Customer-facing storefront + account area
├── seller/            # Seller dashboard
├── delivery/          # Delivery management (agents, zones, dispatch)
├── controllers/        # Shared/top-level controllers (auth, logout)
├── shared/            # shared/db.php - single mysqli connection used by all portals
├── database/          # schema.sql - full DB dump/schema
├── public/css/         # Stylesheets
├── uploads/            # Product/user uploaded assets
├── login.php
└── controllers/AuthController.php, LogoutController.php
```

## Database

Schema lives in `database/schema.sql`. Key tables: `users`, `sellers`, `products`, `product_images`, `categories`, `orders`, `order_items`, `coupons`, `platform_coupons`, `reviews`, `wishlists`, `saved_addresses`, `disputes`, `return_requests`, `cancellation_requests`, `delivery_agents`, `delivery_assignments`, `delivery_zones`, `announcements`, `featured_items`, `stock_alert_config`.

## Setup

1. **Web server**: Requires PHP with `mysqli` extension (XAMPP/LAMP/WAMP all work). Place the project inside your server's document root (e.g. `htdocs/Project-NextCart`).
2. **Database**:
   ```sql
   CREATE DATABASE nextcart;
   ```
   Import the schema:
   ```bash
   mysql -u root -p nextcart < database/schema.sql
   ```
3. **Configure connection**: Edit `shared/db.php` if your MySQL credentials differ from the defaults:
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db   = "nextcart";
   ```
4. **Run**: Visit `http://localhost/Project-NextCart/login.php` (or the equivalent path for your server setup).

## Notes

- `shared/db.php` currently ships with default local dev credentials (`root` / empty password) and is not environment-configurable — update it manually per deployment, and do not commit real credentials if this repo becomes public-facing.
- No `.env`, no dependency manager (Composer/npm) — everything is self-contained PHP/CSS.
