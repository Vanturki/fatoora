# Fatoora — Smart Restaurant Invoicing & Order Management System

> A bilingual (English/Arabic) web application for managing restaurant orders, payments, and digital invoices — built as a graduation project.

---

## Table of Contents

- [About the Project](#about-the-project)
- [Features](#features)
- [Technologies Used](#technologies-used)
- [Database Schema](#database-schema)
- [Getting Started](#getting-started)
- [Project Structure](#project-structure)
- [Screenshots](#screenshots)
- [License](#license)

---

## About the Project

**Fatoora** (فاتورة — Arabic for "Invoice") is a full-stack restaurant management system designed for burger restaurants and cafés in Saudi Arabia. It allows restaurants to manage their menu, process customer orders, generate instant digital invoices, and track payments — all from a clean, responsive web interface.

The system supports three user roles: **Admin**, **Cashier**, and **Customer**, each with a dedicated interface and access level.

---

## Features

### Customer
- Browse the menu with item images, prices, and calorie info
- Place orders (dine-in, takeaway, or delivery)
- Choose meal type: Sandwich or Full Meal
- Pay using cash, card, or Mada
- View digital invoice instantly after payment
- Submit testimonials with star ratings

### Cashier
- Manage and view orders

### Admin
- Full dashboard with order and revenue statistics (Chart.js)
- Add, edit, and delete menu items
- View and manage all orders
- Manage registered users
- View customer testimonials

### System-wide
- Bilingual interface: English and Arabic (session-based switching)
- Dark mode toggle
- Responsive design (mobile-friendly)
- Secure authentication with bcrypt password hashing
- SQL injection prevention via prepared statements

---

## Technologies Used

| Layer      | Technology                        |
|------------|-----------------------------------|
| Backend    | PHP 8.0                           |
| Database   | MySQL / MariaDB 10.4              |
| DB Access  | MySQLi with prepared statements   |
| Frontend   | HTML5, CSS3, JavaScript (ES6+)    |
| Charts     | Chart.js                          |
| Typography | Poppins (Google Fonts)            |
| Server     | Apache (XAMPP / WAMP recommended) |

---

## Database Schema

The database is named `fatoora` and contains 6 tables:

### `users`
| Column             | Type         | Notes                          |
|--------------------|--------------|--------------------------------|
| id                 | INT (PK)     | Auto increment                 |
| username           | VARCHAR(100) |                                |
| email              | VARCHAR(150) | Unique                         |
| password           | VARCHAR(255) | Hashed with bcrypt             |
| role               | ENUM         | admin / cashier / customer     |
| phone              | VARCHAR(20)  |                                |
| business_name      | VARCHAR(100) |                                |
| commercial_number  | VARCHAR(20)  |                                |
| created_at         | TIMESTAMP    |                                |

### `menu_items`
| Column      | Type           | Notes              |
|-------------|----------------|--------------------|
| id          | INT (PK)       |                    |
| name        | VARCHAR(100)   |                    |
| description | TEXT           |                    |
| price       | DECIMAL(8,2)   | In SAR             |
| category    | VARCHAR(50)    | burger/side/drink  |
| image       | VARCHAR(255)   | File path          |
| calories    | INT            | kcal               |
| created_at  | TIMESTAMP      |                    |

### `orders`
| Column       | Type           | Notes                              |
|--------------|----------------|------------------------------------|
| id           | INT (PK)       |                                    |
| user_id      | INT (FK)       | References users.id (CASCADE)      |
| total_amount | DECIMAL(10,2)  |                                    |
| status       | ENUM           | pending/preparing/completed/cancelled |
| order_type   | VARCHAR(50)    | دine-in / takeaway / delivery      |
| order_date   | TIMESTAMP      |                                    |

### `order_items`
| Column       | Type         | Notes                                |
|--------------|--------------|--------------------------------------|
| id           | INT (PK)     |                                      |
| order_id     | INT (FK)     | References orders.id (CASCADE)       |
| menu_item_id | INT (FK)     | References menu_items.id (CASCADE)   |
| quantity     | INT          |                                      |
| price        | DECIMAL(8,2) | Price at time of order               |
| meal_type    | VARCHAR(20)  | sandwich / meal                      |

### `payments`
| Column         | Type          | Notes                          |
|----------------|---------------|--------------------------------|
| id             | INT (PK)      |                                |
| order_id       | INT (FK)      | References orders.id (CASCADE) |
| amount         | DECIMAL(10,2) |                                |
| payment_method | ENUM          | cash / card / online           |
| payment_date   | TIMESTAMP     |                                |

### `testimonials`
| Column     | Type         | Notes      |
|------------|--------------|------------|
| id         | INT (PK)     |            |
| name       | VARCHAR(255) |            |
| message    | TEXT         |            |
| rating     | INT          | 0–5 stars  |
| created_at | TIMESTAMP    |            |

---

## Getting Started

### Requirements

- PHP 8.0 or higher
- MySQL / MariaDB 10.4+
- Apache web server
- XAMPP or WAMP recommended for local development

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-username/fatoora.git
   ```

2. **Move to your web server root**
   ```
   Copy the fatoora/ folder to: C:/xampp/htdocs/fatoora/
   ```

3. **Create the database**
   - Open phpMyAdmin at `http://localhost/phpmyadmin`
   - Create a new database named `fatoora`
   - Import the file `fatoora.sql`

4. **Configure the database connection**

   Open `db_connect.php` and update your credentials:
   ```php
   $host = "127.0.0.1";
   $port = 3306;         // change if your MySQL uses a different port
   $user = "root";
   $password = "";       // add your password if set
   $database = "fatoora";
   ```

5. **Run the project**

   Open your browser and go to:
   ```
   http://localhost/fatoora/home.php
   ```

### Default Admin Account

After importing `fatoora.sql`, an admin account is available. Check the `users` table in phpMyAdmin for the admin credentials, or register a new account and manually set `role = 'admin'` in the database.

---

## Project Structure

```
fatoora/
├── db_connect.php          # Database connection
├── home.php                # Landing page
├── login.php               # User login
├── register.php            # User registration
├── logout.php              # Session logout
├── menu.php                # Menu display
├── add_order.php           # Place new order
├── invoice.php             # Digital invoice view
├── payment.php             # Payment processing
├── admin_dashboard.php     # Admin stats and charts
├── manage_orders.php       # Admin order management
├── manage_menu.php         # Admin menu management
├── manage_users.php        # Admin user management
├── profile.php             # User profile
├── edit_profile.php        # Edit profile
├── lang_en.php             # English translations
├── lang_ar.php             # Arabic translations
├── set_language.php        # Language switcher
├── css/                    # Stylesheets (14 files)
├── js/                     # JavaScript files (7 files)
├── img/                    # Images and icons
└── fatoora.sql             # Full database dump
```

---

## Screenshots

> Add screenshots of the main pages here (home, menu, order, invoice, dashboard).

| Page | Preview |
|------|---------|
| Home | *(add screenshot)* |
| Menu | *(add screenshot)* |
| Invoice | *(add screenshot)* |
| Admin Dashboard | *(add screenshot)* |

---

## Security

- Passwords hashed with PHP `password_hash()` (bcrypt)
- All database queries use prepared statements (no raw SQL with user input)
- Session-based authentication with role checking on every protected page
- HTML output escaped with `htmlspecialchars()` throughout

---

## License

This project was built as a graduation project. All rights reserved to the author.

---

> Built with care by Turki — Graduation Project 2025
