#!/usr/bin/env bash
# R1-01: Start an isolated local MariaDB 12.3 development instance.
# Does not stop/change Ubuntu's MariaDB 11.8 on port 3306.
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."

NAME="khorepo-mariadb-12-3"
VOLUME="khorepo-mariadb-12-3-data"
ENV_DIR="${HOME}/.config/khorepo"
ENV_FILE="${ENV_DIR}/mariadb-12.3.env"
HOST_PORT="3307"

command -v docker >/dev/null || { echo "ERROR: Docker not found"; exit 1; }
command -v python3 >/dev/null || { echo "ERROR: python3 not found"; exit 1; }

if docker container inspect "$NAME" >/dev/null 2>&1; then
  echo "Container $NAME already exists. Not modifying it."
  if [[ "$(docker inspect -f '{{.State.Running}}' "$NAME")" != "true" ]]; then
    echo "Start it with: docker start $NAME"
    exit 1
  fi
elif [[ -e "$ENV_FILE" ]]; then
  echo "ERROR: Saved env exists but container is absent; refusing to reuse secrets or volume blindly: $ENV_FILE"
  exit 1
else
  if ! docker info >/dev/null 2>&1; then
    echo "ERROR: Docker daemon unavailable or permission denied."
    exit 1
  fi
  if [[ -e .env ]] && ! grep -Eq '^DB_PORT=(3306|3307)$' .env; then
    echo "ERROR: .env uses a custom DB_PORT. Refusing to overwrite it."
    exit 1
  fi
  mkdir -p "$ENV_DIR"
  chmod 700 "$ENV_DIR"
  umask 077
  ROOT_PASSWORD="$(python3 -c 'import secrets; print(secrets.token_hex(24))')"
  APP_PASSWORD="$(python3 -c 'import secrets; print(secrets.token_hex(24))')"
  cat > "$ENV_FILE" <<EOF
MARIADB_ROOT_PASSWORD=$ROOT_PASSWORD
MARIADB_DATABASE=khorepo
MARIADB_USER=khorepo_app
MARIADB_PASSWORD=$APP_PASSWORD
EOF
  chmod 600 "$ENV_FILE"
  docker volume create "$VOLUME" >/dev/null
  docker run -d \
    --name "$NAME" \
    --restart unless-stopped \
    --publish "127.0.0.1:$HOST_PORT:3306" \
    --env-file "$ENV_FILE" \
    --mount "type=volume,src=$VOLUME,dst=/var/lib/mysql" \
    --health-cmd 'healthcheck.sh --connect --innodb_initialized' \
    --health-interval 5s \
    --health-timeout 5s \
    --health-retries 30 \
    mariadb:12.3 >/dev/null
fi

echo "Checking container readiness..."
healthy=false
for attempt in $(seq 1 60); do
  state="$(docker inspect -f '{{.State.Health.Status}}' "$NAME")"
  if [[ "$state" == "healthy" ]]; then healthy=true; break; fi
  if [[ "$state" == "unhealthy" ]]; then
    echo "ERROR: MariaDB unhealthy. Inspect: docker logs $NAME"
    exit 1
  fi
  sleep 2
done
if [[ "$healthy" != "true" ]]; then echo "ERROR: MariaDB not ready"; exit 1; fi

# Load credentials from locally protected env file; never echo passwords.
set -a
source "$ENV_FILE"
set +a
docker exec -e MYSQL_PWD="$MARIADB_ROOT_PASSWORD" "$NAME" \
  mariadb --user=root -e \
  "CREATE DATABASE IF NOT EXISTS khorepo_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER IF NOT EXISTS 'khorepo_app'@'%' IDENTIFIED BY '$MARIADB_PASSWORD';
   GRANT ALL PRIVILEGES ON khorepo_test.* TO 'khorepo_app'@'%';"

# Read/write only Laravel's ignored local .env. Other app settings remain intact.
python3 - "$MARIADB_PASSWORD" <<'PY'
import pathlib, sys
env = pathlib.Path(".env")
if not env.exists():
    example = pathlib.Path(".env.example")
    if not example.exists():
        raise SystemExit("ERROR: .env and .env.example not found")
    env.write_bytes(example.read_bytes())
values = {
    "DB_CONNECTION": "mariadb",
    "DB_HOST": "127.0.0.1",
    "DB_PORT": "3307",
    "DB_DATABASE": "khorepo",
    "DB_USERNAME": "khorepo_app",
    "DB_PASSWORD": sys.argv[1],
}
lines = env.read_text().splitlines()
out, done = [], set()
for line in lines:
    key = line.split("=", 1)[0].strip()
    if key in values and line.lstrip() == line and "=" in line:
        if key not in done:
            out.append(f"{key}={values[key]}")
            done.add(key)
    else:
        out.append(line)
for key, value in values.items():
    if key not in done:
        out.append(f"{key}={value}")
env.write_text("\n".join(out) + "\n")
env.chmod(0o600)
PY

echo "MariaDB version:"
docker exec -e MYSQL_PWD="$MARIADB_ROOT_PASSWORD" "$NAME" mariadb -uroot -NBe 'SELECT VERSION()'
echo "Ready: 127.0.0.1:3307, databases khorepo and khorepo_test."
echo "Credentials stored only at $ENV_FILE and ignored Laravel .env (not committed)."
echo "Existing Ubuntu MariaDB at 127.0.0.1:3306 is unchanged."
