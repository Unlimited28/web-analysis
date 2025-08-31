# Royal Ambassadors OGBC Portal

A comprehensive web portal for managing the Royal Ambassadors program under Ogun State Baptist Convention (OGBC). This system provides user management, examination system, payment tracking, and administrative tools for the 25 associations under OGBC.

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [System Requirements](#system-requirements)
- [Local Development Setup (XAMPP)](#local-development-setup-xampp)
- [Production Deployment (Namecheap VPS)](#production-deployment-namecheap-vps)
- [Database Setup](#database-setup)
- [Security Configuration](#security-configuration)
- [Testing & Verification](#testing--verification)
- [Project Structure](#project-structure)
- [API Documentation](#api-documentation)
- [Troubleshooting](#troubleshooting)
- [Maintenance](#maintenance)

## 🌟 Overview

The Royal Ambassadors OGBC Portal is a PHP-based web application built with a custom MVC framework. It serves the Royal Ambassadors program across 25 Baptist associations in Ogun State, Nigeria, providing tools for membership management, examination administration, payment processing, and communication.

### Key Statistics
- **25 Official Associations** managed
- **11 Hierarchical Ranks** from Candidate to Ambassador Plenipotentiary
- **3 User Roles**: Ambassador, Association President, Super Admin
- **Unique ID System**: OGBC/RA/XXXX format for all members
- **8 Core Modules**: Authentication, Exams, Payments, Content Management, etc.

## ✨ Features

### 🔐 **Authentication & User Management**
- Secure registration and login system with bcrypt password hashing
- Role-based access control (Ambassador, President, Super Admin)
- Unique ID generation (OGBC/RA/XXXX format)
- Profile management with avatar uploads
- Session security with CSRF protection

### 📚 **Examination System**
- Multiple-choice question creation and management
- Timed examination sessions with auto-grading
- Configurable pass marks and result approval workflow
- Progress tracking and digital certificates
- Comprehensive exam analytics

### 💰 **Payment Management**
- Multiple payment types (dues, exam fees, camp registration)
- Receipt upload and verification system
- Payment status tracking and approval workflow
- Financial reporting and analytics dashboard
- Super Admin approval system

### 📢 **Communication System**
- Role-based notification system
- Announcements and updates broadcasting
- Association-specific messaging
- Email integration (configurable SMTP)

### 📝 **Content Management**
- Blog system for news and updates
- Image gallery for events and activities
- Document management system
- Super Admin content control

### 🏕️ **Camp Registration**
- Excel file upload for participant lists
- Association-based registration management
- Participant tracking and comprehensive reporting

### 📊 **Reporting & Analytics**
- User statistics and demographics
- Payment reports and financial summaries
- Examination performance analytics
- Association activity reports

## 🖥️ System Requirements

### Minimum Server Requirements
- **PHP**: 7.4 or higher (8.0+ recommended)
- **MySQL**: 5.7 or higher (8.0+ recommended)
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Memory**: 512MB RAM (1GB+ recommended)
- **Storage**: 2GB free space minimum
- **SSL Certificate**: Required for production

### PHP Extensions Required
```bash
- php-mysql (PDO MySQL driver)
- php-json
- php-mbstring
- php-curl
- php-gd (for image processing)
- php-fileinfo
- php-zip
```

## 🏠 Local Development Setup (XAMPP)

### Step 1: Install XAMPP
1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install with PHP 8.0+ and MySQL components
3. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Project Setup
```bash
# Navigate to XAMPP htdocs directory
cd C:\xampp\htdocs  # Windows
cd /Applications/XAMPP/htdocs  # macOS
cd /opt/lampp/htdocs  # Linux

# Extract/Clone project
# If from zip file:
unzip royal-ambassadors-ogbc-portal.zip
cd royal-ambassadors-ogbc-portal

# If from git:
git clone <repository-url> royal-ambassadors-ogbc-portal
cd royal-ambassadors-ogbc-portal
```

### Step 3: Configure Environment
```bash
# Create environment file
cp .env.example .env
```

Edit `.env` for local development:
```env
# Database Configuration
DB_HOST=localhost
DB_NAME=ra_ogbc_portal
DB_USER=root
DB_PASS=

# App Configuration
APP_NAME="Royal Ambassadors OBC Portal"
APP_ENV=development
BASE_URL=http://localhost/royal-ambassadors-ogbc-portal
APP_KEY=your-local-secret-key-here

# Super Admin Setup
SUPER_ADMIN_PASSCODE=RABCN2024OGBC
PRESIDENT_PASSCODE=RABCNPRES2024

# File Upload Settings
MAX_FILE_SIZE=5242880
ALLOWED_IMAGE_TYPES=jpg,jpeg,png,gif
ALLOWED_DOC_TYPES=pdf,doc,docx
```

### Step 4: Database Setup (XAMPP)
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create database: `ra_ogbc_portal`
3. Set charset to `utf8mb4_unicode_ci`
4. Run migration: `http://localhost/royal-ambassadors-ogbc-portal/setup_database.php`
5. Click "Fresh Migration" to create all tables and seed data

### Step 5: Set Directory Permissions
```bash
# Create upload directories
mkdir -p public/uploads/{avatars,receipts,documents,gallery,camp_files}
mkdir -p logs storage/quarantine

# Set permissions (Linux/macOS)
chmod -R 755 public/uploads logs storage

# Windows: Right-click folders → Properties → Security → Give full control to IUSR
```

### Step 6: Test Local Installation
1. Visit: `http://localhost/royal-ambassadors-ogbc-portal`
2. Test login with default accounts:
   - **Super Admin**: admin@ogbc.org / password123
   - **President**: jane.smith@example.com / password123
   - **Ambassador**: john.doe@example.com / password123

## 🚀 Production Deployment (Namecheap VPS)

### Step 1: VPS Preparation

#### Connect to Your VPS
```bash
ssh root@your-vps-ip-address
# Enter your VPS root password
```

#### Update System
```bash
apt update && apt upgrade -y
```

#### Install LAMP Stack
```bash
# Install Apache
apt install apache2 -y
systemctl enable apache2
systemctl start apache2

# Install MySQL
apt install mysql-server -y
mysql_secure_installation
# Follow prompts: Y, 2, strong_password, Y, Y, Y, Y

# Install PHP 8.0
apt install software-properties-common -y
add-apt-repository ppa:ondrej/php -y
apt update
apt install php8.0 php8.0-mysql php8.0-curl php8.0-json php8.0-mbstring php8.0-xml php8.0-zip php8.0-gd php8.0-fileinfo libapache2-mod-php8.0 -y

# Enable required Apache modules
a2enmod rewrite
a2enmod ssl
a2enmod headers
systemctl restart apache2
```

### Step 2: SSL Certificate Setup
```bash
# Install Certbot
apt install certbot python3-certbot-apache -y

# Get SSL Certificate (replace with your domain)
certbot --apache -d yourdomain.com -d www.yourdomain.com
# Follow prompts and provide email address
```

### Step 3: Deploy Application Files

#### Upload Files to VPS
```bash
# Create web directory
mkdir -p /var/www/royal-ambassadors-ogbc

# Method 1: Upload via SCP (from local machine)
scp -r ./royal-ambassadors-ogbc-portal/* root@your-vps-ip:/var/www/royal-ambassadors-ogbc/

# Method 2: Clone from repository
cd /var/www/
git clone <your-repository-url> royal-ambassadors-ogbc

# Method 3: Upload via file manager/SFTP client
# Use FileZilla, WinSCP, or similar to upload files
```

#### Set Proper Permissions
```bash
chown -R www-data:www-data /var/www/royal-ambassadors-ogbc
chmod -R 755 /var/www/royal-ambassadors-ogbc
chmod -R 775 /var/www/royal-ambassadors-ogbc/public/uploads
chmod -R 775 /var/www/royal-ambassadors-ogbc/logs
chmod -R 775 /var/www/royal-ambassadors-ogbc/storage
chmod 600 /var/www/royal-ambassadors-ogbc/.env
```

### Step 4: Apache Virtual Host Configuration

#### Create Virtual Host File
```bash
nano /etc/apache2/sites-available/royal-ambassadors-ogbc.conf
```

#### Add Configuration
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/royal-ambassadors-ogbc
    
    <Directory /var/www/royal-ambassadors-ogbc>
        AllowOverride All
        Require all granted
        Options -Indexes +FollowSymLinks
    </Directory>
    
    # Logging
    ErrorLog ${APACHE_LOG_DIR}/royal-ambassadors-error.log
    CustomLog ${APACHE_LOG_DIR}/royal-ambassadors-access.log combined
    
    # Security Headers
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
    
    # Redirect to HTTPS
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</VirtualHost>

<VirtualHost *:443>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/royal-ambassadors-ogbc
    
    <Directory /var/www/royal-ambassadors-ogbc>
        AllowOverride All
        Require all granted
        Options -Indexes +FollowSymLinks
    </Directory>
    
    # Logging
    ErrorLog ${APACHE_LOG_DIR}/royal-ambassadors-ssl-error.log
    CustomLog ${APACHE_LOG_DIR}/royal-ambassadors-ssl-access.log combined
    
    # SSL Configuration (automatically added by Certbot)
    SSLEngine on
    # SSL certificates will be added by Certbot
</VirtualHost>
```

#### Enable Site
```bash
a2ensite royal-ambassadors-ogbc.conf
a2dissite 000-default.conf
systemctl reload apache2
```

### Step 5: Production Database Setup

#### Create Database and User
```bash
mysql -u root -p
```

```sql
CREATE DATABASE ra_ogbc_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'ra_user'@'localhost' IDENTIFIED BY 'YOUR_SECURE_PASSWORD_HERE';
GRANT ALL PRIVILEGES ON ra_ogbc_portal.* TO 'ra_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Configure Production Environment
```bash
cd /var/www/royal-ambassadors-ogbc
cp .env.example .env
nano .env
```

Update with production values:
```env
# Database Configuration
DB_HOST=localhost
DB_NAME=ra_ogbc_portal
DB_USER=ra_user
DB_PASS=YOUR_SECURE_PASSWORD_HERE

# App Configuration
APP_NAME="Royal Ambassadors OBC Portal"
APP_ENV=production
BASE_URL=https://yourdomain.com
APP_KEY=YOUR_SECURE_PRODUCTION_KEY_HERE

# Super Admin Setup
SUPER_ADMIN_PASSCODE=RABCN2024OGBC
PRESIDENT_PASSCODE=RABCNPRES2024

# File Upload Settings
MAX_FILE_SIZE=10485760
ALLOWED_IMAGE_TYPES=jpg,jpeg,png,gif
ALLOWED_DOC_TYPES=pdf,doc,docx

# Email Configuration (Optional)
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USERNAME=your-email@gmail.com
SMTP_PASSWORD=your-app-password
FROM_EMAIL=noreply@yourdomain.com
FROM_NAME="Royal Ambassadors OGBC"
```

## 🗄️ Database Setup

### Run Database Migration
Visit `https://yourdomain.com/setup_database.php` and click "Fresh Migration"

The migration creates:
- **25 Official Associations** (as per OGBC structure)
- **11 Rank Levels** (Candidate to Ambassador Plenipotentiary)
- **Sample Users** for testing
- **Sample Exams and Questions**
- **Payment and Notification Systems**

### Default Login Accounts
```
Super Admin:
- Email: admin@ogbc.org
- Password: password123

Association President:
- Email: jane.smith@example.com
- Password: password123

Ambassador:
- Email: john.doe@example.com
- Password: password123
```

## 🔒 Security Configuration

### Production Security Features (Already Implemented)
- **HTTPS Enforcement** with HSTS headers
- **Content Security Policy (CSP)** headers
- **XSS and Clickjacking Protection**
- **File Upload Security** with malware scanning
- **SQL Injection Prevention** via PDO prepared statements
- **CSRF Protection** with token validation
- **Session Security** with secure cookie settings
- **Rate Limiting** configuration
- **Directory Protection** for sensitive files

### Additional Security Hardening
```bash
# Firewall Configuration
ufw allow OpenSSH
ufw allow 'Apache Full'
ufw enable

# Disable PHP Error Display in Production
nano /etc/php/8.0/apache2/php.ini
# Set: display_errors = Off
# Set: log_errors = On

# Regular Security Updates
nano /root/security_update.sh
```

```bash
#!/bin/bash
# Automated security updates
apt update && apt upgrade -y
certbot renew --quiet
systemctl restart apache2
```

```bash
chmod +x /root/security_update.sh
# Add to crontab for weekly updates
echo "0 2 * * 0 /root/security_update.sh" | crontab -
```

## 🧪 Testing & Verification

### System Functionality Test
Visit `https://yourdomain.com/test_system_functionality.php` to run comprehensive tests:

- Environment Configuration
- Database Connection
- Required Directories
- File Upload Security
- Database Tables
- Security Headers
- PHP Configuration
- File Permissions
- Session Security
- Application Constants

### Manual Testing Checklist
- [ ] User registration and login
- [ ] File upload functionality
- [ ] Examination system
- [ ] Payment receipt upload
- [ ] Admin panel access
- [ ] Email notifications (if configured)
- [ ] Mobile responsiveness
- [ ] SSL certificate validation
- [ ] Security headers check

### Performance Testing
```bash
# Test website loading speed
curl -w "@curl-format.txt" -o /dev/null -s "https://yourdomain.com"

# Monitor server resources
htop
df -h
free -m
```

## 📁 Project Structure

```
royal-ambassadors-ogbc-portal/
├── app/
│   ├── Controllers/           # MVC Controllers
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ExamController.php
│   │   ├── FinanceController.php
│   │   └── ...
│   ├── Core/                  # Core framework files
│   │   ├── Controller.php
│   │   ├── DB.php
│   │   └── Router.php
│   ├── Middleware/            # Request middleware
│   ├── Security/              # Security components
│   │   └── FileUploadValidator.php
│   ├── Views/                 # View templates
│   │   ├── layouts/
│   │   ├── ambassador/
│   │   ├── president/
│   │   └── admin/
│   ├── bootstrap.php          # Application bootstrap
│   ├── helpers.php            # Helper functions
│   └── security.php           # Security initialization
├── config/                    # Configuration files
│   ├── app.php
│   ├── database.php
│   ├── production.php
│   └── constants.php
├── database/                  # Database files
│   ├── migrations/
│   │   └── 001_create_core_tables.sql
│   └── seeds/
│       ├── 001_seed_associations_and_ranks.sql
│       └── 002_seed_sample_data.sql
├── public/                    # Public web root
│   ├── assets/                # CSS, JS, images
│   ├── uploads/               # User uploads
│   │   ├── avatars/
│   │   ├── receipts/
│   │   ├── documents/
│   │   ├── gallery/
│   │   └── camp_files/
│   └── index.php              # Entry point
├── logs/                      # Application logs
├── storage/                   # File storage
│   └── quarantine/            # Quarantined files
├── .env                       # Environment configuration
├── .htaccess                  # Apache configuration
├── setup_database.php         # Database setup tool
├── test_system_functionality.php  # System test
└── README.md                  # This file
```

## 📚 API Documentation

### Authentication Endpoints
```
POST /auth/login              - User login
POST /auth/register           - User registration
POST /auth/logout             - User logout
POST /auth/forgot-password    - Password reset request
```

### User Management
```
GET  /api/users               - List users (Admin only)
GET  /api/users/{id}          - Get user details
PUT  /api/users/{id}          - Update user profile
DELETE /api/users/{id}        - Delete user (Admin only)
```

### Examination System
```
GET  /api/exams               - List available exams
GET  /api/exams/{id}          - Get exam details
POST /api/exams/{id}/submit   - Submit exam answers
GET  /api/results             - Get user's exam results
```

### Payment System
```
GET  /api/payments            - List user payments
POST /api/payments            - Submit new payment
PUT  /api/payments/{id}       - Update payment status (Admin)
```

## 🔧 Troubleshooting

### Common Issues

#### Database Connection Errors
```bash
# Check MySQL service
sudo systemctl status mysql

# Test database connection
mysql -u ra_user -p ra_ogbc_portal

# Check PHP MySQL extension
php -m | grep mysql
```

#### File Upload Issues
```bash
# Check upload directory permissions
ls -la public/uploads/
chmod -R 775 public/uploads/
chown -R www-data:www-data public/uploads/

# Check PHP upload settings
php -i | grep upload_max_filesize
php -i | grep post_max_size
```

#### Apache/SSL Issues
```bash
# Check Apache status
sudo systemctl status apache2

# Check error logs
sudo tail -f /var/log/apache2/error.log

# Test Apache configuration
sudo apache2ctl configtest

# Check SSL certificate
certbot certificates
```

#### Performance Issues
```bash
# Check server resources
htop
df -h
free -m

# Optimize MySQL
mysql_secure_installation

# Enable PHP OPcache
nano /etc/php/8.0/apache2/php.ini
# Set: opcache.enable=1
```

### Debug Mode (Development Only)
```env
# In .env file for debugging
APP_ENV=development
APP_DEBUG=true
```

## 🔄 Maintenance

### Regular Backups
```bash
# Create backup script
nano /root/backup_database.sh
```

```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u ra_user -p'your_password' ra_ogbc_portal > /root/backups/ra_ogbc_$DATE.sql
# Keep only last 30 backups
find /root/backups/ -name "ra_ogbc_*.sql" -type f -mtime +30 -delete
```

```bash
chmod +x /root/backup_database.sh
# Schedule daily backups
echo "0 2 * * * /root/backup_database.sh" | crontab -
```

### Log Rotation
```bash
# Configure logrotate
nano /etc/logrotate.d/royal-ambassadors-ogbc
```

```
/var/log/apache2/royal-ambassadors*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    create 644 root root
    postrotate
        systemctl reload apache2
    endscript
}
```

### Monitoring
```bash
# Monitor disk space
df -h

# Monitor memory usage
free -m

# Monitor active sessions
who

# Check system logs
journalctl -f
```

## 📞 Support

### For Technical Issues
1. Check the troubleshooting section above
2. Review application logs in `/logs/` directory
3. Test system functionality using the built-in test script
4. Verify database connections and permissions

### For Development
1. Use development environment with `APP_ENV=development`
2. Enable PHP error reporting for debugging
3. Test all features in local environment before deployment
4. Follow PSR-4 autoloading and PSR-12 coding standards

## 📄 License

This project is proprietary software developed for the Royal Ambassadors program under Ogun State Baptist Convention (OGBC). Unauthorized copying, distribution, or modification is prohibited.

---

**Royal Ambassadors OGBC Portal** - Empowering the next generation of Christian leaders through technology.

*"And he gave some, apostles; and some, prophets; and some, evangelists; and some, pastors and teachers; For the perfecting of the saints, for the work of the ministry, for the edifying of the body of Christ" - Ephesians 4:11-12*

## 🚀 Quick Start Commands

### For XAMPP Local Setup:
```bash
# 1. Extract to htdocs
# 2. Create database in phpMyAdmin
# 3. Run migration
http://localhost/royal-ambassadors-ogbc-portal/setup_database.php
```

### For Namecheap VPS Deployment:
```bash
# 1. Install LAMP stack
apt update && apt install apache2 mysql-server php8.0 -y

# 2. Upload files and set permissions
chown -R www-data:www-data /var/www/royal-ambassadors-ogbc

# 3. Configure SSL
certbot --apache -d yourdomain.com

# 4. Run migration
https://yourdomain.com/setup_database.php
```

### Test System:
```bash
# Visit test page
https://yourdomain.com/test_system_functionality.php
```# web-analysis
