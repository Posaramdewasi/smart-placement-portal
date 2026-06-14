# Deployment Guide - Smart Placement Portal

## 📋 Table of Contents
1. [Pre-Deployment Checklist](#pre-deployment-checklist)
2. [Production Server Setup](#production-server-setup)
3. [Database Migration](#database-migration)
4. [Web Server Configuration](#web-server-configuration)
5. [SSL/HTTPS Setup](#ssltls-setup)
6. [Performance Optimization](#performance-optimization)
7. [Monitoring & Maintenance](#monitoring--maintenance)

---

## Pre-Deployment Checklist

- [ ] PHP 8.3+ installed and configured
- [ ] MySQL 8.0+ installed and running
- [ ] Node.js 18+ installed
- [ ] Composer installed
- [ ] Git installed
- [ ] Domain name registered
- [ ] DNS records configured
- [ ] SSH access to server
- [ ] Sufficient disk space (min 5GB)
- [ ] Firewall configured (ports 80, 443)

---

## Production Server Setup

### Step 1: Server Provisioning

```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y curl gnupg2 ca-certificates apt-transport-https software-properties-common

# Add PHP repository (if needed)
sudo add-apt-repository ppa:ondrej/php
sudo apt update

# Install PHP 8.3 and extensions
sudo apt install -y php8.3 php8.3-{fpm,cli,mysql,mbstring,xml,bcmath,json,curl,zip}

# Install MySQL
sudo apt install -y mysql-server

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Nginx
sudo apt install -y nginx
```

### Step 2: Clone Application

```bash
# Navigate to web root
cd /var/www

# Clone repository
git clone <repository-url> smart-placement-portal
cd smart-placement-portal

# Create necessary directories
mkdir -p storage/logs storage/app storage/framework
chmod -R 775 storage bootstrap/cache
```

### Step 3: Install Dependencies

```bash
# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node dependencies
npm install
npm run build

# Generate app key
php artisan key:generate
```

### Step 4: Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate key
php artisan key:generate
```

**Edit `.env`** with production settings:

```env
APP_NAME="Smart Placement Portal"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=placement_db
DB_USERNAME=placement_user
DB_PASSWORD=generate_strong_password

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.your-provider.com
MAIL_PORT=587
MAIL_USERNAME=your-email@example.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@your-domain.com
MAIL_FROM_NAME="Smart Placement Portal"

# Cache & Session
CACHE_DRIVER=redis
SESSION_DRIVER=cookie
QUEUE_CONNECTION=database
```

---

## Database Migration

### Step 1: Create Database

```bash
# Connect to MySQL
sudo mysql -u root

# Create database and user
CREATE DATABASE placement_db;
CREATE USER 'placement_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON placement_db.* TO 'placement_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Step 2: Run Migrations

```bash
# Run all migrations
php artisan migrate --force

# Seed initial data
php artisan db:seed --force
```

### Step 3: Verify Database

```bash
# Connect and check tables
php artisan tinker
>>> DB::connection()->getPdo();
>>> DB::table('users')->count();
```

---

## Web Server Configuration

### Nginx Configuration

Create `/etc/nginx/sites-available/smart-placement-portal`:

```nginx
# HTTP to HTTPS redirect
server {
    listen 80;
    listen [::]:80;
    server_name your-domain.com www.your-domain.com;
    
    return 301 https://$server_name$request_uri;
}

# HTTPS server block
server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name your-domain.com www.your-domain.com;

    # SSL certificates (Let's Encrypt)
    ssl_certificate /etc/letsencrypt/live/your-domain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/your-domain.com/privkey.pem;

    # SSL configuration
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;

    # Document root
    root /var/www/smart-placement-portal/public;
    index index.php index.html;

    # Logging
    access_log /var/log/nginx/placement-portal-access.log;
    error_log /var/log/nginx/placement-portal-error.log;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_types text/plain text/css text/xml text/javascript 
               application/x-javascript application/xml+rss 
               application/javascript application/json;

    # Laravel routing
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP-FPM
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_buffer_size 128k;
        fastcgi_buffers 4 256k;
        fastcgi_busy_buffers_size 256k;
    }

    # Hide sensitive files
    location ~ /\.env {
        deny all;
        return 404;
    }

    location ~ /\.git {
        deny all;
        return 404;
    }

    # Static files caching
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 365d;
        add_header Cache-Control "public, immutable";
    }
}
```

Enable the site:

```bash
sudo ln -s /etc/nginx/sites-available/smart-placement-portal \
           /etc/nginx/sites-enabled/smart-placement-portal

# Remove default site
sudo rm /etc/nginx/sites-enabled/default

# Test configuration
sudo nginx -t

# Restart Nginx
sudo systemctl restart nginx
```

### Apache Configuration

Create `/etc/apache2/sites-available/smart-placement-portal.conf`:

```apache
<VirtualHost *:80>
    ServerName your-domain.com
    ServerAlias www.your-domain.com
    
    Redirect permanent / https://your-domain.com/
</VirtualHost>

<VirtualHost *:443>
    ServerName your-domain.com
    ServerAlias www.your-domain.com
    DocumentRoot /var/www/smart-placement-portal/public

    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/your-domain.com/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/your-domain.com/privkey.pem

    <Directory /var/www/smart-placement-portal>
        AllowOverride All
        Require all granted
        
        <IfModule mod_rewrite.c>
            RewriteEngine On
            RewriteCond %{REQUEST_FILENAME} !-f
            RewriteCond %{REQUEST_FILENAME} !-d
            RewriteRule ^ index.php [QSA,L]
        </IfModule>
    </Directory>

    <FilesMatch "\.php$">
        SetHandler "proxy:unix:/var/run/php/php8.3-fpm.sock|fcgi://localhost"
    </FilesMatch>

    # Disable directory listing
    <Directory /var/www/smart-placement-portal>
        Options -Indexes
    </Directory>
</VirtualHost>
```

Enable the site:

```bash
sudo a2enmod proxy_fcgi setenvif rewrite ssl
sudo a2ensite smart-placement-portal
sudo a2dissite 000-default

# Test configuration
sudo apache2ctl configtest

# Restart Apache
sudo systemctl restart apache2
```

---

## SSL/TLS Setup

### Let's Encrypt with Certbot

```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-nginx

# Get certificate (Nginx)
sudo certbot certonly --nginx \
    -d your-domain.com \
    -d www.your-domain.com \
    --agree-tos \
    -n \
    -m admin@your-domain.com

# Auto-renewal
sudo systemctl enable certbot.timer
sudo systemctl start certbot.timer
```

---

## Performance Optimization

### 1. Laravel Optimization

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### 2. PHP-FPM Configuration

Edit `/etc/php/8.3/fpm/php-fpm.conf`:

```ini
[www]
pm = dynamic
pm.max_children = 20
pm.start_servers = 10
pm.min_spare_servers = 5
pm.max_spare_servers = 15
pm.process_idle_timeout = 10s
```

### 3. Redis Setup (Optional but Recommended)

```bash
# Install Redis
sudo apt install -y redis-server

# Enable service
sudo systemctl enable redis-server
sudo systemctl start redis-server

# Update .env
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Test connection
php artisan tinker
>>> Redis::ping();
```

### 4. MySQL Optimization

Edit `/etc/mysql/mysql.conf.d/mysqld.cnf`:

```ini
[mysqld]
max_connections=200
max_allowed_packet=256M
thread_stack=192K
thread_cache_size=8
myisam_recover_options=BACKUP
query_cache_limit=1M
query_cache_size=16M
query_cache_type=1
expire_logs_days=10
max_binlog_size=100M
```

Restart:
```bash
sudo systemctl restart mysql
```

---

## Monitoring & Maintenance

### System Monitoring

```bash
# Monitor server resources
htop

# Check disk space
df -h

# Check logs
tail -f storage/logs/laravel.log
```

### Regular Maintenance

```bash
# Update packages monthly
sudo apt update && sudo apt upgrade

# Clear old logs
find storage/logs -type f -mtime +30 -delete

# Backup database daily
mysqldump -u placement_user -p placement_db > backup.sql

# Clear cache
php artisan cache:clear
php artisan view:clear
```

### Backup Strategy

Create backup script `/home/user/backup.sh`:

```bash
#!/bin/bash

BACKUP_DIR="/backups/placement-portal"
DATE=$(date +%Y%m%d_%H%M%S)

# Create backup directory
mkdir -p $BACKUP_DIR

# Database backup
mysqldump -u placement_user -p$DB_PASSWORD placement_db | \
    gzip > $BACKUP_DIR/db_$DATE.sql.gz

# File backup
tar -czf $BACKUP_DIR/app_$DATE.tar.gz /var/www/smart-placement-portal

# Upload to cloud storage (optional)
# aws s3 cp $BACKUP_DIR s3://your-bucket/ --recursive

# Keep only last 30 days
find $BACKUP_DIR -type f -mtime +30 -delete
```

Schedule with cron:

```bash
# Add to crontab (backup daily at 2 AM)
crontab -e
0 2 * * * /home/user/backup.sh
```

---

## Troubleshooting

### Issue: 403 Forbidden

```bash
# Check permissions
sudo chown -R www-data:www-data /var/www/smart-placement-portal
chmod -R 755 /var/www/smart-placement-portal
chmod -R 775 /var/www/smart-placement-portal/storage
chmod -R 775 /var/www/smart-placement-portal/bootstrap/cache
```

### Issue: 502 Bad Gateway

```bash
# Check PHP-FPM status
sudo systemctl status php8.3-fpm

# Restart PHP-FPM
sudo systemctl restart php8.3-fpm

# Check error logs
tail -f /var/log/php8.3-fpm.log
```

### Issue: Database Connection Error

```bash
# Check MySQL status
sudo systemctl status mysql

# Test credentials
mysql -u placement_user -p placement_db

# Check .env database settings
cat .env | grep DB_
```

---

## Security Hardening

1. **Firewall Rules**
```bash
sudo ufw allow 22/tcp   # SSH
sudo ufw allow 80/tcp   # HTTP
sudo ufw allow 443/tcp  # HTTPS
sudo ufw enable
```

2. **SSH Configuration**
```bash
# Disable root login
# Change SSH port
# Use SSH keys instead of passwords
```

3. **Regular Updates**
```bash
# Keep system updated
sudo apt autoremove
sudo apt autoclean
```

---

**Deployment Complete!** ✅

For any issues, check Laravel logs and refer to DOCUMENTATION.md.
