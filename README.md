# 🛒 2DEC MALL – E-commerce Website

> **A fully functional e-commerce platform** for managing products, user authentication, and orders.

[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Status](https://img.shields.io/badge/Status-Development-yellow?style=for-the-badge)](https://github.com/Ahmed-Al-Aini/2dec_mall)

---

## 🎯 Overview

**2DEC MALL** is a web-based e-commerce solution designed to provide a seamless shopping experience. It includes separate interfaces for customers and administrators, allowing for efficient product management and order processing.

---

## ✨ Key Features (Planned & Implemented)

| Module | Status | Description |
| :--- | :---: | :--- |
| **User Authentication** | ✅ | Login & registration system for customers. |
| **Admin Panel** | ✅ | Dedicated interface for managing products and orders. |
| **Product Catalog** | ✅ | Browse products with categorization. |
| **Shopping Cart** | ⏳ | Add/remove items for purchase. |
| **Order Management** | ⏳ | Track customer orders from cart to checkout. |

*(✅ = Implemented, ⏳ = In Progress)*

---

## 🛠️ Tech Stack

- **Backend:** PHP (Native)
- **Database:** MySQL
- **Frontend:** HTML, CSS, Hack
- **Architecture:** Standard PHP (Admin/User separation)

---

## 🚀 Quick Start (Local Installation)

### Prerequisites
- PHP 8.0+
- MySQL 5.7+
- Web Server (XAMPP/WAMP/LAMP)

### Installation Steps

```bash
# 1. Clone the repository
git clone https://github.com/Ahmed-Al-saidi/2dec_mall.git

# 2. Move to your web server directory (e.g., htdocs for XAMPP)

# 3. Import the database
# - Open phpMyAdmin
# - Create a new database (e.g., '2dec_mall')
# - Import the SQL file from the /sql folder

# 4. Configure database connection
# - Locate and edit the database configuration file (likely in /config)
# - Update with your database credentials (host, username, password, dbname)

# 5. Access the website
# - Frontend: http://localhost/2dec_mall
# - Admin Panel: http://localhost/2dec_mall/admin
```

⚠️ Note: This is a development version. Database config file path may vary. Check the /config directory.

---

📂 Project Structure

```
2dec_mall/
├── admin/          # Admin dashboard controllers & views
├── auth/           # Login, registration, and logout logic
├── config/         # Database configuration files
├── css/            # Stylesheets
├── images/         # Product and UI images
├── shop/           # Customer-facing pages (product listing, cart)
├── sql/            # Database schema (import this file)
└── index.php       # Main entry point (homepage)
```

---

🤝 Contributing

This is a personal learning project. However, suggestions and feedback are welcome. Feel free to open an issue.

---

📄 License

This project is for educational purposes. No specific license is applied.

---

⭐ If you find this project interesting, feel free to star it!


