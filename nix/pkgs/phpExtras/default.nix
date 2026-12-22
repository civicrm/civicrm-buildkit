/**
 * phpExtras is a library of supplemental PECL extensions. These extensions
 * aren't defined in <nixpkgs>
 */

{ pkgs, php}:

let

  buildPecl = import ./build-pecl.nix {
    php = php.unwrapped;
    inherit (pkgs) lib;
    inherit (pkgs) stdenv autoreconfHook fetchurl re2c;
  };

in rec {

  timecop = buildPecl {
    pname = "timecop";
    version = "1.2.10";
    sha256 = "1c74k2dmpi9naipsnagrqcaxii2h82m2mhdrxgdalrshgkpv0vdh";
    configureFlags = [ ];
    nativeBuildInputs = [ pkgs.pkg-config ];
    buildInputs = [ ];
  };

  ## runkit7 v4.x: Only series to support PHP 8
  runkit7_4 = buildPecl {
    pname = "runkit7";
    version = "4.0.0a6";
    sha256 = "28ldfLgy4WBMyr85VjT2GG1DGDJ19j8OgmNVL2kdDNg=";
    configureFlags = [ ];
    nativeBuildInputs = [ pkgs.pkg-config ];
    buildInputs = [ ];
  };

  xdebug34 = buildPecl {
    ## XDebug 3.4 supports php80, php81, php82, php83, php84 (https://xdebug.org/docs/compat)
    version = "3.4.7";
    pname = "xdebug";
    src = pkgs.fetchurl {
      url = "https://xdebug.org/files/xdebug-3.4.7.tgz";
      sha256 = "sha256-dZKSNQHj/bl0GtNbkOCPxrPF3THq3EyDt7PJ3aBieyQ=";
    };
    doCheck = true;
    checkTarget = "test";
    zendExtension = true;
  };

  xdebug36 = buildPecl {
    ## XDebug 3.6 supports php82, php83, php84, php85, php86 (https://xdebug.org/docs/compat)
    version = "3.6.0alpha1";
    pname = "xdebug";
    src = pkgs.fetchurl {
      url = "https://xdebug.org/files/xdebug-3.6.0alpha1.tgz";
      sha256 = "sha256-X0ZN+7ovKuw4T5oQy0LL+ys8BydLcEkcRggLcHJx/N4=";
    };
    doCheck = true;
    checkTarget = "test";
    zendExtension = true;
  };

}
