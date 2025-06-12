setup:
	@make build
	@make up

build:
	podman-compose build --no-cache --force-rm

shell:
	podman exec -it lr-app ash

stop:
	podman-compose stop

up:
	podman-compose up -d

down:
	podman-compose down

purge:
	podman system prune -a --volumes

composer-update:
	podman exec lr-app ash -c "composer update"

data-seed:
	podman exec lr-app ash -c "php artisan migrate"
	podman exec lr-app ash -c "php artisan db:seed"

data:
	podman exec lr-app ash -c "php artisan migrate"
