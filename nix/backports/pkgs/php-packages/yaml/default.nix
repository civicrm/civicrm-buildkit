{
  buildPecl,
  fetchpatch,
  lib,
  libyaml,
}:

buildPecl {
  pname = "yaml";

  version = "2.3.0";
  sha256 = "sha256-vIQEgHo6TciWsxCvIaf4BjqiOEJP938n62/6iLWHS4o=";

  patches = [
    # Support PHP 8.6 (replace removed zval_dtor), backported from upstream php7 branch
    (fetchpatch {
      name = "yaml-fix-leaks-zval-dtor.patch";
      url = "https://github.com/php/pecl-file_formats-yaml/commit/0b61dfbd865748132d62976ef3a600077ef50500.patch";
      excludes = [ ".github/*" ];
      hash = "sha256-XzbHKkhGdNwOXXOVZnOfy9d7TqpAgMDcRtFUAto3/Ek=";
    })
    (fetchpatch {
      name = "yaml-php86-compat.patch";
      url = "https://github.com/php/pecl-file_formats-yaml/commit/a7a3b8680b8fbf0895fd63371a0ffc1305b1a5b8.patch";
      excludes = [ ".github/*" ];
      hash = "sha256-2sMtEARdv2vjEFl8rvo0+6TLJICaAYo+YL3TEcfC3EY=";
    })
  ];

  configureFlags = [ "--with-yaml=${libyaml.dev}" ];

  buildInputs = [
    libyaml
  ];

  meta = {
    description = "YAML-1.1 parser and emitter";
    license = lib.licenses.mit;
    homepage = "https://github.com/php/pecl-file_formats-yaml";
    teams = [ lib.teams.php ];
  };
}
