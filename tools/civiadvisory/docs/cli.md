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
    | `info.xml` | Contributed extension | `CIVI-CONTRIB-YYYY-XXX-XXX` (`civi-contrib-draft`) |
    | `Civi.php`, `civicrm.module`, `script.civicrm.php`, `wp-cli/wp-cli-civicrm.php`, `VERSIONS.php` | Core | `CIVI-SA-YYYY-XXX-XXX` (`civi-sa-draft`)
    | _Otherwise_ | _Unknown_ | _Prompt user_

The command creates a Markdown file with corresponding schema (`civi-sa-draft` or `civi-contrib-draft`). Specifically:

* Prepare a template (with suitable fields)
* Prepopulate the `schema`, `id`, `extensionKey`, and/or `extensionTitle` (as applicable)
* If invoked interactively, ask about a few fields. These should be things that are viable when the issue is first received (without a finalized patch). In particular:
    * `title`
    * `securityAnalysis` (*structured questionnaire*)
    * `credits` (*for the reporter*)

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

> __FIXME__: Decide if we really care about Checkstyle XML. We might, and it's a well-known model that we  use elsewhere. So our internal validator should be consistent with it. But I don't know if we'll actually use it...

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
* Collect history of Git, Gitlab-MR (discussion), and Gitlab-Issue (discussion)
* Make the following alterations to the *.md file:
    * Change `schema` from `civi-*-draft-*` to `civi-*-publish-*`.
    * Insert the `fixVersions` and `publicationDate`.
    * Synthesize the `startVersions` and `fixVersions`. Produce the `affectVersions`.
    * Add/update `internal_references` to Gitlab-MR's and Gitlab-Issues.
    * Add/update `credits` based on Git, Gitlab-MR, Gitlab-Issue.

> __FIXME__: Decide where to output documents for Drupal Node API and the Pingback Alert.

## Subcommand: Inspect

Parse the Markdown document and print the internal array/JSON variant.

```bash
civiadvisory inspect <FILE>
```
