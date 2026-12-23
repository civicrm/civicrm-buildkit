# File Format

## General Shape

Advisories are stored and processed as Markdown files. These are not free-form Markdown. They follow particular conventions.

* YAML front-matter is used for tracking short fields (like `id` and `title`) as well highly-structured expressions (like version-lists or version-constraints).
* Longer sections of text (such as `description`, `solutions`, and `credits`) are identified with Markdown headings.

For example, an incomplete draft might look like:

```
---
schema: civi-sa-draft
id: CIVI-SA-2026-123
title: SQLI in Widget
startVersions: ["6.9.5", "7.1.0"]
---
# Description

The `Widget` is vulnerable to SQL injection. Exploiting this requires access to the widget administration screens (`civicrm/admin/widget`).

The problem was introduced by updates in v6.9.5 and v7.1.0. <!-- Question to self: Are we sure this vulnerability was introduced in both? -->

# Solutions

Any ONE of the following:

* Upgrade to fixed version
* Temporarily revoke permission `edit widgets` for non-admins
* Temporarily block access to `civicrm/admin/widget` route
```

By parsing the front-matter and splitting the headings, you can produce a tree (similar to JSON or PHP arrays). This is is the internal, logical
model of a document.

```json
{
  "schema": "civi-sa-draft",
  "id": "CIVI-SA-2026-123",
  "title": "SQLI in Widget",
  "description": "The `widget` is vulnerable... was introduced in both? -->\n",
  "solutions": "Any ONE of the following\n\n...to `civicrm/admin/widget` route\n"
}
```

## Schema ID

We track advisories for different kinds of projects (e.g. CiviCRM core vs contributed-extensions), and we revise the data as
the security issue progresses (e.g. draft advisory and published advisory).

Each situation calls for a different mix of fields. The schema is identified by a string:

* `civi-contrib-draft`
* `civi-contrib-publish`
* `civi-sa-draft`
* `civi-sa-publish`

## Fields

| Schema           | Field                    | Type          |  Description |
| ---------------- | ------------------------ | ------------- |-----------------------
| `*`              | `schema`                 | `Text`          | Identify the schema of the document
| `*`              | `id`                     | `Text`          | String like `CIVI-SA-YYYY-XXX-XXX` or `CIVI-CONTRIB-YYYY-XXX-XXX`. (Each `X` is one of: `23456789CFGHJMPQRVWX`) (FIXME: This is uppercase version of GHSA alphabet. But we're uppercase. Maybe swap some letters for distinctiveness, like `C<=>A` or `C<=>L`.)
| `civi-contrib-*` | `extensionKey`           | `Text`          | Copy from `info.xml`.
| `civi-contrib-*` | `extensionTitle`         | `Text`          | Copy from `info.xml`.
| `civi-sa-*`      | `repo`                   | `Enum`          | One of: `civicrm-core`, `civicrm-packages`, `civicrm-backdrop`, `civicrm-drupal`, `civicrm-drupal-8`, `civicrm-joomla`, `civicrm-wordpress`
| `civi-sa-*`      | `subsystem`              | `Text`          | If the problem occurs within a distinct part of core, then identify it. Ex: "APIv4", "CiviEvent", "Form Builder", or "Search Kit"
| `*`              | `vulnerabilities`        | `List[Enum]`    | Any of: "Access Bypass", "Arbitrary PHP Code Execution", 'Cross Site Request Forgery", "cross Site Scripting", "Infomration Disclosure", "Open Redirect", "Other", "SQL Injection"
| `*`              | `securityAnalysis`       | `Object`        | Structured break-down of the severity of security problem. Key indicates the type of analysis. (Currently, "drupal" guidelines derived from NISTIR 7864.) Ex: `{drupal: "AC:Basic/A:None/CI:All/II:All/E:Proof/TD:All"}`
| `*`              | `securityRisk`           | `Enum`          | Computed from `securityAnalysis`. One of: "Not Critical", "Less Critical", "Moderately Critical", "Critical", Highly Critical"
| `*`              | `title`                  | `Text`          | Brief title. See style-guide.
| `*`              | `description`            | `Markdown`      | See style-guide.
| `*`              | `solutions`              | `Markdown`      | See style-guide.
| `*`              | `credits`                | `Markdown-List` | See style-guide.
| `*`              | `cve`                    | `Text`          | (Optional) CVE tracking number
| `*`              | `references`             | `List[Text]`    | (Optional) List of third-party identifiers that correspond to this advisory
| `civi-*-publish` | `internal_references`    | `List[Text]`    | List of internal identifiers (MRs/Issues) that correspond to this advisory
| `civi-*-draft`   | `startVersions`          | `List[Version]` | List of versions which introduced the problem. This is usually one version, but it may be multiple if you maintain concurrent lines of patch-updates.  Ex: `["1.5.12","1.6.3"]` If unknown, leave blank to imply _all_ old versions.
| `civi-*-publish` | `affectVersions`         | `Mixed`         | List of version-constraints to identify affected versions. Affected if ANY ONE item matches. Operators are `BETWEEN`, `<`, `<=`, `>`, `>=`. Ex: `[["BETWEEN","1.5.12","1.5.19"],["BETWEEN","1.6.3","1.6.9"]]` or `[["<", "1.2.3"]]`
| `civi-*-publish` | `fixVersions`            | `List[Version]` | List of versions which specifically introduced the fix. This is usually one version, but  it may be multiple if you maintain concurrent lines of patch-updates. Ex: `["1.5.20", "1.6.10"]`
| `civi-*-publish` | `publicationDate`        | `Text`          | Date in `YYYY-MM-DD` format.

## Meta Discussion

Undecided about whether schema IDs should be versioned. (`civi-contrib-draft` vs `civi-contrib-draft-v1`)

Tempted to ignore certain fields for now, with an option to revisit them later:

* `references`: It feels like we haven't used this as much in the past year. Maybe because AI-tooling has affected auditor ecosystem?
* `internal_references`: Doing this during the draft stage would be sorta circular. (You don't know MR# until after you make the MR.)
   At the publish stage, you could check the git-logs and extract that info. But then again, if you want to track-back from the advisory
   to earlier records, you can do `git log THIS_ADVISORY.md` yourself.
