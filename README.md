# Restaurant Ordering & Management System
**Hawassa University — InTe3112 Advanced Internet Programming**
**Academic Year 2025–2026**

---

## Project Overview

A web-based restaurant management system built with **PHP + MySQL + HTML/CSS/JavaScript + Bootstrap**.
Supports three user roles: **Customer**, **Staff**, and **Admin**.

---

## Setup Instructions

### Requirements
- XAMPP (Apache + MySQL)
- PHP 7.4 or higher
- Browser (Chrome / Firefox)

### Steps

**1. Copy the project**
Place the entire `restaurant/` folder inside:
```
C:\xampp\htdocs\restaurant\
```

**2. Create the database**
- Open `http://localhost/phpmyadmin`
- Click **New** → create database named `restaurant_db`
- Click the database → go to **SQL** tab
- Copy and paste the contents of `backend/scripts/initial.sql`
- Click **Go** to run it

**3. Configure database connection**
Open `backend/config/database.php` and update if needed:
```php
$db_host     = "localhost";
$db_username = "root";
$db_password = "";       // your MySQL password
$db_name     = "restaurant_db";
```

**4. Start the project**
Visit: `http://localhost/restaurant/frontend/pages/login.php`

---

## Demo Accounts

| Role     | Email                    | Password  |
|----------|--------------------------|-----------|
| Admin    | admin@restaurant.com     | password  |
| Staff    | staff@restaurant.com     | staff123  |
| Customer | Register a new account   | —         |

---

## Course Chapter Coverage

| Chapter | Topic | Where in project |
|---------|-------|-----------------|
| Ch. 1   | Server-side scripting basics, variables, constants, strings | `config/constants.php`, all PHP files |
| Ch. 2   | Forms, GET/POST, validation, loops, regex | `login.php`, `register.php`, `AuthService.php` |
| Ch. 3   | Files and directories | `FileUpload.php`, `logs/order_log.txt`, `uploads/` |
| Ch. 4   | Connect DB, CRUD, security | `database.php`, all models and services |
| Ch. 5   | Sessions and cookies | `AuthMiddleware.php`, `AuthService.php` |
| Ch. 6   | CMS concepts | Admin panel = custom CMS (see below) |

---

## Chapter 6 — CMS Comparison

Our Admin panel IS a Content Management System:

| CMS Feature | Our System |
|-------------|-----------|
| User interface | Admin dashboard pages |
| Role-based permissions | Admin / Staff / Customer roles |
| Content editing | Add / edit / delete food items |
| Centralized storage | MySQL database |
| Workflows | Order status flow: Pending → Preparing → Ready → Delivered |

Compared to **WordPress**: WordPress manages blog posts and pages. Our system manages food items and orders — same concept, different domain.

---

## Folder Structure

```
restaurant/
├── backend/
│   ├── config/          database.php, constants.php, cors.php
│   ├── controllers/     AuthController.php
│   ├── middleware/      AuthMiddleware.php
│   ├── models/          User.php, Food.php, Order.php
│   ├── services/        AuthService.php, OrderService.php
│   ├── utils/           Response.php, FileUpload.php
│   ├── scripts/         initial.sql
│   ├── uploads/         food images
│   ├── logs/            order_log.txt
│   └── index.php        entry point
│
└── frontend/
    ├── assets/css/      style.css
    ├── assets/js/       auth.js, orders.js
    ├── pages/           login.php, register.php, menu.php ...
    └── components/      header.php, footer.php
```
