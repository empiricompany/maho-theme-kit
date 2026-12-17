# Maho Theme Kit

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
./vendor/bin/harbor maho cache:flush
```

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
![Theme Kit preview: overview](REPLACE_WITH_OVERVIEW_IMAGE_URL)

<!-- Upload preview-default-cart.png -->
![Theme Kit preview: cart](REPLACE_WITH_CART_IMAGE_URL)

<!-- Upload preview-default-forms.png -->
![Theme Kit preview: forms](REPLACE_WITH_FORMS_IMAGE_URL)

<!-- Upload preview-default-alerts.png -->
![Theme Kit preview: alerts](REPLACE_WITH_ALERTS_IMAGE_URL)

<!-- Upload preview-default-commerce.png -->
![Theme Kit preview: commerce](REPLACE_WITH_COMMERCE_IMAGE_URL)

<!-- Upload preview-default-product.png -->
![Theme Kit preview: product options, reviews and orders](REPLACE_WITH_PRODUCT_IMAGE_URL)

<!-- Upload preview-default-editor.png -->
![Theme Kit preview: editor components](REPLACE_WITH_EDITOR_IMAGE_URL)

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
 copied   localdev/maho-lightclean-theme/public/skin/frontend/lightclean/default/css/styles.css
 removed  localdev/maho-lightclean-theme/public/skin/frontend/lightclean/default/src/old.css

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
./vendor/bin/harbor composer --working-dir=localdev/maho-theme-kit check
```

## Requirements

- PHP >= 8.5
- Maho Commerce
- The development project's `require-dev` (not production)
