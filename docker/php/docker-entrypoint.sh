#!/bin/sh
set -e

# Ensure the docs directory exists and has the correct permissions
mkdir -p /var/www
chmod 777 /var/www

# Wait for volume mount and install composer dependencies if composer.json exists
if [ -f /var/www/composer.json ]; then
    echo "Found composer.json, installing dependencies..."
    cd /var/www
    composer install --no-dev --optimize-autoloader
    echo "Composer dependencies installed successfully"
else
    echo "No composer.json found, skipping composer install"
fi

# Install npm dependencies if package.json exists
if [ -f /var/www/package.json ]; then
    echo "Found package.json, installing npm dependencies..."
    cd /var/www
    npm install
    echo "NPM dependencies installed successfully"
else
    echo "No package.json found, skipping npm install"
fi

# Run the main container command
exec "$@"