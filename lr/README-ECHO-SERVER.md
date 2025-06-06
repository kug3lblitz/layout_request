# Real-time Comments with Laravel Echo Server

This document explains how to set up real-time comment functionality in the Layout Request system using Laravel Echo Server instead of Pusher or other external services.

## Prerequisites

- Redis server installed and running
- Node.js and npm installed
- Laravel application set up

## Installation Steps

1. **Install Laravel Echo Server globally**

```bash
npm install -g laravel-echo-server
```

2. **Run the installation script**

We've included a script to help with setting up Laravel Echo Server:

```bash
chmod +x install-echo-server.sh
./install-echo-server.sh
```

This script will:
- Install Laravel Echo Server globally
- Check Redis status
- Install required npm packages
- Update your .env file
- Build frontend assets

3. **Start Laravel Echo Server**

```bash
laravel-echo-server start
```

This will start the WebSocket server on port 6001 by default.

4. **Start Queue Worker**

Laravel broadcasting relies on the queue to send events:

```bash
php artisan queue:work
```

## How It Works

1. When a user adds a comment, a `CommentAdded` event is dispatched
2. This event is processed through Redis and broadcast via Laravel Echo Server
3. All connected clients receive the new comment in real-time
4. The Livewire component updates to show the new comment without page refreshes

## Troubleshooting

- **No real-time updates**:
  - Ensure Redis is running
  - Ensure Laravel Echo Server is running
  - Ensure Queue worker is running
  - Check browser console for connection errors

- **Connection errors**:
  - Check that the ports configured in .env match laravel-echo-server.json
  - Verify CORS settings if running on different domains/ports

## Configuration

The main configuration files are:

- `laravel-echo-server.json` - Controls Echo Server settings
- `.env` - Contains BROADCAST_DRIVER and Echo Server host/port
- `resources/js/bootstrap.js` - Client-side Echo configuration

## Docker Setup

If you're using Docker, add these services to your docker-compose.yml:

```yaml
redis:
  image: redis:alpine
  ports:
    - "6379:6379"
  networks:
    - app-network

echo-server:
  build:
    context: .
    dockerfile: echo-server.Dockerfile
  ports:
    - "6001:6001"
  depends_on:
    - redis
    - app
  networks:
    - app-network
```

Create a echo-server.Dockerfile:

```dockerfile
FROM node:16-alpine

WORKDIR /app

RUN npm install -g laravel-echo-server

COPY laravel-echo-server.json /app/

CMD ["laravel-echo-server", "start"]
```

## Benefits over Pusher

- No external service dependency
- No usage limits or costs
- Full control over the infrastructure
- No need for API keys