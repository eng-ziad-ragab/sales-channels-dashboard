# Sales Dashboard

A simple Sales Dashboard built with Laravel and Filament to manage products, orders, and sales analytics.

## Features

* Product Management
* Order Management
* Sales Dashboard
* REST API for receiving orders from external sales channels
* SQLite database

---

## Requirements

* PHP 8.2+
* Composer
* SQLite

---

## Installation

Clone the repository:

```bash
git clone <repository-url>
cd sales-dashboard
```

Install dependencies:

```bash
composer install
```

Copy the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```
### Database Design

Products and orders are connected through an `order_items` table, allowing each order to contain multiple products while preserving order history.

Seeders are provided to generate sample products and orders, making it easy to test the application immediately after installation.

Run migrations and seeders:

```bash
php artisan migrate --seed
```

Start the development server:

```bash
php artisan serve
```

The application will be available at:

```
http://127.0.0.1:8000
```

---



## Admin Panel

Access the admin panel:

```
http://127.0.0.1:8000/admin
```

Default credentials:

```
Email: admin@example.com
Password: password
```

---

## Order API

Orders can be received from external sales channels using the following endpoint:

```http
POST /api/orders/webhook
```

Example request:

```json
{
    "order_number": "ORD-SHOPIFY-999",
    "sales_channel": "Shopify",
    "customer_name": "Ziad Ragab",
    "customer_email": "ziad@example.com",
    "items": [
        {
            "sku": "PROD-MOUSE-01",
            "quantity": 2
        },
        {
            "sku": "PROD-KEY-02",
            "quantity": 1
        }
    ]
}
```

The endpoint validates the request, creates the order and its items, updates the product stock, and refreshes the dashboard statistics.

---

## Technical Decisions

### Why Filament?

Filament was chosen because it provides a clean and efficient admin panel, allowing the focus to remain on the application's business logic instead of building CRUD pages from scratch.

### Database Design

Products and orders are connected through an `order_items` table, allowing each order to contain multiple products while preserving order history.

### API Design

The webhook endpoint simulates orders coming from external sales channels and can be extended to support additional integrations in the future.

---

## AI Usage

Google Gemini was used as a development assistant for brainstorming ideas and improving documentation. All implementation, architecture decisions, and code were written and verified by me.

---

## Time Spent

Approximately **2 hours**.
