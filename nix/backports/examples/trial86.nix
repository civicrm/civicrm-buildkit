let
  pkgs = import ../. { };

in
pkgs.php86.buildEnv {

  ## TODO: phpExtras.xdebug34 imagick apcu imap(not-really-used)  memcached redis tidy
  extensions =
    { all, enabled }:
    with all;
    enabled
    ++ [
      imagick
      opcache
      yaml
    ];

}
