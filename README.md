# Products API - Laravel 12

A RESTful Products API built with Laravel 12. Includes product CRUD, category assignment, pagination, search, filtering, caching, custom error handling, API key middleware, and email notification on product creation.

## Features

- Products CRUD with soft deletes
- FormRequest validation for create, update, list filters, and category assignment
- API Resources for response formatting
- Search by product name
- Filter by status
- Many-to-many relationship between products and categories
- Product list caching for 5 minutes
- Custom 404 response for missing products
- Product deletion logging
- API key middleware using `X-APP-KEY`
- Email notification when a product is created

## Requirements

- PHP `^8.2`
- Composer
- MySQL
- Redis optional; file cache works as fallback

## Setup Instructions

```bash
cd sai-l12
composer install
```

### 1. Create environment file

```bash
cp .env.example .env
php artisan key:generate
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### 2. Configure `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=
```

Cache:

```env
CACHE_STORE=file
```

Optional Redis:

```env
CACHE_STORE=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

Product settings:

```env
PRODUCT_NOTIFICATION_EMAIL=bikramlenka98@gmail.com
PRODUCT_CACHE_TTL=300
PRODUCTS_PER_PAGE=15
PRODUCTS_MAX_PER_PAGE=100
```

Mail (log driver is fine for local):

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS=admin@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 3. Run migrations and seeders

```bash
php artisan migrate --seed
```

### 4. Start the server

```bash
php artisan serve
```

API base URL:

```text
http://127.0.0.1:8000/api
```

## API Authentication

All API routes require this request header:

```text
X-APP-KEY: 123456
```

## Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/products` | Create product |
| GET | `/api/products` | List products with pagination, search, and status filter |
| GET | `/api/products/{id}` | Show single product |
| PUT | `/api/products/{id}` | Update product |
| PATCH | `/api/products/{id}` | Partially update product |
| DELETE | `/api/products/{id}` | Soft delete product |
| POST | `/api/products/{id}/categories` | Assign categories to product |

## Query Parameters For Product List

| Parameter | Type | Description |
|-----------|------|-------------|
| `search` | string | Search by product name |
| `status` | integer | `0` for inactive, `1` for active |
| `page` | integer | Pagination page number |
| `per_page` | integer | Items per page |

## Sample Requests

### Create product

```bash
curl -X POST http://127.0.0.1:8000/api/products \
  -H "Content-Type: application/json" \
  -H "X-APP-KEY: 123456" \
  -d "{\"name\":\"Phone\",\"price\":599.99,\"description\":\"Smartphone\",\"status\":1}"
```

### List products

```bash
curl "http://127.0.0.1:8000/api/products?search=laptop&status=1&page=1&per_page=15" \
  -H "X-APP-KEY: 123456"
```

### Show product

```bash
curl http://127.0.0.1:8000/api/products/1 \
  -H "X-APP-KEY: 123456"
```

### Update product

```bash
curl -X PUT http://127.0.0.1:8000/api/products/1 \
  -H "Content-Type: application/json" \
  -H "X-APP-KEY: 123456" \
  -d "{\"price\":699.99,\"status\":1}"
```

### Delete product

```bash
curl -X DELETE http://127.0.0.1:8000/api/products/1 \
  -H "X-APP-KEY: 123456"
```

### Assign categories

```bash
curl -X POST http://127.0.0.1:8000/api/products/1/categories \
  -H "Content-Type: application/json" \
  -H "X-APP-KEY: 123456" \
  -d "{\"category_ids\":[1,2]}"
```

## Response Format

### Success

```json
{
  "success": true,
  "message": "Success",
  "data": {}
}
```

### Error

```json
{
  "success": false,
  "message": "Product with ID 999 not found."
}
```

### Validation error

```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {
    "name": [
      "The name field is required."
    ]
  }
}
```

## Database Tables

- `products`
- `categories`
- `product_categories`

## Seeded Data

- sample categories
- sample products
- sample product-category assignments

## Logging

Product deletion is logged in `storage/logs/laravel.log` with product ID and timestamp.

## Project Structure

```text
app/
  Exceptions/
  Http/
    Controllers/Api/
    Middleware/
    Requests/
    Resources/
  Mail/
  Models/
  Services/
  Traits/
bootstrap/
config/
database/
routes/
```
