.PHONY: init
.PHONY: migrations

docker-up:
	docker compose up -d

docker-build:
	docker compose build

docker-down:
	docker compose down --remove-orphans

composer-install:
	docker compose run --rm php-cli composer install

shop-vue-install:
	docker compose run --rm shop-vue npm install

cli:
	docker compose exec -it php-cli bash

composer-dump:
	docker compose run --rm php-cli composer dump-autoload

init:
	docker compose run --rm php-cli php init --env=Development --overwrite=All

migrations:
	docker compose exec php-cli php yii migrate --interactive=0

install:
	$(MAKE) docker-build
	$(MAKE) composer-install
	$(MAKE) docker-up
	$(MAKE) init
	$(MAKE) migrations
	$(MAKE) shop-vue-install
	$(MAKE) docker-down
	$(MAKE) docker-up
	@echo "✅ Установка завершена! Приложение доступно по адресу: http://localhost:8081"
