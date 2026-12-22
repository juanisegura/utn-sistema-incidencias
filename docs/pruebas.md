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
| P-04 | Cliente abre `admin/incidencias.php` (neg.) | 403 | 2026-12-21, H4: 403 en `admin/incidencias.php` y en `admin/actualizar_incidencia.php`; sin sesión redirige a `index.php` |
| P-05 | Admin abre `crear_incidencia.php` (neg.) | 403 | 2026-12-21, H3: 403 en `crear_incidencia.php` y en `eliminar_incidencia.php` |
| P-06 | Cliente ve la botonera con las cuatro opciones | Crear, pendientes, finalizadas, cerrar sesión | 2026-12-21, H2: las cuatro opciones; «Cerrar sesión» es un POST con token |
| P-07 | Registro con CAPTCHA correcto | Usuario creado con rol `cliente`; se puede loguear | 2026-12-21, H2: el código en minúsculas también vale; el usuario nuevo entra como cliente |
| P-08 | Registro con CAPTCHA incorrecto, y reenviando el mismo código dos veces (neg.) | Rechaza; el código no se reutiliza | 2026-12-21, H2: rechaza el código incorrecto y el reutilizado |
| P-09 | Registro con usuario existente, clave corta, claves distintas (neg.) | Un mensaje por campo, los datos cargados se conservan | 2026-12-21, H2: un mensaje por campo; conserva nombre y usuario |

## Cliente

| ID | Prueba | Esperado | Resultado |
|---|---|---|---|
| P-10 | Crear incidencia completa sin imagen | Queda `pendiente` con la fecha actual | 2026-12-21, H3: queda `pendiente`, del usuario, con la fecha de PHP; lleva al detalle con «Incidencia #0009 creada» |
| P-11 | Crear con título vacío, prioridad inventada, categoría inexistente (neg.) | Rechaza con mensajes por campo | 2026-12-21, H3: categoría 99, prioridad «urgente», título y descripción cortos: cuatro mensajes, nada guardado |
| P-12 | El desplegable de categorías sale de la tabla | Agregar una categoría en la base la muestra | 2026-12-21, H5: se agregó «Proyectores y audio» en la base y apareció en el desplegable sin tocar código |
| P-13 | Cliente A ve sus incidencias y ninguna de B | Solo las suyas, con las seis columnas | 2026-12-21, H3: las 7 abiertas de la clienta y ninguna ajena; en «Finalizadas» solo su resuelta; el admin ve las 3 |
| P-14 | Eliminar una pendiente propia | Se borra la fila | 2026-12-21, H3: se borra la fila; mensaje «Incidencia #0010 eliminada» |
| P-15 | Eliminar una propia `en_proceso` mandando el POST a mano (neg.) | No se borra; mensaje | 2026-12-21, H3: la #0004 (en proceso) y una pendiente ajena siguen en la base; sin token da 400; por GET no borra |

## Administración

| ID | Prueba | Esperado | Resultado |
|---|---|---|---|
| P-20 | Listado completo | Todas, con nombre de usuario y categoría | 2026-12-21, H4: las 8, con usuario y categoría debajo del título |
| P-21 | Filtros por estado, categoría, rango de fechas y combinados; fecha inválida (`2026-02-30`) | Resultados correctos; la fecha inválida avisa | 2026-12-21, H4: cada estado, categoría, rango (incluye el día «hasta») y combinados coinciden con `COUNT` a mano; `2026-02-30` y «desde» > «hasta» avisan y no filtran; valores inventados y arreglos se ignoran sin errores |
| P-22 | Pasar a `en_proceso` con respuesta | Guarda estado y respuesta; sin fecha de finalización | 2026-12-21, H4: estado y respuesta guardados, `finalizada_en` en NULL; vuelve al listado con los mismos filtros |
| P-23 | Pasar a `resuelta` y a `rechazada` sin respuesta (neg.) | Rechaza | 2026-12-21, H4: respuesta vacía o solo espacios: no cambia y se reabre el formulario de esa fila con el error |
| P-24 | Resolver con respuesta y ver `finalizadas.php` | Aparece con fecha de finalización y respuesta; reabrirla le quita la fecha | 2026-12-21, H4: fecha de finalización puesta; el dueño la ve en finalizadas; pasar de resuelta a rechazada conserva la fecha; reabrir la borra |
| P-25 | Estadísticas | Total = pendientes + finalizadas; coincide con un `COUNT` a mano | 2026-12-21, H4: 8 = 5 + 3, igual que los `COUNT` a mano |
| P-26 | Empate de categorías | Muestra las dos categorías empatadas | 2026-12-21, H4: con una de Hardware de más, muestra «Hardware y Red y Wi-Fi, 3 incidencias cada una» |

## Imágenes

| ID | Prueba | Esperado | Resultado |
|---|---|---|---|
| P-30 | Subir JPEG, PNG y WebP chicos | Se guardan y se ven en el listado y el detalle | 2026-12-21, H3: los tres en `subidas/2026-12/` con nombre de 32 caracteres; miniatura en el listado e imagen en el detalle |
| P-31 | Subir una imagen de 3 MB + 1 byte (neg.) | Rechaza con el tamaño en el mensaje | 2026-12-21, H3: 3 MB exactos pasa; 3 MB + 1 byte responde «pesa 3,1 MB; el máximo es 3 MB» y conserva el título. Un archivo mayor que `post_max_size` da un mensaje propio en vez de un error de token |
| P-32 | Subir un `.php` y un `.txt` renombrados a `.jpg`, y un GIF (neg.) | Rechaza los tres | 2026-12-21, H3: un `.php` como `.png`, un texto como `.jpg` y un GIF: los tres rechazados por tipo real |
| P-33 | Subir dos veces el mismo archivo | Dos nombres distintos en disco | 2026-12-21, H3: dos nombres distintos en disco |
| P-34 | Borrar la carpeta del mes y subir | La carpeta se vuelve a crear | 2026-12-21, H3: con `subidas/` vacía, la primera subida crea `2026-12/` |
| P-35 | Eliminar una incidencia con imagen | Desaparecen la fila y el archivo | 2026-12-21, H3: desaparecen la fila y el archivo |

## Entorno parecido a XAMPP (H5)

El 2026-12-21 se repitieron las tres baterías de pruebas (H2, H3 y H4) en Apache con PHP 8.1 (la versión mínima)
y MariaDB 10.4, con `AllowOverride All`, `root` sin contraseña, sin GD y con los límites por defecto de PHP
(2 MB por archivo, 8 MB por envío). Todo pasó salvo lo esperable de esa configuración: el registro usa la suma
en lugar de la imagen, una imagen de 3,5 MB recibe «La imagen supera el máximo de 3 MB» (la corta PHP antes) y
un archivo de 20 MB rompe la página porque PHP muestra su aviso antes que el sitio (R-007). También se comprobó
cada celda de la tabla de [`contratos/pantallas.md`](contratos/pantallas.md): un POST a `cerrar_sesion.php` sin
sesión daba 400 y ahora vuelve a `index.php`.

## Seguridad

Además de la tabla: el ID de sesión cambia al iniciar sesión (`session_regenerate_id`) y la cookie sale con
`HttpOnly` y `SameSite=Lax` (comprobado el 2026-12-21, H2). `requiere_rol('admin')` devuelve la página «Sin
permiso» (403) a un cliente y deja pasar al administrador.

| ID | Prueba | Esperado | Resultado |
|---|---|---|---|
| P-40 | POST a eliminar, actualizar y cerrar sesión sin token o con token falso (neg.) | Rechaza sin cambios | 2026-12-21: login, cerrar sesión (H2), eliminar (H3) y actualizar (H4) sin token o con token falso dan 400; un GET no borra ni cierra |
| P-41 | Mandar campos con tipos raros (`id=abc`, arreglos en lugar de texto) (neg.) | Rechaza sin errores de PHP en pantalla | 2026-12-21: arreglos en el login y en los filtros, `id=abc` en el detalle, en eliminar y en actualizar: sin errores de PHP |
| P-42 | Título y respuesta con `<script>alert(1)</script>` | Se muestra como texto en todas las vistas | 2026-12-21: el título (H3) y la respuesta (H4) con `<script>` salen escapados |
| P-43 | Cliente A abre `ver_incidencia.php?id=` de una de B (neg.) | 404, igual que un ID inexistente | 2026-12-21, H3: ID ajeno e inexistente dan la misma página 404; `abc`, `-1` y `1 OR 1=1` también 404; el admin ve cualquiera |
| P-44 | Cliente A abre `imagen.php?id=` de una de B y pide la imagen por `subidas/…` (neg.) | 404 y 403 | 2026-12-21: `imagen.php` da 404 a otro cliente, 302 sin sesión y 200 al dueño y al admin (H3). Con Apache, `subidas/` e `includes/` dan 403 (H5) |

## Entrega

| ID | Prueba | Esperado | Resultado |
|---|---|---|---|
| P-53 | Abrir la URL online sin la clave de acceso y con una incorrecta (neg.) | 401 | |
| P-50 | Recorrido completo en la URL online | P-01, P-07, P-10, P-22, P-30 y P-35 pasan online | 2026-12-22: `scripts/probar-sitio.sh` en verde (19 comprobaciones, borra lo que crea). Registro a mano con CAPTCHA hecho por el autor el mismo día: funciona |
| P-51 | ZIP descomprimido en una carpeta nueva, base vacía, `root` sin contraseña | Importa, inicia sesión con `admin` y funciona sin tocar archivos | 2026-12-21, H6: Apache con PHP 8.1 sin GD y MariaDB 10.4, `localhost` por socket: importa, entra `admin` y pasan 25 comprobaciones (registro, crear, imágenes, eliminar, cambio de estado, finalizadas, IDs ajenos, 403) sin avisos de PHP |
| P-52 | Importar `sql/phpintermedio.sql` en una base vacía | Sin errores ni advertencias | 2026-12-21, H1: MariaDB 10.4.34, MariaDB 11.8 y MySQL 8.4 sin errores; la FK impide borrar una categoría usada |
