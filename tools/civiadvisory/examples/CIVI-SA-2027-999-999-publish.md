---
schema: civi-sa-publish
id: CIVI-SA-2027-999-999
repo: civicrm-core
title: SMS - Local File Inclusion
vulnerabilities: ["Arbitrary PHP Code Execution"]
startVersion: ">= 6.12.alpha1"
fixVersion: "~6.16.11+esr || ~6.20.5 || >= 6.21.1"
publicationDate: 2027-01-02
securityRisk: Highly Critical
securityAnalysis:
  drupal: "AC:Basic/A:None/CI:All/II:All/E:Proof/TD:All"
references: ["CIVI-SA-2026-93", "CWE-98"]
---

# Description

Anonymous users can include pre-existing PHP files.

# Solutions

Upgrade to a fixed version of CiviCRM

If you cannot upgrade, and if you do not use CiviSMS, then you may apply ONE of these mitigations:

* Delete the file `CRM/SMS/Page/Callback.php` (it will be restored when you next upgrade)
* Configure HTTP server or proxy to block routes like `civicrm/sms/callback` (including subpaths and ugly-URL variations).

# Credits

(_Alphabetically_)

* Benjamin W
* Coleman Watts (CiviCRM)
* David Hayes (Blackbrick Software)
* Kevin Cristiano (Tadpole Collective)
* Luke Stewart (Fuzion)
* Patrick Figel (Greenpeace Central and Eastern Europe)
* Seamus Lee (JMA Consulting)
* Tim Otten (CiviCRM)
