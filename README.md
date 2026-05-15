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

Discount rate is calculated from:

- enabled category rules linked to the product category
- enabled customer group rules linked to the customer group

The combined discount rate is cached forever by `DiscountRateCacheService`.
Cache keys are generated from sorted key parts and hashed:

```text
md5(serialize([
    'category_id' => {category_id},
    'customergroup_id' => {customer_group_id},
]) . 'discount_rate_cache_keys')
```

Each generated cache key is stored in the `discount_rate_cache_keys` index.
Admin discount rule create, update, and delete operations clear every tracked
discount-rate cache key and then clear the index.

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

### Admin Manage Books

Admin product listing with book records, category assignment, pricing, and management actions.

![Admin Manage books](<screenshot/Admin Manage books.png>)

### Admin Manage Categories

Admin category listing for creating and editing storefront category data.

![Admin Manage category](<screenshot/Admin Manage category.png>)

### Admin Add Discount Rule

Discount rule modal for selecting rule type, linked categories or customer groups, discount percentage, and enabled status.

![Admin adding new discount](<screenshot/Admin adding new discount.png>)

### Admin Manage Discounts

Admin discount rule table showing configured rules and management actions.

![Admin manage discounts](<screenshot/Admin manage discounts.png>)

### Storefront Category Discount

Frontend product listing showing category-based discounts applied to matching books.

![FE category discount applied](<screenshot/FE category discount applied.png>)

### Storefront Customer Group Discount

Frontend product listing showing customer group discounts applied across books for the logged-in customer.

![FE customer group with discount on ALl books](<screenshot/FE customer group with discount on ALl books.png>)

### Combined Discounts

Frontend product listing showing category and customer group discounts combined in the final price.

![FE customer with discount plus category discount](<screenshot/FE customer with discount plus category discount.png>)

### Guest Storefront

Frontend view for a visitor who is not logged in, using guest pricing.

![FE not logged in](<screenshot/FE not logged in.png>)

### Customer Registration

Registration screen where a new customer can choose a customer group.

![Register new customer](<screenshot/Register new customer.png>)
