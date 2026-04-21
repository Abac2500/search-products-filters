# Products API

## Быстрый старт
- `composer install`
- `cp .env.example .env`
- `php artisan key:generate`

## Проверка задачи
- Миграции и сиды: `php artisan migrate:fresh --seed`
- Тесты: `php artisan test`

## Эндпоинт
- `GET /api/products`
- Параметры фильтрации: `q`, `price_from`, `price_to`, `category_id`, `in_stock`, `rating_from`
- Сортировка: `sort=price_asc|price_desc|rating_desc|newest`
- Пагинация: `page`, `per_page` (по умолчанию 20)
- Ограничение скорости: middleware `throttle:products`
