let
  pkgs = import ../. { };

in
pkgs.php84.buildEnv {

  ## TODO: phpExtras.xdebug34 imagick apcu imap(not-really-used)
  extensions =
    { all, enabled }:
    with all;
    enabled
    ++ [
      tidy
      yaml
      memcached
      opcache
      redis
    ];

}
