{
  description = "CSC348 Laravel dev shell";
  inputs.nixpkgs.url = "github:nixos/nixpkgs/nixos-unstable";

  outputs =
    { self, nixpkgs }:
    let
      systems = [
        "x86_64-linux"
        "aarch64-linux"
        "x86_64-darwin"
        "aarch64-darwin"
      ];
      forAll = nixpkgs.lib.genAttrs systems;
    in
    {
      devShells = forAll (
        system:
        let
          pkgs = nixpkgs.legacyPackages.${system};

          php = pkgs.php85.withExtensions (
            { enabled, all }:
            enabled
            ++ [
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
            ]
          );

          laravel = pkgs.laravel.override {
            php = php;
            nodejs = pkgs.nodejs_24;
          };

          # LaTeX for the coursework PDF (cw1-submission.tex).
          # texliveSmall already covers most of these; they are listed so
          # the template's requirements are explicit.
          tex = pkgs.texliveSmall.withPackages (
            ps: with ps; [
              latexmk
              listings
              xcolor
              url
              booktabs
              fancyhdr
              hyperref
              geometry
              lm
              etoolbox
            ]
          );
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
              pkgs.lazysql
              laravel
              tex
            ];
            shellHook = ''
              export SHELL="${pkgs.zsh}/bin/zsh"
              export SAIL_DOCKER_BINARY=podman
              export SAIL_FILES="compose.yaml:compose.podman.yaml"

              # Start Mailpit
              MAILPIT_LOG="''${TMPDIR:-/tmp}/mailpit-dev.log"
              ${pkgs.mailpit}/bin/mailpit >"$MAILPIT_LOG" 2>&1 &
              MAILPIT_PID=$!

              # Stop mailpit
              stop_mailpit() {
                if [ -n "$MAILPIT_PID" ] && kill -0 "$MAILPIT_PID" 2>/dev/null; then
                  kill "$MAILPIT_PID" 2>/dev/null
                  wait "$MAILPIT_PID" 2>/dev/null
                fi
              }
              trap stop_mailpit EXIT HUP INT TERM

              echo "Laravel 13: $(php -v | head -n1) | node $(node -v)"
              echo "Composer: $(composer --version)"
              echo "Installer: $(laravel --version)"
              echo "Mailpit: started (pid $MAILPIT_PID) — SMTP 1025, dashboard http://127.0.0.1:8025"
              echo "Mailpit log: $MAILPIT_LOG"
              echo "LaTeX: $(pdflatex --version | head -n1)"
              alias sail='./vendor/bin/sail'
            '';
          };
        }
      );
    };
}
