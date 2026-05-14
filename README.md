# Product Listing

Laravel product listing app with category browsing, customer groups, admin product/category management, and discount rules exposed through GraphQL.

## Features

- Public Vue storefront for browsing books by category.
- Customer registration and login with customer group assignment.
- GraphQL product/category API powered by Lighthouse.
- Dynamic final price calculation based on category and customer group discount rules.
- Admin screens for products, categories, and discount rules.
- Discount rules can target categories or customer groups and can link to multiple records.
- Laravel Breeze authentication, Laravel Sail local services, Vite, Vue, and Tailwind CSS.

## Requirements

- PHP 8.3 or newer.
- Composer.
- Node.js and npm.
- MySQL 8.4 or compatible database.
- Redis is available through Sail for local development.
- Docker is recommended when using Laravel Sail.

## Setup With Laravel Sail

Install PHP dependencies first if Sail is not available yet:

```bash
composer install
```

Create the environment file and start the containers:

```bash
cp .env.example .env
./vendor/bin/sail up -d
```

Generate the application key, install frontend dependencies, migrate, seed, and build assets:

```bash
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

For active frontend development:

```bash
./vendor/bin/sail npm run dev
```

The app is served through the Sail web container. Configure `APP_URL`, `APP_PORT`, and any local DNS entry such as `listing.test` according to your local environment.

## Setup Without Sail

Create the environment file:

```bash
cp .env.example .env
```

Install dependencies, generate the key, run migrations and seeders, then build assets:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

Run the app locally:

```bash
php artisan serve
npm run dev
```

The Composer script below can also run the common setup steps after `.env` and database credentials are ready:

```bash
composer run setup
```

## Database And Seed Data

Main domain tables:

- `hmh_category`: product categories.
- `hmh_product`: books/products.
- `hmh_customer_group`: customer group records.
- `hmh_discount_rule`: discount rule headers.
- `hmh_discount_rule_links`: links discount rules to category IDs or customer group IDs.
- `users`: includes `is_admin` and `customer_group_id`.

Seeders are in `database/seeders` and include admin user, categories, products, and customer groups.

## GraphQL API

The GraphQL endpoint is:

```text
/graphql
```

Schema file:

```text
graphql/schema.graphql
```

Available queries:

```graphql
query HomepageCategories {
  categories {
    category_id
    title
    description
  }
}
```

```graphql
query HomepageProducts($categoryIds: [Int!], $first: Int!, $page: Int) {
  products(categoryIds: $categoryIds, first: $first, page: $page) {
    data {
      product_id
      title
      description
      price
      final_price
      category {
        title
      }
    }
    paginatorInfo {
      currentPage
      hasMorePages
      lastPage
      total
    }
  }
}
```

Validators live in:

- `app/GraphQL/Validators/Query/CategoriesValidator.php`
- `app/GraphQL/Validators/Query/ProductsValidator.php`

## Discount Pricing

Final price calculation lives in:

```text
app/Services/DiscountPriceService.php
```

For each product, the service uses the product's own `category_id` and the logged-in user's `customer_group_id`. Guest customers use customer group ID `0`.

Discount rate is calculated from:/a

- enabled category rules linked to the product category
- enabled customer group rules linked to the customer group

The combined discount rate is cached with this key format:

```text
{category_id}_{customer_group_id}_discount_rate
```

Admin discount rule create, update, and delete operations clear tracked discount-rate cache keys.

## Project Structure

```text
app/
  GraphQL/
    Queries/                 GraphQL query resolvers
    Validators/Query/        Lighthouse validators
  Http/
    Controllers/Admin/       Admin CRUD controllers
    Controllers/Auth/        Login, register, verification, logout
    Middleware/              Admin access middleware
  Models/                    Eloquent models for products, categories, discounts, users
  Services/                  Business services such as discount pricing

database/
  migrations/                Table definitions
  seeders/                   Demo/admin data

graphql/
  schema.graphql             Lighthouse schema

resources/
  js/components/             Vue storefront components
  views/admin/               Blade admin screens

routes/
  web.php                    Web and admin routes
  auth.php                   Authentication routes

screenshot/
  *.png                      README screenshots
```

## Useful Commands

Run tests:

```bash
php artisan test
```

Validate the GraphQL schema:

```bash
php artisan lighthouse:validate-schema
```

Build frontend assets:

```bash
npm run build
```

Run Vite:

```bash
npm run dev
```

## Screenshots

![Admin Manage books](<screenshot/Admin Manage books.png>)

![Admin Manage category](<screenshot/Admin Manage category.png>)

![Admin adding new discount](<screenshot/Admin adding new discount.png>)

![Admin manage discounts](<screenshot/Admin manage discounts.png>)

![FE category discount applied](<screenshot/FE category discount applied.png>)

![FE customer group with discount on ALl books](<screenshot/FE customer group with discount on ALl books.png>)

![FE customer with discount plus category discount](<screenshot/FE customer with discount plus category discount.png>)

![FE not logged in](<screenshot/FE not logged in.png>)

![Register new customer](<screenshot/Register new customer.png>)
