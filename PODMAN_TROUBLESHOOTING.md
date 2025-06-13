# Podman Troubleshooting Guide: Docker to Podman Transition

This guide documents common issues and solutions when transitioning a Laravel application from Docker to Podman, specifically focusing on Composer installation problems and permission issues.

## Table of Contents

- [Overview](#overview)
- [Common Issues](#common-issues)
- [Quick Fix Commands](#quick-fix-commands)
- [Detailed Solutions](#detailed-solutions)
- [Preventive Measures](#preventive-measures)
- [Production Considerations](#production-considerations)

## Overview

When transitioning from Docker to Podman, several issues commonly arise due to differences in how the two container runtimes handle:
- User namespace mapping
- File permissions
- Multi-stage builds
- Registry resolution
- Rootless operation

## Common Issues

### 1. Composer Installation Fails

**Symptoms:**
```
/var/www/html/lr/vendor does not exist and could not be created
fatal: detected dubious ownership in repository at '/var/www/html'
```

**Root Cause:** User namespace mapping in rootless Podman causes permission conflicts between host user and container user.

### 2. Multi-stage Build Errors

**Symptoms:**
```
error creating build container error copy from composer latest
```

**Root Cause:** Podman handles `COPY --from=external:image` differently than Docker.

### 3. Registry Resolution Issues

**Symptoms:**
```
short-name "nginx:alpine" did not resolve to an alias and no unqualified-search registries are defined
```

**Root Cause:** Podman requires fully qualified image names when registries aren't configured.

### 4. Port Binding Issues

**Symptoms:**
```
Error: cannot listen on the TCP port: listen tcp :80: bind: permission denied
```

**Root Cause:** Rootless Podman cannot bind to privileged ports (< 1024) without configuration.

## Quick Fix Commands

### Fix Composer Installation
```bash
# Run composer install as root
podman exec -it --user root <container-name> composer install --working-dir=/var/www/html/lr

# Fix vendor directory permissions
podman exec -it --user root <container-name> chown -R www:www /var/www/html/lr/vendor

# Fix git safe directory warnings
podman exec -it <container-name> git config --global --add safe.directory /var/www/html
podman exec -it <container-name> git config --global --add safe.directory /var/www/html/lr
```

### Check User Namespace Mapping
```bash
# Check Podman user namespace mapping
podman unshare cat /proc/self/uid_map

# Check container user
podman exec -it <container-name> id

# Check file ownership inside container
podman exec -it <container-name> stat -c "%u:%g" /var/www/html/lr/composer.json
```

## Detailed Solutions

### 1. Fixing Dockerfile for Podman Compatibility

#### Replace Multi-stage Copy with Direct Installation

**Before (Docker):**
```dockerfile
# Copy Composer from the official Composer image
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer
```

**After (Podman):**
```dockerfile
# Install Composer directly
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && chmod +x /usr/local/bin/composer
```

#### Use Fully Qualified Image Names

**Before:**
```dockerfile
FROM php:8.3-fpm-alpine
FROM nginx:alpine
FROM node:current-alpine3.20
```

**After:**
```dockerfile
FROM docker.io/php:8.3-fpm-alpine
FROM docker.io/nginx:alpine
FROM docker.io/node:current-alpine3.20
```

#### Fix File Ownership and Git Configuration

```dockerfile
# Add user for laravel application
RUN addgroup -g 1000 www && adduser -u 1000 -G www -s /bin/sh -D www

# Copy with correct ownership
COPY --chown=www:www . /var/www/html

# Set git safe directory
RUN git config --global --add safe.directory /var/www/html
RUN git config --global --add safe.directory /var/www/html/lr

# Change to www user
USER www
```

### 2. Updating docker-compose.yml for Podman

#### Fix Port Mappings
```yaml
services:
  lr-webserver:
    ports:
      # Use unprivileged ports for Podman
      - "1024:80"  # Instead of "80:80"
```

#### Remove Privileged Mode
```yaml
services:
  lr-webserver:
    # Remove this line for Podman compatibility
    # privileged: true
```

#### Use Fully Qualified Images
```yaml
services:
  lr-db:
    image: docker.io/mariadb:latest  # Instead of mariadb:latest
  lr-redis:
    image: docker.io/valkey/valkey:latest
  lr-mailpit:
    image: docker.io/axllent/mailpit:latest
```

### 3. Network Setup

#### Create External Network
```bash
# Create the network for Podman
podman network create lr-network

# Verify network exists
podman network ls
```

### 4. Build and Deployment Process

#### Complete Build Process
```bash
# Build all containers
podman compose build

# Start services
podman compose up -d

# Check status
podman compose ps
```

#### Handle Composer Dependencies
```bash
# Install dependencies (run as root due to permission issues)
podman exec -it --user root lr-app composer install --working-dir=/var/www/html/lr

# Fix permissions for www user
podman exec -it --user root lr-app chown -R www:www /var/www/html/lr/vendor

# Configure git safe directories
podman exec -it lr-app git config --global --add safe.directory /var/www/html
podman exec -it lr-app git config --global --add safe.directory /var/www/html/lr
```

## Preventive Measures

### 1. Host User Configuration

Ensure your host user UID matches the container user UID:
```bash
# Check host user UID
id $(whoami)
# Should show uid=1000 to match container www user
```

### 2. Podman Registry Configuration

Configure default registries in `/etc/containers/registries.conf`:
```toml
[registries.search]
registries = ['docker.io']
```

### 3. Port Configuration for Production

For production servers, configure unprivileged port start:
```bash
# Check current setting
sysctl net.ipv4.ip_unprivileged_port_start

# Set to allow port 80 (requires root)
echo 'net.ipv4.ip_unprivileged_port_start=80' | sudo tee /etc/sysctl.d/99-podman-ports.conf
sudo sysctl -p
```

## Production Considerations

### 1. Service Management

#### Create systemd service for Podman Compose
```bash
# Generate systemd service
podman-compose systemd-init

# Enable and start service
sudo systemctl enable podman-compose@<project-name>
sudo systemctl start podman-compose@<project-name>
```

### 2. Persistent Storage

Ensure volumes are properly configured:
```yaml
volumes:
  lrdata:
    driver: local
    driver_opts:
      type: none
      device: /opt/laravel-data
      o: bind
```

### 3. Security Considerations

- Run Podman rootless in production
- Use specific image tags instead of `latest`
- Implement proper secret management
- Configure firewall rules for exposed ports

### 4. Backup and Recovery

```bash
# Backup container images
podman save localhost/layout_request_lr-app:latest | gzip > lr-app-backup.tar.gz

# Backup volumes
podman volume export lrdata | gzip > lrdata-backup.tar.gz

# Restore images
gunzip -c lr-app-backup.tar.gz | podman load

# Restore volumes
gunzip -c lrdata-backup.tar.gz | podman volume import lrdata -
```

## Troubleshooting Commands

### Debugging Container Issues
```bash
# Check container logs
podman compose logs <service-name>

# Enter container for debugging
podman exec -it <container-name> /bin/sh

# Check container processes
podman top <container-name>

# Inspect container configuration
podman inspect <container-name>
```

### Debugging Permission Issues
```bash
# Check user namespace mapping
podman unshare cat /proc/self/uid_map

# Check file permissions
podman exec -it <container-name> ls -la /var/www/html/lr/

# Check user inside container
podman exec -it <container-name> whoami
podman exec -it <container-name> id
```

### Debugging Network Issues
```bash
# List networks
podman network ls

# Inspect network
podman network inspect lr-network

# Test connectivity
podman exec -it <container-name> ping <other-container-name>
```

## Common Composer Operations

### Installing/Updating Packages
```bash
# Install new package (as root)
podman exec -it --user root lr-app composer require vendor/package --working-dir=/var/www/html/lr

# Update packages (as root)
podman exec -it --user root lr-app composer update --working-dir=/var/www/html/lr

# Fix permissions after composer operations
podman exec -it --user root lr-app chown -R www:www /var/www/html/lr/vendor
```

### Maintenance Commands
```bash
# Check platform requirements
podman exec -it lr-app composer check-platform-reqs

# Validate composer.json
podman exec -it lr-app composer validate

# Show installed packages
podman exec -it lr-app composer show

# Clear composer cache
podman exec -it lr-app composer clear-cache
```

## Emergency Recovery

If containers fail to start after changes:

```bash
# Stop all services
podman compose down

# Remove problematic containers
podman container prune

# Rebuild from scratch
podman compose build --no-cache

# Start services
podman compose up -d
```

## Additional Resources

- [Podman Official Documentation](https://docs.podman.io/)
- [Podman Compose GitHub](https://github.com/containers/podman-compose)
- [Laravel Deployment Guide](https://laravel.com/docs/deployment)
- [Container Security Best Practices](https://podman.io/getting-started/security)

---

**Note:** This guide was created based on transitioning a Laravel application from Docker to Podman on Arch Linux. Commands and paths may need adjustment for other distributions.