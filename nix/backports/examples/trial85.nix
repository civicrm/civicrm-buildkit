let
  pkgs = import ../. { };

in
pkgs.php85.buildEnv {

  ## TODO: phpExtras.xdebug34 imagick apcu imap(not-really-used)
  extensions =
    { all, enabled }:
    with all;
    enabled
    ++ [
      imagick
      memcached
      opcache
      redis
      tidy
      yaml
    ];

}
