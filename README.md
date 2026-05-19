# Task Management System (Laravel + Bootstrap 5)

## Requirements
- PHP 8.2+
- Composer
- MySQL
- Node.js + NPM

## Installation
```bash
composer create-project laravel/laravel task-manager
cd task-manager

composer require laravel/ui
php artisan ui bootstrap --auth
npm install
npm run build

# Replace project files with the ones below
# (or copy manually)

cp .env.example .env
php artisan key:generate

php artisan migrate --seed
php artisan serve