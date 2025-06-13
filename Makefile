setup:
	@make build
	@make up

build:
	podman compose build --no-cache --force-rm

shell:
	podman exec -it lr-app /bin/sh

stop:
	podman compose stop

up:
	podman compose up -d

down:
	podman compose down

purge:
	podman system prune -a --volumes

composer-update:
	podman exec --user root lr-app /bin/sh -c "cd /var/www/html/lr && composer update"
	podman exec --user root lr-app chown -R www:www /var/www/html/lr/vendor

composer-install:
	podman exec --user root lr-app /bin/sh -c "cd /var/www/html/lr && composer install"
	podman exec --user root lr-app chown -R www:www /var/www/html/lr/vendor

composer-require:
	podman exec --user root lr-app /bin/sh -c "cd /var/www/html/lr && composer require $(PACKAGE)"
	podman exec --user root lr-app chown -R www:www /var/www/html/lr/vendor

composer-remove:
	podman exec --user root lr-app /bin/sh -c "cd /var/www/html/lr && composer remove $(PACKAGE)"
	podman exec --user root lr-app chown -R www:www /var/www/html/lr/vendor

composer-shell:
	podman exec -it --user root lr-app /bin/sh -c "cd /var/www/html/lr && /bin/sh"

data-seed:
	podman exec lr-app /bin/sh -c "cd /var/www/html/lr && php artisan migrate"
	podman exec lr-app /bin/sh -c "cd /var/www/html/lr && php artisan db:seed"

data:
	podman exec lr-app /bin/sh -c "cd /var/www/html/lr && php artisan migrate"
