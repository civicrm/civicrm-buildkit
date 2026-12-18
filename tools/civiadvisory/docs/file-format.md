# File Format

## General Shape

Advisories are stored and processed as Markdown files. These are not free-form Markdown. They follow particular conventions.

* YAML front-matter is used for tracking short fields (like `id` and `title`) as well highly-structured expressions (like version-lists or version-constraints).
* Longer sections of text (such as `description`, `solutions`, and `credits`) are identified with Markdown headings.

For example, an incomplete draft might look like:

```
---
schema: civi-sa-draft-v1
id: CIVI-SA-2026-123
title: SQLI in Widget
startVersions: ["6.9.5", "7.1.0"]
---
# Description

The `Widget` is vulnerable to SQL injection. Exploiting this requires access to the widget administration screens (`civicrm/admin/widget`).

The problem was introduced by updates in v6.9.5 and v7.1.0. <!-- FIXME: Are we sure it was introduced in both? -->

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
  "schema": "civi-sa-draft-v1",
  "id": "CIVI-SA-2026-123",
  "title": "SQLI in Widget",
  "description": "The `widget` is vulnerable...<!-- FIXME: Are we sure it was introduced in both? -->\n",
  "solutions": "Any ONE of the following\n\n...to `civicrm/admin/widget` route\n"
}
```

## Schema ID

We track advisories for different kinds of projects (e.g. CiviCRM core vs contributed-extensions), and we revise the data as 
the security issue progresses (e.g. draft advisory and published advisory).

Each situation calls for a different mix of fields. The schema is identified by a string:

* `civi-contrib-draft-v1`
* `civi-contrib-publish-v1`
* `civi-sa-draft-v1`
* `civi-sa-publish-v1`

## Fields

| Schema           | Field             |  Description |
| ---------------- | ----------------- | -----------------------
| `*`              | `schema`          | Identify the schema of the document
| `civi-contrib-*` | `extensionKey`    | Copy from `info.xml`.
| `civi-contrib-*` | `extensionTitle`  | Copy from `info.xml`.
| `civi-sa-*`      | `subsystem`       | If the problem occurs within a distinct part of core, then identify it. Ex: "APIv4", "CiviEvent", "Form Builder", or "Search Kit"
| `*`              | `title`           | Brief title. See style-guide.
| `*`              | `description`     | Markdown text. See style-guide.
| `*`              | `solutions`       | Markdown text. See style-guide.
| `*`              | `credits`         | Markdown bullet-list. See style-guide.
| `civi-*-draft`   | `startVersions`   | List of versions which introduced the problem. This is usually one version, but it may be multiple if you maintain concurrent lines of patch-updates.  Ex: `["1.5.12","1.6.3"]` If unknown, leave blank to imply _all_ old versions.
| `civi-*-publish` | `affectVersions`  | List of version-constraints to identify affected versions. Ex: `[["BETWEEN","1.5.12","1.5.19"],["BETWEEN","1.6.3","1.6.9"]]`
| `civi-*-publish` | `fixVersions`     | List of versions which specifically introduced the fix. This is usually one version, but  it may be multiple if you maintain concurrent lines of patch-updates. Ex: `["1.5.20", "1.6.10"]`
| `civi-*-publish` | `publicationDate` | Date in `YYYY-MM-DD` format.
