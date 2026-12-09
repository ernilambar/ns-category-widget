# AGENTS.md

## Overview

NS Category Widget is a WordPress plugin that adds a configurable widget for listing categories and taxonomies. Stack: PHP 7.2.24+ (PSR-4 namespace `NSCW\` in `app/`, Composer), vanilla JS in `src/` bundled by webpack/Babel into `build/`, pnpm for Node tooling.

## Setup

```sh
composer install
pnpm install
```

Requires Node `^24.11.0` and pnpm (version pinned in `package.json` `packageManager`). The plugin runs inside a WordPress install; there is no standalone server.

`pnpm run deploy` and `pnpm run vendor` reinstall `vendor/` with `--no-dev`, which removes PHPCS and parallel-lint. Run `composer install` again before linting.

## Commands

```sh
pnpm run build                                              # Production JS build into build/
pnpm run dev                                                # Webpack watch mode
composer run-script lint                                    # PHP syntax lint + PHPCS
composer run-script phpcs                                   # PHPCS only
composer run-script format                                  # PHPCBF auto-fix PHP
pnpm run format                                             # Prettier write for JS/CSS/JSON
pnpm exec prettier "**/*.{cjs,css,js,json,mjs}" --check     # Prettier check only
pnpm run version                                            # Sync version from package.json to readme.txt + main file
pnpm run deploy                                             # Clean, vendor, build, package into deploy/
```

The repo has no automated tests and no typecheck step.

## Conventions

- **New PHP services** go in `app/<Area>/`, under the `NSCW\<Area>` namespace, and expose a `register()` method that hooks into WordPress. Add each new class to `Init::get_services()`, or it never loads.
- **WordPress compatibility:** code must run on PHP 7.2 and WordPress 6.0+. Do not use typed properties, arrow functions, `match`, or other syntax newer than PHP 7.2. The polyfilled `str_contains`, `str_starts_with`, and `str_ends_with` are the only exceptions.
- **AJAX handlers** (`wp_ajax_*`) must check the nonce and a `current_user_can()` capability before doing any work. Escape all output, and sanitize all input.
- **i18n:** every user-facing string goes through `__()` and related functions with the text domain `ns-category-widget`. Pass numbers and other non-translatable values in through `sprintf` with a `/* translators: */` comment.
- **Version bumps:** change only `version` in `package.json`, then run `pnpm run version` to sync `readme.txt` and `ns-category-widget.php`. Do not edit `build/`, `vendor/`, or `third-party/` by hand.

## Quality gate

Run these in order. Each must exit with code 0 before a task counts as complete:

```sh
composer validate
composer run-script lint
pnpm exec prettier "**/*.{cjs,css,js,json,mjs}" --check
pnpm run build
```

Before a release, also run `pnpm run deploy` and confirm that `deploy/ns-category-widget/` was produced.
