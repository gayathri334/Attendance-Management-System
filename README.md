<<<<<<< HEAD
# EduTrack - Professional Attendance Management System

[![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Database](https://img.shields.io/badge/Database-MySQL%208.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Frontend](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](LICENSE)

**EduTrack** is a modern, institution-grade Attendance Management System built with PHP (PDO), MySQL, and modern frontend technologies. Designed for educational institutions and organizations, it provides seamless role-based workflows for Administrators, Teachers, and Students.

---

## 🌟 Key Features

### 🛡️ Authentication & Security
- **PDO Prepared Statements**: 100% protection against SQL Injection.
- **Password Hashing**: Secure authentication using `password_hash()` and BCRYPT algorithms.
- **CSRF Token Protection**: Double-submit cookie pattern on all state-modifying forms.
- **Role-Based Access Control (RBAC)**: Strict role guards for `Admin`, `Teacher`, and `Student`.
- **Session Security**: Auto-regeneration on login and inactivity timeout enforcement.

### 📊 Dashboard & UI/UX Features
- **Institutional Styling**: Clean interface using Bootstrap 5, custom Google Fonts (`Outfit` & `Inter`), glassmorphism elements, and dark/light mode toggle.
- **Admin Dashboard**: System-wide attendance metrics, Chart.js weekly trend line & daily status pie charts, user management (CRUD), and audit logs.
- **Teacher Workspace**: Class roster selector, bulk attendance marking (Present/Absent/Late/Leave), same-day update controls, and quick preset buttons.
- **Student Portal**: Attendance percentage progress gauge, interactive **FullCalendar.js** monthly history grid, and low-attendance warnings (<75%).
- **Reports & Export**: One-click attendance report generator exporting to clean CSV datasets.

---

## 📁 Folder Structure

```
Attendance-Management-System/
├── config/
│   ├── config.php          # Database credentials & app constants
│   └── db.php              # PDO Database connection singleton
├── database/
│   └── schema.sql          # MySQL database schema & sample seed data
├── includes/
│   ├── header.php          # Meta tags, CDN dependencies, top navbar
│   ├── footer.php          # JS scripts, DataTables, FullCalendar, closing tags
│   ├── sidebar.php         # Role-aware sidebar menu
│   ├── auth-check.php      # Session & RBAC verification helpers
│   └── csrf.php             # CSRF token generator & validator
├── assets/
│   ├── css/
│   │   └── style.css       # Institutional design system & status colors
│   └── js/
│       └── main.js         # Theme switcher & toast auto-dismiss
├── admin/
│   ├── dashboard.php       # Admin metrics & Chart.js visual analytics
│   └── users.php           # User CRUD management table
├── teacher/
│   ├── dashboard.php       # Teacher assigned classes summary
│   └── mark-attendance.php # Interactive batch attendance sheet
├── student/
│   └── dashboard.php       # Student score gauge & FullCalendar tracker
├── api/
│   └── export-report.php   # Report export endpoint (CSV)
├── uploads/
│   └── profiles/           # User avatar directory
├── index.php               # Smart role-based router
├── login.php               # Card-based login with CSRF
├── register.php            # User registration with password hashing
└── logout.php              # Session cleanup & exit
```

---

## 🚀 Quick Setup & Installation

### 1. Requirements
- Web Server (Apache / Nginx / XAMPP / WampServer)
- PHP 8.0 or higher
- MySQL 5.7+ or MariaDB 10.2+

### 2. Database Configuration
1. Open your MySQL client (phpMyAdmin or CLI).
2. Create a new database named `attendance_system`.
3. Import `database/schema.sql` into your database.

```sql
CREATE DATABASE attendance_system;
USE attendance_system;
SOURCE /path/to/database/schema.sql;
```

### 3. Application Setup
1. Clone or extract this repository into your web server directory (`htdocs` or `www`).
2. Update database credentials in `config/config.php` if needed:
```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'attendance_system');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. Default Seeded Login Credentials
All default accounts share the password: `password123`

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@institution.edu` | `password123` |
| **Teacher** | `teacher@institution.edu` | `password123` |
| **Student** | `student@institution.edu` | `password123` |

---

## 📄 License
This project is open-source and available under the [MIT License](LICENSE).
=======
# Attendance-Management-System
>>>>>>> 28a9be6aba43a08c3b72bbd940703442e2ab34f0
