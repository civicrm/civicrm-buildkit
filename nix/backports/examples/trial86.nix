let
  pkgs = import ../. { };

in
pkgs.php86.buildEnv {

  ## TODO: phpExtras.xdebug36 apcu imap(not-really-used) memcached redis
  extensions =
    { all, enabled }:
    with all;
    enabled
    ++ [
      imagick
      opcache
      tidy
      yaml
    ];

}
