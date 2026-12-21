# Pantallas, permisos y formularios

Quién puede entrar a cada archivo, con qué método y qué pasa si no corresponde. Es la referencia para escribir
`requiere_login()` / `requiere_rol()` y para las pruebas negativas.

## Matriz

| Archivo | Método | Invitado | Cliente | Admin | CSRF | Si no corresponde |
|---|---|---|---|---|---|---|
| `index.php` | GET | sí | → `panel.php` | → `panel.php` | — | — |
| `iniciar_sesion.php` | POST | sí | — | — | sí | vuelve a `index.php` con error |
| `registro.php` | GET | sí | → `panel.php` | → `panel.php` | — | — |
| `guardar_usuario.php` | POST | sí | — | — | sí | vuelve a `registro.php` con errores |
| `captcha.php` | GET | sí | — | — | — | — |
| `cerrar_sesion.php` | POST | → `index.php` | sí | sí | sí | — |
| `panel.php` | GET | → `index.php` | botonera | estadísticas y accesos | — | — |
| `crear_incidencia.php` | GET | → `index.php` | sí | 403 | — | — |
| `guardar_incidencia.php` | POST | → `index.php` | sí | 403 | sí | vuelve al formulario con errores |
| `ver_incidencias.php` | GET | → `index.php` | las suyas sin terminar | → `admin/incidencias.php` | — | — |
| `ver_incidencia.php?id=` | GET | → `index.php` | solo si es suya | cualquiera | — | 404 «La incidencia no existe» |
| `eliminar_incidencia.php` | POST | → `index.php` | suya y `pendiente` | 403 | sí | mensaje y vuelta al listado |
| `finalizadas.php` | GET | → `index.php` | las suyas | todas, con usuario | — | — |
| `imagen.php?id=` | GET | → `index.php` | solo de una incidencia suya | cualquiera | — | 404 |
| `admin/incidencias.php` | GET | → `index.php` | 403 | sí | — | — |
| `admin/actualizar_incidencia.php` | POST | → `index.php` | 403 | sí | sí | mensaje y vuelta al listado |

Notas:

- Una incidencia ajena responde **igual** que una inexistente (404 con el mismo texto). Si respondiera 403, se
  podría averiguar qué IDs existen.
- La comprobación de dueño va dentro de la consulta: `WHERE id = ? AND usuario_id = ?`. No se trae la fila y
  se compara después.
- El administrador no crea ni elimina incidencias: la consigna le da ver, filtrar, cambiar el estado y
  responder.
- «Cerrar sesión» es un botón dentro de un formulario `POST`. Con un enlace `GET`, cualquier página externa
  podría cerrar la sesión del usuario con una etiqueta `<img>`.

## Formularios y validaciones

Todas las validaciones se hacen en PHP. Los atributos HTML (`required`, `maxlength`) ayudan al usuario pero no
cuentan como validación.

### Login (`index.php` → `iniciar_sesion.php`)

- `usuario` y `clave` no vacíos.
- Error único para usuario inexistente y clave incorrecta: «Usuario o contraseña incorrectos».
- Al entrar: `session_regenerate_id(true)` y se guardan `usuario_id`, `nombre` y `rol` en la sesión.

### Registro (`registro.php` → `guardar_usuario.php`)

| Campo | Regla |
|---|---|
| `nombre` | 2 a 80 caracteres |
| `usuario` | 3 a 30 caracteres; letras minúsculas, números, punto o guion bajo; que no exista |
| `clave` | 8 caracteres o más |
| `clave2` | igual a `clave` |
| `captcha` | igual al código guardado en la sesión, sin distinguir mayúsculas; el código se descarta después de cada intento |

El registro siempre crea usuarios con rol `cliente`. El rol no viaja en el formulario.

### Nueva incidencia (`crear_incidencia.php` → `guardar_incidencia.php`)

| Campo | Regla |
|---|---|
| `categoria_id` | entero que exista en `categorias` |
| `titulo` | 5 a 120 caracteres |
| `descripcion` | 10 a 2000 caracteres |
| `prioridad` | `baja`, `media` o `alta` |
| `imagen` | opcional; ver [ADR-0004](../adr/0004-validacion-del-tipo-real-de-la-imagen.md) y [ADR-0005](../adr/0005-almacenamiento-y-entrega-de-imagenes.md) |

Si hay errores, el formulario vuelve con los valores cargados (salvo la imagen, que el navegador no puede
reenviar) y un mensaje por campo.

### Cambio de estado (`admin/incidencias.php` → `admin/actualizar_incidencia.php`)

Cada fila del listado tiene «Cambiar estado», un `<details>` con el formulario. Al guardar se vuelve al listado
con los mismos filtros (el campo oculto `filtros` se reconstruye solo con las cuatro claves conocidas). Si hay
un error, se reabre el formulario de esa fila con lo escrito. `finalizada_en` se completa al resolver o
rechazar, se conserva si ya estaba finalizada y vuelve a `NULL` si se reabre.

| Campo | Regla |
|---|---|
| `id` | entero de una incidencia existente |
| `estado` | uno de los cuatro estados |
| `respuesta` | obligatoria si `estado` es `resuelta` o `rechazada`; hasta 2000 caracteres |

### Filtros (`admin/incidencias.php`, por `GET`)

| Parámetro | Regla |
|---|---|
| `estado` | vacío o uno de los cuatro estados |
| `categoria` | vacío o un `id` existente |
| `desde`, `hasta` | vacío o fecha `AAAA-MM-DD` válida según `checkdate()`; si `desde` > `hasta`, se avisa y no se filtra por fecha |

Los filtros se combinan con `AND`. El SQL se arma sumando condiciones fijas y los valores siempre van como
parámetros.
