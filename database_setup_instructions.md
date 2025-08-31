# Database Setup Instructions for Royal Ambassadors OGBC Portal

## Fixed Configuration Issues

1. **Database Name Corrected**: Changed from `ra_ogbc` to `ra_ogbc_portal` in `.env` file
2. **Environment File Updated**: Database configuration now matches the expected schema

## Manual Database Setup Steps

Since MySQL and PHP are not available in this analysis environment, follow these steps on your server:

### 1. Create Database
```sql
CREATE DATABASE ra_ogbc_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'ra_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON ra_ogbc_portal.* TO 'ra_user'@'localhost';
FLUSH PRIVILEGES;
```

### 2. Update .env File with Database Credentials
```env
DB_HOST=localhost
DB_NAME=ra_ogbc_portal
DB_USER=ra_user
DB_PASS=your_secure_password
```

### 3. Run Database Migration
Navigate to your project directory and run:
```bash
php setup_database.php
```

Or access via web browser:
```
https://yourdomain.com/setup_database.php
```

### 4. Migration Process
The setup will create:
- 25 Official Baptist Associations
- 11 Royal Ambassador Ranks (Candidate to Ambassador Plenipotentiary)
- User management system with roles
- Examination system with auto-grading
- Payment tracking system
- Content management (blogs, gallery)
- Notification system
- Camp registration system

### 5. Default Login Accounts
After migration, test with these accounts:
- **Super Admin**: admin@ogbc.org / password123
- **President**: jane.smith@example.com / password123
- **Ambassador**: john.doe@example.com / password123

### 6. File Permissions Setup
```bash
chmod -R 755 public/uploads/
chown -R www-data:www-data public/uploads/
mkdir -p logs storage/cache
chmod -R 755 logs storage
```

### 7. Web Server Configuration
- Ensure mod_rewrite is enabled for Apache
- Point document root to `public/` directory
- Configure SSL certificate for production
- Set up proper virtual host configuration

## Verification Steps
1. Visit `/setup_database.php` to run migration
2. Check database tables are created
3. Test login with default accounts
4. Verify file upload functionality
5. Test examination system
6. Confirm payment tracking works

## Production Configuration Updates Needed
1. Change `APP_ENV=production` in .env
2. Set `APP_DEBUG=false`
3. Configure proper `BASE_URL`
4. Set secure `APP_KEY`
5. Configure email settings (optional)
6. Set up SSL/HTTPS
7. Configure proper backup procedures