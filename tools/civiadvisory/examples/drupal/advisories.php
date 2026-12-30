<?php
/**
 * Drupal Node deployment script for CiviCRM Security Advisories.
 *
 * Generated automatically by build-advisories for project "data/2026-12-02".
 *
 * Usage:
 *   drush scr advisories.php
 */

use Drupal\node\Entity\Node;

if (!class_exists('Drupal\\node\\Entity\\Node')) {
  echo "Error: This script must be executed within a Drupal environment (e.g. via 'drush scr advisories.php').\n";
  exit(1);
}

$advisories = array (
  0 => 
  array (
    'sa_id' => 'CIVI-SA-2026-82',
    'title' => 'CIVI-SA-2026-82: CiviContribute - Incomplete Fixes for Contribution Invoices and Afform File Uploads',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Coleman Watts (CiviCRM)',
      1 => 'Johannes Filter (civico GmbH)',
      2 => 'Seamus Lee (JMA Consulting)',
      3 => 'Erawat Chamanont (Compuco)',
      4 => 'Marcelo Correa (Compuco)',
    ),
    'field_internal_references' => '* [security/core#273](https://lab.civicrm.org/security/core/-/work_items/273)
* [security/core!416](https://lab.civicrm.org/security/core/-/merge_requests/416)
* [security/core!417](https://lab.civicrm.org/security/core/-/merge_requests/417)
* [security/core!423](https://lab.civicrm.org/security/core/-/merge_requests/423)
* [security/core!424](https://lab.civicrm.org/security/core/-/merge_requests/424)',
    'body' => 'The fixes for CIVI-SA-2026-80 (https://civicrm.org/advisory/civi-sa-2026-80) and CIVI-SA-2026-73 (https://civicrm.org/advisory/civi-sa-2026-73) were incomplete. Users with permission to view their own invoices could still download invoices belonging to other contacts, and file fields on related records in Form Builder (Afform) still accepted file IDs belonging to another contact\'s record.',
    'path' => 'advisory/civi-sa-2026-82',
    'uid' => 21288,
    'created' => 1796241682,
    'status' => 0,
  ),
  1 => 
  array (
    'sa_id' => 'CIVI-SA-2026-83',
    'title' => 'CIVI-SA-2026-83: Legacy Custom Searches - Ensure that ACLs are properly included in ContribSYBNT',
    'field_sa_risk' => 'Less Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Johannes Filter (civico GmbH)',
      1 => 'Seamus Lee (JMA Consulting)',
    ),
    'field_internal_references' => '* [security/core#268](https://lab.civicrm.org/security/core/-/work_items/268)
* [security/core!404](https://lab.civicrm.org/security/core/-/merge_requests/404)
* [security/core!425](https://lab.civicrm.org/security/core/-/merge_requests/425)
* [security/core!426](https://lab.civicrm.org/security/core/-/merge_requests/426)',
    'body' => 'In the legacy custom search "Contributions made in Year X and not Year Y", contact ACLs were applied too late, so actions run on all results, such as export, could include contacts the user was not permitted to view. This is similar to CIVI-SA-2026-61 (https://civicrm.org/advisory/civi-sa-2026-61).',
    'path' => 'advisory/civi-sa-2026-83',
    'uid' => 21288,
    'created' => 1796241683,
    'status' => 0,
  ),
  2 => 
  array (
    'sa_id' => 'CIVI-SA-2026-84',
    'title' => 'CIVI-SA-2026-84: Standalone - Standalone Login form leaked email addresses',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Coleman Watts (CiviCRM)',
      1 => 'Johannes Filter (civico GmbH)',
      2 => 'Seamus Lee (JMA Consulting)',
      3 => 'Daniel Wilson (Saltways)',
    ),
    'field_internal_references' => '* [security/core#275](https://lab.civicrm.org/security/core/-/work_items/275)
* [security/core!415](https://lab.civicrm.org/security/core/-/merge_requests/415)
* [security/core!429](https://lab.civicrm.org/security/core/-/merge_requests/429)
* [security/core!430](https://lab.civicrm.org/security/core/-/merge_requests/430)',
    'body' => 'In CiviCRM Standalone, the login form shown for a denied page still carried that page\'s settings, allowing unauthenticated visitors to read contact email addresses.',
    'path' => 'advisory/civi-sa-2026-84',
    'uid' => 21288,
    'created' => 1796241684,
    'status' => 0,
  ),
  3 => 
  array (
    'sa_id' => 'CIVI-SA-2026-85',
    'title' => 'CIVI-SA-2026-85: Search - SQLI in amount ranges, mailing job status and contribution filters',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'SQL Injection',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Johannes Filter (civico GmbH)',
      1 => 'Seamus Lee (JMA Consulting)',
    ),
    'field_internal_references' => '* [security/core#267](https://lab.civicrm.org/security/core/-/work_items/267)
* [security/core!403](https://lab.civicrm.org/security/core/-/merge_requests/403)
* [security/core!431](https://lab.civicrm.org/security/core/-/merge_requests/431)
* [security/core!432](https://lab.civicrm.org/security/core/-/merge_requests/432)',
    'body' => 'In CiviCRM core, user input was improperly escaped in queries handling amount ranges for events, contributions and pledges, the mailing job status and several contribution filters, leading to SQL injection for logged-in users with access to the respective component. This extends the fix for CIVI-SA-2026-59 (https://civicrm.org/advisory/civi-sa-2026-59) to further filters.',
    'path' => 'advisory/civi-sa-2026-85',
    'uid' => 21288,
    'created' => 1796241685,
    'status' => 0,
  ),
  4 => 
  array (
    'sa_id' => 'CIVI-SA-2026-86',
    'title' => 'CIVI-SA-2026-86: PCP - Access Bypass in Editing PCP Page',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Coleman Watts (CiviCRM)',
      1 => 'Johannes Filter (civico GmbH)',
      2 => 'Seamus Lee (JMA Consulting)',
      3 => 'EZO Labs Security',
    ),
    'field_internal_references' => '* [security/core#280](https://lab.civicrm.org/security/core/-/work_items/280)
* [security/core!414](https://lab.civicrm.org/security/core/-/merge_requests/414)
* [security/core!433](https://lab.civicrm.org/security/core/-/merge_requests/433)
* [security/core!434](https://lab.civicrm.org/security/core/-/merge_requests/434)',
    'body' => 'In CiviContribute, the edit form for Personal Campaign Pages did not verify ownership of the page, allowing visitors to change the title, text, goal and status of another person\'s fundraising page.',
    'path' => 'advisory/civi-sa-2026-86',
    'uid' => 21288,
    'created' => 1796241686,
    'status' => 0,
  ),
  5 => 
  array (
    'sa_id' => 'CIVI-SA-2026-87',
    'title' => 'CIVI-SA-2026-87: FormBuilder - Access Bypass in Viewing Submissions',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Coleman Watts (CiviCRM)',
      1 => 'Johannes Filter (civico GmbH)',
      2 => 'Seamus Lee (JMA Consulting)',
    ),
    'field_internal_references' => '* [security/core#263](https://lab.civicrm.org/security/core/-/work_items/263)
* [security/core!399](https://lab.civicrm.org/security/core/-/merge_requests/399)
* [security/core!435](https://lab.civicrm.org/security/core/-/merge_requests/435)
* [security/core!436](https://lab.civicrm.org/security/core/-/merge_requests/436)',
    'body' => 'In Form Builder (Afform), users with permission to manage their own forms could read submissions of all forms, including forms created by other users.',
    'path' => 'advisory/civi-sa-2026-87',
    'uid' => 21288,
    'created' => 1796241687,
    'status' => 0,
  ),
  6 => 
  array (
    'sa_id' => 'CIVI-SA-2026-88',
    'title' => 'CIVI-SA-2026-88: Search Tasks - Access Bypass in Contact Search Tasks',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Johannes Filter (civico GmbH)',
      1 => 'Seamus Lee (JMA Consulting)',
    ),
    'field_internal_references' => '* [security/core#260](https://lab.civicrm.org/security/core/-/work_items/260)
* [security/core!396](https://lab.civicrm.org/security/core/-/merge_requests/396)
* [security/core!437](https://lab.civicrm.org/security/core/-/merge_requests/437)
* [security/core!438](https://lab.civicrm.org/security/core/-/merge_requests/438)',
    'body' => 'In contact search, the actions for groups, tags, communication preferences and profile updates did not check edit permission on the selected contacts, allowing logged-in users with view-only access to modify those contacts. This extends the fix for CIVI-SA-2026-56 (https://civicrm.org/advisory/civi-sa-2026-56) from the delete action to the other actions.',
    'path' => 'advisory/civi-sa-2026-88',
    'uid' => 21288,
    'created' => 1796241688,
    'status' => 0,
  ),
  7 => 
  array (
    'sa_id' => 'CIVI-SA-2026-89',
    'title' => 'CIVI-SA-2026-89: Search Kit - Access Bypass in SearchDisplay.run',
    'field_sa_risk' => 'Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Johannes Filter (civico GmbH)',
      1 => 'Seamus Lee (JMA Consulting)',
    ),
    'field_internal_references' => '* [security/core#258](https://lab.civicrm.org/security/core/-/work_items/258)
* [security/core!394](https://lab.civicrm.org/security/core/-/merge_requests/394)
* [security/core!439](https://lab.civicrm.org/security/core/-/merge_requests/439)
* [security/core!440](https://lab.civicrm.org/security/core/-/merge_requests/440)',
    'body' => 'In Search Kit, users with permission to manage their own searches could alter the request for a search display so that permission checks were skipped, allowing them to read data they were not permitted to view.',
    'path' => 'advisory/civi-sa-2026-89',
    'uid' => 21288,
    'created' => 1796241689,
    'status' => 0,
  ),
  8 => 
  array (
    'sa_id' => 'CIVI-SA-2026-90',
    'title' => 'CIVI-SA-2026-90: Legacy Custom Searches - SQLI in Multiple Searches',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'SQL Injection',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Johannes Filter (civico GmbH)',
      1 => 'Seamus Lee (JMA Consulting)',
    ),
    'field_internal_references' => '* [security/core#266](https://lab.civicrm.org/security/core/-/work_items/266)
* [security/core!402](https://lab.civicrm.org/security/core/-/merge_requests/402)
* [security/core!441](https://lab.civicrm.org/security/core/-/merge_requests/441)
* [security/core!442](https://lab.civicrm.org/security/core/-/merge_requests/442)',
    'body' => 'In the Legacy Custom Searches extension, amounts, dates and IDs from the search form were improperly escaped in several searches, leading to SQL injection for logged-in users with access to those searches.',
    'path' => 'advisory/civi-sa-2026-90',
    'uid' => 21288,
    'created' => 1796241690,
    'status' => 0,
  ),
  9 => 
  array (
    'sa_id' => 'CIVI-SA-2026-91',
    'title' => 'CIVI-SA-2026-91: Files, Dedupe Rules - Access Bypass in File and Dedupe Rule Deletion',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Coleman Watts (CiviCRM)',
      1 => 'Johannes Filter (civico GmbH)',
      2 => 'Seamus Lee (JMA Consulting)',
      3 => 'Janik Besendorf',
    ),
    'field_internal_references' => '* [security/core#244](https://lab.civicrm.org/security/core/-/work_items/244)
* [security/core!419](https://lab.civicrm.org/security/core/-/merge_requests/419)
* [security/core!418](https://lab.civicrm.org/security/core/-/merge_requests/418)
* [security/core!443](https://lab.civicrm.org/security/core/-/merge_requests/443)
* [security/core!444](https://lab.civicrm.org/security/core/-/merge_requests/444)',
    'body' => 'Two delete actions checked the wrong permission. Users with access to uploaded files could delete stored files via the file page, and users permitted to merge duplicate contacts could delete deduplication rules without permission to administer them.',
    'path' => 'advisory/civi-sa-2026-91',
    'uid' => 21288,
    'created' => 1796241691,
    'status' => 0,
  ),
  10 => 
  array (
    'sa_id' => 'CIVI-SA-2026-92',
    'title' => 'CIVI-SA-2026-92: Form Builder - Access Bypass on FBAC Forms via Prefill',
    'field_sa_risk' => 'Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Coleman Watts (CiviCRM)',
      1 => 'Johannes Filter (civico GmbH)',
      2 => 'Seamus Lee (JMA Consulting)',
    ),
    'field_internal_references' => '* [security/core#257](https://lab.civicrm.org/security/core/-/work_items/257)
* [security/core!393](https://lab.civicrm.org/security/core/-/merge_requests/393)
* [security/core!446](https://lab.civicrm.org/security/core/-/merge_requests/446)
* [security/core!447](https://lab.civicrm.org/security/core/-/merge_requests/447)',
    'body' => 'In Form Builder (Afform), forms that update existing records accepted client-supplied record IDs without checking them against the records the form offers, allowing anyone with access to such a form, including unauthenticated users on public forms, to read and overwrite other records.',
    'path' => 'advisory/civi-sa-2026-92',
    'uid' => 21288,
    'created' => 1796241692,
    'status' => 0,
  ),
  11 => 
  array (
    'sa_id' => 'CIVI-SA-2026-93',
    'title' => 'CIVI-SA-2026-93: SMS - Local File Inclusion',
    'field_sa_risk' => 'Highly Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM

If you cannot upgrade, and if you do not use CiviSMS, then you may apply ONE of these mitigations:

- Delete the file `CRM/SMS/Page/Callback.php` (*it will be restored when you next upgrade*)
- Configure HTTP server or proxy to block routes like `civicrm/sms/callback` (*including subpaths and ugly-URL variations*).
',
    'field_sa_credits' => 
    array (
      0 => 'Benjamin W',
      1 => 'Coleman Watts (CiviCRM)',
      2 => 'Kevin Cristiano (Tadpole Collective)',
      3 => 'Luke Stewart (Fuzion)',
      4 => 'Patrick Figel (Greenpeace Central and Eastern Europe)',
      5 => 'Seamus Lee (JMA Consulting)',
      6 => 'David Hayes (Blackbrick Software)',
      7 => 'Tim Otten (CiviCRM)',
    ),
    'field_internal_references' => '* [security/core#285](https://lab.civicrm.org/security/core/-/work_items/285)
* [security/core!422](https://lab.civicrm.org/security/core/-/merge_requests/422)
* [security/core!448](https://lab.civicrm.org/security/core/-/merge_requests/448)
* [security/core!449](https://lab.civicrm.org/security/core/-/merge_requests/449)',
    'body' => 'Anonymous users can include pre-existing PHP files.',
    'path' => 'advisory/civi-sa-2026-93',
    'uid' => 21288,
    'created' => 1796241693,
    'status' => 0,
  ),
  12 => 
  array (
    'sa_id' => 'CIVI-SA-2026-94',
    'title' => 'CIVI-SA-2026-94: Financial Batch - Access Bypass in Financial Batch Export',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Johannes Filter (civico GmbH)',
      1 => 'Seamus Lee (JMA Consulting)',
    ),
    'field_internal_references' => '* [security/core#262](https://lab.civicrm.org/security/core/-/work_items/262)
* [security/core!398](https://lab.civicrm.org/security/core/-/merge_requests/398)
* [security/core!450](https://lab.civicrm.org/security/core/-/merge_requests/450)
* [security/core!451](https://lab.civicrm.org/security/core/-/merge_requests/451)',
    'body' => 'In CiviContribute, the export of financial batches failed to enforce export permissions, allowing users with permission to create manual batches to export any batch, including batches of other users, and mark it as exported. This is similar to CIVI-SA-2026-54 (https://civicrm.org/advisory/civi-sa-2026-54).',
    'path' => 'advisory/civi-sa-2026-94',
    'uid' => 21288,
    'created' => 1796241694,
    'status' => 0,
  ),
  13 => 
  array (
    'sa_id' => 'CIVI-SA-2026-95',
    'title' => 'CIVI-SA-2026-95: Workflow Messages - Access Bypass in Additional Entities',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Coleman Watts (CiviCRM)',
      1 => 'Johannes Filter (civico GmbH)',
      2 => 'Seamus Lee (JMA Consulting)',
    ),
    'field_internal_references' => '* [security/core#259](https://lab.civicrm.org/security/core/-/work_items/259)
* [security/core!395](https://lab.civicrm.org/security/core/-/merge_requests/395)
* [security/core!454](https://lab.civicrm.org/security/core/-/merge_requests/454)
* [security/core!455](https://lab.civicrm.org/security/core/-/merge_requests/455)',
    'body' => 'The fix for CIVI-SA-2026-57 (https://civicrm.org/advisory/civi-sa-2026-57) was incomplete. In APIv4, template rendering for WorkflowMessage entities checked access to the contact only, not to referenced records such as contributions, participants, memberships, activities or cases, allowing logged-in users with access to render templates to view restricted data.',
    'path' => 'advisory/civi-sa-2026-95',
    'uid' => 21288,
    'created' => 1796241695,
    'status' => 0,
  ),
  14 => 
  array (
    'sa_id' => 'CIVI-SA-2026-96',
    'title' => 'CIVI-SA-2026-96: CiviMember - Access Bypass in Delete Action',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Seamus Lee (JMA Consulting)',
      1 => 'Ala Eddine Ben Yahya (Abteilung IT der Diözese Würzburg)',
      2 => 'Paul Stahl (Abteilung IT der Diözese Würzburg)',
    ),
    'field_internal_references' => '* [security/core#289](https://lab.civicrm.org/security/core/-/work_items/289)
* [security/core!428](https://lab.civicrm.org/security/core/-/merge_requests/428)
* [security/core!452](https://lab.civicrm.org/security/core/-/merge_requests/452)
* [security/core!453](https://lab.civicrm.org/security/core/-/merge_requests/453)',
    'body' => 'Users with permission `access CiviMember` may be able to delete some memberships, even if they lack permission `delete in CiviMember`.',
    'path' => 'advisory/civi-sa-2026-96',
    'uid' => 21288,
    'created' => 1796241696,
    'status' => 0,
  ),
  15 => 
  array (
    'sa_id' => 'CIVI-SA-2026-97',
    'title' => 'CIVI-SA-2026-97: CiviContribute - Access Bypass in Edit Payment Form',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Eileen McNaughton (Wikimedia Foundation)',
      1 => 'Seamus Lee (JMA Consulting)',
      2 => 'Ala Eddine Ben Yahya (Abteilung IT der Diözese Würzburg)',
      3 => 'Paul Stahl (Abteilung IT der Diözese Würzburg)',
      4 => 'Thomas v. Andrian-Werburg (Abteilung IT der Diözese Würzburg)',
    ),
    'field_internal_references' => '* [security/core#292](https://lab.civicrm.org/security/core/-/work_items/292)
* [security/core!445](https://lab.civicrm.org/security/core/-/merge_requests/445/)
* [security/core!456](https://lab.civicrm.org/security/core/-/merge_requests/456)
* [security/core!457](https://lab.civicrm.org/security/core/-/merge_requests/457)',
    'body' => 'Users with permission `access CiviContribute` may be able to edit contributions, even if they lack permission `edit contributions`.',
    'path' => 'advisory/civi-sa-2026-97',
    'uid' => 21288,
    'created' => 1796241697,
    'status' => 0,
  ),
  16 => 
  array (
    'sa_id' => 'CIVI-SA-2026-98',
    'title' => 'CIVI-SA-2026-98: IFrame - Session Fixation in IFrame Subsession',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Benjamin W',
      1 => 'Coleman Watts (CiviCRM)',
      2 => 'Joe Murray (JMA Consulting)',
      3 => 'Seamus Lee (JMA Consulting)',
      4 => 'Tim Otten (CiviCRM)',
    ),
    'field_internal_references' => '* [security/core#153](https://lab.civicrm.org/security/core/-/work_items/153)
* [security/core!383](https://lab.civicrm.org/security/core/-/merge_requests/383)
* [security/core!458](https://lab.civicrm.org/security/core/-/merge_requests/458)
* [security/core!459](https://lab.civicrm.org/security/core/-/merge_requests/459)',
    'body' => 'If a form has been exposed for remote access via IFRAME, then an attacker may be able to trick another user into sharing the IFRAME sub-session.',
    'path' => 'advisory/civi-sa-2026-98',
    'uid' => 21288,
    'created' => 1796241698,
    'status' => 0,
  ),
  17 => 
  array (
    'sa_id' => 'CIVI-SA-2026-99',
    'title' => 'CIVI-SA-2026-99: Settings - Access Bypass via Extra Path Segment',
    'field_sa_risk' => 'Moderately Critical',
    'field_sa_vulnerability' => 
    array (
      0 => 'Other',
    ),
    'field_sa_affected_versions' => 'CiviCRM v6.20.x and earlier',
    'field_sa_fixed_versions' => 'CiviCRM v6.21.0, v6.20.4, v6.16.11 (ESR), and later',
    'field_sa_pub_date' => '2026-12-02',
    'field_sa_solution' => 'Upgrade to a fixed version of CiviCRM',
    'field_sa_credits' => 
    array (
      0 => 'Benjamin W',
      1 => 'Coleman Watts (CiviCRM)',
      2 => 'Johannes Filter (civico GmbH)',
    ),
    'field_internal_references' => '* [security/core#283](https://lab.civicrm.org/security/core/-/work_items/283)
* [security/core!420](https://lab.civicrm.org/security/core/-/merge_requests/420)
* [security/core!462](https://lab.civicrm.org/security/core/-/merge_requests/462)
* [security/core!463](https://lab.civicrm.org/security/core/-/merge_requests/463)',
    'body' => 'Settings forms could save a settings group other than the one the permission check was made for, allowing users with access to one settings page to change unrelated settings, such as the resource URL or public registration.',
    'path' => 'advisory/civi-sa-2026-99',
    'uid' => 21288,
    'created' => 1796241699,
    'status' => 0,
  ),
);

foreach ($advisories as $item) {
  $saId = $item['sa_id'];
  echo "Processing advisory {$saId}...\n";

  $alias = '/' . ltrim($item['path'], '/');

  sort($item['field_sa_credits']);
  $nodeData = [
    'type' => 'advisory',
    'title' => $item['title'],
    'uid' => $item['uid'],
    'status' => $item['status'],
    'created' => $item['created'],
    'path' => [
      'alias' => $alias,
      'pathauto' => 0,
    ],
    'field_sa_risk' => $item['field_sa_risk'],
    'field_sa_vulnerability' => $item['field_sa_vulnerability'],
    'field_sa_affected_versions' => [
      'value' => $item['field_sa_affected_versions'],
      'format' => 'markdown',
    ],
    'field_sa_fixed_versions' => [
      'value' => $item['field_sa_fixed_versions'],
      'format' => 'markdown',
    ],
    'field_sa_pub_date' => $item['field_sa_pub_date'],
    'field_sa_solution' => [
      'value' => $item['field_sa_solution'],
      'format' => 'markdown',
    ],
    'field_sa_credits' => [
      'value' => (count($item['field_sa_credits']) > 1 ? '(_Alphabetically_) ' : '') . implode(', ', $item['field_sa_credits']),
      'format' => 'markdown',
    ],
    'field_internal_references' => [
      'value' => $item['field_internal_references'],
      'format' => 'markdown',
    ],
  ];

  if (!empty($item['body'])) {
    $nodeData['body'] = [
      'value' => $item['body'],
      'format' => 'markdown',
    ];
  }

  $pathManager = \Drupal::hasService('path_alias.manager')
    ? \Drupal::service('path_alias.manager')
    : (\Drupal::hasService('path.alias_manager') ? \Drupal::service('path.alias_manager') : NULL);

  $internalPath = $pathManager ? $pathManager->getPathByAlias($alias) : $alias;

  $node = NULL;
  if ($internalPath !== $alias && preg_match('#^/node/(\d+)$#', $internalPath, $m)) {
    $node = Node::load($m[1]);
  }

  if ($node) {
    foreach ($nodeData as $key => $value) {
      if ($key === 'type') {
        continue;
      }
      $node->set($key, $value);
    }
    $node->save();
    echo "Updated node ID " . $node->id() . " for {$saId}\n";
  }
  else {
    $node = Node::create($nodeData);
    $node->save();
    echo "Created node ID " . $node->id() . " for {$saId}\n";
  }
}
