# Changelog

Buildkit is periodically updated with newer versions of its tools.  Changes
are generally "drop-in" updates that don't require any special action. 
However, if a change requires special action, it should be documented in
this changelog.

### v26.12.0

* `fetch-universe`: New repos are shallow clones (`--depth 1`) by default. For full history, use `fetch-universe --full` or `civibuild create universe --full`. Existing clones are unaffected (but `--full` will convert shallow clones).
* `karma`: `karma` and related artifacts (_`jasmine`, `karma-junit-reporter`, etc_) moved into `tools/karma/`.
* `npm`: No more JS dependencies remain in buildkit's top-level `package.json` or `node_modules/`. Systems using bknix/loco should close+reopen any nix shells.
* __Nix__: Drop `php74`
* __Nix__: Drop old PECLs (timecop, xdebug <3.4, runkit7_{3,2,1})
* __Nix__: Only get Chromium from nixpkgs when running on CI server

### v26.03.0 => v26.11.0

`civilint` and related artifacts (_`phpcs`, `phpcs-civi`, etc_) moved into `tools/civilint/`.

This should not affect ordinary CLI usage. However, it could affect some overrides, customizations, forks, etc.

### v25.12.0 => v26.03.0

Breaking changes:

* `loco`: To serve Apache beyond `localhost`, you must set `HTTPD_VISIBILITY=all` ([1020](https://github.com/civicrm/civicrm-buildkit/pull/1020))
* `civi-download-tools`: Drop support for `bower`, `protractor`, `grunt` ([1007](https://github.com/civicrm/civicrm-buildkit/pull/1007))
* `composer`: Update to v2.9.3. (This fixes PHP 8.5 support but conflicts with plugins on older CiviCRM builds. To compensate, `civibuild` will force-update `composer-compile-plugin` on old builds.)
    ([1001](https://github.com/civicrm/civicrm-buildkit/pull/1001), [1004](https://github.com/civicrm/civicrm-buildkit/pull/1004))
* `fetch-universe`: Invert downloading option. Drop `--no-deps` flag; add `--install` flag. ([1039](https://github.com/civicrm/civicrm-buildkit/pull/1039))
* __Nix__: Drop `php73` and `nixpkgs` v21.05. Add `php85`. Update intermediate PHP versions.
* __Nix__: Drop `nodejs_v14`. Not used in any current profiles.
* __Nix__: Change PHP versions for aliased profiles. (`old`: php80; `min`: php81, `dfl`: php83, `max`: php84, `edge`: php85)

### v25.04.0 => v25.07.0

Between mid-May and early July 2025, changes were more aggressive than usual.
This included several breaking changes (generally relating to older tools and
flags).  They shouldn't affect most current users, but we present them for
completeness.

* `civi-download-tools`: Drop support for `hub` ([#941](https://github.com/civicrm/civicrm-buildkit/pull/941)) and `joomlatools-console` ([#940](https://github.com/civicrm/civicrm-buildkit/pull/940))
* `civi-download-tools`: Drop support for the `--full` option ([#936](https://github.com/civicrm/civicrm-buildkit/pull/936))
* `civibuild`: Drop ancient aliases pegged to CiviCRM 4.x (e.g `d43` and `wp46`) ([#969](https://github.com/civicrm/civicrm-buildkit/pull/969))
* `civibuild`: When there is no `--url` and no `URL_TEMPLATE`, make a more plausible guess. (`*.test` => `*.civi.bid`) ([#970](https://github.com/civicrm/civicrm-buildkit/pull/970))
* `composer.json`: Drop support for PHP 7.2. Drop unused `paratest`. ([#944](https://github.com/civicrm/civicrm-buildkit/pull/944))
* `bin/securify`: Drop old script. (Deprecated circa 2019.)
* __Nix__: Drop ancient packages `php71`, `php72`, `mysql56`, `mariadb105` ([#926](https://github.com/civicrm/civicrm-buildkit/pull/926))
* __Nix__: Drop PHP's `imap` PECL ([#934](https://github.com/civicrm/civicrm-buildkit/pull/934))
* __Nix__: Change default domain-suffix in civibuild (`*.nip.io` => `*.civi.bid`) ([#954](https://github.com/civicrm/civicrm-buildkit/pull/954))
* __Vagrant__: Drop all support ([#937](https://github.com/civicrm/civicrm-buildkit/pull/937))

Additionally, several scripts have moved to their own folders. This should
not affect ordinary CLI usage for `buildkit/bin/`. However, it could affect
some overrides, customizations, forks, etc. This includes:

| From | To | See also |
| -- | -- | -- |
| `src/pogo/bknix-ci-cleanup.php`    | `tools/bknix-ci-cleanup/`     | [#948](https://github.com/civicrm/civicrm-buildkit/pull/948) |
| `src/pogo/civicredits.php`         | `tools/civicredits/`          | [#948](https://github.com/civicrm/civicrm-buildkit/pull/948) |
| `src/pogo/fetch-universe.php`      | `tools/fetch-universe/`       | [#948](https://github.com/civicrm/civicrm-buildkit/pull/948) |
| `src/pogo/find-stale-builds.php`   | `tools/find-stale-builds/`    | [#948](https://github.com/civicrm/civicrm-buildkit/pull/948) |
| `src/pogo/forkify.php`             | `tools/forkify/`              | [#948](https://github.com/civicrm/civicrm-buildkit/pull/948) |
| `src/pogo/import-rn.php`           | `tools/import-rn/`            | [#948](https://github.com/civicrm/civicrm-buildkit/pull/948) |
| `src/pogo/zipdiff.php`             | `tools/zipdiff/`              | [#948](https://github.com/civicrm/civicrm-buildkit/pull/948) |
| `src/releaser.php`                 | `tools/releaser/`             | [#956](https://github.com/civicrm/civicrm-buildkit/pull/956) |
| `extern/phpunit-xml-cleanup.php`   | `tools/phpunit-xml-cleanup/`  | [#951](https://github.com/civicrm/civicrm-buildkit/pull/951) |
| `phars.json`: `civici`             | `tools/civici/`               | [#953](https://github.com/civicrm/civicrm-buildkit/pull/953) |

### v14.05.0 => v14.06.0

In version v14.05 (and earlier), each build included two databases: one CMS
database and one Civi database.  If you ran unit-tests in v14.05, the tests
would reset the Civi database -- which was problematic if you like to alternate
rapidly between unit-testing and manual testing (because any manual DB changes
are lost).

v14.06 addresses this by provisioning a third database for testing.  This
requires some changes &mdash; eg creating the database, saving the metadata (eg
"build/drupal-demo.sh"), and updating configs files (eg
"build/drupal-demo/sites/all/modules/civicrm/tests/phpunit/CiviTest/civicrm.settings.dist.php").
You can fix all of this by reinstalling the build (which will recreate all
databases and config files).  If the build is named "drupal-demo", then simply
run:

```bash
civibuild reinstall drupal-demo
```
