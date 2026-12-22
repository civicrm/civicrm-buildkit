final: prev:
let
  mkPhp =
    path:
    final.callPackage path {
      stdenv = if final.stdenv.cc.isClang then final.llvmPackages.stdenv else final.stdenv;
      pcre2 = final.pcre2.override {
        withJitSealloc = false; # See https://bugs.php.net/bug.php?id=78927 and https://bugs.php.net/bug.php?id=78630
      };
    };
in
{
  php = final.php84;
  phpExtensions = final.php.extensions;
  phpPackages = final.php.packages;

  php81 = mkPhp ../pkgs/php/8.1.nix;
  php81Extensions = final.recurseIntoAttrs final.php81.extensions;
  php81Packages = final.recurseIntoAttrs final.php81.packages;

  php82 = mkPhp ../pkgs/php/8.2.nix;
  php82Extensions = final.recurseIntoAttrs final.php82.extensions;
  php82Packages = final.recurseIntoAttrs final.php82.packages;

  php83 = mkPhp ../pkgs/php/8.3.nix;
  php83Extensions = final.recurseIntoAttrs final.php83.extensions;
  php83Packages = final.recurseIntoAttrs final.php83.packages;

  php84 = mkPhp ../pkgs/php/8.4.nix;
  php84Extensions = final.recurseIntoAttrs final.php84.extensions;
  php84Packages = final.recurseIntoAttrs final.php84.packages;

  php85 = mkPhp ../pkgs/php/8.5.nix;
  php85Extensions = final.recurseIntoAttrs final.php85.extensions;
  php85Packages = final.recurseIntoAttrs final.php85.packages;

  php86 = mkPhp ../pkgs/php/8.6.nix;
  php86Extensions = final.recurseIntoAttrs final.php86.extensions;
  php86Packages = final.recurseIntoAttrs final.php86.packages;

  blackfire = prev.blackfire.overrideAttrs (oldAttrs: {
    meta = (oldAttrs.meta or { }) // {
      broken = (oldAttrs.meta.broken or false) || final.lib.versionAtLeast final.php.version "8.5";
    };
  });
}
