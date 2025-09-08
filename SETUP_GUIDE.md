# Protector's Eye - Setup Guide

This guide will help you set up and run the Protector's Eye criminal database system.

## 🚀 Quick Start (Recommended - XAMPP)

### Step 1: Download and Install XAMPP
1. Go to https://www.apachefriends.org/
2. Download XAMPP for Windows
3. Install XAMPP (includes Apache, PHP, MySQL)
4. Start XAMPP Control Panel
5. Start **Apache** and **MySQL** services

### Step 2: Setup Project
1. Copy your project folder to `C:\xampp\htdocs\criminal-database`
2. Open browser and go to `http://localhost/criminal-database/setup_mysql.php`
3. Wait for database setup to complete
4. Go to `http://localhost/criminal-database/index.html`

### Step 3: Login
- **Admin**: username: `admin`, password: `password`
- **Officer**: username: `officer1`, password: `password`
- **User**: username: `user1`, password: `password`

## 🔧 Alternative Setup Options

### Option 1: WAMP Server
1. Download WAMP from https://www.wampserver.com/
2. Install and start WAMP
3. Copy project to `C:\wamp64\www\criminal-database`
4. Access via `http://localhost/criminal-database`

### Option 2: PostgreSQL (Original)
1. Install PostgreSQL from https://www.postgresql.org/download/
2. Create database: `criminal_database`
3. Update `config/database.php` with your credentials
4. Run `setup_database.php` to create tables

### Option 3: Docker (Advanced)
```bash
# Create docker-compose.yml
version: '3.8'
services:
  web:
    image: php:8.1-apache
    ports:
      - "8080:80"
    volumes:
      - .:/var/www/html
  db:
    image: postgres:13
    environment:
      POSTGRES_DB: criminal_database
      POSTGRES_USER: postgres
      POSTGRES_PASSWORD: password
    ports:
      - "5432:5432"
```

## 📁 File Structure After Setup

```
criminal-database/
├── css/styles.css              # External CSS
├── js/admin.js                 # Admin JavaScript
├── config/
│   ├── database.php            # PostgreSQL config
│   └── database_mysql.php      # MySQL config
├── admin/                      # Admin backend
├── samples/                    # Sample CSV files
├── index.html                  # Main entry point
├── admin_login.html            # Admin login
├── user_login.html             # User login
├── register.html               # User registration
├── admin_dashboard.html        # Admin panel
├── dashboard.php               # User dashboard
├── setup_mysql.php             # MySQL setup
├── setup_database.php          # PostgreSQL setup
└── [search pages]              # Search functionality
```

## 🗄️ Database Options

### MySQL (Easier - XAMPP)
- **File**: `database_schema_mysql.sql`
- **Setup**: `setup_mysql.php`
- **Config**: `config/database_mysql.php`

### PostgreSQL (Original)
- **File**: `database_schema.sql`
- **Setup**: `setup_database.php`
- **Config**: `config/database.php`

## 🔐 Default Credentials

| Role | Username | Password | Access |
|------|----------|----------|---------|
| Admin | admin | password | Full system access |
| Officer | officer1 | password | Search + limited admin |
| User | user1 | password | Search only |

## 📊 CSV Import

1. Login as admin
2. Go to Admin Dashboard → CSV Import tab
3. Select data type (criminals, officers, crimes, court_cases)
4. Upload CSV file
5. Check sample files in `samples/` directory

## 🛠️ Troubleshooting

### Common Issues:

**1. "Database connection failed"**
- Ensure XAMPP/WAMP is running
- Check MySQL/Apache services are started
- Verify database credentials in config files

**2. "Access denied" errors**
- Check file permissions
- Ensure web server has read/write access
- Verify PHP extensions are enabled

**3. "Page not found" errors**
- Ensure project is in correct directory (`htdocs` or `www`)
- Check URL path is correct
- Verify Apache is running

**4. CSV import fails**
- Check CSV format matches documentation
- Ensure required fields are present
- Verify file encoding is UTF-8

### Required PHP Extensions:
- PDO
- PDO_MySQL (for MySQL)
- PDO_PGSQL (for PostgreSQL)
- File upload support

## 🌐 Access URLs

After setup, access the system at:
- **Main Page**: `http://localhost/criminal-database/index.html`
- **Admin Login**: `http://localhost/criminal-database/admin_login.html`
- **User Login**: `http://localhost/criminal-database/user_login.html`
- **User Dashboard**: `http://localhost/criminal-database/dashboard.php`
- **Admin Dashboard**: `http://localhost/criminal-database/admin_dashboard.html`

## 📝 Notes

- **No inline CSS**: All styles are in `css/styles.css`
- **Role-based access**: Different features for admin, officer, user
- **CSV import**: Admin can bulk import data
- **Responsive design**: Works on desktop and mobile
- **Secure authentication**: Password hashing and session management

## 🆘 Support

If you encounter issues:
1. Check the error messages
2. Verify all services are running
3. Check file permissions
4. Ensure database is properly configured
5. Check PHP error logs in XAMPP/WAMP
