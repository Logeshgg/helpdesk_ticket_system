# IT Helpdesk Ticket Management System

A complete enterprise-grade IT Helpdesk system built with **Core PHP 8**, **MySQL**, **Bootstrap 5** — no frameworks.

---

## Features

- **3 Roles**: Admin / Agent / User with full RBAC
- **Ticket Lifecycle**: Open → Assigned → In Progress → Pending → Resolved → Closed
- **SLA Engine**: Auto-calculates due dates, live countdown timers, breach detection
- **Ticket Timeline**: Full activity log per ticket
- **Internal Notes**: Agent-only private comments
- **File Attachments**: Per ticket and per reply
- **Reports**: Agent, Department, SLA, Monthly with charts
- **Admin Panel**: Full CRUD for Users, Agents, Departments, Categories, Priorities, Statuses
- **Audit Logs + Login Logs**
- **Email Notification Queue** (dummy/pluggable)
- **CSRF Protection + SQL Injection Protection + XSS Protection**
- **Responsive Bootstrap 5 UI with Chart.js dashboards**

---

## Tech Stack

| Layer      | Tech                        |
|------------|-----------------------------|
| Backend    | PHP 8 (Core — no framework) |
| Database   | MySQL 5.7+ / MariaDB 10+    |
| Frontend   | HTML5, CSS3, Bootstrap 5    |
| JS         | Vanilla JS + Chart.js       |
| Server     | Apache + Linux              |

---

## Folder Structure

```
helpdesk/
├── index.php               ← Front controller (all routes)
├── .htaccess               ← Apache rules + security
├── config/
│   ├── config.php          ← App config (DB credentials etc.)
│   └── database.php        ← PDO singleton
├── includes/
│   ├── init.php            ← Bootstrap loader
│   ├── session.php         ← Session management
│   └── functions.php       ← Global helpers
├── models/
│   ├── UserModel.php
│   ├── TicketModel.php
│   └── Models.php          ← Dept, Category, Priority, Status, Settings
├── controllers/
│   ├── auth/               ← login, register, logout, forgot_password
│   ├── tickets/            ← list, create, view, reply, assign, close, reopen
│   ├── admin/              ← users, agents, departments, categories, priorities, statuses, settings, logs
│   ├── reports/            ← index, agent, department, sla, monthly
│   ├── ajax/               ← tickets, agents, dashboard
│   ├── dashboard.php
│   ├── profile.php
│   └── change_password.php
├── views/
│   ├── partials/           ← head, navbar, sidebar, footer, layout
│   ├── auth/               ← login, register, forgot_password
│   ├── tickets/            ← list, create, view, assign
│   ├── admin/              ← users, agents, departments, categories, priorities, statuses, settings, audit_logs, login_logs
│   ├── reports/            ← index, agent, department, sla, monthly
│   ├── errors/             ← 403, 404
│   ├── dashboard.php
│   ├── profile.php
│   └── change_password.php
├── assets/
│   ├── css/style.css       ← Custom styles
│   ├── js/app.js           ← Custom JS
│   ├── images/
│   └── uploads/            ← User uploads (writable)
└── database/
    └── helpdesk.sql        ← Complete schema + sample data
```

---

## Installation

### Requirements
- PHP 8.0+
- MySQL 5.7+ / MariaDB 10+
- Apache with `mod_rewrite` enabled
- Linux (Ubuntu 20.04+ recommended)

---

### Step 1 — Clone / Upload Files

```bash
# Place project in Apache web root
sudo cp -r helpdesk/ /var/www/html/
```

### Step 2 — Create Database

```bash
mysql -u root -p
```

```sql
CREATE DATABASE helpdesk_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'helpdesk'@'localhost' IDENTIFIED BY 'StrongPassword123!';
GRANT ALL PRIVILEGES ON helpdesk_db.* TO 'helpdesk'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Step 3 — Import Schema

```bash
mysql -u root -p helpdesk_db < /var/www/html/helpdesk/database/helpdesk.sql
```

### Step 4 — Configure App

Edit `/var/www/html/helpdesk/config/config.php`:

```php
define('APP_URL',  'http://yourdomain.com/helpdesk');
define('DB_HOST',  'localhost');
define('DB_USER',  'helpdesk');
define('DB_PASS',  'StrongPassword123!');
define('DB_NAME',  'helpdesk_db');
```

### Step 5 — Set Permissions

```bash
# Uploads directory must be writable
sudo chown -R www-data:www-data /var/www/html/helpdesk/assets/uploads/
sudo chmod -R 755 /var/www/html/helpdesk/
sudo chmod -R 775 /var/www/html/helpdesk/assets/uploads/
```

### Step 6 — Apache Virtual Host

```bash
sudo nano /etc/apache2/sites-available/helpdesk.conf
```

```apache
<VirtualHost *:80>
    ServerName helpdesk.yourdomain.com
    DocumentRoot /var/www/html/helpdesk

    <Directory /var/www/html/helpdesk>
        AllowOverride All
        Require all granted
        Options -Indexes
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/helpdesk_error.log
    CustomLog ${APACHE_LOG_DIR}/helpdesk_access.log combined
</VirtualHost>
```

```bash
sudo a2ensite helpdesk.conf
sudo a2enmod rewrite headers expires deflate
sudo systemctl restart apache2
```

### Step 7 — For Production

In `config/config.php`:

```php
define('APP_ENV',   'production');
define('APP_DEBUG', false);
```

---

## Default Login Credentials

| Role  | Email                  | Password   |
|-------|------------------------|------------|
| Admin | admin@helpdesk.com     | password   |
| Agent | ravi@helpdesk.com      | password   |
| Agent | priya@helpdesk.com     | password   |
| User  | logesh@example.com     | password   |

> **Change all passwords immediately after first login!**

---

## SLA Configuration

| Priority | SLA Hours | Color  |
|----------|-----------|--------|
| Critical | 4 hours   | Red    |
| High     | 8 hours   | Orange |
| Medium   | 24 hours  | Yellow |
| Low      | 48 hours  | Green  |

SLA breach is auto-detected on every page request and highlighted in the UI.

---

## Security Features

- CSRF token on every form
- PDO prepared statements (SQL injection safe)
- `htmlspecialchars()` on all output (XSS safe)
- Password hashing with `PASSWORD_BCRYPT`
- Session fixation protection (ID regeneration every 30 mins)
- `HttpOnly` + `SameSite=Strict` cookies
- Role-based access control on every route
- `Options -Indexes` in .htaccess
- Direct access to config/models/controllers blocked

---

## Database Schema (Key Tables)

```
users          → all roles (admin/agent/user)
departments    → IT Support, AWS, Application Support, etc.
categories     → Software Issue, Login Issue, VPN, etc.
priorities     → Critical / High / Medium / Low + SLA hours
statuses       → Open / Assigned / In Progress / Pending / Resolved / Closed / Rejected
tickets        → main ticket table with SLA fields
ticket_replies → comments + internal notes
ticket_attachments → uploaded files per ticket
ticket_activity_logs → full timeline per ticket
audit_logs     → system-wide audit trail
login_logs     → login success/failure log
email_notifications → dummy email queue
settings       → key-value system config
```

---

## License

MIT License — Free to use, modify, and deploy.
