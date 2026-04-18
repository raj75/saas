# Retail Shop SaaS Billing System

A Laravel-based multi-tenant retail shop billing and inventory management system.

## Features

- Multi-tenant support with tenant-scoped 	enant_id isolating each shop's data.
- User roles: Admin (shop owner) and Staff.
- Product management with SKU, category, price, stock, and low-stock alerts.
- Customer management with contact details and address.
- Invoice/POS workflow with multiple products, discount, tax, subtotal, and grand total.
- Invoice history, print-friendly invoice view, and stock history logs.
- Dashboard with daily/monthly sales, total revenue, recent transactions, and inventory alerts.
- Sales reports, product sales, and customer purchase history.
- Blade + Tailwind responsive UI powered by Laravel Breeze.
- Basic PHPUnit test coverage with in-memory SQLite.

## Setup Instructions

### Requirements

- PHP 8.1+
- Composer
- Node.js + npm
- MySQL / MariaDB

### Installation

1. Copy the environment file:
   `ash
   cp .env.example .env
   `
2. Install PHP dependencies:
   `ash
   composer install
   `
3. Install frontend dependencies:
   `ash
   npm install
   `
4. Generate the application key:
   `ash
   php artisan key:generate
   `
5. Update .env with MySQL credentials and database name:
   `env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=saas
   DB_USERNAME=root
   DB_PASSWORD=
   `
6. Create the database in MySQL:
   `sql
   CREATE DATABASE saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   `
7. Run migrations and seed sample data:
   `ash
   php artisan migrate --seed
   `
8. Build frontend assets:
   `ash
   npm run build
   `
9. Start the local server:
   `ash
   php artisan serve
   `

### Sample Account

- Email: owner@example.com
- Password: password

## Testing

Execute the invoice feature test with:

`ash
php artisan test --filter InvoiceFlowTest
`

## Architecture Overview

- **Models**: Shop, User, Product, Customer, Invoice, InvoiceItem, StockHistory, Setting.
- **Multi-tenancy**: Tenant isolation is enforced through 	enant_id fields and scoped model queries.
- **Billing**: Invoice creation generates line items, computes tax and discounts, updates stock, and logs inventory changes.
- **Inventory**: Product stock is decremented on sale and low-stock thresholds drive dashboard alerts.
- **Reports**: Sales, product, and customer reports are generated from tenant-scoped invoice data.

## Notes

- Ensure MySQL is running before migrating and seeding.
- The project uses laravel/breeze for authentication and Tailwind for the responsive admin interface.
