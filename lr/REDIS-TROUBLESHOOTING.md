# Redis Troubleshooting Guide for Layout Request Application

## Common Redis Connection Issues

### Connection Refused Error

If you see an error like `redis exception connection refused`, this typically means the Laravel application cannot connect to the Redis server.

#### Possible Causes and Solutions:

1. **Redis Not Running**
   - Check if Redis is running: `docker ps | grep redis`
   - If not listed, restart Redis: `docker-compose up -d lr-redis`

2. **Incorrect Host Configuration**
   - In Docker environments, use the service name, not localhost:
   ```
   # Correct for Docker
   REDIS_HOST=lr-redis
   
   # Incorrect for Docker
   REDIS_HOST=127.0.0.1
   ```

3. **Incorrect Port Configuration**
   - Check if the port mapping is correct in docker-compose.yml
   - Default Redis port is 6379
   - Our setup maps host port 6380 to container port 6379

4. **Network Issues**
   - Ensure all containers are on the same Docker network
   - Check network connectivity: `docker exec -it lr-app ping lr-redis`

5. **Firewall Blocking**
   - Check if any firewall is blocking the Redis port
   - Docker's internal network should work without firewall issues

## Diagnosing Redis Issues

### Check Redis Service

```bash
# Check if Redis is running
docker ps | grep redis

# Check Redis logs
docker logs lr-redis

# Connect to Redis CLI
docker exec -it lr-redis redis-cli ping
# Should respond with "PONG"
```

### Check Laravel Redis Configuration

```bash
# Show current Redis config in Laravel
docker exec -it lr-app php artisan config:get database.redis

# Clear config cache
docker exec -it lr-app php artisan config:clear
```

### Test Redis Connection from Laravel

```bash
# Connect to Laravel app container
docker exec -it lr-app bash

# Run tinker
php artisan tinker

# Test Redis connection
\Illuminate\Support\Facades\Redis::connection()->ping();
# Should return "PONG"
```

## Laravel Echo Server Redis Issues

### Common Echo Server Problems

1. **Cannot Connect to Redis**
   - Check Echo Server logs: `docker logs lr-echo-server`
   - Ensure Redis host and port are correctly set in `laravel-echo-server.json`

2. **Cannot Authenticate with Laravel**
   - Verify the `authHost` is correct (should be `http://lr-app:8000`)
   - Check CORS configuration in Laravel

3. **Client Connection Issues**
   - Ensure client configuration in `bootstrap.js` matches server settings
   - Check browser console for WebSocket connection errors

### Echo Server Configuration

The essential configuration files are:

1. `laravel-echo-server.json`:
   ```json
   {
     "authHost": "http://lr-app:8000",
     "database": "redis",
     "databaseConfig": {
       "redis": {
         "port": "6379",
         "host": "lr-redis"
       }
     },
     "host": "0.0.0.0",
     "port": "6001"
   }
   ```

2. `.env` file Redis configuration:
   ```
   BROADCAST_DRIVER=redis
   QUEUE_CONNECTION=redis
   REDIS_HOST=lr-redis
   REDIS_PORT=6379
   ```

## Fixing Redis Connection in Docker

If you're still experiencing connection issues:

1. **Restart All Services**
   ```bash
   docker-compose down
   docker-compose up -d
   ```

2. **Rebuild If Necessary**
   ```bash
   docker-compose down
   docker-compose build
   docker-compose up -d
   ```

3. **Verify Environment Variables**
   ```bash
   docker exec -it lr-app env | grep REDIS
   ```

4. **Update Hosts File in Container**
   ```bash
   docker exec -it lr-app bash -c "echo '172.17.0.1 lr-redis' >> /etc/hosts"
   ```
   Note: The IP might be different in your environment

## Queue Worker for Broadcasting

Broadcasting events requires a running queue worker:

```bash
# Start queue worker in background
docker exec -d lr-app php artisan queue:work

# Monitor queue worker logs
docker exec -it lr-app php artisan queue:work --verbose
```

## Additional Tips

1. **Use Persistent Connections**
   Set `'persistent' => true` in your Redis configuration for better performance

2. **Monitor Redis Memory**
   ```bash
   docker exec -it lr-redis redis-cli info | grep used_memory_human
   ```

3. **Check Redis Key Space**
   ```bash
   docker exec -it lr-redis redis-cli keys '*'
   ```

4. **Purge Redis Cache If Needed**
   ```bash
   docker exec -it lr-redis redis-cli flushall
   ```

By following this troubleshooting guide, you should be able to resolve most Redis connection issues in your Layout Request application.