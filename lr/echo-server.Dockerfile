FROM node:current-alpine3.20

WORKDIR /app

RUN npm install -g laravel-echo-server

COPY laravel-echo-server.json /app/

EXPOSE 6001

CMD ["laravel-echo-server", "start"]
