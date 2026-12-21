#!/usr/bin/env bash
# Chequeos rápidos antes de commitear. Sale con error si algo falla.
set -u
cd "$(dirname "$0")/.."

fallas=0

echo "== php -l"
while IFS= read -r -d '' archivo; do
    if ! salida=$(php -l "$archivo" 2>&1); then
        echo "$salida"
        fallas=$((fallas + 1))
    fi
done < <(find . -name '*.php' -not -path './.git/*' -print0)

echo "== consultas armadas con variables"
# Una variable interpolada o concatenada en un string SQL es señal de consulta sin parámetros.
if grep -rnE "\"[^\"]*(SELECT|INSERT|UPDATE|DELETE)[^\"]*\\\$[a-z_]|(SELECT|INSERT|UPDATE|DELETE)[^;]*['\"]\s*\.\s*\\\$[a-z_]" --include='*.php' . ; then
    fallas=$((fallas + 1))
fi

echo "== salida sin escapar"
# Un echo o <?= de una variable que no pasa por htmlspecialchars ni por una función propia de etiquetas.
if grep -rnE "(echo|<\?=)\s+\\\$[a-z_]+\[" --include='*.php' . | grep -v htmlspecialchars ; then
    fallas=$((fallas + 1))
fi

echo "== archivos que no deben estar en git"
if git ls-files --error-unmatch includes/config.local.php >/dev/null 2>&1; then
    echo "includes/config.local.php está versionado"
    fallas=$((fallas + 1))
fi

if [ "$fallas" -gt 0 ]; then
    echo "FALLÓ: $fallas problema(s)"
    exit 1
fi
echo "OK"
