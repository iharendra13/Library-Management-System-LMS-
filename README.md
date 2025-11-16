# Library Management System

A modern, PHP-based library management system for managing books, students, teachers, and book issues with a clean, organized codebase.

## 🚀 Quick Start

### 1. Start XAMPP
- Open XAMPP Control Panel
- Start **Apache** and **MySQL**

### 2. Setup Database
**Option A: Automatic Setup (Recommended)**
- Go to: `http://localhost/library_Project/setup_database.php`
- This script will automatically create the database and import tables
- Click "Import SQL File Automatically" if tables are missing

**Option B: Manual Setup**
- Go to: `http://localhost/phpmyadmin`
- Create database: `library_managment`
- Import: `library_managment.sql`

### 3. Test Connection
- Go to: `http://localhost/library_Project/test_connection.php`
- Verify all checks pass

### 4. Access Application
- Go to: `http://localhost/library_Project/`
- Login with:
  - **Admin**: `idno1@gmail.com` / `123`
  - **Student**: `idno2@gmail.com` / `123`

## 📋 Features

- ✅ Modern, responsive UI design
- ✅ Admin Dashboard with full control
- ✅ Student/Teacher Login
- ✅ Book Management (Add, View, Delete)
- ✅ Book Request System
- ✅ Issue/Return Books
- ✅ Automatic Fine Calculation
- ✅ User Management
- ✅ Clean, organized codebase (MVC pattern)

## 📁 Project Structure

```
library_Project/
├── index.php                    # Login page
├── admin_dashboard.php          # Admin panel
├── user_dashboard.php           # Student/Teacher panel
├── actions.php                  # Action router
├── test_connection.php          # Database connection test
├── library_managment.sql        # Database schema
│
├── config/
│   └── database.php            # Database configuration
│
├── includes/
│   ├── auth.php               # Authentication functions
│   └── functions.php           # Helper functions
│
├── models/
│   └── LibraryModel.php         # Data access layer
│
├── controllers/
│   └── AuthController.php      # Authentication controller
│
├── assets/
│   └── css/
│       └── style.css           # Modern styling
│
└── images/                     # Images and icons
    ├── icon/                   # Icon files
    └── library.jpg             # Background image
```

## 🎨 Design Features

- Modern gradient background
- Clean card-based layouts
- Responsive design (mobile-friendly)
- Intuitive navigation
- Professional color scheme
- Smooth transitions and hover effects

## 🔧 Technical Details

### Architecture
- **MVC Pattern**: Separated concerns with Models, Views, and Controllers
- **PDO**: Secure database interactions with prepared statements
- **Session Management**: Secure authentication system
- **Password Hashing**: Bcrypt password hashing support

### Database
- MySQL/MariaDB database
- Foreign key constraints
- Indexed columns for performance
- Transaction support for data integrity

## 📝 Default Credentials

**Admin:**
- Email: `idno1@gmail.com`
- Password: `123`

**Student:**
- Email: `idno2@gmail.com`
- Password: `123`

## ⚠️ Security Notes

- Change default passwords in production
- Update database credentials in `config/database.php` if needed
- Ensure `uploads/` directory has proper permissions
- Use HTTPS in production environments

## 🛠️ Configuration

### Database Configuration
Edit `config/database.php` to change database settings:
```php
private $host = 'localhost';
private $dbname = 'library_managment';
private $username = 'root';
private $password = '';
```

## 📚 Usage

### Admin Features
- Add/Delete Books
- View all books and their details
- Approve book requests
- Issue books directly
- Manage users (Add/Delete)
- View issue reports

### User Features
- View account information
- Browse available books
- Request books
- View issued books
- Return books (if no fine)
- View fines

## 🧪 Testing

Run `test_connection.php` to verify your setup:
```
http://localhost/library_Project/test_connection.php
```

This will check:
- Database connection
- Required tables existence
- Admin account availability

## 📦 Requirements

- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Apache web server
- PDO extension enabled

## 🔄 Migration from Old Version

If you're upgrading from the old version:
1. Backup your database
2. The new structure is backward compatible
3. All existing data will work with the new system
4. Old files have been removed for cleaner codebase

---

**Need Help?** Check the database connection test page for troubleshooting.
