# AATOL – Advance All The Things Online Library

A production-ready digital examination library for secondary school students.
Built with **PHP 8+**, **MySQL 8+**, and **Apache** on **Kali Linux**.

---

## Table of Contents

1. [Features](#features)
2. [Project Structure](#project-structure)
3. [Requirements](#requirements)
4. [Installation](#installation)
5. [Apache Virtual Host](#apache-virtual-host)
6. [Database Setup](#database-setup)
7. [First Run / Setup Script](#first-run--setup-script)
8. [Default Admin Credentials](#default-admin-credentials)
9. [Adding More Admins](#adding-more-admins)
10. [Usage Guide](#usage-guide)
11. [Security Notes](#security-notes)
12. [File Permissions](#file-permissions)
13. [Troubleshooting](#troubleshooting)

---

## Features

### Student Portal
- Register with full name, email, password, phone, gender, age, school
- Login with first name, last name, and password
- Browse all past examinations (NECTA, Mock, Normal)
- Filter by **Form** (1–6), **Exam Type**, and **Year** (2019–present)
- Download examinations as **PDF**
- Download tracking (logged per student)

### Admin Portal
- Secure login with Admin ID format `M-xxxx-xxxx-M-xxxx-xxxx-M`
- Upload examinations (Form, Type, Year, PDF file — max 20 MB)
- Delete any uploaded examination
- View download statistics per exam (bar chart)
- View student statistics (total, by gender)
- View monthly registration trends

---

## Project Structure

```
AATOL/
├── README.md
├── database/
│   └── aatol.sql              ← Database creation script
└── www/                       ← Web root (point Apache here)
    ├── index.php              ← Landing page
    ├── .htaccess              ← Apache rules & security headers
    ├── config/
    │   └── db.php             ← DB credentials & PDO connection
    ├── includes/
    │   ├── session.php        ← Session helpers, CSRF, flash messages
    │   └── functions.php      ← Sanitisation & utility helpers
    ├── assets/
    │   ├── css/
    │   │   ├── main.css
    │   │   ├── auth.css
    │   │   └── dashboard.css
    │   └── js/
    │       ├── main.js
    │       └── validation.js
    ├── student/
    │   ├── auth.php           ← Login / Register choice
    │   ├── login.php
    │   ├── register.php
    │   ├── dashboard.php      ← Exam library + filter
    │   ├── download.php       ← Serves PDF & logs download
    │   └── logout.php
    ├── admin/
    │   ├── login.php
    │   ├── dashboard.php
    │   ├── upload.php
    │   ├── delete.php
    │   ├── stats.php
    │   └── logout.php
    ├── uploads/
    │   └── exams/             ← Uploaded PDFs (chmod 750)
    └── scripts/
        ├── setup.php          ← One-time password hash reset
        └── add_admin.php      ← CLI script to add new admins
```

---

## Requirements

| Component | Minimum Version |
|-----------|----------------|
| Apache    | 2.4+           |
| PHP       | 8.0+           |
| MySQL     | 8.0+ or MariaDB 10.4+ |
| PHP Extensions | `pdo_mysql`, `fileinfo`, `mbstring` |

### Install on Kali Linux

```bash
sudo apt update
sudo apt install -y apache2 mysql-server php php-mysql php-mbstring php-fileinfo libapache2-mod-php

# Enable required Apache modules
sudo a2enmod rewrite headers

sudo systemctl enable apache2 mysql
sudo systemctl start  apache2 mysql
```

---

## Installation

### 1. Copy files to web root

```bash
# Copy project www/ into Apache web root
sudo cp -r /home/liberatus/AATOL/www/ /var/www/html/aatol

# Set ownership
sudo chown -R www-data:www-data /var/www/html/aatol
```

### 2. Set correct permissions

```bash
sudo find /var/www/html/aatol -type d -exec chmod 755 {} \;
sudo find /var/www/html/aatol -type f -exec chmod 644 {} \;

# Uploads folder needs write permission for www-data
sudo chmod 750 /var/www/html/aatol/uploads/exams
sudo chown www-data:www-data /var/www/html/aatol/uploads/exams

# Protect sensitive folders
sudo chmod 710 /var/www/html/aatol/config
sudo chmod 710 /var/www/html/aatol/includes
```

---

## Apache Virtual Host

### Option A – Sub-directory (Recommended for quick setup)

The website will be accessible at **http://localhost/aatol/**

Edit `/etc/apache2/apache2.conf` or create `/etc/apache2/conf-available/aatol.conf`:

```apache
<Directory /var/www/html/aatol>
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```

Enable and reload:

```bash
sudo a2enconf aatol
sudo systemctl reload apache2
```

### Option B – Virtual Host (Dedicated domain)

Create `/etc/apache2/sites-available/aatol.conf`:

```apache
<VirtualHost *:80>
    ServerName aatol.local
    DocumentRoot /var/www/html/aatol

    <Directory /var/www/html/aatol>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog  ${APACHE_LOG_DIR}/aatol-error.log
    CustomLog ${APACHE_LOG_DIR}/aatol-access.log combined
</VirtualHost>
```

Enable and reload:

```bash
sudo a2ensite aatol
sudo systemctl reload apache2

# Add to /etc/hosts for local testing
echo "127.0.0.1 aatol.local" | sudo tee -a /etc/hosts
```

> If using Option B, update `SITE_URL` in `config/db.php` and all `/aatol/` path prefixes
> in PHP files to `/` or your domain.

---

## Database Setup

### 1. Secure MySQL (first time only)

```bash
sudo mysql_secure_installation
```

### 2. Create database user

```bash
sudo mysql -u root -p
```

```sql
CREATE USER 'aatol_user'@'localhost' IDENTIFIED BY 'AatolDB@2026!';
GRANT ALL PRIVILEGES ON aatol_db.* TO 'aatol_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3. Import the database

```bash
sudo mysql -u root -p < /home/liberatus/AATOL/database/aatol.sql
```

### 4. Update credentials in config

Edit `/var/www/html/aatol/config/db.php` and confirm these match:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'aatol_db');
define('DB_USER', 'aatol_user');
define('DB_PASS', 'AatolDB@2026!');
```

---

## First Run / Setup Script

After importing the database, run the setup script **once** to properly hash the default admin password:

```
http://localhost/aatol/scripts/setup.php?key=AATOL_SETUP_2026
```

**Delete the script immediately after:**

```bash
sudo rm /var/www/html/aatol/scripts/setup.php
```

---

## Default Admin Credentials

| Field      | Value                          |
|------------|-------------------------------|
| First Name | John                          |
| Last Name  | Admin                         |
| Admin ID   | `A-1234-5678-B-9012-3456-C`   |
| Password   | `Admin@AATOL2026!`            |

> **Change the password after first login** by editing the database directly or using `add_admin.php`.

---

## Adding More Admins

Admin registration is **not available via the browser** (by design).
Use the CLI script from the server terminal:

```bash
php /var/www/html/aatol/scripts/add_admin.php
```

The script will interactively prompt for:
- First name & last name
- Admin ID (format: `M-xxxx-xxxx-M-xxxx-xxxx-M`)
- Password (enforces strong password rules)

### Admin ID Format Explained

```
A - 1 2 3 4 - 5 6 7 8 - B - 9 0 1 2 - 3 4 5 6 - C
│   └──────┘ └──────┘   │   └──────┘ └──────┘   │
│   4 digits  4 digits   │   4 digits  4 digits   │
Letter                 Letter                   Letter
```

Example valid IDs:
- `A-1234-5678-B-9012-3456-C`
- `Z-0001-9999-A-2468-1357-B`
- `M-1111-2222-N-3333-4444-P`

---

## Usage Guide

### Students
1. Open `http://localhost/aatol/`
2. Click **Student Portal**
3. Register with your details (email must be unique)
4. Log in with your First Name, Last Name, and Password
5. Browse or filter examinations by Form, Type, and Year
6. Click **Download** to get the PDF

### Admins
1. Open `http://localhost/aatol/admin/login.php`
2. Enter First Name, Last Name, Admin ID, and Password
3. **Upload**: Go to *Upload Exam*, fill the form, attach a PDF
4. **Delete**: Click the Delete button on any examination card
5. **Statistics**: Go to *Statistics* for download rates and student data

---

## Security Notes

- All database queries use **PDO prepared statements** (SQL injection prevention)
- All output is escaped with `htmlspecialchars` (XSS prevention)
- CSRF tokens protect all POST forms
- Passwords are hashed with **bcrypt (cost=12)**
- File uploads are validated by **magic bytes** (not just extension)
- PHP execution is blocked in the `uploads/` directory
- `config/`, `includes/`, and `scripts/` are blocked from direct HTTP access
- Brute-force mitigated by a 500–600ms delay on failed login attempts
- `session_regenerate_id(true)` is called on every successful login

---

## File Permissions

| Path                     | Permission | Owner      |
|--------------------------|-----------|------------|
| `www/`                   | 755       | www-data   |
| `www/*.php`              | 644       | www-data   |
| `www/config/`            | 710       | www-data   |
| `www/includes/`          | 710       | www-data   |
| `www/uploads/exams/`     | 750       | www-data   |
| Uploaded PDF files       | 640       | www-data   |

---

## Troubleshooting

| Problem | Solution |
|---------|----------|
| Blank white page | Enable PHP errors: `php_flag display_errors On` in `.htaccess` temporarily |
| `mod_rewrite` not working | Run `sudo a2enmod rewrite && sudo systemctl reload apache2` |
| Database connection failed | Verify credentials in `config/db.php` match MySQL user |
| File upload fails | Check `www/uploads/exams/` is writable by `www-data` |
| 403 Forbidden on uploads | Check `.htaccess` in `uploads/exams/` allows PDF files |
| Admin ID validation error | Ensure format is exactly `M-xxxx-xxxx-M-xxxx-xxxx-M` |
| Sessions not persisting | Ensure `session.save_path` is writable in `php.ini` |

---

## License

This project is intended for educational use within secondary school institutions.
&copy; 2026 AATOL – Advance All The Things Online Library.
