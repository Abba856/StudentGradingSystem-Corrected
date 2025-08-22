# Student Grading System - Corrected - PHP

## Overview
This is a Student Grading System developed in PHP with MySQL database backend. The system allows administrators to manage students, courses, and grades, while students can view their results.

## Prerequisites
- PHP 5.6 or 7.4 (as recommended in the original documentation)
- MySQL/MariaDB database
- Web server (Apache, Nginx, etc.)

## Installation Instructions

### 1. Database Setup
1. Create a MySQL database named `resultgrading`
2. Import the database schema from `DATABASE FILE/resultgrading.sql`
   
### 2. Web Server Configuration
1. Place all files in your web server's document root
2. Ensure the web server has read/write permissions to all files and directories

### 3. Database Connection
1. Update the database connection settings in `includes/dbconnection.php` if needed:
   ```php
   $con=mysqli_connect("localhost", "root", "", "resultgrading");
   ```

## Login Credentials

### Admin Login
- Username: Admin
- Password: codestop

### Student Login
- Matric No: HND/SWD/23/0107
- Password: codestop

## Key Features Implemented/Fixed

### Security Improvements
- Fixed SQL injection vulnerabilities by adding input sanitization
- Made password handling consistent (MD5 hashing for both admin and student accounts)
- Added backward compatibility for existing plain text student passwords

## File Structure
```
├── adminLogin.php              # Admin login page
├── studentLogin.php            # Student login page
├── index.php                   # Main landing page
├── includes/                   # Common include files
│   ├── dbconnection.php        # Database connection
│   ├── session.php             # Session management
│   └── dataValues.php          # Data retrieval functions
├── superAdmin/                 # Super admin panel
│   ├── index.php               # Super admin dashboard
│   ├── createSchool.php        # Create school functionality
│   ├── editSchool.php          # Edit school functionality
│   ├── deleteSchool.php        # Delete school functionality
│   └── ...                     # Other admin features
├── student/                    # Student panel
│   ├── index.php               # Student dashboard
│   └── ...                     # Other student features
└── DATABASE FILE/              # Database files
    └── resultgrading.sql       # Main database schema
```