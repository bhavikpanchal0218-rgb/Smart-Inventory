# Smart Inventory API

A Laravel API for browsing a product catalogue and tracking stock across warehouses. It was built for the LOGIEAGLE PHP/Laravel practical assessment.

## Requirements

- PHP 8.2 or newer
- Composer
- MySQL 8 or newer
- Redis

## Run locally

1. Install the PHP dependencies with `composer install`.
2. Copy `.env.example` to `.env`, then set the MySQL and Redis connection details. The default database name in the example is `inventory`.
3. Generate an application key with `php artisan key:generate`.
4. Create the database, then run `php artisan migrate --seed`.
5. Start Redis and run `php artisan serve`.

The API is available at `http://127.0.0.1:8000/api`. The `http.rest` file contains sample requests for use with the VS Code REST Client extension. This project does not define authentication, so the requests do not need a bearer token.

## Endpoints

Successful responses are JSON. Laravel returns validation errors with HTTP 422.

| Method | Endpoint | Query parameters or body | What it returns |
| --- | --- | --- | --- |
| GET | `/categories/tree` | — | Active categories in a nested tree. Inactive categories are omitted, with active descendants moved up under the nearest active ancestor. |
| GET | `/products` | `category_id`, `warehouse_id`, `available`, `min_price`, `max_price`, `search`, `sort`, `direction`, `per_page` | A paginated list of active products. A category filter also includes its descendants. Sort options are `name`, `price`, and `available_stock`; direction is `asc` or `desc`. |
| POST | `/stock/adjust` | `product_id`, `warehouse_id`, `movement_type`, `quantity`; optional `reference_id`, `reference_type`, `note` | Updates stock and records the movement. Types: `stock_in`, `stock_out`, `reservation`, `reservation_release`. |
| GET | `/inventory/summary` | — | Per-product physical, reserved, and available totals, plus whether physical stock is zero and the warehouse with the most units. |
| GET | `/inventory/low-stock` | `threshold` (default `10`) | Product and warehouse stock rows with available quantity below the threshold, ordered from lowest to highest. |
| GET | `/products/{product}/movements` | `date_from`, `date_to`, `per_page` | A product's paginated movement history and totals for the selected date range. |

Pagination defaults to 20 rows and accepts `per_page` values from 1 to 100.

## Stock behavior

Available stock is physical quantity minus reserved quantity. A stock-in adds physical units. A stock-out removes physical units only when enough units are available. A reservation increases the reserved amount without changing physical stock, and a reservation release reduces the reserved amount only when enough is reserved.

Each adjustment runs in a database transaction. The service creates a missing product/warehouse stock row safely, locks it before changing quantities, and writes a movement record in the same transaction. The unique product/warehouse index prevents duplicate rows. Laravel retries a transaction up to three times after a deadlock. Movement records reject Eloquent updates and deletes.

## Cache behavior

The app is configured to use Redis. Category trees are cached for 30 minutes and cleared when a category is saved or deleted. Product lists, inventory summaries, and low-stock results are cached for five minutes. A successful stock adjustment clears the inventory cache tag, which covers those stock-dependent responses.

Empty result sets are returned but not cached. Product and category list caches would need explicit invalidation if write endpoints for those records are added later.

## Database indexes

The migrations add unique indexes to category slugs, product SKUs, and product/warehouse stock pairs. Other indexes support category tree traversal, active products by category, warehouse lookup by city, warehouse-first stock lookup, and movement history by product or warehouse over time.

## Seed data

`php artisan migrate --seed` creates a small catalogue for trying the endpoints: nested categories (including an inactive parent and active child), 50 products, three warehouses, stock rows with zero-stock and multi-warehouse examples, and 200 movement records. It also includes a category with no products.

## Notes

- Movement quantities must be positive integers; the movement type determines the direction.
- Movement totals count `stock_in` and `reservation_release` as incoming, and `stock_out` and `reservation` as outgoing. This is a ledger total and does not mean reservation changes physical stock.
- The highest-stock warehouse is chosen by physical quantity. Ties go to the warehouse with the lower ID.
- Category filters can match products in inactive descendant categories, even though inactive categories are hidden from the tree.
- Authentication and authorization were not part of the supplied assessment, so these routes are currently open.
- Stock locking depends on database support. For concurrency checks, use MySQL and Redis; SQLite does not reproduce MySQL row-lock behavior.
