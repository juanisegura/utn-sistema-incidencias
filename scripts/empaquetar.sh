#!/usr/bin/env bash
# Arma dist/tp-incidencias.zip con lo que necesita el corrector (docs/adr/0011-contenido-del-zip-de-entrega.md).
# Sale de git archive: entra solo lo commiteado en la rama actual.
set -euo pipefail
cd "$(dirname "$0")/.."

zip=dist/tp-incidencias.zip

if [ -n "$(git status --porcelain)" ]; then
    echo "Hay cambios sin commitear y no entrarían en el ZIP:"
    git status --short
    exit 1
fi

mkdir -p dist
rm -f "$zip"
git archive --format=zip --prefix=incidencias/ -o "$zip" HEAD -- . \
    ':!docs' ':!scripts' ':!ESTADO.md' ':!AGENTS.md' ':!CLAUDE.md' ':!.editorconfig' ':!.gitignore'

contenido=$(unzip -Z1 "$zip")

for archivo in index.php README.md USO_IA.txt sql/phpintermedio.sql includes/config.php includes/.htaccess subidas/.htaccess; do
    if ! grep -qxF "incidencias/$archivo" <<< "$contenido"; then
        echo "Falta $archivo en el ZIP"
        exit 1
    fi
done

if grep -E 'config\.local\.php|/subidas/[0-9]|/docs/|/\.git' <<< "$contenido"; then
    echo "El ZIP tiene archivos que no van"
    exit 1
fi

echo "$zip: $(grep -vc '/$' <<< "$contenido") archivos, $(du -h "$zip" | cut -f1), commit $(git rev-parse --short HEAD)"
