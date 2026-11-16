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
              pkgs.mysql84
              laravel
              tex
            ];
            shellHook = ''
              export SHELL="${pkgs.zsh}/bin/zsh"
              export SAIL_DOCKER_BINARY=podman
              export SAIL_FILES="compose.yaml:compose.podman.yaml"

              # --- Mailpit ---
              MAILPIT_LOG="''${TMPDIR:-/tmp}/mailpit-dev.log"
              ${pkgs.mailpit}/bin/mailpit >"$MAILPIT_LOG" 2>&1 &
              MAILPIT_PID=$!

              # --- MySQL ---
              MYSQL_DIR="''${XDG_DATA_HOME:-$HOME/.local/share}/csc348-mysql"
              MYSQL_SOCK="$MYSQL_DIR/mysql.sock"
              MYSQL_LOG="$MYSQL_DIR/mysqld.log"
              MYSQL_STARTED=""

              # First run only: create the data directory (root user, no password)
              if [ ! -d "$MYSQL_DIR/data" ]; then
                mkdir -p "$MYSQL_DIR"
                ${pkgs.mysql84}/bin/mysqld --no-defaults --initialize-insecure \
                  --basedir=${pkgs.mysql84} \
                  --datadir="$MYSQL_DIR/data" >"$MYSQL_LOG" 2>&1
              fi

              # Start it unless another shell already has it running
              if ! mysqladmin --socket="$MYSQL_SOCK" -u root ping >/dev/null 2>&1; then
                ${pkgs.mysql84}/bin/mysqld --no-defaults \
                  --basedir=${pkgs.mysql84} \
                  --datadir="$MYSQL_DIR/data" \
                  --socket="$MYSQL_SOCK" \
                  --pid-file="$MYSQL_DIR/mysqld.pid" \
                  --bind-address=127.0.0.1 --port=3306 \
                  --mysqlx=OFF \
                  >>"$MYSQL_LOG" 2>&1 &
                MYSQL_STARTED=1
                for i in $(seq 1 30); do
                  mysqladmin --socket="$MYSQL_SOCK" -u root ping >/dev/null 2>&1 && break
                  sleep 1
                done
                mysql --socket="$MYSQL_SOCK" -u root -e \
                  "CREATE DATABASE IF NOT EXISTS coursework_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
              fi

              # --- Cleanup on exit ---
              stop_mailpit() {
                if [ -n "$MAILPIT_PID" ] && kill -0 "$MAILPIT_PID" 2>/dev/null; then
                  kill "$MAILPIT_PID" 2>/dev/null
                  wait "$MAILPIT_PID" 2>/dev/null
                fi
              }

              stop_mysql() {
                if [ -n "$MYSQL_STARTED" ]; then
                  mysqladmin --socket="$MYSQL_SOCK" -u root shutdown 2>/dev/null
                fi
              }

              cleanup() {
                stop_mailpit
                stop_mysql
              }
              trap cleanup EXIT HUP INT TERM

              echo "Laravel 13: $(php -v | head -n1) | node $(node -v)"
              echo "Composer: $(composer --version)"
              echo "Installer: $(laravel --version)"
              echo "Mailpit: started (pid $MAILPIT_PID) — SMTP 1025, dashboard http://127.0.0.1:8025"
              echo "Mailpit log: $MAILPIT_LOG"
              echo "MySQL: 127.0.0.1:3306 (root, no password), db coursework_app"
              echo "MySQL log: $MYSQL_LOG"
              echo "LaTeX: $(pdflatex --version | head -n1)"
              alias sail='./vendor/bin/sail'
            '';
          };
        }
      );
    };
}
