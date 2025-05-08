#!/bin/bash

# This script installs and configures Laravel Echo Server

# Verify we're in the right directory
if [ ! -f "artisan" ]; then
    echo "Error: Please run this script from the Laravel project root directory."
    exit 1
fi

# Install Laravel Echo Server globally
echo "Installing Laravel Echo Server..."
npm install -g laravel-echo-server

# Ensure redis is available
echo "Checking redis status..."
if command -v redis-cli &> /dev/null; then
    if redis-cli ping | grep -q "PONG"; then
        echo "Redis is running."
    else
        echo "Warning: Redis is installed but not running. Please start Redis service."
    fi
else
    echo "Warning: Redis CLI not found. Make sure Redis is installed."
    echo "On macOS: brew install redis && brew services start redis"
    echo "On Ubuntu: sudo apt-get install redis-server && sudo systemctl start redis-server"
fi

# Check if config exists
if [ ! -f "laravel-echo-server.json" ]; then
    echo "Error: laravel-echo-server.json not found. Please create it first."
    exit 1
fi

# Check if required packages are installed
echo "Installing required npm packages..."
npm install --save laravel-echo socket.io-client

# Update .env file if needed
if ! grep -q "BROADCAST_DRIVER=redis" .env; then
    echo "Updating .env file with redis broadcast driver..."
    sed -i '' 's/BROADCAST_DRIVER=.*/BROADCAST_DRIVER=redis/' .env || sed -i 's/BROADCAST_DRIVER=.*/BROADCAST_DRIVER=redis/' .env
fi

# Check if the user has already added VITE_ECHO_SERVER variables
if ! grep -q "VITE_ECHO_SERVER_HOST" .env; then
    echo "Adding Echo Server variables to .env..."
    echo -e "\nVITE_ECHO_SERVER_HOST=localhost\nVITE_ECHO_SERVER_PORT=6001" >> .env
fi

echo "Configuring service provider..."
php artisan config:clear

echo "Building frontend assets..."
npm run build

echo "---------------------------------------------"
echo "Installation complete!"
echo "To start the Echo Server, run: laravel-echo-server start"
echo "Don't forget to start your queue worker: php artisan queue:work"
echo "---------------------------------------------"