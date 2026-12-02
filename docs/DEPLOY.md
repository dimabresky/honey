# Deployment Guide / Руководство по развёртыванию

## Automatic Deployment / Автоматическое развёртывание

The repository uses GitHub Actions with a self-hosted runner for automatic deployment of the `dev` branch to the staging server.

Репозиторий использует GitHub Actions с self-hosted runner для автоматического развёртывания ветки `dev` на staging-сервер.

---

## Repository Structure / Структура репозитория

**The repository root mirrors the WordPress root structure.** Any file or directory added to the repository will be deployed to the corresponding location on the server.

**Корень репозитория отражает структуру корня WordPress.** Любой файл или директория добавленные в репозиторий будут развёрнуты в соответствующее место на сервере.

**Current structure:**

```
honey/                           →  /var/www/html/wordpress/
├── wp-content/                  →  /var/www/html/wordpress/wp-content/
│   └── themes/                  →  /var/www/html/wordpress/wp-content/themes/
│       └── aperitif/            →  /var/www/html/wordpress/wp-content/themes/aperitif/
├── .github/                     →  (not deployed)
├── docs/                        →  (not deployed)
├── README.md                    →  (not deployed)
└── AGENTS.md                    →  (not deployed)
```

**Future additions are automatically deployed:**

- `wp-content/plugins/my-plugin/` → deployed to `/var/www/html/wordpress/wp-content/plugins/my-plugin/`
- `wp-content/mu-plugins/` → deployed to `/var/www/html/wordpress/wp-content/mu-plugins/`
- `robots.txt` → deployed to `/var/www/html/wordpress/robots.txt`
- `.well-known/` → deployed to `/var/www/html/wordpress/.well-known/`

**Будущие добавления автоматически развёртываются:**

- `wp-content/plugins/my-plugin/` → развёртывается в `/var/www/html/wordpress/wp-content/plugins/my-plugin/`
- `wp-content/mu-plugins/` → развёртывается в `/var/www/html/wordpress/wp-content/mu-plugins/`
- `robots.txt` → развёртывается в `/var/www/html/wordpress/robots.txt`
- `.well-known/` → развёртывается в `/var/www/html/wordpress/.well-known/`

---

## How It Works / Как это работает

### Workflow Triggers / Триггеры workflow

The deployment workflow (`.github/workflows/deploy-dev.yml`) runs automatically when:

Workflow развёртывания (`.github/workflows/deploy-dev.yml`) запускается автоматически когда:

- **Push to `dev` branch** — any commit pushed to the `dev` branch triggers deployment
- **Manual trigger** — via GitHub Actions UI (workflow_dispatch)

- **Push в ветку `dev`** — любой коммит в ветку `dev` запускает развёртывание
- **Ручной запуск** — через интерфейс GitHub Actions (workflow_dispatch)

### Deployment Steps / Шаги развёртывания

1. **Checkout** — checks out the `dev` branch on the self-hosted runner with full git history
2. **PHP Syntax Check** — validates all PHP files in the repository for syntax errors (fails fast if errors found)
3. **Sync Repository** — syncs the entire repository to `/var/www/html/wordpress/` using rsync (WITHOUT global --delete)
4. **Handle Deleted Files** — detects files deleted in git between the previous and current deployment, and removes them from the server (respecting protected paths)
5. **Save State** — saves the current commit SHA for the next deployment's deletion detection
6. **Smoke Test** — verifies that `http://186.246.71.197/` returns HTTP 200 OK
7. **OPcache Clear** (optional) — attempts to clear PHP OPcache (skips if not possible without root)

1. **Checkout** — делает checkout ветки `dev` на self-hosted runner с полной git-историей
2. **Проверка синтаксиса PHP** — проверяет все PHP-файлы в репозитории на синтаксические ошибки (останавливается при ошибках)
3. **Синхронизация репозитория** — синхронизирует весь репозиторий в `/var/www/html/wordpress/` через rsync (БЕЗ глобального --delete)
4. **Обработка удалённых файлов** — определяет файлы удалённые в git между предыдущим и текущим развёртыванием и удаляет их с сервера (соблюдая защищённые пути)
5. **Сохранение состояния** — сохраняет SHA текущего коммита для определения удалений в следующем развёртывании
6. **Smoke-тест** — проверяет что `http://186.246.71.197/` возвращает HTTP 200 OK
7. **Очистка OPcache** (опционально) — пытается очистить PHP OPcache (пропускается если невозможно без root)

### What Gets Deployed / Что развёртывается

✅ **Deployed — everything in the repository except:**

- `.git/` — git metadata
- `.github/` — GitHub Actions workflows
- `README.md`, `AGENTS.md`, `docs/` — documentation files
- `.gitignore`, `.deploy*` — configuration files

✅ **Развёртывается — всё в репозитории кроме:**

- `.git/` — метаданные git
- `.github/` — workflow-файлы GitHub Actions
- `README.md`, `AGENTS.md`, `docs/` — файлы документации
- `.gitignore`, `.deploy*` — файлы конфигурации

**Current content:**
- `wp-content/themes/aperitif/` — Aperitif parent theme

**Future additions will be automatically deployed:**
- `wp-content/themes/aperitif-child/` — child theme
- `wp-content/plugins/custom-plugin/` — custom plugins tracked in git
- `wp-content/mu-plugins/` — must-use plugins
- `robots.txt`, `favicon.ico`, `.well-known/` — root files

**What about plugins installed via WordPress admin?**

Plugins installed through the WordPress admin (e.g., WooCommerce, Contact Form 7) are stored in `wp-content/plugins/` but are **NOT tracked in git**. The deployment workflow:

- **Will NOT overwrite them** — rsync only copies files that exist in the repository
- **Will NOT delete them** — smart deletion only removes files that were explicitly deleted from git
- **Leaves them untouched** — plugins managed via WordPress admin stay independent

This design allows mixing:
- **Git-tracked plugins** — custom plugins you develop, committed to the repository
- **Admin-installed plugins** — plugins installed via WordPress admin or Composer on the server

**Custom Admin Pages**

If you need to add custom admin pages to WordPress, **never edit files in `wp-admin/` directly** (it's protected and updated via WordPress core updates). Instead:

✅ **Correct approach:** Create a custom plugin in `wp-content/plugins/my-custom-admin/` or `wp-content/mu-plugins/` and use WordPress hooks:

```php
<?php
/**
 * Plugin Name: Custom Admin Pages
 * Description: Adds custom admin functionality
 */

add_action('admin_menu', function() {
    add_menu_page(
        'Custom Page',           // Page title
        'Custom Menu',           // Menu title
        'manage_options',        // Capability
        'my-custom-page',        // Menu slug
        'my_custom_page_html',   // Callback function
        'dashicons-admin-generic', // Icon
        20                       // Position
    );
});

function my_custom_page_html() {
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <!-- Your custom admin page content -->
    </div>
    <?php
}
```

Commit this plugin to git (`wp-content/plugins/my-custom-admin/` or `wp-content/mu-plugins/my-custom-admin.php`) and it will be deployed automatically.

**Кастомные страницы админки**

Если нужно добавить кастомные страницы в админку WordPress, **никогда не редактируйте файлы в `wp-admin/` напрямую** (эта директория защищена и обновляется через обновления ядра WordPress). Вместо этого:

✅ **Правильный подход:** Создайте кастомный плагин в `wp-content/plugins/my-custom-admin/` или `wp-content/mu-plugins/` и используйте хуки WordPress:

```php
<?php
/**
 * Plugin Name: Custom Admin Pages
 * Description: Добавляет кастомный функционал в админку
 */

add_action('admin_menu', function() {
    add_menu_page(
        'Кастомная страница',    // Заголовок страницы
        'Кастомное меню',        // Название в меню
        'manage_options',        // Capability
        'my-custom-page',        // Слаг меню
        'my_custom_page_html',   // Callback-функция
        'dashicons-admin-generic', // Иконка
        20                       // Позиция
    );
});

function my_custom_page_html() {
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <!-- Содержимое вашей кастомной страницы -->
    </div>
    <?php
}
```

Закоммитьте этот плагин в git (`wp-content/plugins/my-custom-admin/` или `wp-content/mu-plugins/my-custom-admin.php`) и он будет развёрнут автоматически.

**Текущее содержимое:**
- `wp-content/themes/aperitif/` — родительская тема Aperitif

**Будущие добавления будут автоматически развёрнуты:**
- `wp-content/themes/aperitif-child/` — дочерняя тема
- `wp-content/plugins/custom-plugin/` — кастомные плагины отслеживаемые в git
- `wp-content/mu-plugins/` — must-use плагины
- `robots.txt`, `favicon.ico`, `.well-known/` — файлы в корне

**Что насчёт плагинов установленных через админку WordPress?**

Плагины установленные через админку WordPress (например, WooCommerce, Contact Form 7) хранятся в `wp-content/plugins/` но **НЕ отслеживаются в git**. Workflow развёртывания:

- **НЕ перезапишет их** — rsync копирует только файлы которые есть в репозитории
- **НЕ удалит их** — умное удаление удаляет только файлы которые были явно удалены из git
- **Оставляет их нетронутыми** — плагины управляемые через админку WordPress остаются независимыми

Эта конструкция позволяет смешивать:
- **Git-отслеживаемые плагины** — кастомные плагины которые вы разрабатываете, закоммиченные в репозиторий
- **Admin-установленные плагины** — плагины установленные через админку WordPress или Composer на сервере

### Smart Deletion Tracking / Умное отслеживание удалений

**The workflow does NOT use `rsync --delete` globally** (which would wipe WordPress core and admin-installed plugins). Instead:

**Workflow НЕ использует `rsync --delete` глобально** (что удалило бы ядро WordPress и плагины установленные через админку). Вместо этого:

1. **Syncs new/modified files** — rsync copies all files from repo to server (overwriting existing)
2. **Tracks deletions in git** — compares current commit with previous deployment: `git diff --diff-filter=D --name-only <prev>..<current>`
3. **Deletes only git-deleted files** — removes from server only files that were deleted in git
4. **Protects critical paths** — never deletes protected files even if removed from git

1. **Синхронизирует новые/изменённые файлы** — rsync копирует все файлы из репо на сервер (перезаписывая существующие)
2. **Отслеживает удаления в git** — сравнивает текущий коммит с предыдущим развёртыванием: `git diff --diff-filter=D --name-only <prev>..<current>`
3. **Удаляет только git-удалённые файлы** — удаляет с сервера только файлы которые были удалены в git
4. **Защищает критичные пути** — никогда не удаляет защищённые файлы даже если удалены из git

**Deployment state storage:**

The last deployed commit SHA is saved in `~/.github-deploy-state/honey-dev-last-commit` (outside the web root). On first deployment, no deletions are performed.

**Хранение состояния развёртывания:**

SHA последнего развёрнутого коммита сохраняется в `~/.github-deploy-state/honey-dev-last-commit` (вне web root). При первом развёртывании удаления не выполняются.

### What Is Never Touched / Что никогда не трогается

⚠️ **The deployment workflow never writes or deletes (hard-coded protected list):**

**Configuration:**
- `wp-config.php` — database credentials and secrets
- `.htaccess` — web server rewrite rules

**User Content and Runtime Data:**
- `wp-content/uploads/` — uploaded media files
- `wp-content/cache/` — plugin caches
- `wp-content/upgrade/` — WordPress update staging
- `wp-content/backup*/` — backup directories
- `wp-content/wflogs/` — Wordfence logs

**WordPress Core (updated only via WordPress admin):**
- `wp-admin/` — admin interface
- `wp-includes/` — core libraries
- `index.php` — WordPress entry point
- `wp-*.php` — core PHP files (wp-login.php, wp-settings.php, wp-load.php, wp-blog-header.php, wp-cron.php, wp-config-sample.php, etc.)
- `xmlrpc.php` — XML-RPC interface
- `license.txt`, `readme.html` — WordPress documentation

**Infrastructure:**
- `actions-runner/` — GitHub Actions runner installation

**Database:**
- WordPress database is never touched (content, settings, orders, users, etc.)

⚠️ **Workflow развёртывания никогда не записывает и не удаляет (жёстко заданный список защиты):**

**Конфигурация:**
- `wp-config.php` — креденшиалы базы данных и секреты
- `.htaccess` — правила перенаправления веб-сервера

**Пользовательский контент и runtime-данные:**
- `wp-content/uploads/` — загруженные медиафайлы
- `wp-content/cache/` — кеши плагинов
- `wp-content/upgrade/` — staging для обновлений WordPress
- `wp-content/backup*/` — директории бэкапов
- `wp-content/wflogs/` — логи Wordfence

**Ядро WordPress (обновляется только через админку WordPress):**
- `wp-admin/` — админ-интерфейс
- `wp-includes/` — библиотеки ядра
- `index.php` — точка входа WordPress
- `wp-*.php` — PHP-файлы ядра (wp-login.php, wp-settings.php, wp-load.php, wp-blog-header.php, wp-cron.php, wp-config-sample.php и т.д.)
- `xmlrpc.php` — интерфейс XML-RPC
- `license.txt`, `readme.html` — документация WordPress

**Инфраструктура:**
- `actions-runner/` — установка GitHub Actions runner

**База данных:**
- База данных WordPress никогда не трогается (контент, настройки, заказы, пользователи и т.д.)

---

## Development Conventions / Соглашения разработки

### Where to Put Custom Code / Куда помещать кастомный код

Follow these conventions to ensure your customizations are properly deployed and don't conflict with WordPress core updates:

Следуйте этим соглашениям чтобы ваши кастомизации правильно развёртывались и не конфликтовали с обновлениями ядра WordPress:

| What / Что | Where / Куда | Deployed / Развёртывается |
|------------|--------------|---------------------------|
| **Theme customizations** / Кастомизации темы | `wp-content/themes/aperitif-child/` | ✅ Yes |
| **Custom plugins** / Кастомные плагины | `wp-content/plugins/my-plugin/` | ✅ Yes |
| **Must-use plugins** / Must-use плагины | `wp-content/mu-plugins/` | ✅ Yes |
| **Custom admin pages** / Кастомные страницы админки | Plugin with `add_menu_page()` | ✅ Yes |
| **Custom admin functionality** / Кастомный функционал админки | Plugin with admin hooks | ✅ Yes |
| **Static assets** / Статические ресурсы | `robots.txt`, `favicon.ico`, `.well-known/` | ✅ Yes |
| **Core modifications** / Изменения в ядре | ❌ **NEVER edit wp-admin/, wp-includes/, wp-*.php** | ⛔ Protected |
| **Configuration** / Конфигурация | ❌ **NEVER edit wp-config.php, .htaccess** | ⛔ Protected |

### Custom Admin Pages / Кастомные страницы админки

**❌ NEVER do this:**

```php
// DON'T edit wp-admin/index.php or other core files
// НЕ редактируйте wp-admin/index.php или другие файлы ядра
```

**✅ ALWAYS do this:**

Create a plugin in `wp-content/plugins/my-custom-admin/my-custom-admin.php` or `wp-content/mu-plugins/my-custom-admin.php`:

Создайте плагин в `wp-content/plugins/my-custom-admin/my-custom-admin.php` или `wp-content/mu-plugins/my-custom-admin.php`:

```php
<?php
/**
 * Plugin Name: Custom Admin Pages
 * Description: Adds custom admin functionality
 * Version: 1.0.0
 */

// Add a top-level menu page
add_action('admin_menu', function() {
    add_menu_page(
        'Custom Page',              // page_title
        'Custom Menu',              // menu_title
        'manage_options',           // capability
        'my-custom-page',           // menu_slug
        'my_custom_page_callback',  // callback
        'dashicons-admin-generic',  // icon_url
        20                          // position
    );
});

function my_custom_page_callback() {
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <p>Your custom admin page content here.</p>
    </div>
    <?php
}

// Add a submenu page under Settings
add_action('admin_menu', function() {
    add_options_page(
        'Custom Settings',          // page_title
        'Custom Settings',          // menu_title
        'manage_options',           // capability
        'my-custom-settings',       // menu_slug
        'my_custom_settings_callback' // callback
    );
});

function my_custom_settings_callback() {
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('my_custom_settings_group');
            do_settings_sections('my-custom-settings');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}
```

**Benefits of this approach:**

- **Git-tracked** — your custom admin pages are version-controlled
- **Deployment-ready** — automatically deployed with the workflow
- **Update-safe** — WordPress core updates won't overwrite your customizations
- **Portable** — can be easily moved between environments

**Преимущества этого подхода:**

- **Git-отслеживаемый** — ваши кастомные страницы под версионным контролем
- **Готов к развёртыванию** — автоматически развёртывается с workflow
- **Безопасен при обновлениях** — обновления ядра WordPress не перезапишут ваши кастомизации
- **Портативный** — легко переносится между окружениями

### Must-Use Plugins (mu-plugins) / Must-Use плагины

For site-critical functionality that must always be active, use `wp-content/mu-plugins/`:

Для критичного для сайта функционала который должен быть всегда активен, используйте `wp-content/mu-plugins/`:

```bash
wp-content/mu-plugins/
├── custom-redirects.php       # Simple single-file plugin
├── site-tweaks.php            # Another single-file plugin
└── advanced-plugin/           # Complex plugin in subdirectory
    ├── advanced-plugin.php    # Loader (must be loaded manually)
    └── includes/
        └── class-handler.php
```

**Note:** Plugins in subdirectories of `mu-plugins/` are NOT auto-loaded. Create a loader:

**Примечание:** Плагины в поддиректориях `mu-plugins/` НЕ загружаются автоматически. Создайте загрузчик:

```php
<?php
// wp-content/mu-plugins/load-advanced-plugin.php
require_once __DIR__ . '/advanced-plugin/advanced-plugin.php';
```

---

## Server Setup / Настройка сервера

### Server Facts / Данные сервера

- **OS:** Ubuntu 24.04
- **Web Server:** nginx
- **PHP:** 8.3 FPM
- **WordPress Path:** `/var/www/html/wordpress/`
- **Runner User:** `runner`
- **Runner Install Dir:** `/var/www/html/actions-runner` (inside web root — should be blocked in nginx or moved)

### One-Time Setup Commands / Команды однократной настройки

The following commands should be run by a server administrator with sudo access **once** to allow the `runner` user to write to the WordPress theme directory.

Следующие команды должны быть выполнены администратором сервера с sudo-доступом **один раз**, чтобы позволить пользователю `runner` записывать в директорию тем WordPress.

```bash
# 1. Add runner user to www-data group
# Добавить пользователя runner в группу www-data
sudo usermod -aG www-data runner

# 2. Set group ownership and permissions for wp-content (excluding uploads)
# Установить групповое владение и права для wp-content (исключая uploads)
sudo chgrp -R www-data /var/www/html/wordpress/wp-content
sudo chmod -R g+w /var/www/html/wordpress/wp-content

# 3. Protect wp-content/uploads (don't change ownership/permissions)
# Защитить wp-content/uploads (не менять владение/права)
# Note: uploads should remain owned by www-data:www-data with existing permissions
# Примечание: uploads должен оставаться в собственности www-data:www-data с существующими правами

# 4. Set setgid bit on wp-content directories so new files inherit group
# Установить setgid бит на директориях wp-content чтобы новые файлы наследовали группу
sudo find /var/www/html/wordpress/wp-content -type d -exec chmod g+s {} \;

# 5. Allow runner to write root-level files that may be deployed (robots.txt, etc.)
# Разрешить runner писать файлы в корне которые могут быть развёрнуты (robots.txt и т.д.)
sudo chgrp www-data /var/www/html/wordpress
sudo chmod g+w /var/www/html/wordpress

# 6. Ensure wp-config.php is NOT writable by runner (security)
# Убедиться что wp-config.php НЕ записываем runner-ом (безопасность)
sudo chown root:www-data /var/www/html/wordpress/wp-config.php
sudo chmod 640 /var/www/html/wordpress/wp-config.php

# 7. Restart runner service to apply group membership
# Перезапустить сервис runner чтобы применить членство в группе
# Find service name / Найти имя сервиса:
systemctl list-units --type=service | grep actions.runner

# Restart (replace * with actual name) / Перезапустить (замените * на фактическое имя):
sudo systemctl restart actions.runner.dimabresky-honey.*.service

# 8. Verify runner can write to deployable paths
# Проверить что runner может писать в развёртываемые пути
sudo -u runner touch /var/www/html/wordpress/wp-content/themes/test-write && \
  sudo -u runner rm /var/www/html/wordpress/wp-content/themes/test-write && \
  echo "✅ Runner can write to wp-content" || \
  echo "❌ Runner cannot write to wp-content"

sudo -u runner touch /var/www/html/wordpress/test-write && \
  sudo -u runner rm /var/www/html/wordpress/test-write && \
  echo "✅ Runner can write to WordPress root" || \
  echo "❌ Runner cannot write to WordPress root"

# 9. Verify wp-config.php is NOT writable by runner (should fail)
# Проверить что wp-config.php НЕ записываем runner-ом (должно упасть)
sudo -u runner touch /var/www/html/wordpress/wp-config.php 2>&1 | grep -q "Permission denied" && \
  echo "✅ wp-config.php is protected from runner" || \
  echo "⚠️ WARNING: runner can write to wp-config.php (security risk!)"
```

**Note:** Replace `actions.runner.dimabresky-honey.*.service` with the actual service name. Find it with:

**Примечание:** Замените `actions.runner.dimabresky-honey.*.service` на фактическое имя сервиса. Найдите его командой:

```bash
systemctl list-units --type=service | grep actions.runner
```

### Security Recommendation: Block Actions Runner Directory / Рекомендация по безопасности: заблокировать директорию Actions Runner

The GitHub Actions runner is currently installed at `/var/www/html/actions-runner`, which is **inside the web root** and potentially accessible via HTTP.

GitHub Actions runner сейчас установлен в `/var/www/html/actions-runner`, что **внутри web root** и потенциально доступно через HTTP.

#### Option 1: Block in nginx (Recommended) / Вариант 1: заблокировать в nginx (рекомендуется)

Add to your nginx site configuration:

Добавьте в конфигурацию nginx-сайта:

```nginx
# Block access to GitHub Actions runner directory
location ~ ^/actions-runner {
    deny all;
    return 404;
}
```

Then reload nginx:

Затем перезагрузите nginx:

```bash
sudo nginx -t
sudo systemctl reload nginx
```

#### Option 2: Move runner outside web root / Вариант 2: переместить runner за пределы web root

Move the runner to a safer location:

Переместите runner в более безопасное место:

```bash
# Stop the runner service
sudo systemctl stop actions.runner.dimabresky-honey.*.service

# Move runner to /opt
sudo mv /var/www/html/actions-runner /opt/actions-runner

# Update service file to point to new location
sudo systemctl edit --full actions.runner.dimabresky-honey.*.service
# (edit WorkingDirectory= and ExecStart= paths to /opt/actions-runner)

# Reload systemd and start runner
sudo systemctl daemon-reload
sudo systemctl start actions.runner.dimabresky-honey.*.service
```

---

## OPcache Management / Управление OPcache

PHP OPcache caches compiled PHP scripts. After deployment, the cache may need to be cleared for changes to take effect immediately.

PHP OPcache кеширует скомпилированные PHP-скрипты. После развёртывания кеш может потребоваться очистить чтобы изменения вступили в силу немедленно.

### Why OPcache Clear Is Optional / Почему очистка OPcache опциональна

The workflow attempts to clear OPcache but marks this step as `continue-on-error: true` because:

Workflow пытается очистить OPcache но помечает этот шаг как `continue-on-error: true` потому что:

- **PHP CLI vs PHP-FPM:** OPcache in CLI (where the workflow runs) is separate from PHP-FPM (web server)
- **No root access:** The `runner` user cannot restart PHP-FPM without sudo
- **Auto-refresh:** OPcache has a TTL and will refresh changed files after a few minutes

- **PHP CLI vs PHP-FPM:** OPcache в CLI (где запускается workflow) отдельный от PHP-FPM (веб-сервер)
- **Нет root-доступа:** Пользователь `runner` не может перезапустить PHP-FPM без sudo
- **Авто-обновление:** OPcache имеет TTL и обновит изменённые файлы через несколько минут

### Manual OPcache Clear Methods / Методы ручной очистки OPcache

If you need immediate cache clear after deployment:

Если нужна немедленная очистка кеша после развёртывания:

#### Method 1: Restart PHP-FPM (requires sudo) / Метод 1: перезапустить PHP-FPM (требует sudo)

```bash
sudo systemctl restart php8.3-fpm
```

#### Method 2: Web-based OPcache reset script / Метод 2: веб-скрипт очистки OPcache

Create `/var/www/html/wordpress/opcache-reset.php`:

Создайте `/var/www/html/wordpress/opcache-reset.php`:

```php
<?php
// SECURE THIS FILE: add authentication or restrict by IP
if (!isset($_SERVER['HTTP_X_SECRET']) || $_SERVER['HTTP_X_SECRET'] !== 'your-secret-token') {
    http_response_code(403);
    exit('Forbidden');
}

if (function_exists('opcache_reset')) {
    opcache_reset();
    echo 'OPcache cleared';
} else {
    http_response_code(500);
    echo 'OPcache not available';
}
```

Then add to the workflow after deployment:

Затем добавьте в workflow после развёртывания:

```yaml
- name: Clear OPcache via web
  run: |
    curl -H "X-Secret: your-secret-token" http://186.246.71.197/opcache-reset.php
```

⚠️ **Security:** Protect this script with a secret token and/or IP whitelist.

⚠️ **Безопасность:** Защитите этот скрипт секретным токеном и/или IP-whitelist.

---

## Manual Deployment / Ручное развёртывание

If you need to deploy manually (without GitHub Actions):

Если нужно развернуть вручную (без GitHub Actions):

```bash
# On the server / На сервере
cd /var/www/html/wordpress/wp-content/themes

# Clone repo to temporary location
git clone https://github.com/dimabresky/honey.git temp-honey
cd temp-honey
git checkout dev

# Sync themes
rsync -a --delete \
  --no-perms --no-owner --no-group \
  --chmod=D2775,F664 \
  --exclude='.git' --exclude='.github' --exclude='docs/' --exclude='*.zip' \
  wp-content/themes/aperitif/ \
  /var/www/html/wordpress/wp-content/themes/aperitif/

# Clean up
cd ..
rm -rf temp-honey

# Verify site
curl -I http://186.246.71.197/
```

---

## Troubleshooting / Устранение неполадок

### Deployment Fails with "Permission Denied" / Развёртывание падает с "Permission Denied"

**Cause:** The `runner` user doesn't have write permissions to `/var/www/html/wordpress/wp-content/themes/`.

**Причина:** Пользователь `runner` не имеет прав записи в `/var/www/html/wordpress/wp-content/themes/`.

**Solution:** Run the one-time setup commands above.

**Решение:** Выполните команды однократной настройки выше.

### PHP Syntax Check Fails / Проверка синтаксиса PHP падает

**Cause:** A PHP file has syntax errors.

**Причина:** PHP-файл содержит синтаксические ошибки.

**Solution:** Fix the syntax errors locally and push again. The workflow output will show which file(s) failed.

**Решение:** Исправьте синтаксические ошибки локально и запушьте снова. Вывод workflow покажет какие файлы упали.

### Smoke Test Fails (HTTP != 200) / Smoke-тест падает (HTTP != 200)

**Cause:** The site is down or returning an error.

**Причина:** Сайт не работает или возвращает ошибку.

**Solution:** 
1. Check nginx status: `sudo systemctl status nginx`
2. Check PHP-FPM status: `sudo systemctl status php8.3-fpm`
3. Check WordPress debug log: `/var/www/html/wordpress/wp-content/debug.log`
4. Check nginx error log: `/var/log/nginx/error.log`

**Решение:**
1. Проверьте статус nginx: `sudo systemctl status nginx`
2. Проверьте статус PHP-FPM: `sudo systemctl status php8.3-fpm`
3. Проверьте лог отладки WordPress: `/var/www/html/wordpress/wp-content/debug.log`
4. Проверьте лог ошибок nginx: `/var/log/nginx/error.log`

### Theme Changes Not Visible After Deployment / Изменения темы не видны после развёртывания

**Cause:** OPcache or browser cache.

**Причина:** OPcache или кеш браузера.

**Solution:**
1. Clear browser cache (Ctrl+Shift+R / Cmd+Shift+R)
2. Clear OPcache (see [OPcache Management](#opcache-management--управление-opcache) above)
3. Clear WordPress cache if using a caching plugin (QODE Optimizer, etc.)

**Решение:**
1. Очистите кеш браузера (Ctrl+Shift+R / Cmd+Shift+R)
2. Очистите OPcache (см. [Управление OPcache](#opcache-management--управление-opcache) выше)
3. Очистите кеш WordPress если используется плагин кеширования (QODE Optimizer и т.д.)

### Deployment Hangs or Takes Too Long / Развёртывание зависает или идёт слишком долго

**Cause:** Large files or slow rsync.

**Причина:** Большие файлы или медленный rsync.

**Solution:** Check the workflow logs in GitHub Actions. If rsync is slow, consider excluding large static assets that don't change often.

**Решение:** Проверьте логи workflow в GitHub Actions. Если rsync медленный, рассмотрите исключение больших статических ресурсов которые редко меняются.

---

## Monitoring Deployments / Мониторинг развёртываний

### View Deployment History / Посмотреть историю развёртываний

Go to GitHub repository → **Actions** tab → **Deploy dev branch to staging** workflow.

Перейдите в репозиторий GitHub → вкладка **Actions** → workflow **Deploy dev branch to staging**.

Each deployment run shows:
- Trigger (push or manual)
- Commit that was deployed
- Duration
- Logs for each step
- Success/failure status

Каждый запуск развёртывания показывает:
- Триггер (push или ручной)
- Коммит который был развёрнут
- Длительность
- Логи для каждого шага
- Статус успех/провал

### Manual Trigger / Ручной запуск

To manually trigger deployment:

Для ручного запуска развёртывания:

1. Go to **Actions** → **Deploy dev branch to staging**
2. Click **Run workflow** button
3. Select branch `dev`
4. Click **Run workflow**

1. Перейдите в **Actions** → **Deploy dev branch to staging**
2. Нажмите кнопку **Run workflow**
3. Выберите ветку `dev`
4. Нажмите **Run workflow**

---

## Concurrency / Одновременность

The workflow uses a concurrency group (`deploy-dev`) with `cancel-in-progress: false`. This means:

Workflow использует группу одновременности (`deploy-dev`) с `cancel-in-progress: false`. Это значит:

- **Only one deployment runs at a time** — if a new deployment is triggered while one is running, it waits in queue
- **No cancellation** — the running deployment always completes before the next one starts

- **Только одно развёртывание идёт одновременно** — если новое развёртывание запущено пока идёт другое, оно ждёт в очереди
- **Нет отмены** — работающее развёртывание всегда завершается перед запуском следующего

This prevents race conditions and ensures deployments are applied in order.

Это предотвращает гонки и гарантирует что развёртывания применяются по порядку.

---

## Future Enhancements / Будущие улучшения

Potential improvements to the deployment workflow:

Потенциальные улучшения workflow развёртывания:

- **Slack/Discord notifications** on deployment success/failure
- **Rollback mechanism** to revert to previous version
- **Staging → Production workflow** for deploying to production server
- **Database migrations** if needed for theme updates
- **Asset optimization** (minify CSS/JS before deployment)
- **Automated backups** before deployment

- **Уведомления в Slack/Discord** о успехе/провале развёртывания
- **Механизм отката** для возврата к предыдущей версии
- **Workflow Staging → Production** для развёртывания на production-сервер
- **Миграции БД** если нужны для обновлений темы
- **Оптимизация ресурсов** (минификация CSS/JS перед развёртыванием)
- **Автоматические бэкапы** перед развёртыванием

---

**Last updated:** December 2026
