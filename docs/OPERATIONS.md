# Development and operations

## Development and review

1. Start from the current `main` and create a focused branch with a descriptive name. Work in `virginia-muiruri/`.
2. Open a pull request with a summary, test evidence and a rollback plan. Ask a second maintainer to review changes where available, especially authentication, contact, data and hosting changes.
3. Review the changed-file list for secrets, local configuration, database exports, backups and unlicensed assets. Keep production configuration and mail credentials in HostAfrica or the team password manager.
4. Merge only reviewed changes. Keep deployment credentials and production access outside GitHub Actions. Repository rules can enforce reviews and required checks if the owner enables them.

## Local and staging checks

From the repository root, use PHP 8.2 or the deployed PHP version, Node.js, and a CSS parser.

```sh
find virginia-muiruri -type f -name '*.php' -print0 | xargs -0 -n1 php -l
node --check virginia-muiruri/assets/home.js
python3 -m json.tool virginia-muiruri/starter.json >/dev/null
python3 -m zipfile -t virginia-muiruri-production-20261222.zip
```

Treat any PHP line reporting a parse error as a failure. The GitHub check also parses the CSS with CSSTree. These checks cover syntax and structure. Run the browser and mail checks on staging as well.

1. Use a staging WordPress installation with a separate database and a PHP version matching production. On a fresh install, seed pages once. For an existing staging site, upload the theme as a replacement to retain its content.
2. Check Home, book and Contact Us navigation at desktop and mobile widths. Check both retailers, tab behavior, images, video playback and the book FAQ. Test a signed-in Editor saving homepage and book content.
3. With authorized test addresses, submit an enquiry, confirm delivery to the enquiry inbox and receipt of the branded acknowledgement, and check both Reply-To headers. Verify invalid submissions show a useful message. Review WordPress and host logs for unexpected errors.

## Package and deploy

1. Record the reviewed commit, theme version, PHP/WordPress versions and staging results. Build the ZIP from the verified commit, with `virginia-muiruri/` as the top-level folder. Record a SHA-256 checksum and store the release artifact privately or with the approved GitHub Release.
2. Take a fresh production backup of the files and database and record the correct restore point. Confirm restore access and the host's rollback process before release.
3. For a theme update, use **Appearance → Themes → Add Theme → Upload Theme** on the intended production WordPress install. Confirm the version and select **Replace current with uploaded**. Keep the previous ZIP. Run one-time setup only for a fresh installation.
4. For a full migration or host change, work with HostAfrica to transfer files and database, update URLs with migration tooling and preserve mail settings. Verify the document root and HTTPS. Migration is a separate operation from a theme update.
5. Confirm Home, book route, Contact Us, buyer links and the contact mail flow. Record the release, results and backup location in the private change log.

## Backup and rollback

- Keep matching copies of the WordPress database and files, including uploads, active themes/plugins and the relevant configuration. Keep these in restricted storage and record date, environment and retention. Periodically restore a copy to isolated staging.
- For a theme-only issue, upload the previous theme ZIP, confirm the previous version and repeat the smoke checks. This retains content when the release did not change the database.
- For a failed cutover or a release that changed data, restore from the matching HostAfrica file and database backup. Before any database restore, preserve post-backup enquiries and edits where possible. Confirm HTTPS, URLs, navigation, mail and administrator access after recovery.
- Preserve existing backups. Keep configuration, credentials, user data and database dumps outside the public repository and release ZIP.

Sources: [WordPress backups](https://developer.wordpress.org/advanced-administration/security/backup/) and [WordPress migration](https://developer.wordpress.org/advanced-administration/upgrade/migrating/).
