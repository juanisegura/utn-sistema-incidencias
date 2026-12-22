#!/usr/bin/env bash
# Recorrido del sitio con pedidos HTTP (P-50 y P-51). Usa los usuarios de prueba y borra lo que crea.
# Uso: scripts/probar-sitio.sh [URL]
set -u
sitio=${1:-https://incidencias.tuportafolio.com.ar}
sitio=${sitio%/}
acceso=${ACCESO:-utn:mesa-de-ayuda-2026}
temporal=$(mktemp -d)
trap 'rm -rf "$temporal"' EXIT
fallas=0

probar() { # nombre, valor obtenido, patrón esperado
    if [[ $2 == $3 ]]; then
        echo "OK     $1"
    else
        echo "FALLA  $1 (dio «${2:0:80}»)"
        fallas=$((fallas + 1))
    fi
}
pedir() { # sesión, página, opciones de curl
    local sesion=$temporal/$1 pagina=$2
    shift 2
    curl -s -m 30 -u "$acceso" -b "$sesion" -c "$sesion" "$@" "$sitio/$pagina"
}
codigo() { pedir "$@" -o /dev/null -w '%{http_code} %{redirect_url}'; }
token() { pedir "$1" "$2" | grep -o 'name="csrf" value="[^"]*"' | head -1 | cut -d'"' -f4; }
entrar() { codigo "$1" iniciar_sesion.php --form-string "csrf=$(token "$1" index.php)" --form-string "usuario=$2" --form-string "clave=$3"; }
crear() { # archivo de imagen
    codigo cliente guardar_incidencia.php --form-string "csrf=$(token cliente crear_incidencia.php)" \
        --form-string categoria_id=1 --form-string prioridad=media --form-string 'titulo=Prueba del recorrido' \
        --form-string 'descripcion=Incidencia creada por el recorrido de prueba.' -F "imagen=@$1"
}
cambiar() { # estado, respuesta
    codigo admin admin/actualizar_incidencia.php --form-string "csrf=$(token admin admin/incidencias.php)" \
        --form-string "id=$id" --form-string "estado=$1" --form-string "respuesta=$2" --form-string filtros=
}

base64 -d > "$temporal/foto.png" <<< 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg=='
echo '<?php echo 1;' > "$temporal/falsa.jpg"

if [[ $sitio == https://* ]]; then
    probar 'P-53 sin la clave de acceso' "$(curl -s -m 30 -o /dev/null -w '%{http_code}' "$sitio/index.php")" 401
fi
probar 'P-03 panel sin sesión' "$(codigo nadie panel.php)" '302 */index.php'
probar 'P-02 clave incorrecta' "$(entrar nadie admin incorrecta)" '302 */index.php'
probar 'P-01 entra admin' "$(entrar admin admin admin123)" '302 */panel.php'
probar 'P-25 estadísticas' "$(pedir admin panel.php)" '*Red y Wi-Fi*'
probar 'entra un cliente' "$(entrar cliente lfernandez alumna2026)" '302 */panel.php'
probar 'entra otro cliente' "$(entrar otro mgomez docente2026)" '302 */panel.php'
probar 'P-04 cliente en admin/' "$(codigo cliente admin/incidencias.php)" '403*'
probar 'P-32 archivo falso' "$(crear "$temporal/falsa.jpg")" '302 */crear_incidencia.php'

creada=$(crear "$temporal/foto.png")
probar 'P-10 y P-30 crear con imagen' "$creada" '302 */ver_incidencia.php?id=*'
id=${creada##*id=}
if [[ $id =~ ^[0-9]+$ ]]; then
    probar 'P-30 ver la imagen' "$(pedir cliente "imagen.php?id=$id" -o /dev/null -w '%{http_code} %{content_type}')" '200 image/png'
    probar 'P-43 incidencia ajena' "$(codigo otro "ver_incidencia.php?id=$id")" '404*'
    probar 'P-44 imagen ajena' "$(codigo otro "imagen.php?id=$id")" '404*'
    probar 'P-40 eliminar sin token' "$(codigo cliente eliminar_incidencia.php --form-string "id=$id")" '400*'
    cambiar resuelta '' > /dev/null
    probar 'P-23 resolver sin respuesta' "$(pedir cliente ver_incidencias.php)" "*ver_incidencia.php?id=$id\"*"
    cambiar resuelta 'Respuesta del recorrido.' > /dev/null
    probar 'P-24 finalizada con respuesta' "$(pedir cliente finalizadas.php)" '*Respuesta del recorrido.*'
    cambiar pendiente '' > /dev/null
    codigo cliente eliminar_incidencia.php --form-string "csrf=$(token cliente crear_incidencia.php)" --form-string "id=$id" > /dev/null
    probar 'P-35 eliminar la incidencia' "$(codigo cliente "ver_incidencia.php?id=$id")" '404*'
fi
probar 'includes/ cerrado' "$(codigo nadie includes/config.php)" '403*'
probar 'subidas/ cerrado' "$(codigo nadie subidas/.htaccess)" '403*'

if [ "$fallas" -gt 0 ]; then
    echo "FALLÓ: $fallas"
    exit 1
fi
echo 'Todo OK'
