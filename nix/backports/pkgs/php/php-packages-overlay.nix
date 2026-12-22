{ pkgs }:

pfinal: pprev:
let
  inherit (pkgs)
    lib
    stdenv
    autoconf
    pkg-config
    re2c
    bison
    rsync
    libxml2
    lexbor
    pcre2
    icu64
    icu73
    valgrind
    ;

  inherit (pfinal)
    callPackage
    mkExtension
    php
    ;

  markBrokenOn85 =
    pkg:
    if lib.versionAtLeast php.version "8.5" then
      pkg.overrideAttrs (oldAttrs: {
        meta = (oldAttrs.meta or { }) // {
          broken = true;
        };
      })
    else
      pkg;
in
{
  mkExtension = lib.makeOverridable (
    {
      name,
      configureFlags ? [ "--enable-${extName}" ],
      internalDeps ? [ ],
      postPhpize ? "",
      buildInputs ? [ ],
      zendExtension ? false,
      doCheck ? true,
      extName ? name,
      includeInPHPIniFile ? true,
      ...
    }@args:
    stdenv.mkDerivation (
      (builtins.removeAttrs args [ "name" ])
      // {
        pname = "php-${name}";
        extensionName = extName;
        inherit includeInPHPIniFile;

        outputs = [
          "out"
          "dev"
        ];

        inherit (php.unwrapped) version src;

        enableParallelBuilding = true;

        nativeBuildInputs = [
          php.unwrapped
          autoconf
          pkg-config
          re2c
          bison
        ];

        inherit
          configureFlags
          internalDeps
          buildInputs
          zendExtension
          doCheck
          ;

        preConfigurePhases = [
          "genfiles"
          "cdToExtensionRootPhase"
        ];

        genfiles = ''
          if [ -f "scripts/dev/genfiles" ]; then
            ./scripts/dev/genfiles
          fi
        '';

        cdToExtensionRootPhase = ''
          # Go to extension source root.
          cd "ext/${extName}"
        '';

        preConfigure = ''
          nullglobRestore=$(shopt -p nullglob)
          shopt -u nullglob   # To make ?-globbing work

          # Some extensions have a config0.m4 or config9.m4
          if [ -f config?.m4 ]; then
            mv config?.m4 config.m4
          fi

          $nullglobRestore

          phpize
          ${postPhpize}

          ${lib.concatMapStringsSep "\n" (
            dep: "mkdir -p ext; ln -s ${dep.dev}/include ext/${dep.extensionName}"
          ) internalDeps}
        '';

        checkPhase = ''
          runHook preCheck

          NO_INTERACTION=yes SKIP_PERF_SENSITIVE=yes SKIP_ONLINE_TESTS=yes make test
          runHook postCheck
        '';

        installPhase = ''
          runHook preInstall

          mkdir -p $out/lib/php/extensions
          ''
          + lib.optionalString includeInPHPIniFile ''
          cp modules/${extName}.so $out/lib/php/extensions/${extName}.so
          ''
          + ''
          mkdir -p $dev/include
          ${rsync}/bin/rsync -r --filter="+ */" \
                                --filter="+ *.h" \
                                --filter="- *" \
                                --prune-empty-dirs \
                                . $dev/include/

          runHook postInstall
        '';

        meta = {
          description = "PHP upstream extension: ${name}";
          inherit (php.meta)
            teams
            homepage
            license
            platforms
            ;
        } // args.meta or { };
      }
    )
  );

  tools = pprev.tools // {
    phan = markBrokenOn85 pprev.tools.phan;
  };

  extensions =
    (builtins.removeAttrs pprev.extensions [ "blackfire" ])
    // {
      # Updated PECL extensions
      imagick = callPackage ../php-packages/imagick { };
      memcached = callPackage ../php-packages/memcached { };
      redis = callPackage ../php-packages/redis { };
      xdebug = callPackage ../php-packages/xdebug { };
      yaml = callPackage ../php-packages/yaml { };

      # Contrib extensions incompatible with PHP 8.5+
      amqp = markBrokenOn85 pprev.extensions.amqp;
      apcu = markBrokenOn85 pprev.extensions.apcu;
      ast = markBrokenOn85 pprev.extensions.ast;
      gnupg = markBrokenOn85 pprev.extensions.gnupg;
      imap = markBrokenOn85 pprev.extensions.imap;
      ioncube-loader = markBrokenOn85 pprev.extensions.ioncube-loader;
      openswoole = markBrokenOn85 pprev.extensions.openswoole;
      pdo_oci = markBrokenOn85 pprev.extensions.pdo_oci;
      pdo_sqlsrv = markBrokenOn85 pprev.extensions.pdo_sqlsrv;
      spx = markBrokenOn85 pprev.extensions.spx;
      swoole = markBrokenOn85 pprev.extensions.swoole;

      # Customized core extensions
      dom = mkExtension {
        name = "dom";
        buildInputs = [
          libxml2
          lexbor
        ];
        configureFlags = [
          "--enable-dom"
        ];
        env = lib.optionalAttrs (lib.versionAtLeast php.version "8.5") {
          NIX_CFLAGS_COMPILE = "-I${php.unwrapped.dev}/include/php/ext/lexbor";
        };
        doCheck = false; ## FIXME
      };

      filter = mkExtension {
        name = "filter";
        buildInputs = [ pcre2 ];

        ## There is a test-harness problem here. The updates circa 2026-10-21 introduced
        ## new types of tests, which spawn more subprocesses. These produce errors
        ## like `Call to undefined function filter_input()`; presumably, the subprocesses
        ## don't find `filter.so` because of some interaction with nix's isolation.
        ## This is a problem with the test-harness itself, and we want to use the new fixes, so...
        postPatch = ''
            rm -f ext/filter/tests/oom_filter_input.phpt \
                  ext/filter/tests/oom_filter_input_array.phpt \
                  ext/filter/tests/oom_filter_default_encoded.phpt
          '';
      };

      intl = mkExtension {
        name = "intl";
        buildInputs = [
          ## [Jun 2025] `Civi\Core\FormatTest` starts failing if we use newer icu70+.
          ## Of course, this doesn't make much sense, and maybe we're missing something. But for now...
          ## - We should have continuity in testing, so older PHP versions will stay on icu64.
          ## - We should also be able to test where the world is going, so newer PHP versions use icu73.
          (if lib.versionAtLeast php.version "8.4" then icu73 else icu64)
        ];
      };

      opcache = mkExtension {
        name = "opcache";
        includeInPHPIniFile = (lib.versionOlder php.version "8.5");
        buildInputs =
          [ pcre2 ]
          ++ lib.optional (
            !stdenv.hostPlatform.isDarwin && lib.meta.availableOn stdenv.hostPlatform valgrind
          ) valgrind.dev;
        configureFlags = lib.optional php.ztsSupport "--disable-opcache-jit";
        zendExtension = true;
        postPatch = lib.optionalString stdenv.hostPlatform.isDarwin ''
          # Tests are flaky on darwin
          rm ext/opcache/tests/blacklist.phpt
          rm ext/opcache/tests/bug66338.phpt
          rm ext/opcache/tests/bug78106.phpt
          rm ext/opcache/tests/issue0115.phpt
          rm ext/opcache/tests/issue0149.phpt
          rm ext/opcache/tests/revalidate_path_01.phpt
        '';
        # Tests launch the builtin webserver.
        __darwinAllowLocalNetworking = true;
      };
    }
    // lib.optionalAttrs (lib.versionAtLeast php.version "8.5") {
      uri = mkExtension {
        name = "uri";
        includeInPHPIniFile = false;
        buildInputs = [
          lexbor
        ];
      };
      lexbor = mkExtension {
        name = "lexbor";
        includeInPHPIniFile = false;
      };
    };
}
