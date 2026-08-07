#!/bin/bash
set -e

# Install PHP dependencies
composer install

# Create .env if it doesn't exist
if [ ! -f ".env" ]; then
    cp .env.example .env
fi

# Generate APP_KEY only if missing
if ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate
fi

# Run pending migrations
php artisan migrate

# Start Laravel development server
exec php artisan serve --host=0.0.0.0 --port=8000