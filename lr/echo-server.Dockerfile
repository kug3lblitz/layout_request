FROM docker.io/node:current-alpine3.20

WORKDIR /app

RUN npm install -g laravel-echo-server && \
    apk add --no-cache curl wget

COPY laravel-echo-server.json /app/

# Add a healthcheck script
RUN echo '#!/bin/sh' > /app/healthcheck.sh && \
    echo 'wget -q -O- http://localhost:6001/socket.io/?EIO=4&transport=polling || exit 1' >> /app/healthcheck.sh && \
    chmod +x /app/healthcheck.sh

EXPOSE 6001

# Add an entrypoint script to handle restarts
COPY entrypoint.sh /app/entrypoint.sh
RUN chmod +x /app/entrypoint.sh

RUN chmod +x /app/entrypoint.sh

ENTRYPOINT ["sh"]
CMD ["/app/entrypoint.sh"]
