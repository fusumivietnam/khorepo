#!/usr/bin/env bash
# KhoRepo R1-01 — read-only runtime preflight. No install, restart, or DB writes.
set -euo pipefail

echo "== KhoRepo primary stack preflight (read-only) =="
echo "Target: PHP 8.6.x / MariaDB 12.3.x LTS"
if [[ -r /etc/os-release ]]; then
  . /etc/os-release
  printf "Operating system: %s\n" "${PRETTY_NAME:-unknown}"
fi

for bin in php php8.6 php8.5 composer mariadb mariadbd mariadb-dump; do
  if command -v "$bin" >/dev/null 2>&1; then
    case "$bin" in
      php|php8.6|php8.5) printf '%s: ' "$bin"; "$bin" -r 'echo PHP_VERSION, PHP_EOL;' ;;
      composer) printf '%s: ' "$bin"; "$bin" --version --no-ansi ;;
      *) printf '%s: ' "$bin"; "$bin" --version 2>&1 | head -n 1 ;;
    esac
  else
    printf "%s: NOT INSTALLED\n" "$bin"
  fi
done

if command -v php8.6 >/dev/null 2>&1; then
  echo "PHP 8.6 required extensions:"
  for extension in bcmath curl dom fileinfo intl mbstring pdo_mysql xml zip; do
    if php8.6 -r 'exit(extension_loaded($argv[1]) ? 0 : 1);' "$extension"; then
      echo "  OK $extension"
    else
      echo "  MISSING $extension"
    fi
  done
fi

if command -v mariadb >/dev/null 2>&1; then
  if mariadb --batch --skip-column-names -e 'SELECT VERSION();' 2>/dev/null; then
    echo "MariaDB server version verified over local unix socket."
  else
    echo "MariaDB local socket query unavailable; no database credentials requested."
  fi
fi

if command -v apt-cache >/dev/null 2>&1; then
  echo "APT package candidates (read-only):"
  apt-cache policy php8.6-cli php8.6-mysql mariadb-server | sed -n '1,72p'
fi

echo "Preflight complete. No packages, data, or repository state modified."
