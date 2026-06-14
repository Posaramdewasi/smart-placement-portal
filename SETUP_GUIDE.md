# Smart Placement Portal - Quick Start Guide

## 🚀 Fast Setup (5 Minutes)

### Prerequisites
- PHP 8.3+, Composer, MySQL, Node.js

### Installation

```bash
# 1. Clone and navigate
git clone <repository-url>
cd smart-placement-portal

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Configure database in .env
DB_DATABASE=smart_placement_portal
DB_USERNAME=root
DB_PASSWORD=

# 5. Run migrations and seed
php artisan migrate:fresh --seed

# 6. Build assets
npm run dev

# 7. Start server
php artisan serve
```

**Access**: http://localhost:8000

---

## 👥 Default Test Users

| Email | Password | Role |
|-------|----------|------|
| admin@example.com | password | Super Admin |
| officer@example.com | password | Placement Officer |
| student@example.com | password | Student |
| company@example.com | password | Company HR |

---

## 📖 First Steps

### 1. Student Application Flow
- Login as `student@example.com`
- Browse **Placement Drives**
- Click **Apply Now** on any drive
- Upload resume link and submit
- View status in **My Applications**

### 2. Officer Operations
- Login as `officer@example.com`
- Go to **Drives**
- Create/edit placement drives
- Review applications
- Send offers

### 3. View Analytics
- Login as `admin@example.com`
- Click **Analytics** on dashboard
- View placement statistics
- Download reports

---

## 🔧 Common Commands

```bash
# Development
php artisan serve                      # Start dev server
npm run dev                           # Build assets (watch mode)

# Database
php artisan migrate:fresh --seed      # Reset database
php artisan db:seed                   # Re-seed data
php artisan tinker                    # Interactive shell

# Cache/Optimization
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Production
npm run build                         # Build for production
php artisan optimize                 # Optimize application
```

---

## 📁 Important Files

| File | Purpose |
|------|---------|
| `.env` | Environment configuration |
| `routes/web.php` | Application routes |
| `app/Models/` | Database models |
| `app/Http/Controllers/` | Business logic |
| `resources/views/` | UI templates |
| `database/migrations/` | Database schema |
| `database/seeders/` | Test data |

---

## ❓ Need Help?

Check `DOCUMENTATION.md` for complete guide or visit project repository.

---

**Ready to go!** 🎉
