# Dabory news views

`dabory/news-views` packages the complete Dabory news Blade views. Install it in each theme’s own `vendor` directory. The current package version is **1.0.2**.

## Contents

- `resources/views/news/dbrx2610`: 206 files copied from the latest shared core news views, including 204 Blade templates.
- `composer.json`: package metadata.
- `artifacts/`: Composer artifact ZIPs; retain released versions for rollback.
- `bin/build-artifacts.sh`: builds the ZIP for the version in composer.json.
- `tests/view-source.php`: integration check that requires an existing Dabory tenant and its core services.

## Use from a theme

Add this repository to the theme Composer configuration and require the package:

```json
{
    "repositories": [
        {"type": "vcs", "url": "https://github.com/wngur6076/dabory-news-views.git"}
    ],
    "require": {"dabory/news-views": "^1.0"}
}
```

Run `composer update dabory/news-views --no-dev --no-plugins --no-scripts` to create or update the theme lock, then deploy with `composer install --no-dev --no-plugins --no-scripts`. Private repositories require read access.

The core needs the news view loader (`NewsViewSource` and `NewsViewFinder`). Set `DBR_NEWS_VIEW_SOURCE=vendor` (or `composer`) in the tenant environment. An unset value or `standard` retains legacy core views. Theme overrides under `pro/resources/views/news` take priority. The package contains views; shared PHP services and CSS/JS remain provided by Dabory core.

## Release

Update the package sources and version in composer.json, then run:

```sh
sh bin/build-artifacts.sh
```

Commit the sources and archive and create a matching version tag (for example `v1.0.1`). Never overwrite a released ZIP. Core standard views are a separate legacy copy; edits are not synchronized automatically.

Git publication and Packagist registration are separate. This repository can be consumed directly through the VCS repository configuration above.
