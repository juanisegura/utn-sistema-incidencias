# Consigna y trazabilidad

La primera parte es la consigna tal como la entregó la cátedra. La segunda es la matriz que usamos para no
olvidar nada: cada requisito tiene un identificador, el archivo donde se resuelve y la prueba que lo verifica
(ver [`pruebas.md`](pruebas.md)). La columna «Archivo» se completa a medida que el código existe.

## Consigna textual

> Desarrollar un sistema de administración de incidencias técnicas utilizando PHP y MySQL.
>
> Los nombres de los archivos indicados son orientativos y podrán adaptarse a la organización del proyecto.
>
> El sistema tendrá dos tipos de usuarios: cliente y administrador. Para acceder a las distintas secciones será
> obligatorio iniciar sesión.
>
> **Archivo panel.php.** Deberá mostrar una botonera con las siguientes opciones: crear incidencia; ver
> incidencias pendientes; ver incidencias finalizadas; cerrar sesión.
>
> **Archivo crear_incidencia.php.** Deberá contener un formulario con, al menos: categoría; título;
> descripción; prioridad; imagen opcional. Los datos se enviarán a guardar_incidencia.php, donde deberán
> validarse y almacenarse en MySQL. Toda incidencia nueva se guardará inicialmente con estado pendiente. La
> categoría deberá obtenerse desde una tabla relacionada mediante una clave foránea.
>
> **Archivo ver_incidencias.php.** Deberá mostrar únicamente las incidencias del usuario que inició sesión.
> Cada incidencia mostrará: título; categoría; prioridad; estado; fecha de creación; imagen, si fue cargada. El
> usuario podrá eliminar una incidencia solamente cuando esté pendiente.
>
> **Archivo admin/incidencias.php.** El administrador deberá visualizar todas las incidencias junto con el
> nombre del usuario y la categoría correspondiente. Podrá: filtrar por estado, categoría o fecha; cambiar el
> estado a pendiente, en proceso, resuelta o rechazada; agregar una respuesta. Para marcar una incidencia como
> resuelta o rechazada será obligatorio ingresar una respuesta.
>
> **Archivo finalizadas.php.** Deberá listar las incidencias resueltas o rechazadas, mostrando su fecha de
> finalización y la respuesta del administrador.
>
> **Estadísticas.** El panel del administrador deberá mostrar: cantidad total de incidencias; cantidad de
> incidencias pendientes; cantidad de incidencias finalizadas; categoría con mayor cantidad de incidencias. Al
> menos una estadística deberá resolverse mediante una subconsulta SQL.
>
> **Manejo de archivos e imágenes.** La aplicación deberá permitir subir imágenes JPEG, PNG o WebP de hasta
> 3 MB. Se deberá: validar el tipo real del archivo; generar un nombre único; crear el directorio de destino si
> no existe; eliminar la imagen cuando se elimine la incidencia. Se deberá indicar en el README dónde se aplicó
> el manejo de archivos y directorios.
>
> **Seguridad.** El proyecto deberá incluir: sesiones y control de roles; contraseñas protegidas con
> password_hash() y password_verify(); PDO y sentencias preparadas; token CSRF para eliminar o modificar
> información; validaciones realizadas en PHP; htmlspecialchars() al mostrar información; CAPTCHA en el
> registro de usuarios; control para impedir que un usuario acceda a incidencias ajenas modificando el ID de la
> URL.
>
> **Uso de inteligencia artificial.** Se permite utilizar inteligencia artificial para generar código, resolver
> errores, diseñar consultas y revisar la seguridad. El estudiante deberá entregar un archivo USO_IA.txt
> indicando al menos tres consultas realizadas a una IA, qué respuesta utilizó y qué comprobaciones hizo para
> verificar su funcionamiento.
>
> **Forma de entrega.** Se deberá entregar: URL del sitio online y funcional; carpeta comprimida en formato ZIP
> con todos los archivos del proyecto; archivo SQL con la estructura de las tablas y datos necesarios para
> probar el sistema; archivo README con instrucciones de instalación; archivo USO_IA.txt.
>
> El sistema deberá tener habilitado el siguiente usuario administrador: usuario `admin`, contraseña
> `admin123`.
>
> Datos de conexión para la corrección local: servidor `localhost`; usuario `root`; contraseña: sin
> contraseña; base de datos `phpintermedio`.
>
> La aplicación deberá estar funcionando al momento de la entrega. No se corregirán proyectos que no incluyan
> el archivo SQL o que no permitan iniciar sesión.

## Interpretaciones

Donde la consigna admite más de una lectura, elegimos una y la dejamos escrita.

| Punto | Interpretación | Dónde se decidió |
|---|---|---|
| «Incidencias pendientes» | Las que todavía no terminaron: estado `pendiente` o `en_proceso` | [ADR-0007](adr/0007-ciclo-de-vida-de-la-incidencia.md) |
| «Finalizadas» | Estado `resuelta` o `rechazada` | [ADR-0007](adr/0007-ciclo-de-vida-de-la-incidencia.md) |
| «Filtrar por fecha» | Rango desde/hasta sobre la fecha de creación (un solo día es desde = hasta) | [contratos/pantallas.md](contratos/pantallas.md) |
| «Panel del administrador» | El mismo `panel.php`, que cambia según el rol | [ADR-0008](adr/0008-panel-segun-el-rol.md) |
| «Token CSRF para eliminar o modificar» | Todo formulario `POST` lleva token, incluidos login, registro y cerrar sesión | [contratos/pantallas.md](contratos/pantallas.md) |
| «Agregar una respuesta» | Una respuesta por incidencia, editable por el administrador; no hay historial | [ADR-0007](adr/0007-ciclo-de-vida-de-la-incidencia.md) |

## Matriz de trazabilidad

| ID | Requisito | Archivo | Prueba |
|---|---|---|---|
| C-01 | Dos roles: cliente y administrador | `includes/sesion.php`, tabla `usuarios.rol` | P-04, P-05 |
| C-02 | Todas las secciones exigen sesión | `includes/sesion.php` (`requiere_login`) | P-03 |
| C-03 | Botonera del panel con las cuatro opciones | `panel.php` | P-06 |
| C-04 | Formulario con categoría, título, descripción, prioridad e imagen opcional | `crear_incidencia.php` | P-10 |
| C-05 | Validación y guardado en `guardar_incidencia.php` | `guardar_incidencia.php` | P-10, P-11 |
| C-06 | Estado inicial `pendiente` | `guardar_incidencia.php`, `DEFAULT` en `incidencias.estado` | P-10 |
| C-07 | Categoría desde tabla relacionada con FK | `sql/phpintermedio.sql`, `crear_incidencia.php` | P-12 |
| C-08 | Listado solo del usuario logueado | `ver_incidencias.php` | P-13 |
| C-09 | Columnas: título, categoría, prioridad, estado, fecha, imagen | `ver_incidencias.php` | P-13 |
| C-10 | Eliminar solo si está pendiente | `eliminar_incidencia.php` | P-14, P-15 |
| C-11 | Admin ve todas con usuario y categoría | `admin/incidencias.php` | P-20 |
| C-12 | Filtros por estado, categoría y fecha | `admin/incidencias.php` | P-21 |
| C-13 | Cambio de estado a los cuatro valores | `admin/actualizar_incidencia.php` | P-22 |
| C-14 | Agregar respuesta | `admin/actualizar_incidencia.php` | P-22 |
| C-15 | Respuesta obligatoria para resuelta o rechazada | `admin/actualizar_incidencia.php` | P-23 |
| C-16 | Finalizadas con fecha de finalización y respuesta | `finalizadas.php` | P-24 |
| C-17 | Estadística: total | `panel.php` | P-25 |
| C-18 | Estadística: pendientes | `panel.php` | P-25 |
| C-19 | Estadística: finalizadas | `panel.php` | P-25 |
| C-20 | Estadística: categoría con más incidencias | `panel.php` | P-25, P-26 |
| C-21 | Al menos una estadística con subconsulta | `includes/estadisticas.php` | P-26 |
| C-22 | Imágenes JPEG, PNG o WebP de hasta 3 MB | `includes/imagenes.php` | P-30, P-31 |
| C-23 | Validar el tipo real del archivo | `includes/imagenes.php` | P-32 |
| C-24 | Nombre único | `includes/imagenes.php` | P-33 |
| C-25 | Crear el directorio si no existe | `includes/imagenes.php` | P-34 |
| C-26 | Borrar la imagen al borrar la incidencia | `eliminar_incidencia.php` | P-35 |
| C-27 | README indica dónde se manejan archivos y directorios | `README.md` | revisión |
| C-28 | Sesiones y control de roles | `includes/sesion.php` | P-04, P-05 |
| C-29 | `password_hash()` y `password_verify()` | `guardar_usuario.php`, `iniciar_sesion.php` | P-01, P-02 |
| C-30 | PDO y sentencias preparadas | `includes/conexion.php` y todo acceso a datos | revisión |
| C-31 | Token CSRF | `includes/csrf.php` | P-40 |
| C-32 | Validaciones en PHP | cada archivo que recibe `POST` | P-11, P-41 |
| C-33 | `htmlspecialchars()` al mostrar | todas las vistas | P-42 |
| C-34 | CAPTCHA en el registro | `registro.php`, `captcha.php` | P-07, P-08 |
| C-35 | Sin acceso a incidencias ajenas por ID | `ver_incidencia.php`, `eliminar_incidencia.php`, `imagen.php` | P-43, P-44 |
| C-36 | Archivo `USO_IA.txt` con al menos tres consultas | `USO_IA.txt` | revisión |
| C-37 | URL online funcionando | hosting | P-50 |
| C-38 | ZIP con todos los archivos | `scripts/empaquetar.sh` | P-51 |
| C-39 | SQL con estructura y datos de prueba | `sql/phpintermedio.sql` | P-52 |
| C-40 | README con instalación | `README.md` | P-51 |
| C-41 | Usuario `admin` / `admin123` | `sql/phpintermedio.sql` | P-01 |
| C-42 | Conexión local: `localhost`, `root`, sin contraseña, `phpintermedio` | `includes/config.php` | P-51 |
