# VB Support Ticket System
**CodeIgniter 3 + MySQL + Bootstrap 4**

---

## Requirements
- PHP 7.4+
- MySQL 5.7+
- Apache with mod_rewrite enabled
- CodeIgniter 3.x (download separately)

---

## Installation Steps

### 1. Download CodeIgniter 3
Download CI3 from https://codeigniter.com/userguide3/installation/downloads.html

### 2. Set Up Project
```
/var/www/html/support_system/          ← root
    ├── application/                   ← copy this folder from our package
    ├── assets/                        ← copy this folder from our package
    ├── sql/                           ← database schema
    ├── .htaccess                      ← copy from our package
    ├── system/                        ← from CodeIgniter download
    └── index.php                      ← from CodeIgniter download
```

### 3. Import Database
```sql
mysql -u root -p < sql/support_system.sql
```

### 4. Configure Database
Edit `application/config/database.php`:
```php
'hostname' => 'localhost',
'username' => 'your_mysql_user',
'password' => 'your_mysql_password',
'database' => 'vb_support',
```

### 5. Set Base URL
Edit `application/config/config.php`:
```php
$config['base_url'] = 'http://localhost/support_system/';
```

### 6. Enable mod_rewrite
```bash
sudo a2enmod rewrite
sudo service apache2 restart
```

### 7. Set Permissions
```bash
chmod 777 application/cache/
chmod 777 application/logs/
mkdir -p public/uploads && chmod 777 public/uploads
```

---

## Demo Accounts (password: password)

| Role      | Email              |
|-----------|--------------------|
| Employee  | john@vb.com        |
| Helpdesk  | helpdesk@vb.com    |
| Support   | alex@vb.com        |
| HR        | hradmin@vb.com     |

---

## Ticket Workflow

```
Employee (L1)      → Creates ticket (Status: Open)
Helpdesk/HR (L2)   → Reviews & assigns (Status: Assigned / Rejected)
Support Team (L3)  → Resolves (Status: In Progress → Resolved)
HR (L4)            → Closes (Status: Closed)
```

---

## Features
- Role-based access (Employee / Helpdesk / Support / HR / Admin)
- 4-level ticket workflow with audit trail
- Analytics dashboard with Chart.js (bar charts, time-series)
- Category-based ticket classification
- Priority management (Low / Medium / High / Critical)
- File attachments for resolution proof
- Search & filter on ticket listing
- Responsive Bootstrap 4 UI matching the VB design system
