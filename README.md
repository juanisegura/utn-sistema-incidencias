# Mesa de ayuda · Laboratorio de Informática

Sistema de incidencias técnicas en PHP y MySQL. Los alumnos y docentes del laboratorio reportan problemas
(una PC que no enciende, una impresora sin red, una licencia vencida) y el encargado del laboratorio los
atiende, les cambia el estado y responde.

Trabajo práctico de PHP y MySQL, nivel intermedio.

> Estado: en desarrollo. Las secciones marcadas como *(pendiente)* se completan antes de la entrega.

## Requisitos

- PHP 8.1 o superior con la extensión `pdo_mysql` (GD es opcional: sin GD el CAPTCHA pasa a ser una suma).
- MySQL 5.7 / 8 o MariaDB 10.4 o superior.
- Apache (por ejemplo, XAMPP).

## Instalación local (XAMPP)

1. Copiar la carpeta del proyecto dentro de `htdocs`, por ejemplo `htdocs/incidencias`.
2. Abrir phpMyAdmin e importar `sql/phpintermedio.sql`. El archivo crea la base `phpintermedio`, las tablas y
   los datos de prueba.
3. Entrar a `http://localhost/incidencias/`.

La conexión ya está configurada con los datos de la consigna en `includes/config.php`: servidor `localhost`,
usuario `root`, sin contraseña, base `phpintermedio`. No hace falta tocar nada.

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

## Manejo de archivos y directorios *(pendiente: líneas exactas)*

Todo está en `includes/imagenes.php` y `eliminar_incidencia.php`:

- **Tipo real:** `getimagesize()` lee la cabecera del archivo y solo acepta JPEG, PNG o WebP. La extensión
  del archivo guardado sale del tipo detectado, no del nombre que manda el navegador.
- **Tamaño:** máximo 3 MB.
- **Nombre único:** `bin2hex(random_bytes(16))`.
- **Directorio:** las imágenes van a `subidas/AAAA-MM/`; si la carpeta del mes no existe, se crea con
  `mkdir()`.
- **Borrado:** al eliminar una incidencia se borra su imagen con `unlink()`.
- **Acceso:** `subidas/` no se puede abrir desde el navegador; las imágenes se muestran con `imagen.php`, que
  verifica que la incidencia sea del usuario.

## Seguridad *(pendiente: archivos exactos)*

| Requisito | Dónde |
|---|---|
| Sesiones y control de roles | `includes/sesion.php` |
| `password_hash()` / `password_verify()` | `guardar_usuario.php`, `iniciar_sesion.php` |
| PDO y sentencias preparadas | `includes/conexion.php` y todas las consultas |
| Token CSRF | `includes/csrf.php`, en todo formulario `POST` |
| Validaciones en PHP | cada archivo que recibe un formulario |
| `htmlspecialchars()` | todas las vistas |
| CAPTCHA en el registro | `registro.php`, `captcha.php` |
| Incidencias ajenas por ID | `ver_incidencia.php`, `eliminar_incidencia.php`, `imagen.php` |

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
assets/css/                              estilos
subidas/                                 imágenes subidas (una carpeta por mes)
sql/phpintermedio.sql                    estructura y datos de prueba
```
