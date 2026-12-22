{
  nixpkgs ? import ../pins/25.05.nix,
  overlays ? [ ],
  ...
}@args:

let
  nixphpOverlays = import ./overlays.nix;
  nixpkgsArgs = (builtins.removeAttrs args [ "nixpkgs" ]) // {
    overlays = nixphpOverlays ++ overlays;
  };
in
import nixpkgs nixpkgsArgs
