# Laravel Simple API Client

A Laravel 8 frontend client for consuming customer management API built with Golang backend.

This project uses **Spatie Laravel HTML** package instead of Laravel Collective for Blade form helpers, as Laravel Collective is no longer maintained since
Laravel 6.

## Prerequisites

- PHP >= 7.4
- Composer
- Node.js & NPM
- A running instance of the Golang customer management API

## Installation

```bash
# Clone repository
git clone <repository-url>
cd laravel-go-simple-api-client

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env
API_URL=http://your-api-url

# compile assets
npm run dev
```

## Running the Application

```bash
php artisan serve
```

Visit `http://localhost:8000` to access the customer management interface.

