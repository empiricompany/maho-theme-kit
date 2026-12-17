# Maho Theme Kit

[![Latest Version on Packagist](https://img.shields.io/packagist/v/empiricompany/maho-theme-kit.svg?style=flat-square)](https://packagist.org/packages/empiricompany/maho-theme-kit)
[![Total Downloads](https://img.shields.io/packagist/dt/empiricompany/maho-theme-kit.svg?style=flat-square)](https://packagist.org/packages/empiricompany/maho-theme-kit)
![Maho Commerce](https://img.shields.io/badge/Maho_Commerce-module-orange)
![License](https://img.shields.io/badge/license-OSL--3.0-blue)
![PHP](https://img.shields.io/badge/php-%3E%3D8.5-8892BF)
![PHPStan Level](https://img.shields.io/badge/PHPStan-level%208-brightgreen)

Development module for Maho storefront themes (`type: maho-module`). Install it
in the project's `require-dev`: it provides the `--pack` build extension and a
developer preview page of the storefront UI elements, and it is meant to be
absent from production installs (`composer install --no-dev`).

It is no longer a template repository to clone for new themes: the theme
package contains only design and assets.

## Install

In the project that develops the theme, with a path repository for local
checkouts:

```bash
composer require --dev empiricompany/maho-theme-kit:@dev
./maho cache:flush
```

## Local development with localdev

Keep the repository under `localdev/` and let Composer symlink it into
`vendor/`. Add the path repository to the project's `composer.json`:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "./localdev/*",
            "options": {
                "symlink": true
            },
            "canonical": true
        }
    ]
}
```

Path repositories do not expose tagged versions, so require the package as
`@dev`:

```bash
git clone <repository-url> localdev/<package>
composer require --dev empiricompany/maho-theme-kit:@dev
```

Or add `"empiricompany/maho-theme-kit": "@dev"` under `require-dev` and update
only that package with `composer update empiricompany/maho-theme-kit`.

PHP classes, layout and templates are read live through the symlink. After
changing PHP attributes run `composer dump-autoload`; after renaming blocks,
layout handles or config aliases run `./maho cache:flush`. Assets under
`public/`, `skin/` and `js/` are copied into the project, not symlinked: after
changing them run `composer update empiricompany/maho-theme-kit` to republish
the package.

For themes, the `--pack` extension copies the built assets from the project
back into the theme package, pruning removed files. Work on the published copy
in the project and pack before committing:

```bash
# minified build to commit
./maho dev:frontend:theme:build --theme <package>/<theme> --pack

# rebuild and copy into the package on every change
./maho dev:frontend:theme:build --theme <package>/<theme> --watch --pack
```

`composer install`/`update` overwrites the project copy of the package assets:
run `--pack` before Composer, or do not run Composer while there are unpacked
changes.

## UI preview page

The module registers a single-store view route, available on every store view
at:

```
https://<store>/<store-code>/theme-kit-dev
```

The page uses the empty page layout (`page/empty.phtml`, no header and footer)
and renders base theme samples with their public classes: typography, buttons,
CTAs, cart rows, forms, alerts, price boxes, product card and editor components
(slideshow, product carousel, FAQ/accordion, tabs, columns). Messages,
breadcrumbs and pager are rendered by the real core blocks and templates
resolved for the active theme, so theme overrides are reflected. A layout-only
module stylesheet (`skin/frontend/base/default/css/theme-kit-preview.css`) only
organizes spacing and rows; component styling and tokens come from the theme.

- **Access:** only the IP addresses listed in **Sviluppatore / Developer Client
  Restrictions** (`dev/restrict/allow_ips`). The core helper
  `Mage::helper('core')->isDevAllowed()` allows everyone when the list is empty.
- **Headers:** `X-Robots-Tag: noindex, nofollow`; `GET` only.
- **Production:** with the package absent (`--no-dev`) the route, controller and
  layout update do not exist.

### Preview images

Screenshots of `/default/theme-kit-dev` with the default theme. Upload the
images to GitHub and replace each placeholder URL with the uploaded image URL.

<!-- Upload preview-default-overview.png -->
<img width="1425" height="1795" alt="preview-default-overview" src="https://github.com/user-attachments/assets/dc4c03a1-36b2-4beb-a87a-3d5e2f25338a" />

<!-- Upload preview-default-cart.png -->
<img width="1425" height="973" alt="preview-default-cart" src="https://github.com/user-attachments/assets/56b881c3-c967-43f0-bd99-2fb4209ff826" />

<!-- Upload preview-default-forms.png -->
<img width="1425" height="1075" alt="preview-default-forms" src="https://github.com/user-attachments/assets/1dbd75a6-db81-43f4-8a9e-aba1642c0999" />

<!-- Upload preview-default-alerts.png -->
<img width="1425" height="1020" alt="preview-default-alerts" src="https://github.com/user-attachments/assets/7feecb7b-330c-4ef2-9b4e-f902215bf40d" />

<!-- Upload preview-default-commerce.png -->
<img width="1425" height="1292" alt="preview-default-commerce" src="https://github.com/user-attachments/assets/74d1f9a8-c8a3-4237-89ea-60b08feed4d9" />

<!-- Upload preview-default-product.png -->
<img width="1425" height="1464" alt="preview-default-product" src="https://github.com/user-attachments/assets/d77bde07-8566-47bd-b0be-7342b02e4519" />

<!-- Upload preview-default-editor.png -->
<img width="1425" height="2028" alt="preview-default-editor" src="https://github.com/user-attachments/assets/165f1c52-2726-4c4b-8935-2a3df563fde5" />

## `dev:frontend:theme:build --pack`

The module re-registers the **core** `dev:frontend:theme:build` command (the
package command is discovered after the core ones, so Symfony replaces it) and
adds a `--pack` flag. Without `--pack`, the behaviour is identical to the core.
This is the only copy of the extension: theme packages no longer ship
`lib/MahoCLI/Commands` (the old copied mode is deprecated).

| Option | Effect |
|---|---|
| `--pack` | after the build (or after **every** rebuild with `--watch`) copy the published assets back into the package and prune the removed files |
| `--theme <pkg>/<theme>` | limit the build to one theme |
| `--watch` | rebuild on change |
| `--map` | inline source map |
| `--no-content` | do not compile the classes of the content into the copy that the store serves |

`--no-content` is forwarded only when the installed Maho declares it, that is
when its `dev:frontend:theme:build` also runs the content build. On an older
Maho the command has nothing to skip, so the option is accepted and prints a
line that it has no effect.

The copy prints **every file** it copies or removes, with its **real destination**
inside the package:

```
 copied   localdev/<package>/public/skin/frontend/<package-name>/<theme>/css/styles.css
 removed  localdev/<package>/public/skin/frontend/<package-name>/<theme>/src/old.css

 [OK] Packed: 1 file(s) copied, 1 removed.
```

A package installed as a **vendor copy** (a distribution under `vendor/`, not a
development checkout) is **skipped**: packing into `vendor/` would be pointless,
since the next `composer install/update` rebuilds it.

It covers every directory the Maho composer plugin publishes for the theme
leaf: `public/skin/frontend/<pkg>/<theme>` and `public/js/frontend/<pkg>/<theme>`
(from `public/**`, `skin/**` and `js/**`).

> Symlinking the assets (instead of developing in `public/`) is deliberately not
> used: Tailwind v4's `--watch` watches realpaths but matches against the paths
> as given, so a symlinked theme rebuilds without reflecting changes; and passing
> the realpath as input breaks the relative `@import` of the `base/default`
> engine. Editing the published, real directory keeps both working.

## Structure

```
maho-theme-kit/
├── app/
│   ├── etc/modules/Empiricompany_ThemeKit.xml
│   └── code/community/Empiricompany/ThemeKit/
│       ├── etc/config.xml
│       ├── Block/Preview.php                   # real messages/breadcrumbs/pager blocks
│       └── controllers/PreviewController.php   # GET /theme-kit-dev
├── app/design/frontend/base/default/
│   ├── layout/theme_kit_dev.xml                # empty page layout, adds preview CSS
│   └── template/theme-kit/preview.phtml        # base theme + editor samples
├── skin/frontend/base/default/css/
│   └── theme-kit-preview.css                   # layout shell only (rows/spacing)
└── lib/MahoCLI/Commands/
    ├── ThemeBuildPack.php                      # dev:frontend:theme:build + --pack
    └── ThemeAssetsTrait.php
```

## Tooling

The standard Maho package gates:

- **PHPStan** (level 8) — `vendor/bin/phpstan analyze`
- **Rector** (dry-run) — `vendor/bin/rector --dry-run`
- **PHP CS Fixer** (dry-run) — `vendor/bin/php-cs-fixer fix --dry-run`
- **Composer validate**, **PHP/XML syntax**, **line endings** — on CI

```bash
composer --working-dir=localdev/maho-theme-kit check
```

## Requirements

- PHP >= 8.5
- Maho Commerce
- The development project's `require-dev` (not production)
