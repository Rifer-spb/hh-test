# Ocenka

## Установка через Docker

### Процесс установки

1. Скачайте файлы находясь в желаемой директории:
   ```
   git clone https://github.com/Rifer-spb/hh-test .
   ```
   
2. Запустить сборку контейнеров:

    ```
   make docker-build
    ```

3. Установка зависимостей:

    ```
   make composer-install
    ```

4. Запустить контейнеры:

   ```
   make docker-up
   ```
   
5. Инициализировать окружение фреймворка:

     ```
    make init
     ```

6. Запустить миграции базы данных:

    ```
    make migrations
    ```
   
7. Установить зависимости фронта:

   ```
   make frontend-vue-install
   ```

8. Перезапустить контейнеры:

   ```
   make docker-down
   make docker-up
   ```

### Адрес приложения (dev):

1. http://localhost:8081
