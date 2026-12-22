# Mesa de ayuda · Laboratorio de Informática

Sistema de incidencias técnicas en PHP y MySQL. Los alumnos y docentes del laboratorio reportan problemas
(una PC que no enciende, una impresora sin red, una licencia vencida) y el encargado del laboratorio los
atiende, les cambia el estado y responde.

Trabajo práctico de PHP y MySQL, nivel intermedio.

## Sitio online

<https://incidencias.tuportafolio.com.ar>

Antes de mostrar el sitio, el navegador pide un acceso general:

- Usuario: `utn`
- Contraseña: `mesa-de-ayuda-2026`

Después se inicia sesión con cualquiera de los [usuarios de prueba](#usuarios-de-prueba). En la instalación
local este acceso no existe.

## Requisitos

- PHP 8.1 o superior con la extensión `pdo_mysql` (GD es opcional: sin GD el CAPTCHA pasa a ser una suma).
- MySQL 5.7 / 8 o MariaDB 10.4 o superior.
- Apache (por ejemplo, XAMPP).

## Instalación local (XAMPP)

1. Descomprimir el ZIP dentro de `htdocs`. Queda la carpeta `htdocs/incidencias`.
2. Abrir phpMyAdmin e importar `sql/phpintermedio.sql`. El archivo crea la base `phpintermedio`, las tablas y
   los datos de prueba.
3. Entrar a `http://localhost/incidencias/`.

La conexión ya está configurada con los datos de la consigna en `includes/config.php`: servidor `localhost`,
usuario `root`, sin contraseña, base `phpintermedio`. No hace falta tocar nada.

En Linux o macOS, Apache tiene que poder escribir en `subidas/` para guardar las imágenes.

## Usuarios de prueba

| Usuario | Contraseña | Rol |
|---|---|---|
| `admin` | `admin123` | administrador |
| `lfernandez` | `alumna2026` | cliente (Lucía Fernández) |
| `mgomez` | `docente2026` | cliente (Martín Gómez) |

También se puede crear un cliente nuevo desde «Crear cuenta».

## Qué hace cada rol

- **Cliente:** crea incidencias con categoría, prioridad e imagen opcional; ve las suyas sin terminar y las
  finalizadas con la respuesta del laboratorio; puede eliminar una incidencia mientras siga pendiente.
- **Administrador:** ve todas las incidencias con el usuario y la categoría, filtra por estado, categoría y
  fechas, cambia el estado y responde. Para resolver o rechazar, la respuesta es obligatoria. En el panel ve
  el total, las pendientes, las finalizadas y la categoría con más incidencias.

## Manejo de archivos y directorios

Las funciones están en `includes/imagenes.php`. Las usan `guardar_incidencia.php`, `eliminar_incidencia.php` e
`imagen.php`.

| Requisito | Dónde |
|---|---|
| Tipo real con `getimagesize()`: solo JPEG, PNG o WebP. La extensión sale del tipo detectado, no del nombre | `includes/imagenes.php`, línea 28 |
| Máximo 3 MB (`TAMANIO_MAXIMO_IMAGEN` en `includes/config.php`) | `includes/imagenes.php`, líneas 58 y 59 |
| Carpeta del mes `subidas/AAAA-MM/`, creada con `mkdir()` si no existe | `includes/imagenes.php`, línea 79 |
| Nombre único con `bin2hex(random_bytes(16))` | `includes/imagenes.php`, línea 84 |
| `move_uploaded_file()` | `includes/imagenes.php`, línea 86 |
| `unlink()` al eliminar la incidencia | `includes/imagenes.php`, línea 105, llamada desde `eliminar_incidencia.php`, línea 32 |
| Si falla el `INSERT`, se borra la imagen recién guardada | `guardar_incidencia.php`, línea 74 |

`subidas/` no se puede abrir desde el navegador (`subidas/.htaccess`). Las imágenes se muestran con
`imagen.php`, que aplica el mismo control que el detalle: la ve el dueño o el administrador.

PHP tiene que aceptar archivos de al menos 3 MB (`upload_max_filesize` y `post_max_size` en `php.ini`). XAMPP
trae 40 MB y Hostinger 128 MB. Con un PHP configurado en 2 MB, el sitio avisa que la imagen supera el máximo.

## Consultas con subconsultas

Las estadísticas del panel del administrador están en `includes/estadisticas.php`:

- los cuatro totales salen en una sola consulta con subconsultas escalares (líneas 6 a 12);
- la categoría con más incidencias usa `HAVING COUNT(*) = (SELECT MAX(...) FROM (subconsulta))` (líneas 19 a
  28). Si dos categorías empatan, se muestran las dos.

Los filtros de `admin/incidencias.php` suman condiciones fijas al `WHERE` (líneas 47 a 72) y los valores van
siempre como parámetros.

## Seguridad

| Requisito | Dónde |
|---|---|
| Sesiones y control de roles | `includes/sesion.php` |
| `password_hash()` / `password_verify()` | `guardar_usuario.php`, `iniciar_sesion.php` |
| PDO y sentencias preparadas | `includes/conexion.php` y todas las consultas |
| Token CSRF | `includes/csrf.php`, en todo formulario `POST` |
| Validaciones en PHP | cada archivo que recibe un formulario; respuesta obligatoria para resolver o rechazar en `admin/actualizar_incidencia.php`, línea 36 |
| `htmlspecialchars()` | todas las vistas |
| CAPTCHA en el registro | `registro.php`, `captcha.php` |
| Incidencias ajenas por ID: el usuario va en el `WHERE` y una ajena responde igual que una inexistente | `ver_incidencia.php`, línea 21; `imagen.php`, línea 18; `eliminar_incidencia.php`, líneas 19 y 23 |

## Decisiones

- «Pendientes» incluye las incidencias en proceso: si no, una incidencia en proceso no aparecería en ninguna
  lista. «Finalizadas» son las resueltas y las rechazadas.
- La categoría con más incidencias se calcula con una subconsulta que compara cada total con el máximo; si dos
  categorías empatan, se muestran las dos.
- Las fechas se guardan con la hora de PHP (zona horaria de Argentina) para no depender de la configuración
  del servidor MySQL.

## Estructura

```
index.php, registro.php, panel.php, …   páginas (nombres de la consigna)
admin/                                   páginas del administrador
includes/                                conexión, sesión, CSRF, imágenes y plantilla
assets/                                  estilos y tipografías
subidas/                                 imágenes subidas (una carpeta por mes)
sql/phpintermedio.sql                    estructura y datos de prueba
USO_IA.txt                               consultas hechas a una IA y cómo se comprobaron
```
