# ProjetLW - Classified Ads Platform

A modern PHP-based classified ads platform built with MVC architecture. Users can create accounts, post ads with photos, browse categories, and manage their listings.

## 🚀 Features

- **User Authentication**: Registration, login, logout with role-based access (user/admin)
- **Ad Management**: Create, edit, delete ads with photo uploads
- **Category System**: Organized ad listings by categories
- **Admin Panel**: Administrative interface for managing categories and users
- **Photo Upload**: Multiple photo support for ads
- **Search**: Browse ads by category 
-**Buy ad**: Buy an ad that you liked and choose the delivery method
- **Responsive Design**: Modern web interface

## 📋 Requirements

### VM Server Requirements
- **Operating System**: Ubuntu 20.04+ LTS or similar Linux distribution
- **Web Server**: Apache 2.4+
- **PHP**: 7.4+ (recommended 8.0+)
- **Database**: MySQL 5.7+ or MariaDB 10.3+
- **Database Management**: phpMyAdmin for database administration
- **PHP Extensions**: PDO, PDO_MySQL, GD (for image handling)
- **VM IP Address**: 192.168.76.76 (as configured)

### Required Services
- Apache2 web server
- MySQL/MariaDB database server
- phpMyAdmin for database management

## 🛠️ VM Installation Guide

### Prerequisites ✅
Your VM (192.168.76.76) already has the following services installed and configured:
- ✅ **Apache2** web server
- ✅ **MySQL/MariaDB** database server  
- ✅ **phpMyAdmin** for database management
- ✅ **Tomcat** application server
- ✅ **PHP** with required extensions

### 1. Extract Project to VM
Transfer and extract the project zip file to your VM:

```bash
# Navigate to web root directory
cd /var/www/html/

# Extract the project zip file directly to the correct location
sudo unzip projetLW.zip -d /var/www/html/

# Set proper ownership and permissions
sudo chown -R www-data:www-data /var/www/html/projetLW/
sudo chmod -R 755 /var/www/html/projetLW/

# Create uploads directory with proper permissions
sudo mkdir -p /var/www/html/projetLW/public/uploads/ads
sudo chown -R www-data:www-data /var/www/html/projetLW/public/uploads/
sudo chmod -R 775 /var/www/html/projetLW/public/uploads/
```

### 2. Quick Installation via Web Installer 🚀

**That's it! Now use the web installer to complete the setup:**

1. **Open your browser and navigate to:**
   ```
   http://192.168.76.76/projetLW/installer/install.php
   ```

2. **Fill in the database credentials in the installer:**
   - **Database Host**: `localhost`
   - **Database Name**: `projet`  
   - **Database Username**: `projet`
   - **Database Password**: `tejorp`

3. **Click "Install"** - The installer will:
   - Create the database and user automatically
   - Import all required tables and data
   - Set up the default admin account
   - Configure the application

4. **Access your application:**
   ```
   http://192.168.76.76/projetLW/public/
   ```

### Alternative: Manual Apache Configuration (Optional)
If you need a custom virtual host, create one:

```bash
# Create Apache virtual host configuration (optional)
sudo nano /etc/apache2/sites-available/projetlw.conf
```

Add the following configuration:
```apache
<VirtualHost *:80>
    ServerName 192.168.76.76
    DocumentRoot /var/www/html/projetLW/public
    
    <Directory /var/www/html/projetLW/public>
        AllowOverride All
        Require all granted
        DirectoryIndex index.php
        Options -Indexes
    </Directory>
    
    <Directory /var/www/html/projetLW/public/uploads>
        Options -ExecCGI -Indexes
        AddHandler cgi-script .php .pl .py .jsp .asp .sh .cgi
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/projetlw_error.log
    CustomLog ${APACHE_LOG_DIR}/projetlw_access.log combined
</VirtualHost>
```

Enable the site:
```bash
sudo a2ensite projetlw.conf
sudo a2enmod rewrite
sudo systemctl reload apache2
```

## 🚀 Quick Start (Recommended Method)

### 🎯 Simple 3-Step Installation:

1. **Extract the zip file to VM:**
   ```bash
   cd /var/www/html/
   sudo unzip projetLW.zip -d /var/www/html/
   sudo chown -R www-data:www-data /var/www/html/projetLW/
   ```

2. **Run the web installer:**
   - Open: `http://192.168.76.76/projetLW/installer/install.php`
   - Use database credentials: `projet` / `tejorp`
   - Click "Install"

3. **Access your application:**
   - Main site: `http://192.168.76.76/projetLW/public/`
   - Admin login: `admin@gmail.com` / `admin123`

**That's it! Your classified ads platform is ready to use!**

## 💡 What the Installer Does Automatically

The web installer (`/installer/install.php`) handles everything for you:

### 🗄️ Database Setup
- Creates the `projet` database with UTF8 encoding
- Creates the `projet` user with password `tejorp`  
- Sets up all required tables: `users`, `categories`, `ads`, `photos`, `purchases`
- Imports default categories (Electronics, Furniture, Clothing, etc.)
- Creates the default admin account

### 🔧 Configuration  
- Saves database credentials to `config/Database.php`
- Configures application settings
- Sets up proper file structure

### 👤 Default Admin Account Created
- **Email**: `admin@gmail.com`
- **Password**: `admin123`
- **Role**: Administrator

⚠️ **Security Note**: Change the admin password immediately after first login!

## 📁 Project Structure

```
projetLW/
├── app/
│   ├── controllers/          # Application controllers
│   │   ├── AdController.php
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   ├── CategoryController.php
│   │   ├── HomeController.php
│   │   ├── PurchaseController.php
│   │   └── UserController.php
│   ├── helpers/             # Helper functions
│   │   └── auth.php
│   ├── models/              # Data models
│   │   ├── ad.php
│   │   ├── Admin.php
│   │   ├── Category.php
│   │   ├── Database.php
│   │   ├── Purchase.php
│   │   └── User.php
│   └── views/               # View templates
│       ├── admin/
│       ├── ads/
│       ├── auth/
│       ├── home/
│       ├── layout/
│       └── user/
├── config/                  # Configuration files
│   ├── config.php
│   └── Database.php
├── installer/               # Installation scripts
│   ├── install.php
│   └── schema.sql
└── public/                  # Web accessible directory
    ├── index.php           # Main entry point
    └── uploads/            # Uploaded files
```

## 🔗 Application Access URLs

### Main Application
- **Home Page**: `http://192.168.76.76/projetLW/public/`
- **Admin Login**: `http://192.168.76.76/projetLW/public/?action=login`
- **User Registration**: `http://192.168.76.76/projetLW/public/?action=register`

### Database Management  
- **phpMyAdmin**: `http://192.168.76.76/phpmyadmin`

### Application Routes
- **Browse Ads**: `?action=list_ads`
- **View Specific Ad**: `?action=show_ad&id={ad_id}`
- **User Dashboard**: `?action=dashboard` (requires login)
- **Create New Ad**: `?action=create_ad` (requires login)  
- **Admin Panel**: `?action=admin` (requires admin login)

## 🔒 Security Features

- **Password Hashing**: Using PHP's `password_hash()` with BCRYPT
- **SQL Injection Protection**: Prepared statements with PDO
- **File Upload Security**: Restricted file types and validation
- **Session Management**: Secure session handling
- **Role-Based Access**: User/Admin role separation

## 📊 Database Schema

### Tables
- **users**: User accounts and authentication
- **categories**: Ad categories
- **ads**: Ad listings with user and category relationships
- **photos**: Multiple photos per ad support
-**purchases**: Different purchases made by users

### Key Relationships
- Users can have multiple ads (1:N)
- Ads belong to one category (N:1)
- Ads can have multiple photos (1:N)
- Purchases belong to one ad and one user

## 🐛 Troubleshooting

### Installation Issues

1. **Installer Page Won't Load**
   ```bash
   # Check if project is extracted correctly
   ls -la /var/www/html/projetLW/installer/
   
   # Verify Apache is running
   sudo systemctl status apache2
   
   # Check permissions
   sudo chown -R www-data:www-data /var/www/html/projetLW/
   ```

2. **Database Connection Error in Installer**
   - Verify MySQL is running: `sudo systemctl status mysql`
   - Access phpMyAdmin: `http://192.168.76.76/phpmyadmin`
   - Try default credentials: `projet` / `tejorp`

3. **Permission Denied Errors**
   ```bash
   # Fix ownership and permissions
   sudo chown -R www-data:www-data /var/www/html/projetLW/
   sudo chmod -R 755 /var/www/html/projetLW/
   sudo chmod -R 775 /var/www/html/projetLW/public/uploads/
   ```

### Runtime Issues

1. **Cannot Access Application (404 Error)**
   ```bash
   # Verify directory structure
   ls -la /var/www/html/projetLW/public/
   
   # Check Apache default document root
   sudo nano /etc/apache2/sites-enabled/000-default.conf
   ```

2. **PHP Errors Displayed**
   - Check: `/var/log/apache2/error.log`
   - Verify PHP extensions: `php -m | grep -E "(pdo|mysql|gd)"`

### Network & Access
3. **Cannot Access VM from Browser**
   ```bash
   # Test VM connectivity
   ping 192.168.76.76
   
   # Check if Apache is listening
   sudo netstat -tlnp | grep :80
   
   # Check firewall
   sudo ufw status
   ```

### Database Management
4. **Want to Reset/Reinstall Database**
   - Access phpMyAdmin: `http://192.168.76.76/phpmyadmin`
   - Drop `projet` database and re-run installer
   - Or run installer again (it handles existing databases)

### Log Locations
- **Installer Log**: Check browser console for errors
- **Apache Logs**: `/var/log/apache2/error.log`
- **MySQL Logs**: `/var/log/mysql/error.log`
- **Application Errors**: Display in browser (development mode)

## 🔧 Development

### Adding New Features
1. Create controller in `app/controllers/`
2. Add model in `app/models/` if needed
3. Create views in `app/views/`
4. Add routes in `public/index.php`

### File Upload Customization
Modify upload settings in the ad controller:
- Max file size
- Allowed file types
- Upload directory

## 📝 Production Deployment

### Security Recommendations
1. **Disable PHP Error Display**:
   ```php
   // In config/config.php - change for production
   error_reporting(0);
   ini_set('display_errors', 0);
   ```

2. **Secure File Uploads**:
   ```bash
   # Restrict execution in uploads directory
   echo 'php_flag engine off' | sudo tee /var/www/html/projetLW/public/uploads/ads/
   ```

3. **Change Default Admin Password**:
   - Login with: admin@gmail.com / admin123
   - Change password immediately after first login

4. **Database Security**:
   - Change default database password
   - Remove test users and databases
   - Use strong passwords

### Backup Strategy
```bash
# Database backup
mysqldump -u projet -p projet > backup_$(date +%Y%m%d_%H%M%S).sql

# File backup
tar -czf projetlw_backup_$(date +%Y%m%d_%H%M%S).tar.gz /var/www/html/projetLW/
```

## 📄 License

This project is for educational purposes. Ensure compliance with applicable licenses.

## 👨‍💻 Technical Support

For deployment assistance:
1. Review the troubleshooting section
2. Check Apache and PHP error logs
3. Verify VM network connectivity (192.168.76.76)
4. Ensure database connectivity via phpMyAdmin

---

**VM Configuration**: Debian12 + Apache2 + MySQL + phpMyAdmin  
**Project Location**: `/var/www/html/projetLW/`  
**VM IP Address**: 192.168.76.76  
**Installation Date**: December 20, 2025  
**Last Updated**: January 4, 2026
