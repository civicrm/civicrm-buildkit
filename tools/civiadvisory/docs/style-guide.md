# Style Guide

## Disclosure

An advisory is public. Attackers read it on the same day as sysadmins, and many sites will not have upgraded yet. Help sysadmins
decide _whether and how urgently to act_, without explaining _how to exploit the problem_. Be purposefully vague about the cause.

| Include                                                      | Leave out                                           |
| ------------------------------------------------------------ | --------------------------------------------------- |
| The affected subsystem and platform                          | The root cause, or how the faulty logic behaves     |
| The general type of vulnerability                            | The steps or inputs which trigger it                |
| The impact, and who could cause it (e.g. anonymous visitors) | Names of functions or parameters                    |
| Which sites are affected, in broad terms                     | Details which help attackers more than sysadmins    |
| Mitigations which help sysadmins more than attackers         | An explanation of why a mitigation works            |
| Any action needed after upgrading                            | The reason for that action, if it reveals the cause |

For example:

* __Too specific__: "The `sort` parameter of the "Find Widgets" screen is not escaped, so a visitor can add SQL to the URL."
* __Better__: "The "Find Widgets" screen is vulnerable to SQL injection (SQLI). Exploiting this requires permission to view widgets."

Before you submit, read the title, description, and solutions together. Could a reader work out the exploit from the text alone?
If so, then remove detail. Put the full technical explanation in the private issue or merge-request.

Commit messages, branch names, and merge-request titles also become public with the release, so take the same care with them. (By
default, Gitlab copies the branch name and merge-request title into the merge commit.)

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
* Name the affected area, not the cause. (See "Disclosure" above.)
* Use title-case. (Capitalize non-trivial words)
* May use abbreviations (see "Abbreviations" below).

## Description

* If the issue is familiar/formulaic and requires no special intervention, then keep it short and simple.
* If the issue is unusual, then you can give more explanation of its _impact_ or of the _action required_ (but not of its cause).
* Help _sysadmins_ and _users_ determine if the issue is relevant o them.
* If the fix for this issue involves a breaking-change, then it may require some action by _sysadmins_ or _users_ or _developers_. This is when you it needs more description.
* Do not explain how to exploit the issue. Be purposefully vague about its cause. (See "Disclosure" above.)
* If an abbreviation is used, it should be expanded for first use. ("The widget is vulnerable to Cross-Site Request Forgery (CSRF)...")
* If referring to a specific artifact (such as the "Edit Payment Processor" screen), then provide typographic indicators (double-quotes, italics, bold, or similar).
* Try to limit the _grammatical complexity_ or the _reading-level_ of the sentences. (Prepositions and subclauses are fine in moderation, but a sentence with several prepositions and subclauses can become overwhelming.)
* If the advisory speaks to multiple/distinct issues, then each subissue should have its own bullet-point or paragraph.

## Solutions

* The first solution should be to upgrade.
* Only include a mitigation if it will benefit sysadmins more than attackers.
    * __Usually include__: A simple step which protects the site until it can be upgraded, even if it hints at the affected area. (Ex: "Do not use setting X", "Disable extension Y", or "Block access to route Z")
    * __Usually omit__: A step which only makes sense if you explain the exploit, or which few sysadmins could apply.
    * State what to do, but not why it works. If in doubt, ask the reviewers.
* If upgrading does not fully resolve the issue (for example, if sysadmins should also review their data or permissions), then say so. You do not need to explain why.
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
