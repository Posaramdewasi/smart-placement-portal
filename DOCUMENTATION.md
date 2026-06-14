# Smart Placement Portal - Complete Documentation

## Table of Contents
1. [Project Overview](#project-overview)
2. [Features](#features)
3. [Technology Stack](#technology-stack)
4. [Installation & Setup](#installation--setup)
5. [User Roles & Credentials](#user-roles--credentials)
6. [Project Structure](#project-structure)
7. [API Endpoints](#api-endpoints)
8. [Deployment Guide](#deployment-guide)
9. [Troubleshooting](#troubleshooting)

---

## Project Overview

**Smart Placement Portal** is a comprehensive, production-ready Laravel application designed to streamline the college placement process. It manages student placements, recruitment drives, job applications, and provides analytics for placement officers and administrators.

### Key Statistics
- **12+ Models** with complex relationships
- **500+ Lines** of controller logic
- **20+ Blade Views** for comprehensive UI
- **Role-Based Access** with 5 user types
- **Real-time Notifications** and activity logging
- **CSV Export** for reports and analytics

---

## Features

### 🎯 Core Features

#### Placement Drive Management
- Create, edit, and publish recruitment drives
- Set eligibility criteria (CGPA, backlogs, branches)
- Track application submissions
- Manage offer process

#### Job Applications
- Students can browse and apply to drives
- Automatic eligibility validation
- Duplicate application prevention
- Application status tracking (applied → eligible → offered → accepted)

#### Company Management
- Company registration and profile management
- HR contact management
- Drive history and statistics

#### Student Profiles
- Complete student information
- Academic performance tracking (CGPA, backlogs)
- Branch and department association
- Accepted offers tracking

#### Analytics & Reports
- Dashboard with placement statistics
- Real-time application metrics
- Branch-wise placement analytics
- Package distribution analysis
- CSV export for all reports

#### Notifications & Activity Logging
- Automated notifications for status changes
- Complete activity audit trail
- User action tracking with timestamps
- Old/new value comparison for changes

#### Role-Based Access Control
- Super Admin: Full system access
- Placement Officer: Drive and application management
- Faculty: Student viewing and reports
- Student: Self-service application
- Company HR: Job posting

---

## Technology Stack

| Component | Technology |
|-----------|------------|
| Framework | Laravel 13.x |
| PHP | 8.3+ |
| Database | MySQL 8.0+ |
| Frontend | Bootstrap 5, DataTables.js, Chart.js |
| Authentication | Laravel Breeze |
| ORM | Eloquent |
| Build Tool | Vite |
| Cache | Redis/File (configurable) |
| Queues | Database/Redis (configurable) |

---

## Installation & Setup

### Prerequisites
- PHP 8.3+
- Composer
- MySQL 8.0+
- Node.js 18+
- Git

### Step-by-Step Installation

1. **Clone Repository**
```bash
git clone <repository-url>
cd smart-placement-portal
```

2. **Install PHP Dependencies**
```bash
composer install
```

3. **Install Node Dependencies**
```bash
npm install
```

4. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configure Database** (Edit `.env`)
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smart_placement_portal
DB_USERNAME=root
DB_PASSWORD=password
```

6. **Run Migrations and Seeders**
```bash
# Fresh database with seed data
php artisan migrate:fresh --seed

# OR separately
php artisan migrate
php artisan db:seed
```

7. **Build Frontend Assets**
```bash
npm run dev    # Development mode
npm run build  # Production build
```

8. **Start Development Server**
```bash
php artisan serve
```

Access at: **http://localhost:8000**

---

## User Roles & Credentials

### Available Roles

| Role | Permissions |
|------|-------------|
| **Super Admin** | Full system access, manage all resources, users, and configurations |
| **Placement Officer** | Create/manage placement drives, review applications, send offers |
| **Faculty** | View student profiles, track placements, generate reports |
| **Student** | Browse drives, apply to positions, track applications, manage offers |
| **Company HR** | Post recruitment drives, review applications |

### Test Credentials

After running migrations with seeders, use these credentials (Password: `password`):

```
Email                  Role
---------------------------------
admin@example.com      Super Admin
officer@example.com    Placement Officer
faculty@example.com    Faculty
student@example.com    Student
company@example.com    Company HR
```

### Login
```
URL: http://localhost:8000/login
Username: Any of the above emails
Password: password
```

---

## Project Structure

```
smart-placement-portal/
│
├── app/
│   ├── Enums/
│   │   └── RoleType.php              # Role enumeration
│   │
│   ├── Models/
│   │   ├── User.php                  # User model with role
│   │   ├── Role.php                  # Role definition
│   │   ├── PlacementDrive.php        # Core entity
│   │   ├── JobApplication.php        # Application entity
│   │   ├── Company.php               # Company entity
│   │   ├── Student.php               # Student profile
│   │   ├── ActivityLog.php           # Audit trail
│   │   └── Notification.php          # Notifications
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── PlacementDriveController.php
│   │   │   ├── JobApplicationController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── NotificationController.php
│   │   │   ├── Admin/
│   │   │   │   ├── AnalyticsController.php
│   │   │   │   └── ReportController.php
│   │   │   └── Auth/
│   │   │       └── ...
│   │   │
│   │   ├── Middleware/
│   │   │   └── role.php              # Role validation middleware
│   │   │
│   │   └── Policies/
│   │       ├── PlacementDrivePolicy.php
│   │       └── JobApplicationPolicy.php
│   │
│   └── Providers/
│       └── AppServiceProvider.php    # Policy registration
│
├── database/
│   ├── migrations/
│   │   ├── create_users_table.php
│   │   ├── create_roles_table.php
│   │   ├── create_students_table.php
│   │   ├── create_companies_table.php
│   │   ├── create_placement_drives_table.php
│   │   ├── create_job_applications_table.php
│   │   ├── create_activity_logs_table.php
│   │   └── create_notifications_table.php
│   │
│   ├── factories/
│   │   └── UserFactory.php
│   │
│   └── seeders/
│       ├── RoleSeeder.php
│       ├── UserSeeder.php
│       ├── StudentSeeder.php
│       ├── CompanySeeder.php
│       ├── PlacementDriveSeeder.php
│       └── DatabaseSeeder.php
│
├── resources/
│   ├── views/
│   │   ├── drives/
│   │   │   ├── index.blade.php       # List drives
│   │   │   ├── show.blade.php        # View drive details
│   │   │   └── form.blade.php        # Create/edit form
│   │   │
│   │   ├── applications/
│   │   │   ├── index.blade.php       # My applications
│   │   │   ├── show.blade.php        # Application details
│   │   │   └── create.blade.php      # Apply form
│   │   │
│   │   ├── admin/
│   │   │   ├── analytics.blade.php   # Dashboard
│   │   │   └── reports/
│   │   │       ├── index.blade.php
│   │   │       ├── student.blade.php
│   │   │       ├── company.blade.php
│   │   │       └── placement.blade.php
│   │   │
│   │   ├── notifications/
│   │   │   └── index.blade.php
│   │   │
│   │   ├── layouts/
│   │   │   ├── app.blade.php
│   │   │   └── ...
│   │   │
│   │   ├── dashboard.blade.php
│   │   └── ...
│   │
│   ├── css/
│   │   └── app.css
│   │
│   └── js/
│       └── app.js
│
├── routes/
│   ├── web.php                       # Main routes
│   ├── auth.php                      # Auth routes
│   └── console.php
│
├── config/
│   ├── app.php
│   ├── database.php
│   ├── auth.php
│   └── ...
│
├── .env.example
├── .gitignore
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

---

## API Endpoints

### Placement Drives

```http
GET    /drives                    # List all drives
POST   /drives                    # Create new drive
GET    /drives/create             # Show create form
GET    /drives/{id}               # View drive details
GET    /drives/{id}/edit          # Show edit form
PUT    /drives/{id}               # Update drive
DELETE /drives/{id}               # Soft delete
POST   /drives/{id}/publish       # Publish drive
POST   /drives/{id}/complete      # Complete drive
```

### Job Applications

```http
GET    /applications              # List applications
POST   /applications              # Submit application
GET    /applications/create       # Show application form
GET    /applications/{id}         # View application
POST   /applications/{id}/accept-offer    # Accept offer
POST   /applications/{id}/reject-offer    # Reject offer
POST   /applications/{id}/withdraw        # Withdraw application
```

### Admin/Analytics

```http
GET    /admin/analytics           # Dashboard
GET    /admin/reports             # Reports page
GET    /admin/reports/student     # Student report
GET    /admin/reports/company     # Company report
GET    /admin/reports/placement   # Placement report
```

### Notifications

```http
GET    /notifications             # List notifications
POST   /notifications/{id}/read   # Mark as read
POST   /notifications/read-all    # Mark all as read
DELETE /notifications/{id}        # Delete notification
```

---

## Database Schema

### placement_drives Table

```sql
CREATE TABLE placement_drives (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    company_id BIGINT,
    title VARCHAR(255),
    position_title VARCHAR(255),
    description TEXT,
    position VARCHAR(255),
    package DECIMAL(10,2),
    base_salary DECIMAL(10,2),
    variable_pay DECIMAL(10,2),
    bonus DECIMAL(10,2),
    no_of_positions INT,
    branch VARCHAR(255),
    eligible_branches JSON,
    min_cgpa DECIMAL(3,2),
    max_backlog INT,
    registration_deadline DATETIME,
    interview_date DATETIME,
    interview_location VARCHAR(255),
    status ENUM('draft', 'published', 'active', 'completed', 'cancelled'),
    eligibility_criteria TEXT,
    job_type VARCHAR(255),
    deleted_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id)
);
```

### job_applications Table

```sql
CREATE TABLE job_applications (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    student_id BIGINT,
    placement_drive_id BIGINT,
    status ENUM('applied', 'eligible', 'interview_scheduled', 'rejected', 'offered', 'accepted', 'withdrawn'),
    offer_status ENUM('pending', 'accepted', 'rejected', 'withdrawn'),
    resume_link VARCHAR(255),
    cover_letter TEXT,
    applied_at DATETIME,
    offer_date DATETIME,
    offer_response_date DATETIME,
    deleted_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (placement_drive_id) REFERENCES placement_drives(id),
    UNIQUE KEY unique_student_drive (student_id, placement_drive_id)
);
```

### activity_logs Table

```sql
CREATE TABLE activity_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT,
    action VARCHAR(255),
    model_name VARCHAR(255),
    model_id BIGINT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### notifications Table

```sql
CREATE TABLE notifications (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT,
    type VARCHAR(255),
    title VARCHAR(255),
    message TEXT,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

---

## Key Classes & Methods

### PlacementDrive Model

```php
// Check if student can apply
canStudentApply(int $studentId): bool

// Get eligibility message
getEligibilityMessage(Student $student): string

// Check if registration is open
isRegistrationOpen(): bool

// Check if interview is scheduled
isInterviewScheduled(): bool

// Get status badge
getStatusBadge(): string
```

### JobApplication Model

```php
// Check eligibility
checkEligibility(): void

// Check status transition
isStatusTransitionAllowed(string $newStatus): bool

// Accept offer
acceptOffer(): void

// Reject offer  
rejectOffer(): void

// Withdraw application
withdraw(): void
```

---

## Deployment Guide

### Production Server Setup

#### 1. Server Requirements
- Linux server (Ubuntu 20.04+)
- PHP 8.3+ with extensions
- MySQL 8.0+
- Nginx or Apache
- Node.js 18+ (for building assets)
- SSL certificate

#### 2. Initial Setup

```bash
# Connect via SSH
ssh user@server-ip

# Clone repository
cd /var/www
git clone <repository-url>
cd smart-placement-portal

# Install dependencies
composer install --no-dev
npm install && npm run build
```

#### 3. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate

# Edit .env with production settings
nano .env
```

```env
APP_ENV=production
APP_DEBUG=false
DB_HOST=localhost
DB_DATABASE=placement_db
DB_USERNAME=app_user
DB_PASSWORD=secure_password
```

#### 4. Database Setup

```bash
# Create database
mysql -u root -p -e "CREATE DATABASE placement_db;"

# Run migrations
php artisan migrate --force
php artisan db:seed --force
```

#### 5. File Permissions

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chown -R www-data:www-data /var/www/smart-placement-portal
```

#### 6. Nginx Configuration

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name your-domain.com;
    root /var/www/smart-placement-portal/public;

    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.env {
        deny all;
    }
}
```

#### 7. SSL Setup (Let's Encrypt)

```bash
certbot --nginx -d your-domain.com
```

#### 8. Optimization

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize:clear
```

#### 9. Supervisor Configuration (Job Queue)

```bash
# Create supervisor config
sudo nano /etc/supervisor/conf.d/placement-portal.conf
```

```ini
[program:placement-portal-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/smart-placement-portal/artisan queue:work
autostart=true
autorestart=true
numprocs=4
redirect_stderr=true
stdout_logfile=/var/www/smart-placement-portal/storage/logs/worker.log
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start placement-portal-worker:*
```

---

## Troubleshooting

### Common Issues

#### Issue: "Column not found" Error
```bash
# Solution
php artisan migrate:fresh --seed
```

#### Issue: Permission Denied Errors
```bash
# Solution
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data .
```

#### Issue: Application Not Responding
```bash
# Check logs
tail -f storage/logs/laravel.log

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

#### Issue: Database Connection Error
```bash
# Verify .env settings
cat .env | grep DB_

# Test connection
php artisan tinker
>>> DB::connection()->getPdo();
```

#### Issue: 404 Error on Routes
```bash
# Clear route cache
php artisan route:cache

# Verify .htaccess (Apache)
# Verify Nginx config

# Check routes
php artisan route:list
```

---

## Support & Contact

- **Documentation**: Check project wiki
- **Issues**: Report on GitHub issues
- **Email**: support@example.com
- **Chat**: Join Slack community

---

**Version**: 1.0.0  
**Last Updated**: June 2026  
**License**: MIT
