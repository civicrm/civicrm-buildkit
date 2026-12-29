---
schema: civi-contrib-publish
id: CIVI-CONTRIB-2027-999-999
extensionKey: org.example.widget
extensionTitle: Example Widget
title: Widget - SQL Injection
vulnerabilities: ["SQL Injection"]
startVersion: ">= 1.2.0"
fixVersion: "~1.4.8 || >= 1.5.3"
publicationDate: 2027-01-02
securityRisk: Highly Critical
securityAnalysis:
  drupal: "AC:Basic/A:None/CI:All/II:All/E:Proof/TD:All"
references: ["CWE-89"]
---

# Description

The `Widget` extension is vulnerable to SQL injection via an unvalidated query parameter on the public widget endpoint (`civicrm/widget/view`).

# Solutions

Upgrade to a fixed version of the `org.example.widget` extension.

If you cannot upgrade, you may apply ONE of these mitigations:

* Disable the `org.example.widget` extension.
* Configure your HTTP server or proxy to block routes like `civicrm/widget/view` (including subpaths and ugly-URL variations).

# Credits

(_Alphabetically_)

* Bilbo Baggins (Ring LLC)
* Mairon Aule (Tower Insights)
