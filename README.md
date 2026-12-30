# Spice & Crust – Online Food Order System

**Developer:** Priyadarshini S A  
**Project Type:** Full-stack web application
**Technologies:** HTML5, CSS3, Bootstrap 5, JavaScript, PHP, MySQL/MariaDB

## Project Overview

Spice & Crust is a responsive online food ordering application. Customers can browse menu items, maintain a cart, place orders, and track their order status. The administrator dashboard supports menu, customer, and order management.

The application uses PHP for server-side processing and MySQL/MariaDB for persistent data. Serve it through Apache, such as the XAMPP environment; VS Code Live Server alone is not sufficient.

## Main Features

### Customer Features

- Customer registration and login.
- Browse, search, and filter food items.
- Add products and quantities to the cart, update quantities, and remove items.
- Place orders with delivery information and view order history/status.
- Simulated card and UPI payment flow; it does not charge real money.

### Admin Features

- Server-authenticated admin login and dashboard.
- Add, edit, and delete or deactivate menu items; upload food images.
- View customer, order, and order-item data.
- Search, sort, and paginate the Menu, Customers, Orders, and Order Items lists.
- View customer and order record details; administrators update order status from the Orders table.
- State-changing admin requests use CSRF validation.

## Billing Calculation

| Description | Amount |
|---|---:|
| Delivery Fee | ₹30 |
| GST | 5% of food subtotal |
| Platform Fee | ₹5 |

**Grand Total = Food Subtotal + GST + Delivery Fee + Platform Fee**

## Dummy Payment Demonstration

The checkout flow simulates Credit Card, Debit Card, and UPI payments. It does not use a payment gateway and does not transfer or charge real money.

- Card numbers and CVV are not stored in MySQL or browser storage.
- UPI PIN values are not requested or stored.
- Payment attempts and status are recorded in the `payments` table.
- The server calculates the amount from the saved order and verifies customer ownership.

## Database Structure

**Database name:** `spice_crust_db`

| Table | Description |
|---|---|
| `customers` | Customer account information. |
| `menu_items` | Food names, categories, prices, image paths, and availability. |
| `orders` | Customer/order details, delivery information, billing amounts, and status. |
| `order_items` | Item snapshots, quantities, and prices associated with orders. |
| `payments` | Payment method, amount, status, and transaction reference. |

The foreign keys connect orders, order items, and payments through permanent IDs. Deleting an order follows the configured foreign-key cascades for its order items and payments. Customer/order serial numbers are display values, not relational keys.

## Customer and Order Identifiers

- `customer_id` is the permanent key (for example, `CUS-10001`); `customer_number` is a recalculated display serial.
- `order_id` is the permanent key (for example, `ORD-000001`); `order_number` is a recalculated display serial.
- IDs are generated from the highest existing prefixed ID in the corresponding table under MySQL advisory locks. No sequence-tracking table is used.
- For a legacy database, back it up before applying migrations. Apply `migration_string_ids_and_serial_numbers.sql`, then `migration_reorder_display_numbers.sql` and `migration_remove_identifier_sequences.sql` only as appropriate for the database's current schema.

## Food Image Management

Menu image files are stored under `uploads/`, and their paths are stored in the `menu_items` table. Admin uploads are restricted to JPG, PNG, and WEBP files and validated on the server. Keep customer or other private files out of this directory and out of Git.

## Installation and Setup

### Requirements

- XAMPP with Apache and MySQL/MariaDB.
- A web browser.

### 1. Place the project

Clone or download the repository into XAMPP's `htdocs` directory.

### 2. Start XAMPP

Start Apache and MySQL in the XAMPP Control Panel.

### 3. Prepare the database

For a new local database, create `spice_crust_db` in phpMyAdmin and import `spice_crust_db_schema.sql`. Do not re-import a schema dump into an existing populated database; use the relevant migration only after checking the current schema and backing up the database.

### 4. Configure the database connection

Configure the connection in `db.php` for the local environment. Do not commit nonempty database credentials or private configuration files.

### 5. Open the application

Navigate to:

```text
http://localhost/Online%20Food%20Order%20System/index.php
```

## Important Pages

| Page | Purpose |
|---|---|
| `index.php` | Customer homepage |
| `menu.php` | Food menu |
| `order.php` | Cart and checkout |
| `my-orders.php` | Customer order history |
| `login.php` / `signup.php` | Customer authentication |
| `admin-login.php` | Administrator sign-in |
| `admin-dashboard.php` | Administrator dashboard |

## Project Structure

```text
Online Food Order System/
├── index.php, menu.php, order.php, my-orders.php
├── login.php, signup.php, auth-api.php
├── admin-login.php, admin-dashboard.php
├── admin-auth-api.php, admin-session.php
├── admin-dashboard-data.php, admin-list-data.php, admin-record-data.php
├── save-menu-item.php, delete-menu-item.php
├── update-customer.php, delete-customer.php
├── update-order.php, update-order-status.php, delete-order.php
├── process-payment.php, get-my-orders.php, db.php
├── spice_crust_db_schema.sql, database-plan.php
├── css/style.css, js/script.js
└── images/, uploads/
```

## Local Testing Checklist

- Verify database connection and menu image display.
- Test customer registration/login and cart/checkout flows.
- Test dummy payment success, failure, and retry handling.
- Test admin login, list search/sorting/pagination, record details, menu edits, order-status updates, and confirmed deletes.
- Verify order history and admin order-status updates.

## Future Enhancements

- Payment gateway integration.
- Email and SMS order notifications.
- Production hosting and deployment.

## Developer

**Priyadarshini S A**  
B.Tech Information Technology  
KLN College of Engineering

## Repository

https://github.com/PriyadarshiniSA23/spice-crust-online-food-order-system
