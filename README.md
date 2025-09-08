# Protector's Eye - Criminal Database System

A comprehensive web-based criminal database management system built with HTML, CSS, JavaScript, PHP, and PostgreSQL.

## Features

- **User Authentication**: Secure login system with role-based access
- **Criminal Search**: Search criminals by name, age, gender
- **Crime Search**: Search crimes by type with detailed information
- **Court Case Search**: Search court cases by case number and status
- **Officer Search**: Search police officers by various criteria
- **Database Integration**: Full PostgreSQL database integration

## Prerequisites

- Web server (Apache/Nginx)
- PHP 7.4 or higher
- PostgreSQL 12 or higher
- PHP PDO PostgreSQL extension

## Installation

1. **Clone or download the project files** to your web server directory

2. **Install PostgreSQL** and create a database user:
   ```sql
   CREATE USER postgres WITH PASSWORD 'your_password';
   CREATE DATABASE criminal_database OWNER postgres;
   GRANT ALL PRIVILEGES ON DATABASE criminal_database TO postgres;
   ```

3. **Configure database connection**:
   - Edit `config/database.php`
   - Update the database credentials:
     ```php
     private $host = 'localhost';
     private $db_name = 'criminal_database';
     private $username = 'postgres';
     private $password = 'your_password'; // Change this
     private $port = '5432';
     ```

4. **Set up the database**:
   - Open your web browser and navigate to `http://your-domain/setup_database.php`
   - This will create all necessary tables and insert sample data

5. **Access the application**:
   - Navigate to `http://your-domain/dashboard (1).html`
   - Click "Login" to access the system

## Default Login Credentials

- **Admin**: username: `admin`, password: `password`
- **Officer**: username: `officer1`, password: `password`
- **User**: username: `user1`, password: `password`

## File Structure

```
criminal database/
├── config/
│   └── database.php          # Database configuration
├── login.html                # Login page
├── dashboard (1).html        # Main dashboard
├── criminal_search (1).html  # Criminal search page
├── crime_search (1).html     # Crime search page
├── court_search (1).html     # Court case search page
├── officer_search.html       # Officer search page
├── login.php                 # Login authentication
├── logout.php                # Logout functionality
├── search_criminals.php      # Criminal search backend
├── search_crimes.php         # Crime search backend
├── search_court_cases.php    # Court case search backend
├── search_officers.php       # Officer search backend
├── database_schema.sql       # Database schema
├── setup_database.php        # Database setup script
└── README.md                 # This file
```

## Database Schema

The system uses the following main tables:
- `users` - User authentication and roles
- `criminals` - Criminal records
- `crimes` - Crime types and descriptions
- `criminal_records` - Links criminals to crimes
- `court_cases` - Court case information
- `officers` - Police officer records

## Usage

1. **Login**: Use the provided credentials to log in
2. **Search Criminals**: Enter name, age, or gender to search
3. **Search Crimes**: Select crime type to view related information
4. **Search Court Cases**: Enter case number or select status
5. **Search Officers**: Search by name, badge number, department, or rank

## Security Features

- Password hashing using PHP's `password_hash()`
- Session management for user authentication
- SQL injection prevention using prepared statements
- Role-based access control

## Troubleshooting

- **Database Connection Error**: Check PostgreSQL service is running and credentials are correct
- **Permission Denied**: Ensure web server has read/write permissions to the project directory
- **PHP Errors**: Check PHP error logs and ensure all extensions are installed

## Support

For technical support or questions, please check the error logs and ensure all prerequisites are met.

## License

This project is for educational and demonstration purposes.
