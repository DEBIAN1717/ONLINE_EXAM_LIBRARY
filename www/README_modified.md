
### Install on Kali Linux

```bash
sudo apt update

sudo apt install -y apache2 mariadb-server php php-mysql php-mbstring php-fileinfo libapache2-mod-php

# Enable required Apache modules

sudo a2enmod rewrite headers

sudo systemctl enable apache2 mysql

sudo systemctl start  apache2 mysql

sudo systemctl restart apache2
```

---

## Installation

```bash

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

### Option A – Sub-directory (Recommended for quick setup)


` or create `/etc/apache2/conf-available/aatol.conf`:

```
<Directory /var/www/html/aatol>
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>

```

Enable and reload:

```bash
sudo apachectl configtest
sudo a2enconf aatol
sudo systemctl reload apache2
```

```
# Add to /etc/hosts for local testing
echo "127.0.0.1 aatol.local" | sudo tee -a /etc/hosts
```

---

## Database Setup

### 1. Secure MySQL (first time only)

```bash

sudo mariadb-secure-installation

sudo systemctl status apache2
sudo systemctl status mariadb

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
sudo mysql -u root -p < /var/www/html/database/aatol.sql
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

```
mv /var/www/html/aatol/scripts/setup.php 
   /var/www/html/aatol/setup.php
```
### The change the setup.php from
```
require_once dirname(__DIR__) . '/config/db.php';

to

require_once __DIR__ . '/config/db.php';
```
### Re run the Web page
```
http://localhost/aatol/setup.php?key=AATOL_SETUP_2026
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
```
php /var/www/html/aatol/scripts/add_admin.php
```

The script will interactively prompt for:
- First name & last name
- Admin ID (format: `M-xxxx-xxxx-M-xxxx-xxxx-M`)
- Password (enforces strong password rules)

