FROM docker.io/nginx:alpine

# Create www user and group with UID/GID 1000
RUN addgroup -g 1000 -S www && \
    adduser -u 1000 -D -S -G www www

# Remove default nginx config
RUN rm -f /etc/nginx/conf.d/default.conf

# Change nginx user
RUN sed -i 's/user  nginx;/user  www;/' /etc/nginx/nginx.conf

# Copy custom nginx configuration
COPY conf.d/ /etc/nginx/conf.d/

# Create directory structure
RUN mkdir -p /var/www/html && chown -R www:www /var/www/html

# Expose port
EXPOSE 80