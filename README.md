# Laravel Product API

A RESTful API for managing products with multi-currency pricing support.

---

## Requirements

- PHP 8.0+
- Composer
- MySQL or SQLite

---

## Setup

```bash
git clone <repository-url>
cd project
composer install
cp .env.example .env
php artisan key:generate
```

Configure your database in `.env`, then run:

```bash
php artisan migrate --seed
```

The seeder will create sample currencies and products.

---

## Running Tests

```bash
php artisan test
```

Feature tests cover all API endpoints.

---

## API Documentation

A Postman collection is included for testing:

**Location:** `postman/Product_API.postman_collection.json`

### How to use:
1. Open Postman
2. Import the collection file
3. Set the `base_url` variable (e.g., `http://localhost:8000`)
4. Run the requests

---

## Available Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/products` | List all products |
| `POST` | `/api/products` | Create a product |
| `GET` | `/api/products/{id}` | Get product details |
| `PUT` | `/api/products/{id}` | Update a product |
| `DELETE` | `/api/products/{id}` | Delete a product |
| `GET` | `/api/products/{id}/prices` | Get product prices |
| `POST` | `/api/products/{id}/prices` | Add product price |

---

## Technical Notes

- Built with Laravel 12+
- Eloquent ORM for database operations
- JSON responses only
- Request validation included
- API resources for consistent output
- Feature tests included
