#!/usr/bin/env bash

## download.sh -- Download CiviCRM

###############################################################################

echo "[[Download CiviCRM]]"

mkdir "$WEB_ROOT"

git_civicrm_clone core                                 "$CIVI_VERSION"     "$WEB_ROOT/src"
git_civicrm_clone backdrop                             "1.x-$CIVI_VERSION" "$WEB_ROOT/src/backdrop"
git_civicrm_clone drupal                               "7.x-$CIVI_VERSION" "$WEB_ROOT/src/drupal"
git_civicrm_clone drupal-8                             "$CIVI_VERSION"     "$WEB_ROOT/src/drupal-8"
git_civicrm_clone joomla                               "$CIVI_VERSION"     "$WEB_ROOT/src/joomla"
git_civicrm_clone wordpress                            "$CIVI_VERSION"     "$WEB_ROOT/src/WordPress"
git_civicrm_clone packages                             "$CIVI_VERSION"     "$WEB_ROOT/src/packages"

## 24hr * 60min/hr * 60sec/min = 86400
http_cache_setup "http://download.civicrm.org/civicrm-l10n-core/archives/civicrm-l10n-daily.tar.gz" "$CACHE_DIR/civicrm/civicrm-l10n-daily.tar.gz" 86400
pushd "$WEB_ROOT/src"
  tar xzf "$CACHE_DIR/civicrm/civicrm-l10n-daily.tar.gz"
popd

mkdir "$WEB_ROOT/web"
