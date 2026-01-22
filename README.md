# Mini SaaS / POS Backend System (API-First)

This project is a **multi-tenant POS and Inventory Management backend** built with **Laravel**. It is designed as an **API-first system**, optimized for security, scalability, and production usage. Each business tenant has fully isolated data.

---

## Features

- **Multi-Tenancy**: Each tenant has isolated products, orders, and customers.
- **Authentication & Authorization**:
    - Laravel Sanctum
    - Role-based access control: `owner` and `staff`
- **Inventory Management**:
    - Products with stock tracking and low-stock thresholds
    - Prevents negative inventory
- **Order Management**:
    - Create, cancel, and mark orders as paid
    - Automatic stock adjustments
- **Reporting**:
    - Daily sales summary
    - Top 5 selling products
    - Low stock report
- **Security & Validation**:
    - Form Request validation
    - Policies and middleware for authorization
    - Mass assignment protection
- **Performance**:
    - Eager loading to prevent N+1 queries
    - Transaction-safe order operations
- **RESTful API**:
    - Consistent JSON responses
    - Paginated lists

---

## Installation

1. Clone the repository:

```bash
git clone https://github.com/anisdevsnet/mini-pos-backend.git
cd mini-pos
Install dependencies:

composer install


Copy .env and generate app key:

cp .env.example .env
php artisan key:generate


Configure .env database credentials.

Run migrations and seed initial data:

php artisan migrate --seed


Start the local server:

php artisan serve

## Multi-Tenancy Strategy

Tenants are identified via the HTTP header: X-Tenant-ID.

Middleware ResolveTenant resolves the tenant and binds it to the application container.

All queries for products, orders, and reports automatically filter by tenant.

## API Endpoints

### Authentication

1. POST /api/register - Register a new user

Body (JSON):

{
    "name": "Owner One",
    "email": "owner1@example.com",
    "password": "password",
    "password_confirmation": "password",
    "role": "owner",
    "tenant_id": 1
}


2. POST /api/login - Login and get API token

Body (JSON):

{
    "email": "owner1@example.com",
    "password": "password"
}


3. POST /api/logout - Logout user (requires token)

### Products

1. GET /api/products - List products (paginated)

2. POST /api/products - Create a new product

Body (JSON):

{
    "name": "Product 1",
    "sku": "SKU001",
    "price": 100,
    "stock_quantity": 50,
    "low_stock_threshold": 10
}


3. GET /api/products/{id} - Get product details

4. PUT/PATCH /api/products/{id} - Update product

5. DELETE /api/products/{id} - Delete product

### Orders

1. POST /api/orders - Create a new order

Body (JSON):

{
    "items": [
        {"product_id": 1, "quantity": 2},
        {"product_id": 2, "quantity": 1}
    ]
}


2. POST /api/orders/{id}/cancel - Cancel an order

3. POST /api/orders/{id}/mark-as-paid - Mark order as paid

### Reports

1. GET /api/reports/daily-sales - Daily sales summary

2. GET /api/reports/top-products?start=YYYY-MM-DD&end=YYYY-MM-DD - Top 5 selling products

3. GET /api/reports/low-stock - List products below low-stock threshold

## Headers for API Requests

For all protected endpoints:

Authorization: Bearer YOUR_API_TOKEN
Accept: application/json
X-Tenant-ID: 1

## Postman

Collection is included in the repository: Mini POS API.postman_collection.json

Import into Postman and set an environment variable:

base_url = http://127.0.0.1:8000/api

tenant_id = 1

token = (Set after login)

All endpoints use {{base_url}} in the URL.

## Testing

Use Postman to test:

Register users

Login to get token

Add Authorization header with Bearer {{token}}

Add X-Tenant-ID header

Test product, order, and report endpoints

## Key Design Decisions

Multi-Tenancy: Implemented via tenant middleware and container binding.

Transactions: Order creation, payment, and cancellation wrapped in DB transactions to ensure consistency.

Resource Responses: All responses use Laravel API Resources for consistent JSON.

Validation: Form Requests used for all create/update operations.
