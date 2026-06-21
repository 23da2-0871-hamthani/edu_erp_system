# EduERP — Student Management System

A complete web-based ERP for small to medium educational institutions to manage student records, attendance, and fee payments.

## Tech Stack

- **Backend:** PHP 8.x (PDO, prepared statements)
- **Database:** MySQL 8.x
- **Frontend:** HTML5, CSS3, Bootstrap 5, Chart.js, vanilla JavaScript
- **Server:** Apache (XAMPP/WAMP/LAMP)

## Requirements

- PHP 8.0+
- MySQL 8.x
- Apache with mod_rewrite (optional)
- XAMPP or similar local stack


### 5. Start Apache & MySQL

Start both services in XAMPP Control Panel.

## Student Login

1. Log in as admin
2. Go to **Students** → select a student → **Create Login Account**
3. Copy the generated username and password for the student
4. Log out and log in with the student credentials

## Features

### Admin
- Dashboard with stats and Chart.js charts
- Student CRUD (add, edit, view, delete)
- Create/reset student login accounts
- Mark daily attendance by class
- Attendance reports with CSV export
- Fee management with invoices

### Student
- Personal dashboard
- Read-only profile
- Attendance history with monthly filter
- Fee/payment history with printable invoices

## Folder Structure

```
config/          Database & app settings
includes/        Shared layouts, auth guards, helpers
auth/            Login & logout
admin/           Admin modules
student/         Student portal
assets/          CSS, JS, images
database/        SQL schema & seed data
```

## Security

- Passwords hashed with bcrypt (`password_hash`)
- CSRF tokens on all forms
- Session-based auth with timeout (30 min)
- Role-based access guards
- PDO prepared statements throughout
- Output escaped with `htmlspecialchars()`

## Sample Data

The SQL seed includes 3 sample students, attendance records, and fee entries for testing.

## License

Built for educational use.

