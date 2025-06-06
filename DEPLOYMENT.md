# Layout Request Service - Deployment Guide

This guide covers the deployment setup for the Layout Request Service application using Docker containers with nginx, PHP-FPM, MariaDB, Redis, Mailpit, and Laravel Echo Server.

## Prerequisites

- Docker and Docker Compose installed
- The `lr-network` Docker network created

## Initial Setup

### 1. Create Docker Network (if not exists)
```bash
docker network create lr-network
```

### 2. Build and Start Services
```bash
# Build and start all services
docker-compose up -d --build

# Or start individual services
docker-compose up -d lr-db lr-redis lr-mailpit
docker-compose up -d lr-app lr-webserver
docker-compose up -d lr-echo-server lr-queue-worker
```

### 3. Install Dependencies (First Time Only)
```bash
# Install PHP dependencies
docker-compose exec lr-app composer install

# Install Node.js dependencies and build assets
docker-compose exec lr-app npm install
docker-compose exec lr-app npm run build
```

### 4. Laravel Setup (First Time Only)
```bash
# Generate application key (if not already set)
docker-compose exec lr-app php artisan key:generate

# Run database migrations
docker-compose exec lr-app php artisan migrate

# Seed database (if needed)
docker-compose exec lr-app php artisan db:seed

# Clear and cache configuration
docker-compose exec lr-app php artisan config:clear
docker-compose exec lr-app php artisan config:cache
docker-compose exec lr-app php artisan route:cache
docker-compose exec lr-app php artisan view:cache
```

## Service Access Points

### Application
- **Main Application**: http://localhost:86
- **Database**: localhost:3309 (MariaDB)
- **Redis**: localhost:6380
- **Echo Server**: localhost:6001

### Email Testing
- **Mailpit Web Interface**: http://localhost:8025
- **SMTP Server**: localhost:1025

## Service Details

### lr-app (PHP-FPM)
- Runs PHP-FPM on port 9000 (internal)
- Working directory: `/var/www/html/lr`
- Handles PHP processing via nginx

### lr-webserver (Nginx)
- Serves the application on port 86
- Configured for Laravel with proper PHP-FPM integration
- Includes security headers and gzip compression

### lr-db (MariaDB)
- Database: `laravel`
- Username: `root`
- Password: `root`
- Port: 3309 (external)

### lr-redis (Valkey/Redis)
- Used for caching, sessions, and queues
- Port: 6380 (external)

### lr-mailpit
- Catches all outgoing emails
- Web interface for viewing emails
- No authentication required

### lr-echo-server
- WebSocket server for real-time features
- Configured to work with nginx setup

### lr-queue-worker
- Processes background jobs
- Automatically restarts on failure

## Verification Steps

### 1. Check Service Status
```bash
docker-compose ps
```

### 2. Test Application
- Visit http://localhost:86
- Should see the Laravel application

### 3. Test Email
- Trigger an email from the application
- Check http://localhost:8025 to see the email

### 4. Check Logs
```bash
# View all logs
docker-compose logs

# View specific service logs
docker-compose logs lr-app
docker-compose logs lr-webserver
docker-compose logs lr-mailpit
```

## Troubleshooting

### Common Issues

1. **Permission Issues**
   ```bash
   docker-compose exec lr-app chown -R www:www /var/www/html/lr/storage
   docker-compose exec lr-app chown -R www:www /var/www/html/lr/bootstrap/cache
   ```

2. **Database Connection Issues**
   - Ensure the database container is running
   - Check database credentials in `.env`

3. **Nginx 502 Bad Gateway**
   - Check if PHP-FPM container is running
   - Verify PHP-FPM is listening on port 9000

4. **Echo Server Issues**
   - Check if Redis is running
   - Verify echo server configuration

### Useful Commands

```bash
# Restart all services
docker-compose restart

# Rebuild specific service
docker-compose up -d --build lr-app

# View real-time logs
docker-compose logs -f

# Access container shell
docker-compose exec lr-app sh

# Clear Laravel caches
docker-compose exec lr-app php artisan cache:clear
docker-compose exec lr-app php artisan config:clear
docker-compose exec lr-app php artisan route:clear
docker-compose exec lr-app php artisan view:clear
```

## Production Considerations

1. **Environment Variables**
   - Set `APP_ENV=production`
   - Set `APP_DEBUG=false`
   - Use strong, unique `APP_KEY`

2. **Security**
   - Change default database passwords
   - Restrict network access
   - Use HTTPS in production

3. **Performance**
   - Enable OPcache
   - Configure proper PHP-FPM pool settings
   - Use Redis for sessions and cache

4. **Monitoring**
   - Set up log aggregation
   - Monitor container health
   - Set up alerts for service failures

## Stopping Services

```bash
# Stop all services
docker-compose down

# Stop and remove volumes (WARNING: deletes data)
docker-compose down -v
```
