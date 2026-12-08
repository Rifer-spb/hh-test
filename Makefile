docker-up:
	docker compose up -d

docker-build:
	docker compose build

docker-down:
	docker compose down --remove-orphans

composer-install:
	docker compose run --rm php-cli composer install

frontend-vue-install:
	docker compose run --rm frontend-vue npm install

cli:
	docker compose exec -it php-cli bash

composer-dump:
	docker compose run --rm php-cli composer dump-autoload

init:
	docker compose run --rm php-cli php init --env=Development --overwrite=All

install:
	$(MAKE) docker-build
	$(MAKE) composer-install
	$(MAKE) docker-up
	$(MAKE) init
	$(MAKE) migrations
	$(MAKE) frontend-vue-install
	$(MAKE) docker-down
	$(MAKE) docker-up
	@echo "✅ Установка завершена! Приложение доступно по адресу: http://localhost:8081"
