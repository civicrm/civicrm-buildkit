let
  pkgs = import ../. { };

in
pkgs.php81.buildEnv {

  ## TODO: apcu_bc tidy
  extensions =
    { all, enabled }:
    with all;
    enabled
    ++ [
      apcu
      imagick
      memcached
      opcache
      redis
      yaml
    ];

}
