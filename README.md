# Honey — Сайт о мёде и пчеловодстве

Репозиторий WordPress + WooCommerce сайта о мёде и пчеловодстве, построенного на базе премиум-темы **Aperitif 1.6.1** (Elated Themes / Qode Interactive).

🌐 **Staging-версия:** http://186.246.71.197/

---

## 📋 Оглавление

- [Технологический стек](#технологический-стек)
- [Структура репозитория](#структура-репозитория)
- [Тема и кастомизация](#тема-и-кастомизация)
- [Локальная настройка](#локальная-настройка)
- [Workflow разработки](#workflow-разработки)
- [Развёртывание](#развёртывание)
- [Известные проблемы](#известные-проблемы)
- [Полезные ссылки](#полезные-ссылки)

---

## 🛠 Технологический стек

### Сервер (staging)

| Компонент | Версия |
|-----------|--------|
| **CMS** | WordPress 7.1.5 |
| **PHP** | 8.3.6 (FPM-FCGI) |
| **База данных** | MariaDB 10.11.14 |
| **Web-сервер** | nginx 1.24.0 (Ubuntu) |
| **ОС** | Linux 6.8.0 (Ubuntu 24.04) |

### WordPress

- **Тема:** Aperitif 1.6.1 (родительская тема, ThemeForest)
- **Дочерняя тема:** Не установлена (рекомендуется создать)
- **Язык интерфейса:** Русский (`ru_RU`)
- **Часовой пояс:** UTC+3 (Europe/Minsk)
- **Структура постоянных ссылок:** `/%year%/%monthnum%/%day%/%postname%/`

### Основные плагины

**Обязательные (bundled с темой):**
- Qode Framework 1.2.6
- Aperitif Core 1.6
- Aperitif Membership 1.1
- WPBakery Page Builder 8.7.2
- Slider Revolution 6.8.1

**WooCommerce:**
- WooCommerce 11.2.1
- QODE Wishlist for WooCommerce 1.2.9
- QODE Quick View for WooCommerce 1.1.2

**Опциональные:**
- Contact Form 7 6.2.4.1
- The Events Calendar 6.18.2
- Instagram Feed 6.15.0
- Smash Balloon X (Twitter) Feed 2.11.0
- Qi Blocks 1.5.4
- QODE Optimizer 1.2.3
- Envato Market 2.0.14

---

## 📁 Структура репозитория

Репозиторий отслеживает **только родительскую тему**, а не весь WordPress:

```
honey/
├── wp-content/
│   └── themes/
│       ├── aperitif/          # Родительская тема Aperitif 1.6.1
│       │   ├── functions.php
│       │   ├── style.css
│       │   ├── assets/        # CSS, JS, изображения, шрифты
│       │   ├── inc/           # Модули темы
│       │   │   └── plugins/   # Bundled плагины (zips)
│       │   │       ├── aperitif-core.zip (3.1M)
│       │   │       ├── aperitif-membership.zip (73K)
│       │   │       ├── js_composer.zip (6.3M, WPBakery)
│       │   │       ├── qode-framework.zip (472K)
│       │   │       └── revslider.zip (11M)
│       │   └── ...
│       └── index.php          # Защитный файл WordPress
├── README.md                  # Этот файл
└── AGENTS.md                  # Руководство для AI-агентов
```

### ⚠️ Что НЕ отслеживается в git

- WordPress core (`wp-admin/`, `wp-includes/`, `wp-*.php`)
- Конфигурация (`wp-config.php`, `.htaccess`)
- Загруженные медиа (`wp-content/uploads/`)
- Установленные плагины (`wp-content/plugins/`)
- Кеш, логи, бэкапы (`wp-content/cache/`, `debug.log`, `*.sql`)
- Временные файлы, `node_modules/`, `.DS_Store`

> 📌 **Примечание:** PR #1 добавляет `.gitignore` для игнорирования этих файлов. После слияния этого PR репозиторий можно будет безопасно использовать в корне полного WordPress-окружения.

---

## 🎨 Тема и кастомизация

### Родительская тема: Aperitif 1.6.1

**Aperitif** — коммерческая WordPress-тема с ThemeForest, изначально разработанная для винных магазинов и магазинов алкоголя.

- **Автор:** Elated Themes (Qode Interactive)
- **ThemeForest:** https://themeforest.net/item/aperitif-wine-shop-and-liquor-store/25062911
- **Документация:** https://aperitif.qodeinteractive.com/documentation/
- **Лицензия:** GPL v2 or later (стандарт WordPress)
- **Требования:** WordPress 6.0+, PHP 7.4+ (совместима с PHP 8.3)

Тема построена на классическом PHP-шаблонизаторе (не block theme) с использованием:
- **WPBakery Page Builder** для конструирования страниц
- **Qode Framework + Aperitif Core** для опций темы и шорткодов
- **Slider Revolution** для слайдеров
- Встроенные библиотеки: Swiper, Magnific Popup, Isotope, Justified Gallery
- **Скомпилированные CSS/JS** (нет исходников Sass/Webpack в теме)

### 🔧 Рекомендация: Используйте дочернюю тему

**На данный момент сайт использует только родительскую тему**, что затруднит обновления. При обновлении Aperitif с ThemeForest все файлы в `wp-content/themes/aperitif/` заменяются новыми.

**Настоятельно рекомендуется:**

1. Создать дочернюю тему `aperitif-child/` (ThemeForest-пакет включает заготовку)
2. Поместить все кастомные PHP, CSS, JavaScript в дочернюю тему
3. Добавить `aperitif-child/` в git
4. Не редактировать файлы родительской темы напрямую

**Структура дочерней темы:**

```
wp-content/themes/aperitif-child/
├── style.css              # Template: aperitif
├── functions.php          # Кастомные хуки и функции
├── screenshot.png
└── ...                    # Переопределения шаблонов
```

**Пример `style.css` дочерней темы:**

```css
/*
Theme Name: Aperitif Child
Template: aperitif
Version: 1.0.0
*/

/* Ваши кастомные стили */
```

**Пример `functions.php` дочерней темы:**

```php
<?php
// Подключение стилей родительской темы
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
});

// Ваши кастомные функции и хуки
```

---

## 💻 Локальная настройка

### Предварительные требования

- PHP 8.3+ (или минимум 7.4)
- MySQL 5.7+ / MariaDB 10.3+
- Веб-сервер (nginx / Apache с mod_rewrite)
- Composer (опционально, для управления зависимостями)

### Шаги установки

1. **Клонируйте репозиторий**

   ```bash
   git clone https://github.com/dimabresky/honey.git
   cd honey
   ```

2. **Настройте полное WordPress-окружение**

   Этот репозиторий содержит только тему. Вам нужен полный WordPress:

   ```bash
   # Скачайте WordPress 7.1.5 (или совместимую версию)
   wget https://wordpress.org/wordpress-7.1.5.tar.gz
   tar -xzf wordpress-7.1.5.tar.gz
   
   # Скопируйте тему в WordPress
   cp -r wp-content wordpress/wp-content/
   cd wordpress
   ```

3. **Создайте базу данных**

   ```sql
   CREATE DATABASE honey_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci;
   CREATE USER 'honey_user'@'localhost' IDENTIFIED BY 'your_password';
   GRANT ALL PRIVILEGES ON honey_db.* TO 'honey_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

4. **Настройте wp-config.php**

   ```bash
   cp wp-config-sample.php wp-config.php
   # Отредактируйте wp-config.php: укажите DB_NAME, DB_USER, DB_PASSWORD
   # Сгенерируйте соли: https://api.wordpress.org/secret-key/1.1/salt/
   ```

5. **Установите WordPress**

   Откройте `http://localhost/wordpress` в браузере и пройдите установку.

6. **Активируйте тему Aperitif**

   - Перейдите в **Внешний вид → Темы**
   - Активируйте **Aperitif**

7. **Установите обязательные плагины**

   После активации темы вы увидите уведомление от **TGM Plugin Activation**.
   
   **Обязательно установите в следующем порядке:**
   1. Qode Framework (1.2.6)
   2. Aperitif Core (1.6)
   3. Aperitif Membership (1.1)
   4. WPBakery Page Builder (8.7.2)
   5. Slider Revolution (6.7.51 или новее)
   6. WooCommerce (11.2.1+)
   7. QODE Wishlist for WooCommerce
   8. QODE Quick View for WooCommerce

   Первые пять плагинов можно установить через TGM-уведомление (они bundled в теме как `.zip`). WooCommerce и QODE-плагины для WooCommerce устанавливаются из репозитория WordPress.org.

8. **Настройте WooCommerce**

   - Запустите **мастер настройки WooCommerce**
   - Укажите страну, валюту (сейчас на staging используется USD/US, измените на нужную)
   - Создайте страницы Shop, Cart, Checkout, My Account

9. **Импорт демо-контента (опционально)**

   ⚠️ **Демо-контент на staging уже импортирован** (вина, Калифорния, USD).
   
   Для чистого старта:
   - **Aperitif Dashboard → Import**
   - Импортируйте только структуру (Options / Widgets), без Content
   - Демо-изображения защищены авторскими правами (Shutterstock), не публикуйте их на продакшене

10. **Регистрация темы (опционально)**

    Для получения обновлений через **Envato Market**:
    - **Aperitif Dashboard → Registration**
    - Введите **ThemeForest Purchase Code**
    - ⚠️ **Один код активен только на одном домене**. Деактивируйте перед переносом на другой хост.

---

## 🔄 Workflow разработки

### Ветки

- **`main`** — стабильная ветка (на данный момент синхронизирована с `dev`)
- **`dev`** — интеграционная ветка, используется для развёртывания
- **`feature/<short-name>`** — новая функциональность
- **`fix/<short-name>`** — исправления ошибок
- **`docs/<short-name>`** — изменения документации

### Правила работы

1. **Никаких прямых пушей в `dev`** — все изменения идут через Pull Requests
2. **Создание ветки:**
   ```bash
   git checkout dev
   git pull origin dev
   git checkout -b feature/my-feature-name
   # или fix/bug-name, docs/documentation-update
   ```
   
   ⚠️ **Формат имени ветки:**
   - Используйте префикс `feature/`, `fix/`, или `docs/`
   - Краткое описательное имя через дефис
   - Lowercase only
   
3. **Коммиты:**
   - Следуйте [Conventional Commits](https://www.conventionalcommits.org/ru/v1.0.0/)
   - Пишите коммиты на английском
   - Примеры:
     ```
     feat: add honey product category
     fix: correct mobile menu alignment
     chore: update dependencies
     docs: improve README installation steps
     style: format CSS according to WordPress standards
     ```

4. **Пуш и создание PR:**
   ```bash
   git add .
   git commit -m "feat: add honey products showcase"
   git push -u origin feature/my-feature-name
   ```
   
   Создайте PR в GitHub с **base = `dev`**.

5. **Код-ревью и слияние:**
   - PR проверяется
   - После одобрения сливается в `dev`
   - Не используйте force-push после создания PR (кроме случаев согласования)

6. **Удаление ветки после слияния:**
   ```bash
   git checkout dev
   git pull origin dev
   git branch -d feature/my-feature-name
   ```

### Что коммитить

✅ **Коммитим:**
- Файлы родительской темы (пока дочерняя тема не создана)
- Дочернюю тему `aperitif-child/` (когда будет создана)
- `.gitignore`, `README.md`, `AGENTS.md`
- Документацию, скрипты развёртывания

❌ **НЕ коммитим:**
- `wp-config.php`, `.htaccess`
- `wp-content/uploads/` (медиафайлы)
- `wp-content/plugins/` (установленные плагины)
- WordPress core
- Логи, кеши, бэкапы БД
- Пароли, API-ключи, токены
- IDE-конфиги (`.idea/`, `nbproject/private/`, `.vscode/`)

---

## 🚀 Развёртывание

### Текущее состояние

**Автоматическое развёртывание не настроено.** Планируется использовать GitHub Actions с self-hosted runner.

### Запланированный процесс (когда будет настроен)

1. **PR сливается в `dev`**
2. **GitHub Actions self-hosted runner** запускается на сервере
3. **Скрипт развёртывания:**
   - Делает checkout ветки `dev`
   - Синхронизирует **только тему** в `/var/www/html/wordpress/wp-content/themes/aperitif/`
   - Если есть дочерняя тема — синхронизирует и её
   - Сбрасывает кеш (если включён QODE Optimizer или другой кеш-плагин)

### ⚠️ Что НИКОГДА не должно быть перезаписано при деплое

- **`wp-config.php`** — содержит креды БД и соли
- **`wp-content/uploads/`** — загруженные медиафайлы
- **`wp-content/cache/`** — кеш плагинов
- **`wp-content/plugins/`** — установленные плагины (управляются через админку WP)
- **WordPress core** (`wp-admin/`, `wp-includes/`, `wp-*.php`)
- **База данных** — контент, меню, настройки, заказы

### Целевой путь на сервере

```
/var/www/html/wordpress/
├── wp-config.php              ← НЕ ТРОГАТЬ
├── wp-admin/                  ← WordPress core, обновляется через админку
├── wp-includes/               ← WordPress core
├── wp-content/
│   ├── uploads/               ← НЕ ТРОГАТЬ (медиа)
│   ├── plugins/               ← НЕ ТРОГАТЬ (управление через админку)
│   ├── cache/                 ← НЕ ТРОГАТЬ
│   └── themes/
│       ├── aperitif/          ← DEPLOY сюда из git
│       ├── aperitif-child/    ← DEPLOY сюда (когда будет создана)
│       └── twenty*/           ← Стандартные темы WP
└── ...
```

### Развёртывание вручную (временно)

До настройки GitHub Actions:

```bash
# На сервере
cd /var/www/html/wordpress/wp-content/themes
git clone https://github.com/dimabresky/honey.git temp-honey
cp -r temp-honey/wp-content/themes/aperitif/* aperitif/
rm -rf temp-honey

# Установите права
chown -R www-data:www-data aperitif/
find aperitif/ -type f -exec chmod 644 {} \;
find aperitif/ -type d -exec chmod 755 {} \;

# Сбросьте кеш
# (через админку WP или wp-cli)
```

---

## ⚠️ Известные проблемы

### 1. Демо-контент всё ещё присутствует

Текущий staging-сайт содержит:
- **34 демо-товара** (вина, джин, коньяк) вместо мёда
- **Категории:** Rose, Gin, Portugal, France — не имеют отношения к пчеловодству
- **Демо-посты** о вине и рецептах
- **Меню, футер, социальные ссылки** указывают на Qode Interactive

**Решение:** Удалить демо-товары, категории, посты вручную через админку WP.

### 2. WooCommerce настроен на USD/US

- **Валюта:** USD (`$`)
- **Страна магазина:** United States — California
- **Адрес магазина:** Пустой

**Решение:** 
- **WooCommerce → Настройки → Общие**
- Измените страну на нужную (например, Беларусь)
- Измените валюту (BYN, EUR, RUB)
- Укажите реальный адрес магазина

### 3. HTTP-only, без HTTPS

Staging-сайт доступен по **http://186.246.71.197/** (чистый IP без SSL).

**Перед запуском продакшена:**
- Настройте домен
- Установите SSL-сертификат (Let's Encrypt)
- Измените `WP_HOME` и `WP_SITEURL` на `https://`
- Настройте форсированный редирект на HTTPS в nginx

### 4. Индексация отключена

В настройках **Чтение → Видимость для поисковых систем** стоит галочка **«Просить поисковые системы не индексировать этот сайт»**.

**Перед запуском продакшена:** снимите эту галочку.

### 5. Коммерческие плагины в публичном репозитории

⚠️ **Репозиторий публичный** и содержит коммерческие плагины:
- WPBakery Page Builder (`js_composer.zip`, 6.3M)
- Slider Revolution (`revslider.zip`, 11M)
- Aperitif Core (`aperitif-core.zip`, 3.1M)

**Риски:**
- Нарушение лицензии ThemeForest / CodeCanyon
- Раскрытие коммерческого кода
- Возможные DMCA-жалобы от Qode Interactive / Envato

**Рекомендации:**
1. **Сделайте репозиторий приватным**
2. Или удалите `.zip` файлы из git и устанавливайте плагины через TGM на сервере

### 6. Нет дочерней темы

Редактирование родительской темы затруднит обновления. См. раздел [Тема и кастомизация](#тема-и-кастомизация).

### 7. Устаревшие зависимости

На staging уже есть обновления:
- WooCommerce 11.2.1 → 11.3.1
- WPBakery 8.7.2 → 9.2 (совместимость с WP 7.1.5 "не протестирована")
- Slider Revolution 6.8.1 → 6.8.2
- И другие

**Рекомендация:** Обновляйте плагины в тестовом окружении перед продакшеном.

### 8. Google Maps указывает на Лиссабон

Демо-карта всё ещё показывает **Hall Chiado, Лиссабон**.

**Решение:** Обновите Google Maps shortcode на странице Контакты.

---

## 🎯 Кастомные плагины

### Штамп IREI (honey-stamp)

**Расположение:** `wp-content/mu-plugins/honey-stamp.php`  
**Тип:** Must-use plugin (подключается автоматически)

Плагин для управления декоративной печатью IREI с пчелой через Customizer.

#### Активация

Must-use плагины активируются автоматически при размещении в `wp-content/mu-plugins/`. Никаких дополнительных действий не требуется.

#### Настройка

1. Перейдите в **Внешний вид → Настроить**
2. Откройте секцию **«Штамп IREI»**
3. Загрузите изображение печати через медиабиблиотеку
4. (Опционально) Укажите максимальную ширину (например: `150px`, `10rem`, `80%`)
5. Нажмите **«Опубликовать»**

#### Использование

**Шорткод:** `[honey_stamp]`

Шорткод работает в:
- WPBakery Page Builder (блок "Raw HTML" или "Text Block")
- Классическом редакторе WordPress
- Текстовых виджетах (Text Widget)
- Контенте страниц и постов

**Атрибуты шорткода:**
- `size` — максимальная ширина (переопределяет настройку Customizer)
- `class` — дополнительный CSS-класс

**Примеры:**
```
[honey_stamp]
[honey_stamp size="200px"]
[honey_stamp class="aligncenter"]
[honey_stamp size="150px" class="my-custom-class"]
```

**Поведение:**
- Если изображение не загружено — шорткод выводит пустую строку (ничего не отображается)
- Если изображение установлено — выводится `<img>` с классом `honey-stamp-img`
- Alt-текст берётся из медиабиблиотеки или используется дефолтный: "Печать IREI с пчелой"

#### Стилизация

Плагин добавляет минимальные стили для `.honey-stamp-img`:

```css
.honey-stamp-img {
    display: inline-block;
    max-width: 150px;
    height: auto;
    vertical-align: middle;
}
```

Вы можете переопределить эти стили через:
- **Внешний вид → Настроить → Дополнительный CSS**
- Стили дочерней темы

**⚠️ Важно:** Старый CSS для `.honey-stamp` (круглая рамка) больше не используется и может быть удалён из Additional CSS.

#### Технические детали

- **Хранение настроек:** `wp_options` (не `theme_mods`) — настройки сохраняются при смене темы
- **PHP:** Совместим с PHP 7.4+ и 8.3
- **WordPress:** Требуется WP 6.0+
- **Безопасность:** Экранирование выхода (`esc_url`, `esc_attr`, `esc_html`), санитизация входа

---

## 🔗 Полезные ссылки

### Репозиторий и инфраструктура

- **GitHub:** https://github.com/dimabresky/honey
- **Staging:** http://186.246.71.197/
- **WordPress Admin:** http://186.246.71.197/wp-admin/ (креды не публикуются)

### Тема Aperitif

- **Документация:** https://aperitif.qodeinteractive.com/documentation/
- **ThemeForest:** https://themeforest.net/item/aperitif-wine-shop-and-liquor-store/25062911
- **Демо:** https://aperitif.qodeinteractive.com
- **Support / Help Center:** https://helpcenter.qodeinteractive.com
- **Дочерняя тема:** https://qodeinteractive.zendesk.com/hc/en-us/articles/360002248997

### WordPress и инструменты

- **WordPress Codex (RU):** https://wp-kama.ru/
- **WooCommerce Docs:** https://woocommerce.com/documentation/
- **WPBakery:** https://kb.wpbakery.com/
- **Conventional Commits (RU):** https://www.conventionalcommits.org/ru/v1.0.0/

---

## 📝 Лицензия

- **WordPress:** GPL v2 or later
- **Тема Aperitif:** GPL v2 or later (ThemeForest Regular License — один сайт)
- **Коммерческие плагины:** См. лицензии WPBakery, Slider Revolution

---

## 👤 Контакты

По вопросам разработки и доступа к репозиторию обращайтесь к владельцу проекта.

---

**Последнее обновление:** Декабрь 2026
