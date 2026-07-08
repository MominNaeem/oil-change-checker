# Oil Change Checker

A small Laravel app that determines whether a car is due for an oil change based on odometer reading and date.

## Requirements

- PHP 8.2+
- Composer

## Setup

```bash
# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations (creates the SQLite database)
php artisan migrate

# Start the development server
php artisan serve
```

Then open [http://localhost:8000](http://localhost:8000) in your browser.

## How it works

Enter your current odometer reading, the date of your last oil change, and the odometer reading at that time. The app will tell you whether you need an oil change based on these rules:

- More than 5,000 km since the last oil change, **or**
- More than 6 months since the last oil change
