# Arquitectura y convenciones

## Estructura del proyecto

```
tp-utn-web/
├── index.php                  login (formulario)
├── iniciar_sesion.php         procesa el login
├── registro.php               alta de cliente con CAPTCHA
├── guardar_usuario.php        procesa el registro
├── captcha.php                genera la imagen del CAPTCHA (GD)
├── cerrar_sesion.php          POST con token
├── panel.php                  botonera del cliente / estadísticas del admin
├── crear_incidencia.php       formulario
├── guardar_incidencia.php     valida, guarda la imagen e inserta
├── ver_incidencias.php        incidencias sin terminar del usuario
├── ver_incidencia.php         detalle por ?id=
├── eliminar_incidencia.php    POST con token, borra fila e imagen
├── finalizadas.php            resueltas y rechazadas
├── imagen.php                 entrega la imagen de una incidencia si corresponde
├── admin/
│   ├── incidencias.php        listado completo con filtros
│   └── actualizar_incidencia.php   cambio de estado y respuesta
├── includes/                  no accesible desde el navegador (.htaccess)
│   ├── config.php             valores de la consigna para la corrección local
│   ├── conexion.php           PDO y funciones de consulta
│   ├── sesion.php             sesión, requiere_login(), requiere_rol(), mostrar_error()
│   ├── csrf.php               token por sesión
│   ├── imagenes.php           validación, guardado y borrado de imágenes
│   ├── estadisticas.php       consultas del panel del admin
│   ├── funciones.php          formato de fechas, etiquetas, redirecciones con mensaje
│   ├── cabecera.php           <head>, navegación y mensajes
│   └── pie.php
├── assets/
│   ├── css/estilos.css
│   └── fuentes/               IBM Plex Sans e IBM Plex Mono (OFL)
├── subidas/                   imágenes; se crea una carpeta por mes (AAAA-MM)
│   └── .htaccess              niega el acceso directo
├── sql/
│   └── phpintermedio.sql      estructura y datos de prueba
├── scripts/
│   ├── verificar.sh           php -l y chequeos rápidos
│   ├── base-local.sh          importa el SQL en los motores de prueba locales
│   ├── empaquetar.sh          arma el ZIP de entrega
│   ├── probar-sitio.sh        recorrido con pedidos HTTP, local u online
│   ├── configurar-hosting.sh  guarda los datos de la base en el servidor
│   └── publicar.sh            sube el sitio al hosting
├── docs/                      documentación interna (no va en el ZIP)
├── README.md
├── USO_IA.txt
├── ESTADO.md
└── AGENTS.md / CLAUDE.md
```

Los archivos de la raíz respetan los nombres de la consigna. La raíz es también la carpeta pública: en XAMPP
el corrector copia el proyecto dentro de `htdocs` y entra por `http://localhost/<carpeta>/`, sin configurar
nada. Por eso no hay una carpeta `public/` separada; lo que no debe verse desde el navegador (`includes/`,
`subidas/`, `sql/`, `scripts/`, `docs/`) se protege con `.htaccess` y, en el caso de `sql/`, `scripts/` y
`docs/`, además no viaja en el ZIP ni al hosting.

## Recorrido de un pedido

1. La página empieza con `require __DIR__ . '/includes/sesion.php'`, que incluye la configuración y la
   conexión, arranca la sesión con cookie `HttpOnly` y `SameSite=Lax` y fija la zona horaria.
2. Llama a `requiere_login()` o a `requiere_rol('admin')`. Si falla, redirige a `index.php` o responde 403.
3. Si es un `POST`, primero `verificar_csrf()`, después las validaciones de los datos.
4. Las consultas pasan por `consultar()`/`consultar_uno()`/`ejecutar()` de `conexion.php`: siempre
   sentencias preparadas con parámetros, nunca variables pegadas al SQL.
5. Los formularios procesan y redirigen (`header('Location: …')`), con el mensaje para el usuario guardado en
   la sesión. Así recargar la página no reenvía el formulario.
6. La vista imprime todo dato con `htmlspecialchars()`.

## Convenciones

- **Idioma:** todo en español. Nombres de archivos, tablas, columnas, variables y funciones en minúscula con
  guion bajo (`guardar_incidencia.php`, `categoria_id`, `requiere_login()`).
- **Estilo:** PHP procedural. Funciones chicas en `includes/`, sin clases, sin Composer, sin frameworks. Es el
  nivel del curso, con PDO en lugar de `mysqli` porque la consigna lo pide.
- **Comentarios:** solo donde la razón no se ve en el código (por qué `getimagesize` y no la extensión, por qué
  la subconsulta contempla empates). No se comenta lo obvio.
- **Fechas:** se guardan con la hora de PHP (`date('Y-m-d H:i:s')`) y no con `NOW()`, para que la zona
  horaria sea la de Argentina aunque el servidor MySQL del hosting esté en UTC. Se muestran como
  `21/12/2026 14:05`.
- **Errores:** mensajes concretos para el usuario («La imagen pesa 4,1 MB; el máximo es 3 MB»). Los errores de
  PDO no se muestran en pantalla fuera del entorno local.
- **JavaScript:** no hace falta. Como mucho, un `confirm()` antes de eliminar.
- **CSS:** una sola hoja, sin frameworks; fuentes incluidas en el proyecto. Ver [`diseno/criterio-visual.md`](diseno/criterio-visual.md).

## Entorno de prueba local

Para no depender de un XAMPP, las pruebas usan contenedores con `root` sin contraseña, igual que la
corrección: MariaDB 10.4 (la de XAMPP, puerto 33063), MariaDB 11 (33061) y MySQL 8.4 (33062).
`scripts/base-local.sh` importa el SQL en los tres. La aplicación apunta al de 10.4 con un
`includes/config.local.php` que solo existe en esta máquina:

```php
<?php
return ['db_servidor' => '127.0.0.1', 'db_puerto' => 33063];
```

Para ver las páginas alcanza con `php -S 127.0.0.1:8471` en la raíz del proyecto (el servidor de PHP no lee
`.htaccess`; esa parte se prueba en Apache).

## Acceso a datos

`includes/conexion.php` crea una única conexión PDO con:

- `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`
- `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`
- `PDO::ATTR_EMULATE_PREPARES => false`
- `charset=utf8mb4` en el DSN

y expone tres funciones: `consultar($sql, $params)` devuelve todas las filas, `consultar_uno($sql, $params)`
la primera o `null`, y `ejecutar($sql, $params)` la cantidad de filas afectadas. El modelo de datos está en
[`contratos/datos.md`](contratos/datos.md).
