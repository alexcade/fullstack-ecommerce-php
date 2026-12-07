# PewPew — Full-Stack E-Commerce Web Application

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Database-316192?style=for-the-badge&logo=postgresql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-jQuery_%2F_AJAX-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Architecture](https://img.shields.io/badge/Architecture-Custom_MVC-2ea44f?style=for-the-badge)

A full-stack tactical airsoft e-commerce platform built from scratch without external backend frameworks, implementing a custom **Model-View-Controller (MVC)** architecture, a centralized Front-Controller router, asynchronous AJAX interactions, and a relational PostgreSQL database.

> **Localization Note:** The storefront user interface and product catalog are localized in Catalan.

---

## Core Architecture & Engineering Highlights

* **Custom Front-Controller & MVC Pattern:** All incoming HTTP requests are routed through `index.php`, decoupling request dispatching (`controller/`), database persistence (`model/`), and presentation templates (`view/` & `resource_*.php`).
* **Relational Database Integration:** Structured PostgreSQL schema (`database/`) supporting categories, product inventories, user accounts, and multi-item order histories.
* **Asynchronous UI Updates:** Dynamic product filtering, live keyword search, and cart state updates powered by jQuery and AJAX without full-page reloads.
* **Session-Based Authentication & Security:** Server-side session management (`$_SESSION`) for user authentication, protected checkout workflows, profile editing, and user avatar uploads (`uploadedFiles/`).

---

## Tech Stack

| Layer | Technologies |
| :--- | :--- |
| **Backend** | PHP 8 (Custom MVC, Front-Controller Router, Server-Side Sessions) |
| **Database** | PostgreSQL (`pg_connect`, relational schema & seed scripts) |
| **Frontend** | HTML5, CSS3, JavaScript (ES6+), jQuery (AJAX) |

---

## Project Structure

```text
fullstack-ecommerce-php/
├── index.php               # Front-controller entry point & action dispatcher
├── resource_*.php          # Page layout wrappers
├── controller/             # Request handlers, cart logic, auth & order processing
├── model/                  # PostgreSQL connection & data access layer
├── view/                   # Modular UI templates & reusable components
├── database/               # PostgreSQL schema & sample dataset scripts
├── css/                    # Custom responsive stylesheets
├── js/                     # Client-side interactivity & AJAX requests
├── img/                    # Static UI & catalog product imagery
├── uploadedFiles/          # User-uploaded profile media directory
└── screenshots/            # Application showcase screenshots
```

---

## Application Showcase

### Home & Category Overview
![Home](screenshots/home.png)

### Product Catalog
![Products](screenshots/products.png)

### Product Details
![Product Details](screenshots/details.png)

### Shopping Cart
![Shopping Cart](screenshots/cart.png)

---

## Local Setup

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/alexcade/fullstack-ecommerce-php.git](https://github.com/alexcade/fullstack-ecommerce-php.git)
   cd fullstack-ecommerce-php
   ```

2. **Initialize the PostgreSQL database:**
   * Create a local PostgreSQL database (e.g., `pewpew_db`) and execute the SQL scripts provided in the `database/` directory.
   * Update the connection parameters in `model/connectabd.php`:
     ```php
     $host = "localhost";
     $port = "5432";
     $dbname = "pewpew_db";
     $user = "your_db_user";
     $password = "your_db_password";
     ```

3. **Start the local PHP development server:**
   ```bash
   php -S localhost:8000
   ```

4. Open `http://localhost:8000` in your browser.
