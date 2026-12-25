# Code Style

Guidelines for writing code in this project:

* Stack
    * Implement with PHP. Be compatible with PHP 8.1-8.6.
    * Use `symfony/console` for command-setup and I/O.
    * Use `guzzlehttp/guzzle` for HTTP requests.
    * Use `composer/semver` to parse or evaluate version-expressions.
    * TBD: Which (if any) libraries to assist with Markdown, YAML, front-matter
* Class modeling
    * Common singletons should be accessible in a top-level facade-class. For example:

        | Service | Example Call |
        | -- | -- |
        | Current Symfony `IO` | `CiviAdvisory::io()->title(...)` |
        | PSR-16 File Cache | `CiviAdvisory::cache()->get(...)` |

        You will find similar pattern in, eg, [here](https://raw.githubusercontent.com/civicrm/cv/refs/heads/master/lib/src/Cv.php) and [here](https://raw.githubusercontent.com/civicrm/cv/refs/heads/master/lib/src/Util/IOStack.php).

    * Each validation rule should be a distinct class.
    * Each schema definition should have a distinct class -- and should list the relevant validation-rules.
* Tests and examples
    * To facilitate unit-testing and education, provide an `examples/` folder with several `*.md` and `*.json` examples.
* Caching
    * Gitlab API calls for scanning issues/merge-requests should be cached.
    * If present, respect an env-var `CIVIADVISORY_CACHE_TTL` (seconds). Default to 20 minutes.
    * If `--latest` is specified on any command, then all cache-reads fail. Cache items should be refreshed.
* [XDG Compliance](https://specifications.freedesktop.org/basedir/latest/)
    * If storing data (such as cache-files or credentials), follow XDG guidelines. Thus:
    * Cache data: `${XDG_CACHE_HOME:-$HOME/.cache}/civiadvisory` (*on Windows, substitute HOME<=>USERPROFILE*)
    * Config data: `${XDG_CONFIG_HOME:-$HOME/.config}/civiadvisory` (*on Windows, substitute HOME<=>USERPROFILE*)
    * When auto-creating a folder, set permissions to `0700`.
