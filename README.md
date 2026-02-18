# Magento 2 - Docker Setup

Magento 2.4.8-p3 (Community Edition) w kontenerach Docker.

## Stack

- **PHP** 8.3-fpm
- **Nginx** 1.25
- **MariaDB** 10.6
- **Elasticsearch** 8.11.4
- **Redis** 7

## Wymagania

- [Docker](https://www.docker.com/) lub [OrbStack](https://orbstack.dev/) (macOS)
- Klucze Magento Marketplace ([https://marketplace.magento.com/](https://marketplace.magento.com/))

## Instalacja

### 1. Sklonuj repozytorium

```bash
git clone git@github.com:kopcinskia/API-for-Kodano-.git
cd API-for-Kodano-
```

### 2. Skonfiguruj klucze Magento

Utwórz plik `src/auth.json` z kluczami z Magento Marketplace:

```json
{
    "http-basic": {
        "repo.magento.com": {
            "username": "TWOJ_PUBLIC_KEY",
            "password": "TWOJ_PRIVATE_KEY"
        }
    }
}
```

### 3. Zbuduj i uruchom kontenery

```bash
docker compose build
docker compose up -d
```

Poczekaj aż wszystkie kontenery wystartuja (DB i Elasticsearch musza przejsc health check):

```bash
docker compose ps
```

### 4. Zainstaluj Magento

Skopiuj auth.json do katalogu Composer w kontenerze:

```bash
docker compose exec -u root php bash -c 'mkdir -p /var/www/.composer && cp /var/www/html/auth.json /var/www/.composer/auth.json && chown -R www-data:www-data /var/www/.composer'
```

Pobierz Magento przez Composer:

```bash
docker compose exec -u root php bash -c 'mkdir -p /tmp/magento-install && chown www-data:www-data /tmp/magento-install'
docker compose exec php composer create-project --repository-url=https://repo.magento.com/ magento/project-community-edition /tmp/magento-install --no-interaction
docker compose exec -u root php bash -c 'cp -a /tmp/magento-install/. /var/www/html/ && chown -R www-data:www-data /var/www/html'
```

Uruchom instalator Magento:

```bash
docker compose exec php php bin/magento setup:install \
  --base-url=http://localhost/ \
  --db-host=db \
  --db-name=magento \
  --db-user=magento \
  --db-password=magento \
  --admin-firstname=Admin \
  --admin-lastname=User \
  --admin-email=admin@example.com \
  --admin-user=admin \
  --admin-password=Admin123! \
  --language=pl_PL \
  --currency=PLN \
  --timezone=Europe/Warsaw \
  --use-rewrites=1 \
  --search-engine=elasticsearch8 \
  --elasticsearch-host=elasticsearch \
  --elasticsearch-port=9200 \
  --session-save=redis \
  --session-save-redis-host=redis \
  --session-save-redis-port=6379 \
  --session-save-redis-db=0 \
  --cache-backend=redis \
  --cache-backend-redis-server=redis \
  --cache-backend-redis-port=6379 \
  --cache-backend-redis-db=1 \
  --page-cache=redis \
  --page-cache-redis-server=redis \
  --page-cache-redis-port=6379 \
  --page-cache-redis-db=2 \
  --cleanup-database
```

### 5. (Opcjonalnie) Wylacz 2FA dla srodowiska dev

```bash
docker compose exec php php bin/magento module:disable Magento_AdminAdobeImsTwoFactorAuth Magento_TwoFactorAuth
docker compose exec php php bin/magento setup:upgrade
docker compose exec php php bin/magento cache:flush
```

## Dostep

| Element | URL |
|---------|-----|
| Sklep | http://localhost/ |
| Admin panel | http://localhost/admin (URI moze byc inny - zobacz output instalatora) |
| Elasticsearch | http://localhost:9200/ |

**Dane logowania admin:** `admin` / `Admin123!`

## Porty

| Serwis | Port |
|--------|------|
| Nginx | 80 |
| MariaDB | 3306 |
| Elasticsearch | 9200 |
| Redis | 6379 |

## Przydatne komendy

```bash
# Logi
docker compose logs -f php
docker compose logs -f nginx

# Wejscie do kontenera PHP
docker compose exec php bash

# Cache
docker compose exec php php bin/magento cache:flush

# Reindeksacja
docker compose exec php php bin/magento indexer:reindex

# Kompilacja DI
docker compose exec php php bin/magento setup:di:compile

# Deploy statycznych plikow
docker compose exec php php bin/magento setup:static-content:deploy pl_PL -f

# Zatrzymanie kontenerow
docker compose down

# Zatrzymanie + usuniecie danych
docker compose down -v
```
