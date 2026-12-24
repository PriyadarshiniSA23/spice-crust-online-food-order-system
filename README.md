# Spice & Crust – Online Food Order System

**Developer:** Priyadarshini S A  
**Project Type:** Full-Stack Web Application  
**Technologies:** HTML5, CSS3, Bootstrap 5, JavaScript, PHP, MySQL

---

## Project Overview

Spice & Crust is a responsive online food ordering web application designed to provide customers with a convenient restaurant ordering experience.

The application allows customers to explore food items, add products to their cart, place orders, and track their order status. It also provides an administrative dashboard for managing menu items, customers, orders, and order statuses.

The system uses PHP for server-side processing and MySQL for database management. Food menu images are uploaded and stored in the project's local `uploads` directory, while their file paths are maintained in the database.

## Technologies Used

- **HTML5** – Semantic webpage structure.
- **CSS3** – Custom styling, responsive layouts, and animations.
- **Bootstrap 5.3.3** – Responsive UI components and layout.
- **Bootstrap Icons** – Interface icons.
- **JavaScript** – Cart management, form interactions, menu filtering, and dynamic UI updates.
- **PHP** – Server-side processing, validation, and database operations.
- **MySQL** – Relational database for customers, menu items, orders, and order items.
- **XAMPP** – Local Apache and MySQL development environment.

## Main Features

### Customer Features

- Customer registration and login.
- Browse available food items.
- View food images, descriptions, categories, and prices.
- Search food items and filter by category.
- Add multiple food items to the shopping cart.
- Increase or decrease item quantities.
- Remove items from the cart.
- View order summary and billing details.
- Place food orders with delivery information.
- View previous orders.
- Track order status.

### Admin Features

- Admin login.
- Admin dashboard.
- Dashboard overview and order statistics.
- Add new menu items.
- Edit existing menu items.
- Delete or deactivate menu items.
- Upload food images.
- View registered customers.
- View customer orders.
- View individual order items.
- Update order statuses.
- Manage admin profile information.

## Billing Calculation

The application calculates the final order amount using the following charges:

| Description | Amount |
|---|---:|
| Delivery Fee | ₹30 |
| GST | 5% of food subtotal |
| Platform Fee | ₹5 |

**Grand Total = Food Subtotal + GST + Delivery Fee + Platform Fee**

## Database Structure

**Database Name:** `spice_crust_db`

The application uses four main relational tables.

| Table | Description |
|---|---|
| `customers` | Stores customer registration and account information. |
| `menu_items` | Stores food names, categories, prices, image paths, and availability. |
| `orders` | Stores customer order details, delivery information, billing amounts, and order status. |
| `order_items` | Stores individual food items, quantities, and prices associated with each order. |

### Database Relationships

- One customer can place multiple orders.
- One order can contain multiple order items.
- Each order item references a menu item.
- Foreign keys maintain relationships between the tables.

## Food Image Management

Food images are maintained in the `uploads/` directory.

- Admin can upload JPG, PNG, and WEBP images.
- PHP validates image uploads.
- Image files are stored in the local uploads directory.
- Image paths are saved in the MySQL `menu_items` table.
- Customer-facing menu pages retrieve and display images using the saved database paths.

## Project Folder Structure

```text
Online Food Order System/
│
├── index.php
├── menu.php
├── order.php
├── my-orders.php
├── login.php
├── signup.php
├── admin-login.php
├── admin-dashboard.php
│
├── header.php
├── navbar.php
├── footer.php
├── db.php
│
├── admin-dashboard-data.php
├── admin-menu-data.php
├── save-menu-item.php
├── delete-menu-item.php
├── get-my-orders.php
├── update-order-status.php
│
├── database-plan.php
├── spice_crust_db_schema.sql
├── README.md
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── images/
│   ├── brand-logo.svg
│   └── food-fallback.svg
│
└── uploads/
    └── Food menu images
```

## Installation and Setup

### Requirements

- Windows operating system.
- XAMPP.
- Apache server.
- MySQL database server.
- Web browser.
- Visual Studio Code (recommended).

### Step 1: Clone or Download the Repository

GitHub Repository:

https://github.com/PriyadarshiniSA23/spice-crust-online-food-order-system

Place the project folder inside the XAMPP `htdocs` directory.

### Step 2: Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### Step 3: Create the Database

1. Open phpMyAdmin.
2. Create a database named `spice_crust_db`.
3. Select the database.
4. Import the provided `spice_crust_db_schema.sql` file.
5. Verify that all four tables are created.

### Step 4: Configure Database Connection

Open `db.php` and configure the MySQL connection according to your local environment.

Default XAMPP configuration:

```php
<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "spice_crust_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
```

### Step 5: Run the Application

Open the browser and navigate to:

```text
http://localhost/Online%20Food%20Order%20System/index.php
```

The Spice & Crust home page will open.

## Important Pages

| Page | Purpose |
|---|---|
| `index.php` | Home page |
| `menu.php` | Food menu |
| `order.php` | Shopping cart and checkout |
| `my-orders.php` | Customer order history |
| `login.php` | Customer login |
| `signup.php` | Customer registration |
| `admin-login.php` | Admin login |
| `admin-dashboard.php` | Admin management dashboard |

## Testing

The following application functionalities have been tested:

- Database connection.
- Customer registration and login.
- Menu item retrieval from MySQL.
- Food image uploads and display.
- Admin menu Add, Edit, and Delete operations.
- Customer order placement.
- Saving customer, order, and order-item records.
- Order history retrieval.
- Admin order status updates.
- Customer-facing menu search and category filtering.

## Future Enhancements

- Secure database-based admin authentication.
- Online payment gateway integration.
- Email and SMS order notifications.
- Improved customer account security.
- Deployment to a production hosting environment.

## Developer

**Priyadarshini S A**  
B.Tech Information Technology  
KLN College of Engineering

## Repository

GitHub:  
https://github.com/PriyadarshiniSA23/spice-crust-online-food-order-system

---

*Spice & Crust – Bringing delicious food closer to you!* 🍕
