# Style Guide

## Title

* Typical Formula: `[Subsystem] - [Vulnerability Type] [in Feature]`
* Typical Examples:
    * APIv3 - SQLI in RLIKE Operator
    * CiviContribute - Access Bypass in Edit Payment Form
    * CiviEvent - Session Overwrite via Confirmation Screen
    * CiviMember - Access Bypass in Delete Action
    * CiviReport - SQLI in Multiple Filters
    * Legacy Custom Searches - SQLI in Multiple Searches
    * SMS - Local File Inclusion via Webhook
    * Standalone - MFA Bypass for REST Login
* Acceptable Variant Examples
    * Backend Record Stealing (*general problem affecting multiple subsystems*)
    * Zapier - Multiple Vulnerabilities (*several problems in same subsystem*)
* For contributed extensions, the "Subsystem" is the casual name of the extension.
* One-line of text (e.g. 4-15 words).
* Use title-case. (Capitalize non-trivial words)
* May use abbreviations (see "Abbreviations" below).

## Description

* If the issue is familiar/formulaic and requires no special intervention, then keep it short and simple.
* If the issue is unusual, then you can give more explanation.
* Help _sysadmins_ and _users_ determine if the issue is relevant o them.
* If the fix for this issue involves a breaking-change, then it may require some action by _sysadmins_ or _users_ or _developers_. This is when you it needs more description.
* In general, we are not trying to publish exploit instructions. The description needn't be evasive -- but it also doesn't need to point directly at the exploit.
* If an abbreviation is used, it should be expanded for first use. ("The widget is vulnerable to Cross-Site Request Forgery (CSRF)...")
* If referring to a specific artifact (such as the "Edit Payment Processor" screen), then provide typographic indicators (double-quotes, italics, bold, or similar).
* Try to limit the _grammatical complexity_ or the _reading-level_ of the sentences. (Prepositions and subclauses are fine in moderation, but a sentence with several prepositions and subclauses can become overwhelming.)
* If the advisory speaks to multiple/distinct issues, then each subissue should have its own bullet-point or paragraph.

## Solutions

* The first solution should be to upgrade.
* If there are multiple parts of the solution, clearly indicate if these are __alternative steps__ or __combined steps__.

## Credits

* __Workflow, Draft Advisory__: Add the _reporter(s)_ from the beginning.
* __Workflow, Published Advisory__: Add the _developers/reviewers_ when the advisory is published. (The list can be built from Gitlab, and it may continue changing up until the moment of publication.)
* __Formatting__: List contributors with full name (and optional organization).
* __Ordering__: List contributors alphabetically (by full name)

## Abbreviations

* `SQLI`: SQL Injection
* `XSS`: Cross-Site Scripting
* `CSRF`: Cross-Site Request Forgery
