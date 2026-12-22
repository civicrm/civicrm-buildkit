# nixphp

Overlays on top of `nixpkgs` v25.05 providing backported PHP runtimes, extensions, and supporting packages (migrated from the `pkgs2505-addenda` branch).

## Included Updates

- **PHP runtimes (`overlays/php.nix`, `overlays/lexbor.nix`)**:
  - `php81` (8.1.34 + security patches), `php82` (8.2.37), `php83` (8.3.38), `php84` (8.4.29, default `php`), `php85` (8.5.14), `php86` (8.6.1)
  - Updated PECL extensions: `imagick` (3.8.1), `memcached` (3.4.0), `redis` (6.3.0), `xdebug` (3.5.0), `yaml` (2.2.5)
  - Core extension adjustments (`dom` + `lexbor`, `filter` test fixes, `intl` ICU 64/73 split, `opcache` / `uri` / `lexbor` INI handling for PHP 8.5+)
- **MySQL 9.3 (`overlays/mysql93.nix`)**: Adds `mysql93` (9.3.0)
- **Redis (`overlays/redis.nix`)**: Updates `redis` (7.2.7 -> 7.2.11)
- **Google Cloud SDK (`overlays/google-cloud-sdk.nix`)**: Pins compatible `pyopenssl` (24.2.1)

## Usage

### 1. Drop-in overlaid `pkgs` (uses pinned NixOS 25.05 by default)

```nix
let
  pkgs = import /path/to/nixphp { };
in
pkgs.php85
```

### 2. Apply overlays to your own `nixpkgs` v25.05

Using the overlay list (`overlays.nix`):

```nix
import <nixpkgs-25.05> {
  overlays = import /path/to/nixphp/overlays.nix;
}
```

Or as a single composed overlay (`overlay.nix`):

```nix
import <nixpkgs-25.05> {
  overlays = [ (import /path/to/nixphp/overlay.nix) ];
}
```

## Verification

```sh
nix-build --no-out-link examples/trial81.nix examples/trial82.nix examples/trial83.nix examples/trial84.nix examples/trial85.nix examples/trial86.nix
```
