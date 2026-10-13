{
  description = "CSC348 Laravel dev shell";
  inputs.nixpkgs.url = "github:nixos/nixpkgs/nixos-unstable";

  outputs = { self, nixpkgs }:
    let
      systems = [ "x86_64-linux" "aarch64-linux" "x86_64-darwin" "aarch64-darwin" ];
      forAll = nixpkgs.lib.genAttrs systems;
    in
    {
      devShells = forAll (system:
        let
          pkgs = nixpkgs.legacyPackages.${system};

          php = pkgs.php85.withExtensions ({ enabled, all }:
            enabled ++ [
              # all.imap
              # all.mongodb
              # all.msgpack
              # all.igbinary
              # all.redis
              # all.swoole
              # all.memcached
              # all.pcov
              # all.imagick
              all.xdebug
            ]);

          laravel = pkgs.laravel.override {
            php = php;
            nodejs = pkgs.nodejs_24;
          };
        in
        {
          default = pkgs.mkShell {
            packages = [
              php
              php.packages.composer
              pkgs.nodejs_24
              pkgs.git
              pkgs.unzip
              pkgs.sqlite
              pkgs.zsh
              pkgs.mailpit
              laravel
            ];
            shellHook = ''
              export SHELL="${pkgs.zsh}/bin/zsh"
              export SAIL_DOCKER_BINARY=podman
              export SAIL_FILES="compose.yaml:compose.podman.yaml"
              echo "Laravel 13: $(php -v | head -n1) | node $(node -v)"
              echo "Composer: $(composer --version)"
              echo "Installer: $(laravel --version)"
              echo "Mailpit: run 'mailpit' (SMTP 1025, dashboard http://127.0.0.1:8025)"
              alias sail='./vendor/bin/sail'
            '';
          };
        });
    };
}
