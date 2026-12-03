# AGENTS.md — AI Coding Agent Guidelines

This document provides guidance for AI coding agents working on the Honey beekeeping website project.

---

## Project Overview

**Type:** WordPress + WooCommerce e-commerce site  
**Purpose:** Honey and beekeeping products/content  
**Base Theme:** Aperitif 1.6.1 (ThemeForest premium theme by Qode Interactive)  
**Stack:** WordPress 7.1.5, PHP 8.3, MariaDB 10.11, nginx  
**Live Staging:** http://186.246.71.197/

---

## Repository Structure

This repository tracks **only the theme directory**, not the full WordPress installation.

```
/workspace/
└── wp-content/
    └── themes/
        └── aperitif/          # Parent theme (vendor code)
```

**What is tracked:**
- Parent theme `aperitif/` (~24MB, 234 files)
- Bundled plugin zips in `aperitif/inc/plugins/` (WPBakery, Slider Revolution, etc.)
- Custom must-use plugins in `wp-content/mu-plugins/` (site-specific functionality)
- Documentation (`README.md`, `AGENTS.md`)

**What is NOT tracked (via .gitignore in PR #1):**
- WordPress core (`wp-admin/`, `wp-includes/`, root `wp-*.php`)
- Configuration (`wp-config.php`, `.htaccess`)
- Uploads (`wp-content/uploads/`)
- Installed plugins (`wp-content/plugins/`)
- Cache, logs, backups (`wp-content/cache/`, `debug.log`, `*.sql`)

---

## Theme Architecture

### Parent Theme: Aperitif 1.6.1

- **Vendor:** Qode Interactive / Elated Themes (ThemeForest)
- **Type:** Classic PHP theme (not block theme)
- **Page Builder:** WPBakery Page Builder
- **Options:** Qode Framework + Aperitif Core
- **Compiled Assets:** Pre-built CSS/JS (no Sass/Webpack sources)

**Entry points:**
- `functions.php` — Main theme loader (`AperitifHandler`)
- `constants.php` — Theme constants
- `helpers/helper.php` — Global helper functions
- `inc/*/include.php` — Modular includes (header, footer, blog, WooCommerce, etc.)

**Key directories:**
- `assets/` — Pre-compiled CSS/JS, images, fonts
- `inc/` — Theme modules, WooCommerce hooks, TGM plugin activation
- `inc/plugins/` — Bundled commercial plugin zips (5 files, ~21MB)
- `languages/` — POT file, WPML config

### Child Theme (Recommended, Not Yet Created)

⚠️ **The site currently uses only the parent theme.** This is risky for updates.

**When creating custom functionality:**
1. Create `aperitif-child/` directory at `wp-content/themes/aperitif-child/`
2. Add `style.css` with `Template: aperitif`
3. Add `functions.php` to enqueue parent styles and register custom functionality
4. Place all custom PHP, CSS, JS, and template overrides in the child theme
5. Add the child theme directory to git

**Never edit parent theme files directly** unless absolutely necessary (and document why).

### Custom Must-Use Plugins

**Location:** `wp-content/mu-plugins/`

Must-use (MU) plugins are automatically loaded by WordPress without requiring activation. Use them for:
- Site-specific functionality that should always be active
- Code that must survive theme switches
- Features that shouldn't be accidentally deactivated

**Current MU plugins:**
- `honey-stamp.php` — IREI декоративная печать с пчелой (Customizer + шорткод `[honey_stamp]`)

**Guidelines for MU plugins:**
- One file per plugin (or use a loader file for complex plugins)
- Follow WordPress coding standards
- Store settings as `option` (not `theme_mod`) to survive theme changes
- Prefix functions and hooks to avoid conflicts
- Document usage in README.md

---

## Coding Conventions

### PHP

- **Version:** PHP 8.3.6 (use modern PHP 8.x features safely)
- **WordPress Coding Standards:** Follow [WordPress PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/)
- **Naming:**
  - Functions: `snake_case`
  - Classes: `PascalCase`
  - Constants: `UPPER_SNAKE_CASE`
  - Hooks: `snake_case` with prefix
- **Prefixes:** Use `aperitif_child_` or project-specific prefix to avoid conflicts
- **Escaping:** Always escape output (`esc_html()`, `esc_url()`, `wp_kses()`)
- **Nonces:** Use `wp_nonce_field()` / `wp_verify_nonce()` for forms
- **Prepared Statements:** Use `$wpdb->prepare()` for database queries

**Example child theme function:**

```php
<?php
// In aperitif-child/functions.php

// Enqueue parent and child styles
add_action('wp_enqueue_scripts', 'aperitif_child_enqueue_styles');
function aperitif_child_enqueue_styles() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('child-style', 
        get_stylesheet_directory_uri() . '/style.css',
        array('parent-style'),
        wp_get_theme()->get('Version')
    );
}

// Custom functionality
add_filter('woocommerce_product_tabs', 'aperitif_child_remove_product_tabs', 98);
function aperitif_child_remove_product_tabs($tabs) {
    unset($tabs['additional_information']);
    return $tabs;
}
```

### CSS

- **Follow WordPress CSS Coding Standards**
- Use existing theme selectors and hooks where possible
- Add custom styles in child theme `style.css`
- Comment complex selectors
- Use responsive breakpoints consistent with parent theme

### JavaScript

- **Vanilla JS or jQuery** (WordPress bundles jQuery)
- Enqueue via `wp_enqueue_script()` with proper dependencies
- Use `wp_localize_script()` for passing PHP data to JS
- Follow WordPress JS coding standards

---

## WordPress-Specific Guidelines

### Hooks and Filters

**Prefer hooks over direct edits:**

```php
// Good: Use action hook
add_action('woocommerce_after_shop_loop_item', 'aperitif_child_custom_button');

// Bad: Edit parent theme template directly
```

**Common hooks for this project:**
- `wp_enqueue_scripts` — Enqueue assets
- `woocommerce_*` — WooCommerce customization
- `aperitif_action_*` / `aperitif_filter_*` — Aperitif theme hooks (check parent theme docs)

### WooCommerce Customization

- **Template overrides:** Copy from `aperitif/woocommerce/` or `plugins/woocommerce/templates/` to `aperitif-child/woocommerce/`
- **Hooks:** Prefer `woocommerce_*` hooks over template edits
- **Product data:** Use `get_post_meta()` or WC APIs
- **Cart/Checkout:** Test thoroughly in a staging environment

### Database

- **Never commit database dumps** (not even sanitized ones)
- Use `$wpdb->prepare()` for all custom queries
- Prefix custom tables with `$wpdb->prefix`
- For complex queries, consider WP_Query or WC APIs

---

## Security and Credentials

### Never Commit

❌ **Absolutely forbidden in git:**
- `wp-config.php`
- Database credentials
- API keys, tokens, secrets
- Purchase codes (Envato)
- `.htaccess` (may contain sensitive rules)
- Passwords, salts, nonces (the values, not the functions)

### Safe Practices

✅ **Use WordPress APIs:**
- `wp_nonce_field()` / `check_admin_referer()` for forms
- `current_user_can()` for permissions
- `sanitize_text_field()`, `sanitize_email()` for input
- `esc_html()`, `esc_url()`, `esc_attr()` for output

✅ **Environment-specific config:**
- Use `wp-config.php` or `.env` for environment variables
- Document required env vars in README (without values)

---

## Development Workflow

### Branching

- **Base branch:** `dev` (integration branch, deployed to staging)
- **Feature branches:** `feature/<short-name>`, `fix/<short-name>`, `docs/<short-name>`
  - **Prefix:** `feature/`, `fix/`, or `docs/`
  - **Short descriptive name** with hyphens
  - **Lowercase only**

### Pull Requests

✅ **All changes go through PRs:**
1. Create feature branch from `dev`
2. Make changes (preferably in child theme)
3. Commit with [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/) format
4. Push to remote
5. Open PR with **base = `dev`**
6. Wait for review and approval
7. Merge to `dev` (no force-push after PR creation)

**Never push directly to `dev` or `main`.**

### Commit Messages

Follow Conventional Commits (English only):

```
feat: add honey product category
fix: correct mobile menu z-index on product pages
chore: update WooCommerce template overrides
docs: document child theme setup process
style: apply WordPress coding standards to custom functions
refactor: extract product display logic into helper function
```

---

## Testing and Verification

### Before Committing

1. **PHP Syntax:** Run `php -l` on changed files
2. **WordPress Coding Standards:** Use PHPCS with WordPress rulesets (optional but recommended)
3. **Browser Testing:** Test changes in Chrome, Firefox, Safari
4. **Mobile Responsive:** Test on mobile viewport
5. **Console Errors:** Check browser console for JS errors
6. **PHP Errors:** Check `debug.log` (if `WP_DEBUG` is on)

### WooCommerce Changes

If touching WooCommerce functionality:
1. Test product pages, cart, checkout flow
2. Verify product variations (if applicable)
3. Check wishlist and quick view (QODE plugins)
4. Test on staging before merging

### Theme Conflicts

- **Deactivate/reactivate plugins** to test for conflicts
- Check if changes work with both parent theme alone and with child theme active
- Test with default Twenty Twenty-* theme to isolate theme issues

---

## Deployment Notes

### Current State

**No automated deployment is configured yet.** Planned: GitHub Actions self-hosted runner.

### Future Deployment Target

**Server path:** `/var/www/html/wordpress/`

**What will be deployed:**
- `wp-content/themes/aperitif/` (parent theme)
- `wp-content/themes/aperitif-child/` (when created)

**What MUST NEVER be overwritten by deployment:**
- `wp-config.php` — Database credentials and salts
- `wp-content/uploads/` — Media files (images, videos, PDFs)
- `wp-content/plugins/` — Installed plugins (managed via WP admin)
- `wp-content/cache/` — Plugin caches
- WordPress core files (`wp-admin/`, `wp-includes/`, `wp-*.php`)
- Database

### Post-Deployment Actions

After deploying theme changes:
1. **Clear caches:** WP cache, object cache, QODE Optimizer cache
2. **Test homepage:** Verify no white screen / fatal errors
3. **Check product pages:** Ensure WooCommerce templates work
4. **Review error logs:** Check for PHP errors in `debug.log`

---

## Common Tasks

### Adding a New Feature

1. Create child theme if not exists
2. Create feature branch: `git checkout -b feature/feature-name`
3. Add code to child theme (hooks, filters, templates)
4. Test locally
5. Commit: `git commit -m "feat: add feature description"`
6. Push and open PR into `dev`

### Customizing WooCommerce Templates

1. Copy template from `aperitif/woocommerce/[template-path]` or `plugins/woocommerce/templates/[template-path]`
2. Paste into `aperitif-child/woocommerce/[template-path]`
3. Edit the child theme copy
4. Test thoroughly
5. Document template version at top of file:
   ```php
   /**
    * Overrides: woocommerce/templates/[path] (WC 11.2.1)
    */
   ```

### Updating Parent Theme (Future)

When Aperitif updates to 1.6.2+:
1. Download new theme from ThemeForest
2. Create branch: `feature/update-aperitif-1.6.2`
3. Replace `aperitif/` directory contents
4. Test with child theme active
5. Check changelog for breaking changes
6. Update child theme if needed
7. Commit, push, open PR

### Debugging

**Enable debug mode** (in `wp-config.php`, do not commit this change):

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

**Check logs:**
- `wp-content/debug.log` (PHP errors)
- Browser console (JS errors)
- nginx error log (server errors)

**Common issues:**
- **White screen:** Fatal PHP error, check `debug.log`
- **JS not loading:** Check enqueue dependencies and handles
- **Styles not applying:** Check CSS selector specificity, clear cache
- **WooCommerce template outdated:** Update template override from newer WC version

---

## Resources

**WordPress:**
- [WordPress Codex (RU)](https://wp-kama.ru/)
- [WordPress Developer Handbook](https://developer.wordpress.org/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)

**Aperitif Theme:**
- [Documentation](https://aperitif.qodeinteractive.com/documentation/)
- [Help Center](https://helpcenter.qodeinteractive.com)
- [Child Theme Guide](https://qodeinteractive.zendesk.com/hc/en-us/articles/360002248997)

**WooCommerce:**
- [WooCommerce Docs](https://woocommerce.com/documentation/)
- [WooCommerce Code Reference](https://woocommerce.github.io/code-reference/)

**Tools:**
- [WordPress Coding Standards (PHPCS)](https://github.com/WordPress/WordPress-Coding-Standards)
- [Query Monitor Plugin](https://wordpress.org/plugins/query-monitor/) (debugging)

---

## Known Issues to Be Aware Of

1. **Demo content still present:** 34 wine products, demo categories, demo posts
2. **WooCommerce settings:** Still USD/US, needs localization
3. **HTTP only:** No HTTPS on staging
4. **Search engine indexing disabled:** Remember to enable before production launch
5. **Commercial plugins in public repo:** Consider making repo private (licensing risk)
6. **No child theme:** All customizations currently risk being overwritten on theme updates
7. **Outdated plugins:** Several plugins have available updates

See [README.md](README.md) for full details.

---

## Questions or Issues?

- Check [README.md](README.md) for project overview and setup
- Review Aperitif documentation for theme-specific features
- Consult WordPress Codex for WordPress APIs
- Check open/closed PRs for related work
- Leave clear comments in code for complex logic

---

**Last Updated:** December 2026
