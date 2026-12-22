{
  buildPecl,
  lib,
  php,
  fetchFromGitHub,
}:

let
  version = "6.4.0RC3";
in
buildPecl {
  inherit version;
  pname = "redis";

  src = fetchFromGitHub {
    repo = "phpredis";
    owner = "phpredis";
    rev = version;
    hash = "sha256-DqJCqoP/Q7bSXcoxNq4G6LruHmeOiSoDLb05+Hg1b2I=";
  };

  internalDeps = with php.extensions; [ session ];

  meta = {
    changelog = "https://github.com/phpredis/phpredis/releases/tag/${version}";
    description = "PHP extension for interfacing with Redis";
    license = lib.licenses.php301;
    homepage = "https://github.com/phpredis/phpredis/";
    teams = [ lib.teams.php ];
  };
}
