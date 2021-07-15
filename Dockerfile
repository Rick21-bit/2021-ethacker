FROM php:7.4-cli

RUN apt-get update && apt-get install -y libsqlite3-dev && docker-php-ext-install sqlite3 pdo_sqlite

WORKDIR /app
COPY . /app

EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000"]
