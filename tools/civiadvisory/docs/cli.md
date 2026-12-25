## Command: `civiadvisory draft`

Prepare a new draft advisory by running this command:

```bash
civiadvisory draft [-v]
```

To determine how to name your advisory (and what fields to include), the command will examine your `.git` project. It looks for a flag-file:

|  | Core Repo | Contributed Repo |
| -- | -- | -- |
| **Flag File** | `Civi.php` (`civicrm-core`), <br>`civicrm.config.php.drupal` (`civicrm-drupal`), <br/> `civicrm.config.php.backdrop` (`civicrm-backdrop`), <br/> `script.civicrm.php` (`civicrm-joomla`), <br/> `wp-cli/wp-cli-civicrm.php` (`civicrm-wordpress`), <br/> `VERSIONS.php` (`civicrm-packages`) | `info.xml` |
| **Advisory Naming** | `CIVI-SA-YYYY-XXX-XXX` | `CIVI-CONTRIB-YYYY-XXX-XXX` |
| **Advisory Schema** | `civi-sa-draft` | `civi-contrib-draft` |

The command generates an ID (based on the naming convention) and begins setting common fields:

| Field | Action | Comment
| -- | -- | --
| `schema`      | Prepopulate | Either `civi-sa-draft` or `civi-contrib-draft`
| `id`          | Prepopulate | Combine prefix, year, and random letters.
| `repo` <br/> (for `civi-sa-draft`) | Prepopulate | `civicrm-core`, `civicrm-packages`, or similar
| `extensionKey` <br/> (for `civi-contrib-draft`) |  Prepopulate | Based on `info.xml`
| `extensionTitle` <br/> (for `civi-contrib-draft`) |  Prepopulate | Based on `info.xml`
| `credits` | Prompt or default | For interactive users, prompt for the _reporter_ credit.<br/> For scripts, default to `FIXME Reporter Name (Organization)`.
| `vulnerabilities` | Prompt or default | For interactive users, select from valid categories.<br/> For scripts, default to `["FIXME"]`.
| `title` | Prompt or default | For interactive users, prompt.<br/> For scripts, default to `FIXME`.
| `securityAnalysis` | Prompt or default | For interactive users, prompt for each structured criteria in [Drupal convention](https://classic.drupal.org/node/551958).<br/> For scripts, default to `AC:?/A:?/CI:?/II:?/E:?/TD:?`.
| `securityRisk` | Prepopulate | Calculate based on `securityAnalysis`.<br/> If unavailable, default to `*`.

The command finally creates a Markdown file (`{$project}/.security/{$id}.md`) with the appropriate fields.

When you review the file, you will find some fields with `FIXME` placeholders and instructions. In particular, the `# Description` is open-ended,
and it is easier to edit in your favorite text editor.

## Command: `civiadvisory validate`

Validate that the files satisfy the expected schema.

```bash
civiadvisory validate [-v] [--out=table,json,checkstyle-xml] [FILES...]
```

General rules:

* If `[FILES...]` is empty, then check all files in `.security/*.md`
* The exit code indicates success (`0`), validation-error (`2`), or general processing error (`1`).

By default, validation errors are printed as an ASCII table:

```
| severity | file                                   | line       | error
| -------- | -------------------------------------- | ---------- | -----------
| error    | .security/CIVI-CONTRIB-2026-ABC-123.md | 10         | title-empty
| error    | .security/CIVI-CONTRIB-2026-ABC-123.md | 12         | startVersion-malformed
| error    | .security/CIVI-CONTRIB-2026-456-DEF.md | 0          | document-parse
```

Here are some possible validation errors:

| Error Code | Comments |
| -- | -- |
| `document-parse` | Ensure that document is parseable. This would indicate major syntax error.
| `document-roundtrip` | Ensure that document is re-saveable. (No different from original document, modulo trailing whitespace.)
| `id-malformed` | Should be `CIVI-SA-YYYY-XXX-XXX` or `CIVI-CONTRIB-YYYY-XXX-XXX`.
| `{field}-empty` | Ensure that required fields are set.
| `{field}-malformed` | Ensure that enums and version-expressions are well-formed.
| `{field}-fixme` | Check for common placeholders like "FIXME"
| `securityAnalysis-drupal-malformed` | Ensure that the subfields are well-formed.
| `securityRisk-mismatched` | `securityRisk` must be either `*`, or it must agree with the `securityAnalysis` scoring.

> __FIXME__: Decide if we really care about Checkstyle XML. We might, and it's a well-known model that we  use elsewhere. So our internal validator should be consistent with it. But I don't know if we'll actually use it...

## Command: `civiadvisory publish`

Convert from draft format to final format.

```bash
civiadvisory publish [-v] [--fix=<VERSION,VERSION...>] [--date=<DATE>] [-L|--latest] [FILES...]
```

General rules:

* If `[FILES...]` is empty, then use `glob(".security/*.md")`.
* Only process drafts (`schema==civi-*-draft`). Skip previously published files (`schema==civi-*-publish`).
* All drafts must pass `civi-*-draft` validation.
* Verify that the draft `id` does not conflict with a past publication. (Cross reference with `HEAD https://civicrm.org/advisory/{id}` and follow up to 3 redirects. Check for HTTP 200, 403, or 404. Do not cache.)
* If `--fix` is not specified, then prompt user (or fail for non-interactive usage).
* If `--date` is unspecified, then use current date.
* If we do not have a Gitlab API key, then delegate to `civiadvisory auth`.
* Collect history of Git, Gitlab-MR (discussion), and Gitlab-Issue (discussion). (*Abide caching conventions.*)
* Prepare updated documents:
    * Change `schema` from `civi-*-draft` to `civi-*-publish`.
    * Insert the `publicationDate`.
    * Compute and insert the `fixVersion`. We will map the `--fix` arg to a Composer-style constraint.
        * The highest item in `--fix` is the final fix. This will use operator `>=`.
        * Any other items in `--fix` are backports. These will use operator `~`.
        * Combine with logical `OR`.
        * Ex: `--fix=6.22.3` becomes `>= 6.22.3`
        * Ex: `--fix=6.16.11+esr,6.20.5,6.21.1` becomes `~6.16.11+esr || ~6.20.5 || >= 6.21.1`
    * Fill-in `securityRisk` if missing or `*`. (Examine `securityAnalysis` and calculate risk level.)
    * Fill-in `internalReferences` (Gitlab-MR's and Gitlab-Issues).
    * Merge-in additional `credits` (based on Git, Gitlab-MR, Gitlab-Issue). Sort credits alphabetically.
* Check that the updates pass validation.
* Save all updated files after all validations have passed.

## Command: `civiadvisory export`

Convert from published artifacts to other formats.

```bash
civiadvisory export [-v] --to=<PATH> [FILES...]
```

General rules:

* If `[FILES...]` is empty, then export all files in `.security/*.md`
* Create files based on these patterns:

    | File Pattern | Description
    | -- | --
    | `{toPath}/index.json`               | General list of advisory IDs and full JSON.
    | `{toPath}/drupal.php`               | Executable script to import nodes on civicrm.org's Drupal. Similar to `examples/drupal/advisories.php`.
    | `{toPath}/extension-advisories.php` | PHP data-export. Similar to `examples/pingback/extension-advisories.php`. (NOTE: Update civicrm-pingback to accept new `startVersion` and `fixVersion` syntax.)

Specific mapping notes:

* Historically, `field_sa_affected_versions` and `field_sa_fixed_versions` were English style phrases (eg "CiviCRM v6.21.0 and later"). Going forward, these can pass-through composer-style expressions from `startVersion` and `fixVersion` (eg ">=6.21.0").
* The exporter *may* strip HTML comments from Markdown blobs, if thhere is a simple+correct implementation.

## Command: `civiadvisory inspect`

Parse the Markdown document and print the internal array/JSON variant.

```bash
civiadvisory inspect [-v] <FILE>
```

## Command: `civiadvisory auth`

Some subcommands require authenticating to a remote API. In particular, `civiadvisory publish` scans the security
discussions in `https://lab.civicrm.org`. This requires an API key.

Use this command to setup the API key:

```bash
civiadvisory auth [-v]
```

The command should provide link/guidance for getting a key on `https://lab.civicrm.org` (*Gitlab*).
