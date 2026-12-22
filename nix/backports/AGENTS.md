This repository provides Nix overlays for `nixpkgs` v25.05, backporting updates to the PHP runtime (`php81`–`php86`), PHP extensions, and companion packages (`lexbor`, `mysql93`, `redis`, `google-cloud-sdk`).

The following files are sample environments of how we like to use PHP:

* `trial81.nix`
* `trial82.nix`
* `trial83.nix`
* `trial84.nix`
* `trial85.nix`
* `trial86.nix`

As long as these are buildable, then our configuration should be sufficient.
Verify builds with `nix-build --no-out-link <file>` so `result` symlinks are not left in the repository root.
