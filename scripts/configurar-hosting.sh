#!/usr/bin/env bash
# Pide los datos de la base del hosting y los guarda en includes/config.local.php del servidor. La clave no se
# muestra ni queda en el historial. Con --importar carga además sql/phpintermedio.sql, que borra lo que haya.
#
#   SITIO_SSH=<alias> SITIO_CARPETA=<carpeta en el servidor> scripts/configurar-hosting.sh [--importar]
set -euo pipefail
cd "$(dirname "$0")/.."

: "${SITIO_SSH:?falta el alias SSH}" "${SITIO_CARPETA:?falta la carpeta del servidor}"

read -rp 'Nombre completo de la base: ' base
read -rp 'Usuario de la base: ' usuario
read -rsp 'Clave: ' clave
echo

# Se prueba la conexión antes de escribir el archivo.
printf '%s\n%s\n%s\n' "$base" "$usuario" "$clave" | ssh "$SITIO_SSH" "cd '$SITIO_CARPETA' && mkdir -p includes && umask 077 && php -r '
[\$base, \$usuario, \$clave] = array_map(fn() => rtrim(fgets(STDIN), \"\n\"), range(1, 3));
try {
    new PDO(\"mysql:host=localhost;dbname=\$base\", \$usuario, \$clave);
} catch (PDOException \$e) {
    fwrite(STDERR, \"No se pudo conectar: \" . \$e->getMessage() . \"\n\");
    exit(1);
}
\$datos = [\"modo\" => \"produccion\", \"db_nombre\" => \$base, \"db_usuario\" => \$usuario, \"db_clave\" => \$clave];
file_put_contents(\"includes/config.local.php\", \"<?php\nreturn \" . var_export(\$datos, true) . \";\n\");
echo \"Configuración guardada\n\";
'"

if [ "${1:-}" = "--importar" ]; then
    # En el hosting la base ya existe y tiene otro nombre: se sacan CREATE DATABASE y USE.
    sed -e '/^CREATE DATABASE/,/;$/d' -e '/^USE /d' sql/phpintermedio.sql | ssh "$SITIO_SSH" "cd '$SITIO_CARPETA' && php -r '
\$c = require \"includes/config.local.php\";
\$pdo = new PDO(\"mysql:host=localhost;charset=utf8mb4;dbname=\" . \$c[\"db_nombre\"], \$c[\"db_usuario\"], \$c[\"db_clave\"]);
\$pdo->exec(stream_get_contents(STDIN));
\$pdo = new PDO(\"mysql:host=localhost;charset=utf8mb4;dbname=\" . \$c[\"db_nombre\"], \$c[\"db_usuario\"], \$c[\"db_clave\"]);
echo \$pdo->query(\"SELECT COUNT(*) FROM incidencias\")->fetchColumn(), \" incidencias cargadas\n\";
'"
fi
