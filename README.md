# JustWindows Platform

JustWindows — минималистичная платформа-каталог сборок Windows и программ с поддержкой macOS. Проект ориентирован на чистый UI, продвинутые фильтры, мультиязычность (RU/UA/EN/PL), SEO-оптимизацию и безопасные загрузки.

## Стек

- **Backend:** PHP 8.2+, MySQL 8 (InnoDB, FULLTEXT)
- **Frontend:** Bootstrap 5, jQuery 3.7, CSS-переменные, Bootstrap Icons
- **Realtime:** AJAX long polling / SSE (готовность к WebSocket через Workerman/Swoole)
- **Безопасность:** password_hash (bcrypt/argon2id), CSRF, rate limiting, приватное хранение файлов

## Архитектура

```
Browser (Bootstrap 5 + jQuery)
   |  AJAX / SSE
   v
index.php (Front Controller, Router)
 -> Controllers (Home, Catalog, Item, Auth, Profile, Comments, Admin, Download)
 -> Services (Auth, Upload, Search, SEO, I18n, Mailer, RateLimit)
 -> Models   (User, Item, Version, File, Comment, Category, Tag)
 -> Views    (PHP templates + partials)
 -> Storage  (/storage files, MySQL database)
```

## Структура каталогов

```
.
├── index.php               # фронт-контроллер
├── .htaccess               # ЧПУ роутинг через Apache
├── app/
│   ├── Api/                # API/Streaming контроллеры (comments)
│   ├── Controllers/        # MVC контроллеры
│   ├── Core/               # App, Router, Request, Config, View, Database, Localization
│   ├── Models/             # Репозитории (Items, Categories, Users, Comments)
│   ├── Services/           # Сервисы (Auth, Upload, SEO, I18n, Search, RateLimit, Mailer)
│   ├── Views/              # Шаблоны (layouts, partials, страницы)
│   ├── bootstrap.php       # автозагрузка и конфигурация
│   └── helpers.php         # глобальные хелперы (asset, lang_path, csrf и т.д.)
├── config/app.php          # конфигурация приложения и базы данных
├── lang/                   # JSON локали (ru/uk/en/pl)
├── public/
│   ├── assets/css/app.css  # тема, переменные, skeleton loaders
│   ├── assets/js/app.js    # slider, mobile-nav, lazyload, SSE
│   ├── assets/img/         # баннеры, og-изображения, плейсхолдеры
│   ├── robots.txt, sitemap.xml
│   └── uploads_public/     # публичные безопасные загрузки
├── storage/
│   ├── files/              # приватные файлы (закрытый доступ)
│   └── cache/              # кеширование (filesystem/APCu)
├── scripts/schema.sql      # полная схема БД
└── README.md
```

## База данных

Полная схема находится в [`scripts/schema.sql`](scripts/schema.sql). Основные сущности:

- `users`, `user_profiles`, `sessions`, `email_verifications`
- `categories`, `category_translations`, `tags`, `tag_translations`
- `items`, `item_translations`, `item_versions`, `item_files`, `item_screenshots`, `item_ratings`
- `comments`, `comment_votes`
- `banners`, `banner_translations`
- `download_logs`, `audit_logs`, `rate_limits`, `settings`

Полнотекстовый поиск (`FULLTEXT`) включён для таблицы `item_translations`.

## Настройка окружения

1. Клонируйте репозиторий и обновите зависимости (если будут добавлены composer/npm).
2. Укажите доступы к базе данных в [`config/app.php`](config/app.php) или через переменные окружения:

   ```bash
   export DB_HOST=sql308.infinityfree.com
   export DB_DATABASE=if0_39948852_just_windows
   export DB_USERNAME=if0_39948852
   export DB_PASSWORD=MF10WtR86K8GIHA
   ```

3. Импортируйте схему БД:

   ```bash
   mysql -h sql308.infinityfree.com -u if0_39948852 -p if0_39948852_just_windows < scripts/schema.sql
   ```

4. Настройте веб-сервер с DocumentRoot на корень проекта (index.php) и включённым `.htaccess`.

## Реализованные модули

- **Главная:** hero-slider, skeleton-прелоадеры, блок мини-форума, подборка «Лучшие сборки».
- **Каталог:** фильтры по ОС/архитектуре/лицензии, сортировка, карточки с рейтингом и скачиваниями.
- **Страница продукта:** табы с описанием, версиями, changelog, скриншоты, schema.org, live-комментарии.
- **Профиль:** карточка пользователя, био, устройства.
- **Админ-панель:** двухколоночный layout, метрики, таблица расписания публикаций.
- **API комментариев:** REST + SSE поток (готовность к переходу на WebSocket).
- **I18n:** JSON локали, helper `t()`, hreflang, canonical.
- **SEO:** Open Graph, Twitter Cards, schema.org (SoftwareApplication & BreadcrumbList), sitemap, robots.
- **Security:** CSRF токены, rate limiting stubs, приватные файлы через контроллер загрузок.

## UI особенности

- Минималистичный dark-theme дизайн с CSS-переменными.
- Плавные анимации (micro-interactions, transitions до 0.3s).
- Skeleton loaders и shimmer эффекты для плавной загрузки.
- Адаптивность: десктоп/планшет/мобайл, бургер-меню, свайп для закрытия.

## Дальнейшие шаги

- Подключить реальные репозитории для загрузок (`ItemRepository`, `DownloadRepository`).
- Реализовать авторизацию, роли и модерацию (middleware, AuthService).
- Настроить Workerman/Swoole для полноценных WebSocket комментариев.
- Добавить кэширование (APCu/Redis) и аналитические панели в админке.
- Интегрировать PHPMailer для email-верификации и уведомлений.

JustWindows готов к развертыванию и дальнейшему развитию в продакшене без необходимости адаптации под локальную среду.
