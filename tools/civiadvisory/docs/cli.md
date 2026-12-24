## Subcommand: Draft

Prepare a new, draft advisory. Assign random ID and put the advisory in `.security/`

```bash
civiadvisory draft
```

Before creating an advisory, we determine what kind of project we are in:

* Check the current directory (or ancestors) for root of current git checkout. (Look for `.git/` folder).
* Look in that folder for common flag files:

    | Flag File | Indicates | Naming Convention
    | -- | -- | -- |
    | `info.xml` | Contributed extension | `CIVI-CONTRIB-YYYY-XXX-XXX` (`civi-contrib-draft`) |
    | `Civi.php`, `civicrm.module`, `script.civicrm.php`, `wp-cli/wp-cli-civicrm.php`, `VERSIONS.php` | Core | `CIVI-SA-YYYY-XXX-XXX` (`civi-sa-draft`)
    | _Otherwise_ | _Unknown_ | _Prompt user_

The command creates a Markdown template based on the corresponding schema (`civi-sa-draft` or `civi-contrib-draft`).
It will begin filling in some basic parts of the template:

| Field | Action | Comment
| -- | -- | --
| `schema`      | Prepopulate | Based on project-identification (above).
| `id`          | Prepopulate | Based on project-identification. Use prefix, year, and random letters.
| `repo` (`civi-sa-draft`) | Prepopulate | Based on project-identification.
| `extensionKey` (`civi-contrib-draft`) |  Prepopulate | Based on project-identification (info.xml).
| `extensionTitle` (`civi-contrib-draft`) |  Prepopulate | Based on project-identification (info.xml).
| `title` | Prompt or fallback | For interactive users, prompt. Fallback to `FIXME-Title`.
| `securityAnalysis` | Prompt or fallback | For interactive users, prompt for each structured criterion in [Drupal convention](https://classic.drupal.org/node/551958). Fallback to `AC:?/A:?/CI:?/II:?/E:?/TD:?`.
| `credits` | Prompt or fallback | For interactive users, prompt. Fallback to `FIXME-Reporter`.

## Subcommand: Validate

Validate that the files satisfy the expected schema.

```bash
civiadvisory validate [--out=table,checkstyle-xml] [--overwrite] [FILES...]
```

General rules:

* If `[FILES...]` is empty, then check all files in `.security/*.md`
* If `--overwrite` is specified, then ignore pre-existing advisories with matching IDs.
* The exit code indicates success (`0`), validation-error (`2`), or general processing error (`1`).

By default, validation errors are printed as an ASCII table:

```
| severity | file                              | line       | error
| -------- | --------------------------------- | ---------- | -----------
| error    | .security/CIVI-CONTRIB-2026-ABC-123.md | 10         | title-empty
| error    | .security/CIVI-CONTRIB-2026-ABC-123.md | 12         | startVersions-malformed
| error    | .security/CIVI-CONTRIB-2026-456-DEF.md | 0          | document-parse
```

> __FIXME__: Decide if we really care about Checkstyle XML. We might, and it's a well-known model that we  use elsewhere. So our internal validator should be consistent with it. But I don't know if we'll actually use it...

Here are some possible validation errors:

* `document-parse`: Ensure that document is parseable. This would indicate major syntax error.
* `document-roundtrip`: Ensure that document is re-saveable. (No different from original document, modulo trailing whitespace.)
* `id-malformed`: Should be `CIVI-SA-YYYY-XXX-XXX` or `CIVI-CONTRIB-YYYY-XXX-XXX`.
* `id-conflicted`: Ensure that `id` is unique. (No pre-existing published advisory.)
    * Cross reference with `HEAD https://civicrm.org/advisory/{id}`.
    * Disregard if `--overwrite` is specified.
* `{field}-empty`: Ensure that required fields are set.
* `{field}-malformed`: Ensure that enums and version-expressions are well-formed.
* `securityAnalysis-drupal-malformed`: Ensure that the subfields are well-formed.

## Subcommand: Publish

Convert from draft format to final format.

```bash
civiadvisory publish --fix=<VERSIONS...> [--date=<DATE>] [--overwrite] [FILES...]
```

General rules:

* Must pass validation.
* Must give at least one `--fix` version. (May give multiple as comma-separated list.)
* If `--date` is unspecified, then use current date.
* If `[FILES...]` is empty, then process all files in `.security/*.md`.
* Skip previously published files (`schema==civi-*-publish`). Only process drafts (`schema==civi-*-draft`).
* Collect history of Git, Gitlab-MR (discussion), and Gitlab-Issue (discussion)
* Make the following alterations to the *.md file:
    * Change `schema` from `civi-*-draft` to `civi-*-publish`.
    * Insert the `fixVersions` and `publicationDate`.
    * Synthesize the `startVersions` and `fixVersions`. Produce the `affectVersions`.
    * Fill-in `internal_references` (Gitlab-MR's and Gitlab-Issues).
    * Merge-in additional `credits` (based on Git, Gitlab-MR, Gitlab-Issue).

## Subcommand: Export

Convert from published artifacts to other formats.

```bash
civiadvisory export --to=<PATH> [FILES...]
```

General rules:

* If `[FILES...]` is empty, then export all files in `.security/*.md`
* Create files based on these patterns:

    | File Pattern | Description
    | -- | -- | --
    | `{toPath}/index.json`               | General list of advisory IDs and full JSON.
    | `{toPath}/drupal.php`               | Executable script to import nodes on civicrm.org's Drupal. Similar to `examples/drupal/advisories.php`.
    | `{toPath}/extension-advisories.php` | PHP data-export. Similar to `examples/pingback/extension-advisories.php`. (NOTE: The schema is mostly the same,  but some field names have shifted, eg `fixVersion` vs `fixVersions`. In this repo, we will use more accurate names like `fixVersions`. In the future, we may update pingback repo to match.)

## Subcommand: Inspect

Parse the Markdown document and print the internal array/JSON variant.

```bash
civiadvisory inspect <FILE>
```
