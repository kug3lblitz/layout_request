# Podman Quick Reference Guide

## Essential Commands

### Container Management
```bash
# Build all containers
podman compose build

# Start all services
podman compose up -d

# Stop all services
podman compose down

# Check service status
podman compose ps

# View logs
podman compose logs [service-name]

# Restart specific service
podman compose restart [service-name]
```

### Composer Operations
```bash
# Install dependencies (run as root due to permissions)
podman exec -it --user root lr-app composer install --working-dir=/var/www/html/lr

# Install new package
podman exec -it --user root lr-app composer require vendor/package --working-dir=/var/www/html/lr

# Update packages
podman exec -it --user root lr-app composer update --working-dir=/var/www/html/lr

# Fix permissions after composer operations
podman exec -it --user root lr-app chown -R www:www /var/www/html/lr/vendor
```

### Laravel Artisan Commands
```bash
# Run artisan commands
podman exec -it lr-app php artisan migrate
podman exec -it lr-app php artisan cache:clear
podman exec -it lr-app php artisan config:cache
podman exec -it lr-app php artisan queue:work
```

### Debugging Commands
```bash
# Enter container shell
podman exec -it lr-app /bin/sh

# Check user and permissions
podman exec -it lr-app whoami
podman exec -it lr-app id
podman exec -it lr-app ls -la /var/www/html/lr/

# Check git configuration
podman exec -it lr-app git config --list
```

### Network Management
```bash
# List networks
podman network ls

# Create network
podman network create lr-network

# Inspect network
podman network inspect lr-network
```

### Troubleshooting
```bash
# Check user namespace mapping
podman unshare cat /proc/self/uid_map

# Fix git safe directory warnings
podman exec -it lr-app git config --global --add safe.directory /var/www/html
podman exec -it lr-app git config --global --add safe.directory /var/www/html/lr

# Emergency rebuild
podman compose down
podman compose build --no-cache
podman compose up -d
```

## Service URLs
- **Web Application:** http://localhost:1024
- **Database:** localhost:3306
- **Redis:** localhost:6379
- **Mailpit Web UI:** http://localhost:8025
- **Echo Server:** http://localhost:6001

## Important File Locations
- **Laravel App:** `/var/www/html/lr/` (inside container)
- **Nginx Config:** `./docker/nginx/conf.d/`
- **Compose File:** `./docker-compose.yml`
- **Main Dockerfile:** `./Dockerfile`

## Common Issues & Quick Fixes

### Issue: Composer install fails with permission error
```bash
# Solution: Run as root and fix permissions
podman exec -it --user root lr-app composer install --working-dir=/var/www/html/lr
podman exec -it --user root lr-app chown -R www:www /var/www/html/lr/vendor
```

### Issue: Git ownership warnings
```bash
# Solution: Add safe directories
podman exec -it lr-app git config --global --add safe.directory /var/www/html
podman exec -it lr-app git config --global --add safe.directory /var/www/html/lr
```

### Issue: Cannot access website
```bash
# Check if webserver is running on correct port
curl -I http://localhost:1024
# Should return HTTP 200 OK
```

### Issue: Database connection failed
```bash
# Check if database container is running
podman compose ps lr-db
# Should show "Up" status
```

## Production Deployment Checklist

- [ ] Update image tags from `latest` to specific versions
- [ ] Configure proper environment variables
- [ ] Set up SSL/TLS certificates
- [ ] Configure firewall rules
- [ ] Set up systemd services for auto-start
- [ ] Configure log rotation
- [ ] Set up backup procedures
- [ ] Test disaster recovery procedures

## Environment Variables
Create `.env` file in Laravel directory with:
```
APP_NAME="Your App Name"
APP_ENV=production
APP_KEY=base64:your-app-key-here
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=lr-db
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=root

REDIS_HOST=lr-redis
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=lr-mailpit
MAIL_PORT=1025
```
