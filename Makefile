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
