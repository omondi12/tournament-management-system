# Tournament System - Setup Guide

## Quick Installation

### Option 1: Automated Installation (Recommended)

Simply run the installation script:
```bash
./install.sh
```

This will:
- Install all dependencies
- Create .env file
- Generate application key
- Run migrations
- Seed sample data
- Display login credentials

### Option 2: Manual Installation

#### Step 1: Install Dependencies
```bash
composer install
```

#### Step 2: Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and configure your database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tournament_system
DB_USERNAME=root
DB_PASSWORD=
```

#### Step 3: Create Database
```bash
mysql -u root -p -e "CREATE DATABASE tournament_system;"
```

#### Step 4: Setup Tournament System
```bash
php artisan tournament:setup
```

Or for a fresh install (deletes existing data):
```bash
php artisan tournament:setup --fresh
```

#### Step 5: Start Server
```bash
php artisan serve
```

Visit: http://localhost:8000

## Login Credentials

**Admin Account:**
- Email: `admin@tournament.com`
- Password: `password`

**Sample Teams:**
- Warriors (5 members)
- Champions (5 members)

## Available Commands

### Setup Commands
```bash
# Initial setup with sample data
php artisan tournament:setup

# Fresh install (drops all tables)
php artisan tournament:setup --fresh

# Run migrations only
php artisan migrate

# Seed sample data
php artisan db:seed
```

### Maintenance Commands
```bash
# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
php artisan optimize
```

## Troubleshooting

### Database Connection Error
1. Ensure MySQL/MariaDB is running:
```bash
   sudo systemctl start mysql
   # or
   sudo systemctl start mariadb
```

2. Check database credentials in `.env`

3. Create database if it doesn't exist:
```bash
   mysql -u root -p -e "CREATE DATABASE tournament_system;"
```

### Permission Errors
```bash
chmod -R 775 storage bootstrap/cache
```

### Class Not Found
```bash
composer dump-autoload
php artisan config:clear
```

## Features

- **Dashboard** - Real-time statistics and leaderboards  
- **Team Management** - Create teams with 5 members each  
- **Match System** - Schedule and track match results  
- **Points Tracking** - Automatic or manual point allocation  
- **Settings** - Configure points and auto-allocation  
- **Beautiful UI** - Responsive Tailwind CSS design  

## Requirements

- PHP 8.1 or higher
- Composer
- MySQL 5.7+ or MariaDB
- Web browser with internet (for Tailwind CDN)

## Support

For issues or questions:
1. Check TROUBLESHOOTING section above
2. Verify all requirements are met
3. Review error messages in terminal

---

Tournament Management System v1.0
