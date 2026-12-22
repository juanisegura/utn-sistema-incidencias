#!/usr/bin/env bash
# Publica el commit actual en el hosting (docs/adr/0010 y 0014).
#
#   SITIO_SSH=<alias> SITIO_CARPETA=<carpeta en el servidor> scripts/publicar.sh            muestra los cambios
#   SITIO_SSH=<alias> SITIO_CARPETA=<carpeta en el servidor> scripts/publicar.sh --aplicar  los sube
#
# La carpeta del servidor es relativa al home de la cuenta. No toca config.local.php ni las imágenes subidas.
set -euo pipefail
cd "$(dirname "$0")/.."

: "${SITIO_SSH:?falta el alias SSH}" "${SITIO_CARPETA:?falta la carpeta del servidor}"

# Acceso para la corrección. Es público a propósito: está en el README.
usuario=utn
clave=mesa-de-ayuda-2026

if [ -n "$(git status --porcelain)" ]; then
    echo "Hay cambios sin commitear"
    exit 1
fi

# La carpeta tiene que existir: la crea el panel del hosting junto con el subdominio.
casa=$(ssh "$SITIO_SSH" "test -d '$SITIO_CARPETA' && pwd") || { echo "No existe $SITIO_CARPETA en el servidor"; exit 1; }
claves="$casa/.htpasswd-incidencias"

temporal=$(mktemp -d)
trap 'rm -rf "$temporal"' EXIT
git archive HEAD -- . ':!docs' ':!scripts' ':!sql' ':!*.md' ':!USO_IA.txt' ':!.editorconfig' ':!.gitignore' \
    | tar -x -C "$temporal"

cat > "$temporal/.htaccess" <<FIN
AuthType Basic
AuthName "TP Incidencias"
AuthUserFile $claves
Require valid-user

DirectoryIndex index.php
Options -Indexes

RewriteEngine On
RewriteCond %{HTTPS} !=on
RewriteCond %{HTTP:X-Forwarded-Proto} !=https
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [R=301,L]
FIN

opciones=(-rlpt --checksum --delete --itemize-changes --chmod=D755,F644
    --exclude=/includes/config.local.php --filter='protect /subidas/*/')

if [ "${1:-}" != "--aplicar" ]; then
    rsync "${opciones[@]}" --dry-run "$temporal/" "$SITIO_SSH:$SITIO_CARPETA/"
    echo "Prueba: no se subió nada. Con --aplicar se publica."
    exit 0
fi

# Primero la clave: si faltara el archivo, el sitio respondería 500.
printf '%s:%s\n' "$usuario" "$(openssl passwd -apr1 "$clave")" \
    | ssh "$SITIO_SSH" "cat > '$claves' && chmod 644 '$claves'"
rsync "${opciones[@]}" "$temporal/" "$SITIO_SSH:$SITIO_CARPETA/"
