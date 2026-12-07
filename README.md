# Ocenka

## Установка через Docker

### Процесс установки

1. Скачайте файлы находясь в желаемой директории:
   ```
   git clone https://github.com/0cenka/app-vue .
   ```
   
2. Запустить сборку контейнеров:

    ```
   make docker-build
    ```

3. Установка зависимостей (Необходимо пересмотреть зависимости, убрать --ignore-platform-reqs):

    ```
   docker compose run --rm php-cli composer install --ignore-platform-reqs
    ```

4. Запустить контейнеры:

   ```
   make docker-up
   ```
   
5. Инициализировать окружение фреймворка (prod, dev):

     ```
    docker compose exec php-cli php init
     ```

6. Запустить миграции базы данных:

    ```
    make migrations
    ```
   
7. Собрать фронтенд личного кабинета заказчика:

   ```
   make client-vue-install
   ```
   
8. Создать в папке client/vue файл .env.development.local с содержимым:

   ```
   VUE_APP_API_URL=http://localhost:8080
   VUE_APP_WS_URL=localhost
   VUE_APP_GOOGLE_CAPTCHA=Указать свой созданный
   VUE_APP_DEV=true
   VUE_APP_LEGAL_DOMAIN=Заполнить своим если потребуется
   VUE_CLI_TEST = false
   ```

9. Собрать фронтенд личного кабинета manager:

   ```
   make manager-vue-install
   ```

10. Создать в папке manager/vue файл .env.development.local с содержимым:

   ```
   VUE_APP_API_URL=http://localhost:8082
   VUE_APP_GOOGLE_CAPTCHA=Указать свой созданный
   VUE_APP_CLIENT_ACCOUNT_DOMAIN=http://localhost:8081
   VUE_APP_CLIENT_ACCOUNT_NOTARY_DOMAIN=http://localhost:8081
   ```
   
11. Собрать фронтенд личного кабинета manager:

   ```
   make notary-vue-install
   ```

12. Перезапустить контейнеры:

   ```
   make docker-down
   make docker-up
   ```

### Адреса приложений (dev):

1. http://localhost:8081 - личный кабинет заказчика
2. http://localhost:8083 - личный кабинет менеджеров
3. http://localhost:8085 - личный кабинет нотариуса