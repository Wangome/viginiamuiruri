# Virginia Muiruri website

This repository contains the custom WordPress theme for [Virginia Muiruri](https://virginiamuiruri.com/), including the homepage, the *Soaring Above the Clouds* book page and the contact form. HostAfrica runs the production WordPress installation. GitHub holds source and review history.

## Production baseline

| Item | Value |
| --- | --- |
| Release | 22 December 2026, theme v1.0.8 |
| Source commit | `4de1f5f37bc8c8c7289f76e6a34854de01c907c7` |
| Theme archive | `virginia-muiruri-production-20261222.zip` |
| Theme requirements | WordPress 6.5+ and PHP 8.2+ |
| Staging installation | `https://staging.virginiamuiruri.com/wp/` |

The release archive is a WordPress **theme ZIP**. A full site recovery also requires the WordPress files, database and host-side configuration.

## Repository layout

| Path | Purpose |
| --- | --- |
| `virginia-muiruri/style.css` | Theme metadata and version |
| `virginia-muiruri/front-page.php`, `book-template.php` | Homepage and book page |
| `virginia-muiruri/index.php`, `header.php`, `footer.php`, `site-navigation.php` | Fallback and shared templates |
| `virginia-muiruri/functions.php`, `site-editor.php` | Asset registration, mail, starter setup and editing controls |
| `virginia-muiruri/starter*` | Public starter content for fresh installs |
| `virginia-muiruri/assets/` | Stylesheets, JavaScript, book artwork and photography |
| `index.html` | Legacy static site snapshot |
| `virginia-muiruri-production-20261222.zip` | Retained release archive |

## Develop and maintain

- Branch from `main`, make a focused change and open a pull request. Review and test the exact commit before packaging it.
- Install the theme in a disposable WordPress site or staging. Use **Appearance → Virginia Site Setup** only when seeding a fresh install. Edit existing pages from **Pages**, including the homepage's **Virginia Homepage Content** panel.
- Use **Editor** accounts for content work and reserve Administrator access for site administration. Store credentials in an approved password manager. Keep host backups and live database exports in restricted storage.
- GitHub checks review source and packaging. Production deployment is a separate, manually approved HostAfrica operation.

See the [operations runbook](docs/OPERATIONS.md), [release history](CHANGELOG.md) and [technical readiness report](docs/TECHNICAL-READINESS.md).
