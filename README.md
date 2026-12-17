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

## Install

Install the package as a development dependency of the project that develops
the theme:

```bash
composer require --dev empiricompany/maho-theme-kit
./maho cache:flush
```

## `dev:frontend:theme:build --pack`

The module re-registers the **core** `dev:frontend:theme:build` command (the
package command is discovered after the core ones, so Symfony replaces it) and
adds a `--pack` flag. Without `--pack`, the behaviour is identical to the core.

### Theme development with localdev

If you develop your theme as a Composer package, keep its git repository under
`localdev/<theme-package>` and let Composer symlink it into `vendor/`.
`maho-theme-kit` itself is not cloned into `localdev/`: install it once as a
dev dependency (see [Install](#install)).

Tell Composer that `localdev/` contains packages, in the project's
`composer.json`:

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

Clone your theme repository there, or initialize a new one, and require it as
`@dev`, since path repositories do not expose tagged versions:

```bash
git clone <theme-repository-url> localdev/<theme-package>

# or start a new theme package
mkdir -p localdev/<theme-package>
git -C localdev/<theme-package> init
```

```bash
composer require <vendor>/<theme-package>:@dev
```

A theme package keeps design and published assets like this:

```
localdev/<theme-package>/
├── app/design/frontend/<vendor>/<theme>/   # templates, layout, theme.xml
├── public/
│   └── skin/frontend/<vendor>/<theme>/
│       ├── css/styles.css                   # built bundle, committed
│       ├── images/
│       ├── js/
│       └── src/                             # Tailwind sources
├── composer.json
└── README.md
```

The theme's design, layout and templates are served live through the symlink.
Theme assets under `public/**`, `skin/**` and `js/**` are copied into the
project, so develop them in the published copy (the project's
`public/skin/frontend/<vendor>/<theme>/`) and run the build with `--pack` to
copy the minified result back into `localdev/<theme-package>/public/`:

```bash
# minified build to commit
./maho dev:frontend:theme:build --theme <vendor>/<theme> --pack

# rebuild and pack on every change
./maho dev:frontend:theme:build --theme <vendor>/<theme> --watch --pack
```

`--pack` copies the built files back into the package and prunes removed ones.
Run it before `composer install`/`update` (which overwrite the project copy of
the assets) and commit the minified build. After renaming blocks, layout
handles or config aliases run `./maho cache:flush`; after changing registration
attributes run `composer dump-autoload`.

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
 removed  localdev/<package>/public/skin/frontend/<package-name>/<theme>/src/unused.css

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

## UI preview page

The preview page works with any theme installation (localdev symlink, path
repository, vendor copy or Packagist): the theme does not need to be developed
in `localdev/`. Installing this module as a dev dependency is enough.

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

Screenshots of `/default-fr/theme-kit-dev` with the base `default` theme.
Upload the images to GitHub and replace each placeholder URL with the uploaded
image URL.

<table>
    <tr>
        <td width="50%" valign="top">
            <!-- Upload preview-default-fr-overview.png -->
            <img src="REPLACE_WITH_OVERVIEW_IMAGE_URL" alt="Theme Kit preview: overview">
        </td>
        <td width="50%" valign="top">
            <!-- Upload preview-default-fr-cart.png -->
            <img src="REPLACE_WITH_CART_IMAGE_URL" alt="Theme Kit preview: cart">
        </td>
    </tr>
    <tr>
        <td width="50%" valign="top">
            <!-- Upload preview-default-fr-forms.png -->
            <img src="REPLACE_WITH_FORMS_IMAGE_URL" alt="Theme Kit preview: forms">
        </td>
        <td width="50%" valign="top">
            <!-- Upload preview-default-fr-alerts.png -->
            <img src="REPLACE_WITH_ALERTS_IMAGE_URL" alt="Theme Kit preview: alerts">
        </td>
    </tr>
    <tr>
        <td width="50%" valign="top">
            <!-- Upload preview-default-fr-commerce.png -->
            <img src="REPLACE_WITH_COMMERCE_IMAGE_URL" alt="Theme Kit preview: commerce">
        </td>
        <td width="50%" valign="top">
            <!-- Upload preview-default-fr-product.png -->
            <img src="REPLACE_WITH_PRODUCT_IMAGE_URL" alt="Theme Kit preview: product options, reviews and orders">
        </td>
    </tr>
    <tr>
        <td width="50%" valign="top">
            <!-- Upload preview-default-fr-editor.png -->
            <img src="REPLACE_WITH_EDITOR_IMAGE_URL" alt="Theme Kit preview: editor components">
        </td>
        <td width="50%" valign="top">
            <!-- Upload preview-default-fr-navigation.png -->
            <img src="REPLACE_WITH_NAVIGATION_IMAGE_URL" alt="Theme Kit preview: navigation">
        </td>
    </tr>
</table>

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
