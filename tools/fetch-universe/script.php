<?php

#!ttl 10 years

########################################################################################
## General utilities

/**
 * @param string $cwd Current working directory
 * @param string $cmd Command to execute
 * @return int
 *   Exit code from command
 */
function run($cwd, $cmd) {
  $old = getcwd();
  fwrite(STDERR, "\nRUN[[$cwd]]: $cmd\n");
  chdir($cwd);
  passthru($cmd, $status);
  chdir($old);
  return $status;
}

/**
 * Clone a git repo. This is a shallow clone unless the "--full" option is set.
 *
 * @return int
 *   Exit code from git
 */
function git_clone(string $cwd, array $ext, string $dir): int {
  $depthExpr = empty($GLOBALS['fetchUniverseOptions']['full']) ? '--depth 1 ' : '';
  $branchExpr = empty($ext['git_branch']) ? '' : ('-b ' . escapeshellarg($ext['git_branch']) . ' ');
  return run($cwd, sprintf("git clone %s%s%s %s", $depthExpr, $branchExpr, escapeshellarg($ext['git_url']), escapeshellarg($dir)));
}

/**
 * Update a git repo. If the "--full" option is set, then convert any shallow clone to a full clone.
 *
 * @return int
 *   Exit code from git
 */
function git_update(array $ext, string $dir): int {
  run($dir, sprintf("git remote set-url origin %s", escapeshellarg($ext['git_url'])));
  if (!empty($GLOBALS['fetchUniverseOptions']['full']) && file_exists("$dir/.git/shallow")) {
    // Shallow clones only track one branch.
    $status = run($dir, "git remote set-branches origin '*' && git fetch --unshallow origin");
    if ($status !== 0) {
      return $status;
    }
  }
  return run($dir, "git pull");
}

/**
 * Print an error note.
 */
function errprintf() {
  $str = call_user_func_array('sprintf', func_get_args());
  fwrite(STDERR, $str);
}

function errdump(...$args) {
  fwrite(STDERR, var_dump($args, 1));
}

function app_usage() {
  errprintf("usage: fetch-universe <base-dir> [--dry-run] [--ssh] [--full] [--feeds=lab,extdir,static] [--install] [--filter-path=<regex>] [--filter-url=<regex>]\n");
  errprintf("\n");
  errprintf("By default, new git repos are shallow clones (--depth 1). Use --full to get all history and\n");
  errprintf("branches; this also converts any existing shallow clones. Existing full clones stay full.\n");
  errprintf("\n");
  errprintf("Examples:\n");
  errprintf("  fetch-universe \"\$PWD\"\n");
  errprintf("  fetch-universe \"\$PWD\" --ssh\n");
  errprintf("  fetch-universe \"\$PWD\" --full\n");
  errprintf("  fetch-universe \"\$PWD\" --feeds=extdir\n");
  errprintf("  fetch-universe \"\$PWD\" --filter-path ';wp-plugin/wpcv;' --dry-run\n");
  errprintf("  fetch-universe \"\$PWD\" --filter-url ';github.com/bob/;'\n");

  errprintf("\n");
}

function parse_args(array $args, array $all_feeds): array {
  array_shift($args);
  $options = [
    'dryRun' => FALSE,
    'ssh' => FALSE,
    'full' => FALSE,
    'basedir' => NULL,
    'feeds' => array_keys($all_feeds),
    'deps' => FALSE,
    'filterPath' => NULL,
    'filterUrl' => NULL,
  ];
  while (!empty($args)) {
    $arg = array_shift($args);
    if (substr($arg, 0, 2) === '--') {
      $keyValue = explode('=', substr($arg, 2), 2);
      switch ($keyValue[0]) {
        case 'dry-run':
          $options['dryRun'] = TRUE;
          break;

        case 'ssh':
          $options['ssh'] = TRUE;
          break;

        case 'full':
          $options['full'] = TRUE;
          break;

        case 'install':
          $options['deps'] = TRUE;
          break;

        case 'feeds':
          $options['feeds'] = explode(',', $keyValue[1]);
          break;

        case 'filter-path':
          $options['filterPath'] = $keyValue[1] ?? array_shift($args);
          if ($options['filterPath'] === NULL || $options['filterPath'] === '') {
            errprintf("Missing value for --filter-path\n");
            app_usage();
            exit(1);
          }
          if (@preg_match($options['filterPath'], '') === FALSE) {
            errprintf("Invalid regex for --filter-path: %s\n", $options['filterPath']);
            exit(1);
          }
          break;

        case 'filter-url':
          $options['filterUrl'] = $keyValue[1] ?? array_shift($args);
          if ($options['filterUrl'] === NULL || $options['filterUrl'] === '') {
            errprintf("Missing value for --filter-url\n");
            app_usage();
            exit(1);
          }
          if (@preg_match($options['filterUrl'], '') === FALSE) {
            errprintf("Invalid regex for --filter-url: %s\n", $options['filterUrl']);
            exit(1);
          }
          break;

        default:
          errprintf("Unrecognized option: $arg\n");
          exit(1);
      }
    }
    else {
      $options['basedir'] = realpath($arg);
    }
  }

  if (empty($options['basedir'])) {
    errprintf("Missing base directory\n");
    app_usage();
    exit(1);
  }

  if (!file_exists($options['basedir']) || !is_dir($options['basedir'])) {
    errprintf("Missing base directory\n");
    app_usage();
    exit(1);
  }

  return $options;
}

########################################################################################
## Feeds

/**
 * Get the list of published extensions from civicrm.org.
 *
 * @return array
 */
function feed_extdir() {
  $extdirUrl = 'https://civicrm.org/extension-git-json';
  errprintf("Fetch URL (%s)\n", $extdirUrl);

  $raw = file_get_contents($extdirUrl);
  $repos = json_decode($raw, TRUE);

  $types = [
    'CiviCRM Extension' => 'ext',
    'Backdrop' => 'backdrop-module',
    'Drupal7' => 'drupal-module',
    'Drupal8' => 'drupal-module',
    'Joomla' => 'joomla-ext',
    'WordPress' => 'wp-plugin',
  ];

  foreach ($repos as $idx => &$repo) {
    if (empty($repo['key']) || !isset($types[$repo['type']]) || empty($repo['git_url'])) {
      errprintf("Skip malformed item (key=%s, type=%s, url=%s)\n", $repo['key'], $repo['type'], $repo['git_url']);
      unset($repos[$idx]);
      continue;
    }
    $repo['type'] = $types[$repo['type']];
  }

  $repos = array_column($repos, NULL, 'key');
  return feed_normalize($repos);
}

/**
 * Get the unsupported extensions from civicrm.org, keyed by full extension key.
 */
function feed_extdir_unsupported(): array {
  $url = 'https://civicrm.org/extension-git-json/unsupported';
  errprintf("Fetch URL (%s)\n", $url);

  $raw = file_get_contents($url);
  $repos = json_decode($raw, TRUE);
  if (!is_array($repos)) {
    errprintf("Warning: could not fetch unsupported extensions list from %s\n", $url);
    return [];
  }

  $repos = array_filter($repos, fn($repo) => !empty($repo['key']));
  $repos = array_column($repos, NULL, 'key');
  return feed_normalize($repos);
}

/**
 * Fetch an extension's full key from a remote info.xml URL.
 */
function fetch_info_xml_key(string $url): ?string {
  $context = stream_context_create([
    'http' => [
      'timeout' => 10,
      'user_agent' => 'civicrm-buildkit-fetch-universe',
    ],
  ]);
  $raw = @file_get_contents($url, FALSE, $context);
  if ($raw === FALSE) {
    return NULL;
  }
  $xml = @simplexml_load_string($raw);
  if ($xml && isset($xml['key'])) {
    return (string) $xml['key'];
  }
  return NULL;
}

/**
 * Get the list of semi-published extensions from lab.civicrm.org.
 *
 * @return array
 */
function feed_labdir() {
  $labdir = [];
  $page = 1;
  $pageSize = 100;
  do {
    $laburl = "https://lab.civicrm.org/api/v4/groups/58/projects?archived=false&page={$page}&per_page={$pageSize}";
    errprintf("Fetch URL (%s)\n", $laburl);

    $validProjectsInPage = 0;
    $projects = json_decode(file_get_contents($laburl), 1);
    foreach ($projects as $project) {
      // Have we gotten generally sensible data?
      if (empty($project['path_with_namespace']) || !empty($project['archived'])) {
        continue;
      }

      $validProjectsInPage++;

      // Does this look cloneable?
      if (!$project['empty_repo'] && $project['repository_access_level'] !== 'disabled') {
        $name = basename($project['path_with_namespace']);
        $defaultBranch = $project['default_branch'] ?? 'master';
        $labdir[$name] = [
          'git_url' => $project['http_url_to_repo'],
          'info_xml_url' => sprintf(
            'https://lab.civicrm.org/api/v4/projects/%s/repository/files/info.xml/raw?ref=%s',
            rawurlencode($project['path_with_namespace']),
            rawurlencode($defaultBranch)
          ),
        ];
      }
    }

    $page++;
  } while ($validProjectsInPage > 0);

  return feed_normalize($labdir, ['type' => 'ext']);
}

/**
 * Get a static list of projects from CiviCRM's Github
 * @return array
 */
function feed_static() {
  $f = require __DIR__ . '/static-feed.php';
  $list = $f();
  return feed_normalize($list);
}

/**
 * Adjust common quirks/omissions.
 *
 * @param array $feed
 * @return array
 */
function feed_normalize($feed, $defaults = []) {
  $new = [];
  foreach ($feed as $key => $repo) {
    if (!preg_match(';^[a-zA-Z0-9\._\-]+$;', $key)) {
      errprintf("SKIP: Malformed repo key (%s: %s)\n", $key, json_encode($key));
      continue;
    }

    $repo['key'] = $key;

    // Convert SSH to HTTP
    if (isset($repo['git_url']) && preg_match('/^git@(lab\.civicrm\.org|github\.com):(.*)/', $repo['git_url'], $m)) {
      $userRepo = preg_replace('/\.git$/', '', $m[2]);
      $repo['git_url'] = sprintf('https://%s/%s.git', $m[1], $userRepo);
    }
    // Drop .git suffix
    elseif (isset($repo['git_url']) && preg_match(';^https?://(lab\.civicrm\.org|github\.com)/(.*);', $repo['git_url'], $m)) {
      $userRepo = preg_replace('/\.git$/', '', $m[2]);
      $repo['git_url'] = sprintf('https://%s/%s.git', $m[1], $userRepo);
    }

    // Convert HTTP to SSH
    if (!empty($GLOBALS['fetchUniverseOptions']['ssh']) && isset($repo['git_url']) && preg_match(';^https?://(lab\.civicrm\.org|github\.com)/(.*);', $repo['git_url'], $m)) {
      $repo['git_url'] = sprintf('git@%s:%s.git', $m[1], rtrim($userRepo, '/'));
    }

    $new[$key] = array_merge($defaults, $repo);
  }
  ksort($new);
  return $new;
}

/**
 * Combine a list of feeds.
 *
 * Duplicate keys and duplicate URLs are consolidated, with priority
 * given to the first instance.
 *
 * @param array $feeds
 * @param array $blocked  Unsupported extension records keyed by full key.
 * @return array
 */
function feed_merge($feeds, $blocked = []) {
  $blockedKeys = [];
  $blockedUrls = [];
  $blockedShortKeys = [];
  foreach ($blocked as $bKey => $bRepo) {
    $blockedKeys[$bKey] = TRUE;
    $blockedShortKeys[ltrim(strrchr(".$bKey", '.'), '.')] = TRUE;
    if (is_array($bRepo) && !empty($bRepo['git_url'])) {
      $blockedUrls[$bRepo['git_url']] = TRUE;
    }
  }

  $all = [];
  $srcIds = []; /* Flag git URLs/branches that have been visited already. */
  foreach ($feeds as $feed) {
    foreach ($feed as $key => $repo) {
      $srcId = ($repo['git_url'] ?? '') . ($repo['svn_url'] ?? '') . '#' . ($repo['git_branch'] ?? 'DEFAULT');

      // Exclude Unsupported extensions by full key or normalized git URL.
      if (isset($blockedKeys[$key])) {
        errprintf("skip unsupported extension (%s) from (%s)\n", $key, $srcId);
        continue;
      }
      if (!empty($repo['git_url']) && isset($blockedUrls[$repo['git_url']])) {
        errprintf("skip unsupported extension URL (%s) from (%s)\n", $key, $srcId);
        continue;
      }

      // Dedupe by short key
      $shortKey = ltrim(strrchr(".$key", '.'), '.');

      if (isset($all[$shortKey])) {
        errprintf("skip duplicate key (%s) from (%s)\n", $key, $srcId);
        continue;
      }
      if (isset($srcIds[$srcId])) {
        errprintf("skip duplicate src (%s) from (%s)\n", $key, $srcId);
        continue;
      }

      // Lab repos are keyed by basename rather than full extension key; check
      // info.xml only when the basename collides with an unsupported short key.
      if (!str_contains($key, '.') && !empty($repo['info_xml_url']) && isset($blockedShortKeys[$shortKey])) {
        $infoKey = fetch_info_xml_key($repo['info_xml_url']);
        if ($infoKey !== NULL && isset($blockedKeys[$infoKey])) {
          errprintf("skip unsupported extension (%s -> %s) from (%s)\n", $key, $infoKey, $srcId);
          continue;
        }
      }

      $all[$shortKey] = $repo;
      $srcIds[$srcId] = 1;
    }
  }

  return feed_normalize($all);
}

########################################################################################

class TaskList {
  private $tasks = [];

  public function add(string $title, $callback) {
    $this->tasks[] = [$title, $callback];
  }

  public function runAll($dryRun = FALSE) {
    foreach ($this->tasks as $task) {
      [$title, $callback] = $task;
      if ($dryRun) {
        errprintf("DRY RUN: $title\n");
      }
      else {
        errprintf($title . "\n");
        $callback();
      }
    }
  }

}

########################################################################################
## Parse inputs

$all_feeds = [
  'extdir' => 'feed_extdir',
  'static' => 'feed_static',
  'lab' => 'feed_labdir',
];
$options = parse_args($argv, $all_feeds);
$GLOBALS['fetchUniverseOptions'] = $options;
$basedir = $options['basedir'];

########################################################################################
## Main data loading

$statuses = []; /* [string $key => int $code] */
$deprecated = ['civicrm-drupal', 'civicrm-org-site', 'api4', 'civicrm-setup', 'civicrm-org-platform'];

$feeds = [];
foreach ($all_feeds as $feed_name => $feed_func) {
  if (in_array($feed_name, $options['feeds'])) {
    $feeds[] = $feed_func();
  }
}

// Fetch the list of "Unsupported" extensions from civicrm.org
$blockedKeys = feed_extdir_unsupported();

$repos = feed_merge($feeds, $blockedKeys);
$taskList = new TaskList();
$msgs = [];

foreach ($repos as $key => $ext) {
  $dir = "$basedir/" . $ext['type'] . "/$key";
  $oldDir = "$basedir/$key";
  $relativeDir = $ext['type'] . "/$key";
  $url = $ext['git_url'] ?? $ext['svn_url'] ?? '';

  if ($options['filterPath'] !== NULL && !preg_match($options['filterPath'], $relativeDir)) {
    continue;
  }
  if ($options['filterUrl'] !== NULL && !preg_match($options['filterUrl'], $url)) {
    continue;
  }

  $containerDir = dirname($dir);
  if (!is_dir($containerDir)) {
    errprintf("Init dir ($containerDir)\n");
    mkdir($containerDir);
  }

  if (is_dir($oldDir) && !is_dir($dir)) {
    $taskList->add("Move ($oldDir => $dir)", function() use ($oldDir, $dir) {
      rename($oldDir, $dir);
    });
  }

  if (empty($ext['git_url']) && empty($ext['svn_url'])) {
    $msgs[] = "$key does not have git_url or svn_url";
    $statuses[$key] = 1;
  }
  elseif (!empty($ext['git_url']) && file_exists($dir) && !file_exists("$dir/.git")) {
    $oldType = file_exists("$dir/.svn") ? 'svn' : 'unknown';
    $taskList->add("Convert $key ($dir) from $oldType to git", function() use ($basedir, $dir, $ext, &$statuses, $key) {
      run($basedir, sprintf("rm -rf %s", escapeshellarg($dir)));
      $statuses[$key] = git_clone($basedir, $ext, $dir);
    });
  }
  elseif (!empty($ext['git_url']) && file_exists($dir)) {
    $taskList->add("Update $key ($dir) via git", function() use ($dir, $ext, &$statuses, $key) {
      $statuses[$key] = git_update($ext, $dir);
    });
  }
  elseif (!empty($ext['git_url'])) {
    $taskList->add("Download $key ($dir) via git", function() use ($basedir, $dir, $ext, &$statuses, $key) {
      $statuses[$key] = git_clone($basedir, $ext, $dir);
    });
  }
  elseif (!empty($ext['svn_url']) && file_exists($dir)) {
    $taskList->add("Update $key ($dir) via svn", function() use ($basedir, $dir, $ext, &$statuses, $key) {
      $statuses[$key] = run($dir, "svn update");
    });
  }
  elseif (!empty($ext['svn_url'])) {
    $taskList->add("Download $key ($dir) via svn", function() use ($basedir, $dir, $ext, &$statuses, $key) {
      $statuses[$key] = run($basedir, sprintf("svn co %s %s", escapeshellarg($ext['svn_url']), escapeshellarg($dir)));
    });
  }

  if (!empty($options['deps'])) {
    $taskList->add("Resolve dependencies ($dir)", function() use ($dir, $ext, &$statuses, $key) {
      if (file_exists("$dir/composer.json") && $statuses[$key] == 0) {
        $statuses[$key] = run($dir, "composer install --no-scripts");
      }
    });
  }
}

$taskList->runAll($options['dryRun']);

foreach ($deprecated as $key) {
  $dir = "$basedir/$key";
  if (file_exists($dir)) {
    $msgs[] = "The folder \"$key\" is deprecated. Consider removing it";
  }
}

########################################################################################
$ok = array_keys(array_filter($statuses, function($val) {
  return ($val == 0);
}));
$err = array_keys(array_filter($statuses, function($val) {
  return ($val != 0);
}));

print_r([
  'ok' => $ok,
  'err' => $err,
  'msgs' => $msgs,
]);
exit(array_sum($statuses));
