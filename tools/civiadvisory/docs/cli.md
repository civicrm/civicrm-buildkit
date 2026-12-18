## Subcommand: Draft

Prepare a new, draft advisory. Assign random ID and put the advisory in `.security/`

```bash
civiadvisory draft
```

Before creating an advisory, we determine what kind of project we are in:

* Check the current directory (or ancestors) for nearest `.git`.
* Look in the `.git` for common flag files:

| Flag File | Indicates | Naming Convention
| -- | -- | -- |
| `info.xml` | Contributed extension | `CIVI-CONTRIB-YYYY-XXX-XXX` (`civi-contrib-draft-v1`) |
| `Civi.php`, `civicrm.module`, `script.civicrm.php`, `wp-cli/wp-cli-civicrm.php`, `VERSIONS.php` | Core | `CIVI-SA-YYYY-XXX-XXX` (`civi-sa-draft-v1`)
| _Otherwise_ | _Unknown_ | _Prompt user_

The command generates a new identifier for the draft advisory.

It creates a Markdown file with corresponding schema (`civi-sa-draft-v1` or `civi-contrib-draft-v1`).

(*FIXME: Decide if we want an interactive questionnaire*)

## Subcommand: Validate

Validate that the files satisfy the expected schema.

```bash
civiadvisory validate [--out=table,checkstyle-xml] [FILES...]
```

General rules:

* If `[FILES...]` is empty, then check all files in `.security/*.md`
* The exit code indicates success (`0`), validation-error (`2`), or general processing error (`1`).

By default, validatione errors are printed as an ASCII table:

```
| severity | file                              | line       | error
| -------- | --------------------------------- | ---------- | -----------
| error    | .security/CIVI-CONTRIB-ABC-123.md | 10         | title-empty
| error    | .security/CIVI-CONTRIB-ABC-123.md | 12         | startVersions-malformed
| error    | .security/CIVI-CONTRIB-456-DEF.md | 0          | parse-exception
```

Alternatively, you may print the issues as Checkstyle XML.

## Subcommand: Publish

Convert from draft format to final format.

```bash
civiadvisory publish --fix=<VERSIONS...> [--date=<DATE>] [FILES...]
```

General rules:

* Must give at least one `--fix` version. (May give multiple as comma-separated list.)
* If `--date` is unspecified, then use current date.
* If `[FILES...]` is empty, then process all files in `.security/*.md`.
* Skip previously published files (`schema==civi-*-publish-*`). Only process drafts (`schema==civi-*-draft-*`).
* Make the following alterations to the *.md file:
    * Change `schema` from `civi-*-draft-*` to `civi-*-publish-*`.
    * Insert the `fixVersions` and `publicationDate`.
    * Synthesize the `startVersions` and `fixVersions`. Produce the `affectVersions`.

FIXME: Decide where to generate documents for Drupal Node API and the Pingback Alert.

## Subcommand: Inspect

Parse the Markdown document and print the internal array/JSON variant.

```bash
civiadvisory inspect <FILE>
```
