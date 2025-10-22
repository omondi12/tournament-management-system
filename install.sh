#!/bin/bash

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo -e "${BLUE}===============================================================${NC}"
echo -e "${BLUE}Tournament Management System - Installation${NC}"
echo -e "${BLUE}===============================================================${NC}"
echo ""

# Check if composer is installed
if ! command -v composer &> /dev/null; then
    echo -e "${RED}ERROR: Composer is not installed!${NC}"
    echo "Please install Composer first: https://getcomposer.org"
    exit 1
fi

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo -e "${RED}ERROR: PHP is not installed!${NC}"
    echo "Please install PHP 8.1 or higher"
    exit 1
fi

echo -e "${GREEN}Prerequisites check passed${NC}"
echo ""

# Step 1: Install dependencies
echo -e "${YELLOW}Installing Composer dependencies...${NC}"
composer install --no-interaction --prefer-dist --optimize-autoloader

# Step 2: Setup environment
if [ ! -f .env ]; then
    echo -e "${YELLOW}Creating .env file...${NC}"
    cp .env.example .env
    php artisan key:generate --ansi
fi

# Step 3: Check database configuration
echo ""
echo -e "${YELLOW}Database Configuration${NC}"
echo "Please ensure your .env file has correct database settings:"
echo "  DB_CONNECTION=mysql"
echo "  DB_HOST=127.0.0.1"
echo "  DB_PORT=3306"
echo "  DB_DATABASE=tournament_system"
echo "  DB_USERNAME=root"
echo "  DB_PASSWORD="
echo ""

read -p "Have you configured your database settings? (y/n) " -n 1 -r
echo
if [[ ! $REPLY =~ ^[Yy]$ ]]; then
    echo -e "${YELLOW}Please configure your .env file and run this script again${NC}"
    exit 1
fi

# Step 4: Run tournament setup
echo ""
echo -e "${GREEN}Running tournament setup...${NC}"
php artisan tournament:setup

# Step 5: Display completion message
echo ""
echo -e "${GREEN}===============================================================${NC}"
echo -e "${GREEN}Installation Complete${NC}"
echo -e "${GREEN}===============================================================${NC}"
echo ""
echo -e "${BLUE}To start the server:${NC}"
echo "  php artisan serve"
echo ""
echo -e "${BLUE}Then visit:${NC}"
echo "  http://localhost:8000"
echo ""
echo -e "${BLUE}Login with:${NC}"
echo "  Email: admin@tournament.com"
echo "  Password: password"
echo ""
