#!/usr/bin/env bash
# Importa sql/phpintermedio.sql en los motores de prueba locales (contenedores con root sin contraseña).
# Uso: scripts/base-local.sh [puerto ...]   (por defecto 33061 MariaDB 11, 33062 MySQL 8.4, 33063 MariaDB 10.4)
set -euo pipefail
cd "$(dirname "$0")/.."

puertos=("$@")
[ ${#puertos[@]} -eq 0 ] && puertos=(33061 33062 33063)

for puerto in "${puertos[@]}"; do
    printf '%s: ' "$puerto"
    mariadb --protocol=TCP -h 127.0.0.1 -P "$puerto" -u root --skip-ssl-verify-server-cert --show-warnings < sql/phpintermedio.sql
    mariadb --protocol=TCP -h 127.0.0.1 -P "$puerto" -u root --skip-ssl-verify-server-cert -N -e \
        "SELECT VERSION(), (SELECT COUNT(*) FROM phpintermedio.incidencias) AS incidencias"
done
