{ php, dbms }:

/**
 * These is an *almost complete* profile. It's just missing PHP and MySQL.
 * Call this function and supply specific versions of php/mysql.
 *
 * Example usage: `php84m80 = phpXXmXX { php=dists.bkit.php84; dbms=dists.bkit.mysql80 }`
 */
let
    dists = import ../../pins;
    stdenv = dists.default.stdenv;
    isLinux = stdenv.isLinux;
    isRunner = builtins.pathExists /etc/bknix-ci/is-runner;

    isValidPackage = pkg: (builtins.tryEval pkg).success && pkg != null && pkg.type == "derivation";

in if (isValidPackage php) && (isValidPackage dbms)
  then
    (import ../base/default.nix)
    ++ (import ../mgmt/default.nix)
    ++ [
      php
      dists.bkit.nodejs_22
      dists.default.apacheHttpd
      dists.default.mailhog
      dists.default.memcached
      dbms
      dists.default.redis
      dists.bkit.transifexClient
    ]
    ++ (if isLinux then [dists.default.wkhtmltopdf] else [])
    ++ (if isRunner then [dists.default.chromium] else [])

  else throw "Unsupported: Some dependencies for this combination of PHP/MySQL are not available in this environment."
