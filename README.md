# E-Commerce Order Management System

A scalable REST API for order management with inventory tracking built with Laravel 10+ and PHP 8.2+.

## Features

### Product & Inventory Management
- Product CRUD with variants
- Real-time inventory tracking
- Low stock alerts (queue job)
- Bulk product import via CSV
- Product search with full-text search

### Order Processing
- Create orders with multiple items
- Order status workflow: Pending → Processing → Shipped → Delivered → Cancelled
- Inventory deduction on order confirmation
- Order rollback on cancellation (restore inventory)
- Invoice generation (PDF)
- Email notifications for order updates

### Authentication & Authorization
- JWT authentication with refresh tokens
- Role-based access: Admin, Vendor, Customer
- Admin: Full access
- Vendor: Manage own products and orders
- Customer: Place orders, view order history

## Technology Stack

- **Backend**: Laravel 10+, PHP 8.2+
- **Authentication**: JWT (tymon/jwt-auth)
- **Database**: MySQL 8.0+
- **Queue**: Database driver
- **Search**: Laravel full-text search
- **PDF Generation**: DomPDF
- **Excel Import**: Maatwebsite/Laravel-Excel
- **Testing**: PHPUnit

## Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL 8.0 or higher
- Redis (optional, for caching)

## Installation

### 1. Clone the repository
```bash
git clone https://github.com/shorifulislam00/ecommerce-order-system.git
cd ecommerce-order-system
```

### 2. Install dependencies
```bash
composer install
```

### 3. Environment setup
```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

### 4. Configure environment variables

Update .env file with your database credentials:

```text
APP_NAME="E-Commerce Order System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_order_system
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database

JWT_SECRET=your-jwt-secret

MAIL_MAILER=log
```

### 5. Database setup
```bash
php artisan migrate --seed
```

### 6. Run the development server
```bash
php artisan serve
```

### 7. Start queue worker (in separate terminal)
```bash
php artisan queue:work
```

### Database Seeding

The system comes with seeded data:

    Admin User: admin@example.com / password

    Vendor Users: vendor1@example.com, vendor2@example.com / password

    Customer Users: 5 test customers

    Categories: 5 sample categories

    Products: 25+ sample products with variants

### API Authentication

All protected endpoints require JWT authentication.
Register a new user
```text

POST /api/v1/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password",
  "role": "customer",
  "company_name": "Optional Company",
  "address": "123 Main St",
  "phone": "+1234567890"
}
```
### Login
```text

POST /api/v1/login
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "password"
}
```
Use token in requests
```text

Authorization: Bearer {jwt_token}

API Endpoints
Authentication
Method	Endpoint	Description	Auth Required
POST	/api/v1/register	Register new user	No
POST	/api/v1/login	Login user	No
POST	/api/v1/logout	Logout user	Yes
POST	/api/v1/refresh	Refresh JWT token	Yes
GET	/api/v1/me	Get current user	Yes
Products
Method	Endpoint	Description	Auth Required	Roles
GET	/api/v1/products	List products	No	-
GET	/api/v1/products/{id}	Get product	No	-
POST	/api/v1/products	Create product	Yes	Admin, Vendor
PUT	/api/v1/products/{id}	Update product	Yes	Admin, Vendor*
DELETE	/api/v1/products/{id}	Delete product	Yes	Admin, Vendor*
POST	/api/v1/products/import	Bulk import	Yes	Admin, Vendor
POST	/api/v1/products/{id}/stock	Update stock	Yes	Admin, Vendor*

*Vendors can only manage their own products
Categories
Method	Endpoint	Description	Auth Required	Roles
GET	/api/v1/categories	List categories	No	-
GET	/api/v1/categories/{id}	Get category	No	-
POST	/api/v1/categories	Create category	Yes	Admin
PUT	/api/v1/categories/{id}	Update category	Yes	Admin
DELETE	/api/v1/categories/{id}	Delete category	Yes	Admin
Orders
Method	Endpoint	Description	Auth Required	Roles
GET	/api/v1/orders	List orders	Yes	Admin, Vendor, Customer
POST	/api/v1/orders	Create order	Yes	Customer
GET	/api/v1/orders/{id}	Get order	Yes	Admin, Vendor, Customer
POST	/api/v1/orders/{id}/status	Update status	Yes	Admin, Vendor*
POST	/api/v1/orders/{id}/cancel	Cancel order	Yes	Customer*, Admin

*Vendors can only see orders containing their products
*Customers can only see/cancel their own orders

### API Usage Examples
Search and Filter Products
```text

GET /api/v1/products?search=iphone&category_id=1&min_price=100&max_price=1000&in_stock=true&page=1&per_page=10
```
### Create Product with Variants
```text

POST /api/v1/products
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "iPhone 15 Pro",
  "description": "Latest iPhone",
  "sku": "IPHONE15-PRO-256",
  "price": 999.99,
  "stock_quantity": 50,
  "low_stock_threshold": 10,
  "category_id": 1,
  "is_active": true,
  "attributes": {
    "color": "Natural Titanium",
    "storage": "256GB"
  },
  "variants": [
    {
      "sku": "IPHONE15-PRO-512",
      "color": "Natural Titanium",
      "price": 1199.99,
      "stock_quantity": 25,
      "low_stock_threshold": 5,
      "attributes": {
        "storage": "512GB"
      }
    }
  ]
}
```
### Create Order
```text

POST /api/v1/orders
Authorization: Bearer {token}
Content-Type: application/json

{
  "shipping_address": "123 Main Street, New York, NY 10001",
  "billing_address": "123 Main Street, New York, NY 10001",
  "tax_amount": 15.50,
  "shipping_amount": 9.99,
  "notes": "Please deliver after 5 PM",
  "items": [
    {
      "product_id": 1,
      "quantity": 2
    },
    {
      "product_id": 2,
      "quantity": 1
    }
  ]
}
```
### Update Order Status
```text

POST /api/v1/orders/1/status
Authorization: Bearer {token}
Content-Type: application/json

{
  "status": "processing",
  "reason": "Order is being prepared for shipment"
}
```
### Testing
Run the test suite
```bash

# Run all tests
php artisan test

# Run specific test
php artisan test tests/Feature/Api/V1/ProductTest.php

# Run with coverage
php artisan test --coverage

# Run specific test method
php artisan test --filter test_customer_can_create_order
```
### Test Structure

    Feature Tests: API endpoints testing

    Unit Tests: Services, actions, and business logic

    Authentication Tests: Login, register, token refresh

Queue System

The system uses queues for asynchronous processing:
```bash

# Start queue worker
php artisan queue:work

# Process failed jobs
php artisan queue:retry all

# Monitor failed jobs
php artisan queue:failed

Queue Jobs

    Email notifications (order confirmation, status updates)

    PDF invoice generation

    Low stock alerts

    Bulk import processing

Database Schema
Core Tables

    users - Users with roles (admin, vendor, customer)

    categories - Product categories with hierarchy

    products - Products with inventory tracking

    product_variants - Product variants (size, color, etc.)

    orders - Order information and status

    order_items - Order line items

    inventory_logs - Inventory change history

    low_stock_alerts - Low stock notifications

    jobs - Queue jobs

Rate Limiting

    General API: 60 requests per minute

    Authentication: 10 requests per minute

    Import Endpoints: 5 requests per minute

    Order Creation: 30 requests per minute
```
### Project Architecture
```text

app/
├── Actions/           # Complex operations (CreateOrder, UpdateStatus)
├── Contracts/         # Repository interfaces
├── Events/            # Domain events (OrderCreated, LowStockAlert)
├── Http/
│   ├── Controllers/   # API controllers (V1 namespace)
│   ├── Middleware/    # Custom middleware (Role, JWT)
│   ├── Requests/      # Form validation requests
│   └── Resources/     # API resources for transformation
├── Jobs/              # Queue jobs (SendEmail, GeneratePDF)
├── Listeners/         # Event listeners
├── Models/            # Eloquent models
├── Repositories/      # Data access layer
└── Services/          # Business logic services
```
### Workflows
Order Processing Flow

    Customer creates order → Status: pending

    System deducts inventory automatically

    Admin/Vendor processes order → Status: processing

    Order shipped → Status: shipped

    Order delivered → Status: delivered

    If cancelled → Status: cancelled + inventory restored

Inventory Management

    Real-time stock tracking

    Automatic low stock alerts

    Inventory change logging

    Bulk stock updates

API Response Format
Success Response
```json

{
  "success": true,
  "message": "Product created successfully",
  "data": {
    "id": 1,
    "name": "iPhone 15 Pro",
    "price": 999.99
  }
}
```
Paginated Response
```json

{
  "success": true,
  "message": "Success",
  "data": [...],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 15,
    "total": 75
  }
}
```
Error Response
```json

{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": ["The email field is required."]
  }
}
```
### Error Codes
```Code	Description
200	Success
201	Created
400	Bad Request
401	Unauthorized
403	Forbidden
404	Not Found
422	Validation Error
429	Too Many Requests
500	Server Error
```
