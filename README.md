# Castellina — Restaurant Menu Management System

A full-stack web application built with **HTML5, CSS3, JavaScript (ES6 / Fetch API), PHP 8+ (PDO), and MySQL** that allows restaurant administrators to manage menu items dynamically while providing customers with a clean, responsive online menu.

## Live Demo
- **Public Menu:** [https://castellina-menu.freehosting.dev/](https://castellina-menu.freehosting.dev/)
- **Admin Login:** [https://castellina-menu.freehosting.dev/login.php](https://castellina-menu.freehosting.dev/login.php)

## Key Features
- **Customer Menu View (`index.php`):** Responsive CSS Grid layout displaying dishes, drinks, and desserts with instant category filtering (no page reload), availability badges, and a quick-view item details modal.
- **Admin Authentication (`login.php` / `logout.php`):** Session-based authentication using `password_verify()` and `session_regenerate_id(true)` to protect administrative routes.
- **Full CRUD Operations:**
  - **Create (`add_item.php`):** Add new menu items with client-side & server-side validation and secure image uploading (`finfo` MIME validation, max 2MB).
  - **Read (`index.php` & `manage_menu.php`):** Fetch and filter items dynamically by category or search keyword.
  - **Update (`edit_item.php` & `toggle_status.php`):** Edit item details/images or toggle item availability in real time via AJAX Fetch API.
  - **Delete (`manage_menu.php`):** Secure POST deletion with CSRF token verification and confirmation prompt.
- **Security Best Practices:** PDO prepared statements (`EMULATE_PREPARES = false`), XSS output escaping (`htmlspecialchars`), CSRF protection tokens, and `.htaccess` upload directory hardening.

## Project Structure
```text
castellina-menu/
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── images/
│   │   └── default-food.svg
│   └── js/
│       └── main.js
├── config/
│   ├── db.example.php
│   └── db.php              # Ignored by Git (create from db.example.php)
├── includes/
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── uploads/
│   ├── .gitkeep
│   ├── .htaccess
│   └── *.jpg               # Sample food images
├── .gitignore
├── 404.php
├── add_item.php
├── database.sql
├── edit_item.php
├── index.php
├── login.php
├── logout.php
├── manage_menu.php
├── README.md
└── toggle_status.php