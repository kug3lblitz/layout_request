#!/bin/sh
set -e

# Fix ownership of the entire application directory
echo "Fixing file permissions..."
chown -R www:www /var/www/html

# Ensure vendor directory exists and has correct permissions
if [ -d "/var/www/html/lr/vendor" ]; then
    chown -R www:www /var/www/html/lr/vendor
fi

# Ensure storage and bootstrap/cache are writable
if [ -d "/var/www/html/lr/storage" ]; then
    chown -R www:www /var/www/html/lr/storage
    chmod -R 775 /var/www/html/lr/storage
fi

if [ -d "/var/www/html/lr/bootstrap/cache" ]; then
    chown -R www:www /var/www/html/lr/bootstrap/cache
    chmod -R 775 /var/www/html/lr/bootstrap/cache
fi

# Configure git safe directories
su-exec www git config --global --add safe.directory /var/www/html || true
su-exec www git config --global --add safe.directory /var/www/html/lr || true

echo "Permissions fixed. Starting PHP-FPM..."

# Switch to www user and start php-fpm
exec su-exec www php-fpm