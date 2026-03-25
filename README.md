# Product Catalog Service

Laravel 12 сервис для управления товарами и категориями с JWT-авторизацией, JSON API, пагинацией и агрегатами по товарам в наличии.
Laravel выбран из-за большего опыта работы с ним, к тому же он отлично подходит для быстрого создания API с аутентификацией и бизнес-логикой. Весь фронтенд написан на Vue 3 + TypeScript, а Vite используется для сборки и HMR.
## Возможности

- JWT-авторизация (stateless, через access_token)
- CRUD для товаров и категорий
- Агрегаты по товарам (количество в наличии, сумма)
- Пагинация и фильтрация
- Защита всех API-эндпоинтов через JWT
- Вся работа с API — через JSON (SPA, axios)

## Запуск: backend в Docker, frontend локально

### 1) Поднять backend-контейнеры

```bash
docker compose up -d --build && docker compose exec app php artisan migrate --seed --force
```

Поднимаются: `app`, `nginx`, `db`, `redis`, `queue`.

### 2) Поднять фронтенд локально (HMR)

```bash
npm install
npm run dev
```

После этого Vite dev server будет отдавать ассеты, а Laravel (в контейнерах) автоматически возьмёт их через `@vite`.

Если `npm run dev` запущен, любые изменения во Vue/TS/CSS будут отображаться в браузере после пересборки/HMR.

### 3) Разовая прод-сборка фронта при запущенных контейнерах

```bash
npm run build
```

Сборка попадёт в `public/build`, и контейнеры начнут использовать эти файлы (сделайте hard refresh в браузере).

## Тестирование

Для запуска всех Unit и Feature тестов:

```bash
docker compose exec app php artisan test
```

Покрытие: авторизация, CRUD для товаров и категорий, защита API, бизнес-логика, JWT.

## Примеры API-запросов

### Авторизация (login)

```http
POST /api/v1/login
Content-Type: application/json
{
  "email": "test@example.com",
  "password": "password"
}
```

Ответ:

```json
{
  "access_token": "...jwt..."
}
```

### Получение списка товаров

```http
GET /api/v1/products?category_id=1
Authorization: Bearer {access_token}
```

Ответ:

```json
{
  "data": [ { "id": 1, "name": "..." } ],
  "meta": { "total": 10, ... },
  "aggregates": { "in_stock_count": 5, "in_stock_total_price": "123.00" }
}
```

### Ошибка авторизации

```json
{
  "message": "Unauthorized"
}
```

## Индексы в базе данных

### users
- `email` — уникальный индекс. Обеспечивает уникальность email, ускоряет поиск пользователя по email (авторизация).
- `sessions.user_id` — индекс. Ускоряет выборку всех сессий пользователя (например, для массового logout).
- `sessions.last_activity` — индекс. Ускоряет очистку устаревших сессий.

### categories
- `unique(['parent_id', 'name'])` — уникальность имени категории в рамках одного родителя. Защищает от дублей.
- `parent_id` — индекс. Ускоряет выборку подкатегорий по родителю (для построения дерева).

### products
- `index(['category_id', 'in_stock', 'id'])` — ускоряет фильтрацию и сортировку товаров по категории и наличию (витрина, агрегаты).
- `index(['in_stock', 'id'])` — ускоряет выборку всех товаров в наличии (или не в наличии), сортировку по id.

**Зачем нужны индексы:**
- Уникальные индексы защищают от дублей и ускоряют поиск по уникальным полям.
- Обычные индексы ускоряют фильтрацию и сортировку, особенно при больших объёмах данных.
- Составные индексы ускоряют сложные фильтры (например, товары по категории и наличию).

## Документация API

Автоматически генерируется через пакет AutoDoc.

- Swagger/OpenAPI: [http://localhost/docs](http://localhost/docs) (если включено)
- Или см. автосгенерированный файл storage/documentation.json после тестов

## Важные примечания по dev-серверу Vite

В `vite.config.js` зафиксированы параметры dev-сервера:

- `host: 0.0.0.0`
- `port: 5173`
- `hmr.host: localhost`

## Тестовый пользователь

Создаётся сидером `DatabaseSeeder`:

- email: `test@example.com`
- password: `password`
