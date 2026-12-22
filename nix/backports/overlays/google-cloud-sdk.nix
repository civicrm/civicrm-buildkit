final: prev: {
  google-cloud-sdk = prev.google-cloud-sdk.override {
    python3 =
      let
        # remove ASAP: https://github.com/googleapis/google-api-python-client/issues/2554
        pythonCustom = final.python3.override {
          self = pythonCustom;
          packageOverrides = _: super: {
            # include a compatible pyopenssl version: https://github.com/NixOS/nixpkgs/issues/379291
            # remove ASAP: https://github.com/googleapis/google-api-python-client/issues/2554
            pyopenssl = super.pyopenssl.overridePythonAttrs (old: rec {
              version = "24.2.1";
              src = old.src.override {
                tag = version;
                hash = "sha256-/TQnDWdycN4hQ7ZGvBhMJEZVafmL+0wy9eJ8hC6rfio=";
              };
              disabledTests = old.disabledTests ++ [
                "test_shutdown_closed"
                "test_closed"
              ];
            });
          };
        };
      in
      pythonCustom;
  };
}
