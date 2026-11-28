# Turn Da Page theme

WordPress theme for the Turn Da Page game studio site, forked from Silver Liquid Dev
(pierrejochem/SilverLiquidDev). Theme source lives in `src/`.

## Live site
- URL: https://turndapage.com/
- The live site uses the **WP-Optimize** page cache (look for the `Cached by WP-Optimize`
  comment at the end of the HTML). Add a query string like `?nocache=123` to fetch an uncached copy.
  After theme or menu changes, purge WP-Optimize's cache before judging the result.
- Jetpack is installed (stats script in the footer).

## Repo / remotes
- Work branch: `turn-da-page`, pushed to the `fork` remote
  (https://github.com/joelphilippage/SilverLiquidDev). `origin` is the upstream theme. Don't push there.
- Theme slug / text domain: `turn-da-page`; PHP prefix `turn_da_page_`.

## Deploying to the live site
`python scripts/deploy.py` uploads changed files from `src/` straight into the live theme folder
over FTP/FTPS/SFTP (`--dry-run`, `--full`, `--delete` available). Connection details are in
`deploy.properties` (gitignored, holds a password; template: `deploy.properties.example`).
Upload state is kept per target in `.deploy-state.json` (gitignored). Purge the WP-Optimize cache
after deploying.

## Building the upload zip (Windows)
`make zip` needs rsync and zip, which aren't installed. Instead, copy `src/*` into a staging folder
named `turn-da-page/`, then run
`"C:\Program Files\7-Zip\7z.exe" a -tzip dist\turn-da-page.zip turn-da-page` from the staging
folder's parent. The zip must contain a single top-level `turn-da-page/` folder.

## Local testing
- `docker compose up -d wordpress` serves http://localhost:8080 (admin/admin), with `src/` mounted
  as the `turn-da-page` theme. Use `docker compose run --rm cli wp --path=/var/www/html ...` for wp-cli.
- PHP lint: `docker run --rm -v "<abs path>/src:/src" php:8.2-cli php -l /src/<file>.php`.
- CSS/JS are versioned by file mtime (`turn_da_page_asset_version()`), so browsers pick up changes
  after an upload.
