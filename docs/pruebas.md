# Plan de pruebas

Pruebas manuales en el navegador, más algunas con `curl` donde hace falta mandar algo que el formulario no
deja (un token falso, un ID ajeno). Cada una se marca con la fecha y el commit en que pasó. Las que terminan
en «(neg.)» comprueban que algo **no** se pueda hacer.

Datos: los del SQL de prueba. «Cliente A» y «Cliente B» son los dos clientes de prueba.

## Acceso

| ID | Prueba | Esperado | Resultado |
|---|---|---|---|
| P-01 | Login con `admin` / `admin123` | Entra al panel con estadísticas | 2026-12-21, H2: entra al panel de administrador |
| P-02 | Login con clave incorrecta y con usuario inexistente (neg.) | El mismo mensaje en los dos casos | 2026-12-21, H2: mismo mensaje; con usuario inexistente igual se calcula un hash |
| P-03 | Abrir `panel.php` sin sesión (neg.) | Redirige a `index.php` | 2026-12-21, H2: 302 a `index.php` |
| P-04 | Cliente abre `admin/incidencias.php` (neg.) | 403 | |
| P-05 | Admin abre `crear_incidencia.php` (neg.) | 403 | |
| P-06 | Cliente ve la botonera con las cuatro opciones | Crear, pendientes, finalizadas, cerrar sesión | 2026-12-21, H2: las cuatro opciones; «Cerrar sesión» es un POST con token |
| P-07 | Registro con CAPTCHA correcto | Usuario creado con rol `cliente`; se puede loguear | 2026-12-21, H2: el código en minúsculas también vale; el usuario nuevo entra como cliente |
| P-08 | Registro con CAPTCHA incorrecto, y reenviando el mismo código dos veces (neg.) | Rechaza; el código no se reutiliza | 2026-12-21, H2: rechaza el código incorrecto y el reutilizado |
| P-09 | Registro con usuario existente, clave corta, claves distintas (neg.) | Un mensaje por campo, los datos cargados se conservan | 2026-12-21, H2: un mensaje por campo; conserva nombre y usuario |

## Cliente

| ID | Prueba | Esperado | Resultado |
|---|---|---|---|
| P-10 | Crear incidencia completa sin imagen | Queda `pendiente` con la fecha actual | |
| P-11 | Crear con título vacío, prioridad inventada, categoría inexistente (neg.) | Rechaza con mensajes por campo | |
| P-12 | El desplegable de categorías sale de la tabla | Agregar una categoría en la base la muestra | |
| P-13 | Cliente A ve sus incidencias y ninguna de B | Solo las suyas, con las seis columnas | |
| P-14 | Eliminar una pendiente propia | Se borra la fila | |
| P-15 | Eliminar una propia `en_proceso` mandando el POST a mano (neg.) | No se borra; mensaje | |

## Administración

| ID | Prueba | Esperado | Resultado |
|---|---|---|---|
| P-20 | Listado completo | Todas, con nombre de usuario y categoría | |
| P-21 | Filtros por estado, categoría, rango de fechas y combinados; fecha inválida (`2026-02-30`) | Resultados correctos; la fecha inválida avisa | |
| P-22 | Pasar a `en_proceso` con respuesta | Guarda estado y respuesta; sin fecha de finalización | |
| P-23 | Pasar a `resuelta` y a `rechazada` sin respuesta (neg.) | Rechaza | |
| P-24 | Resolver con respuesta y ver `finalizadas.php` | Aparece con fecha de finalización y respuesta; reabrirla le quita la fecha | |
| P-25 | Estadísticas | Total = pendientes + finalizadas; coincide con un `COUNT` a mano | |
| P-26 | Empate de categorías | Muestra las dos categorías empatadas | |

## Imágenes

| ID | Prueba | Esperado | Resultado |
|---|---|---|---|
| P-30 | Subir JPEG, PNG y WebP chicos | Se guardan y se ven en el listado y el detalle | |
| P-31 | Subir una imagen de 3 MB + 1 byte (neg.) | Rechaza con el tamaño en el mensaje | |
| P-32 | Subir un `.php` y un `.txt` renombrados a `.jpg`, y un GIF (neg.) | Rechaza los tres | |
| P-33 | Subir dos veces el mismo archivo | Dos nombres distintos en disco | |
| P-34 | Borrar la carpeta del mes y subir | La carpeta se vuelve a crear | |
| P-35 | Eliminar una incidencia con imagen | Desaparecen la fila y el archivo | |

## Seguridad

Además de la tabla: el ID de sesión cambia al iniciar sesión (`session_regenerate_id`) y la cookie sale con
`HttpOnly` y `SameSite=Lax` (comprobado el 2026-12-21, H2). `requiere_rol('admin')` devuelve la página «Sin
permiso» (403) a un cliente y deja pasar al administrador.

| ID | Prueba | Esperado | Resultado |
|---|---|---|---|
| P-40 | POST a eliminar, actualizar y cerrar sesión sin token o con token falso (neg.) | Rechaza sin cambios | Parcial 2026-12-21, H2: login y cerrar sesión sin token o con token falso dan 400; un GET a `cerrar_sesion.php` no cierra. Falta eliminar y actualizar (H3, H4) |
| P-41 | Mandar campos con tipos raros (`id=abc`, arreglos en lugar de texto) (neg.) | Rechaza sin errores de PHP en pantalla | Parcial 2026-12-21, H2: arreglos en el login, sin errores. Falta en formularios de H3 y H4 |
| P-42 | Título y respuesta con `<script>alert(1)</script>` | Se muestra como texto en todas las vistas | |
| P-43 | Cliente A abre `ver_incidencia.php?id=` de una de B (neg.) | 404, igual que un ID inexistente | |
| P-44 | Cliente A abre `imagen.php?id=` de una de B y pide la imagen por `subidas/…` (neg.) | 404 y 403 | |

## Entrega

| ID | Prueba | Esperado | Resultado |
|---|---|---|---|
| P-50 | Recorrido completo en la URL online | P-01, P-07, P-10, P-22, P-30 y P-35 pasan online | |
| P-51 | ZIP descomprimido en una carpeta nueva, base vacía, `root` sin contraseña | Importa, inicia sesión con `admin` y funciona sin tocar archivos | |
| P-52 | Importar `sql/phpintermedio.sql` en una base vacía | Sin errores ni advertencias | 2026-12-21, H1: MariaDB 10.4.34, MariaDB 11.8 y MySQL 8.4 sin errores; la FK impide borrar una categoría usada |
