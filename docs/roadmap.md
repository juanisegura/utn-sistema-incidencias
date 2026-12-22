# Roadmap

> El roadmap ordena resultados, no sesiones de trabajo. Un hito se cierra cuando cumple su criterio y deja
> evidencia (commit, prueba de [`pruebas.md`](pruebas.md) en verde). El estado del día está en
> [`../ESTADO.md`](../ESTADO.md); acá no se repite.

**Marcas:** **Terminado** (hecho y verificado) · **Parcial** (hay código, falta algo que se dice) · **Vigente**
(por hacer) · **Fuera de alcance** (no entra en esta entrega).

## H0 — Definición · Terminado

Consigna, interpretaciones, decisiones (ADR-0001 a 0013), modelo de datos, matriz de pantallas, riesgos,
plan de pruebas, criterio visual y estructura del proyecto.

**Cierre:** todo requisito de la consigna tiene ID en la matriz de trazabilidad y archivo asignado.

## H1 — Base · Terminado

- `sql/phpintermedio.sql`: esquema y datos de prueba.
- `includes/config.php`, `includes/conexion.php`, `includes/funciones.php`.
- `includes/cabecera.php`, `includes/pie.php` y `assets/css/estilos.css` con el criterio visual.
- `.htaccess` de `includes/` y `subidas/`; `scripts/verificar.sh`.

**Cierre:** `mysql < sql/phpintermedio.sql` importa sin errores en una base vacía (P-52); una página de
prueba conecta y lista las categorías; `scripts/verificar.sh` en verde.

## H2 — Acceso · Terminado

- `index.php`, `iniciar_sesion.php`, `registro.php`, `guardar_usuario.php`, `captcha.php`,
  `cerrar_sesion.php`.
- `includes/sesion.php` (`requiere_login`, `requiere_rol`) e `includes/csrf.php`.

**Cierre:** P-01 a P-03 y P-07 a P-09 en verde. P-04 y P-05 usan páginas de H3 y H4; `requiere_rol()` ya se probó con una página temporal.

## H3 — Cliente · Terminado

- `panel.php` (botonera), `crear_incidencia.php`, `guardar_incidencia.php`, `ver_incidencias.php`,
  `ver_incidencia.php`, `eliminar_incidencia.php`, `finalizadas.php`, `imagen.php`.
- `includes/imagenes.php`.

**Cierre:** P-10 a P-15 y P-30 a P-35 en verde, incluidas las negativas (ID ajeno, borrar en proceso, archivo
falso, 3 MB + 1 byte). P-12 (categoría nueva en el desplegable) se prueba en H5. El bloqueo de `subidas/` por
`.htaccess` necesita Apache: se prueba en H5 con XAMPP o en H6 online.

## H4 — Administración · Terminado

- `admin/incidencias.php` (listado y filtros), `admin/actualizar_incidencia.php`.
- Estadísticas en `panel.php` con `includes/estadisticas.php`.

**Cierre:** P-20 a P-26 en verde, con un empate de categorías cargado a propósito. P-04 también.

## H5 — Revisión · Terminado

- Recorrido de seguridad completo (P-40 a P-44) y revisión de cada archivo contra
  [`contratos/pantallas.md`](contratos/pantallas.md).
- Revisión visual en escritorio y celular contra [`diseno/criterio-visual.md`](diseno/criterio-visual.md).
- Pasada de textos y comentarios: nada de relleno, nada obvio, todo en español.

**Cierre:** checklist completo de `pruebas.md` y `scripts/verificar.sh` en verde. Quedan solo P-50 y P-51, que son de H6.

## H6 — Entrega · Parcial

Hecho en local: README, `USO_IA.txt`, empaquetado y P-51. El sitio está publicado; falta P-50.

- `README.md` final con las líneas exactas del manejo de archivos y directorios.
- `USO_IA.txt` a partir de [`consultas-ia.md`](consultas-ia.md).
- Export final del SQL, `scripts/empaquetar.sh` y prueba del ZIP en limpio (P-51).
- Deploy a un subdominio de `tuportafolio.com.ar` en Hostinger, sin `sql/`, `docs/` ni `scripts/` (R-010), y recorrido en la URL (P-50). Solo con autorización explícita.

**Cierre:** URL funcionando, ZIP probado en una carpeta y base vacías, los cinco entregables listos.

## Fuera de alcance

Edición de incidencias por el cliente, historial de respuestas, recuperación de contraseña, envío de correos,
paginación, miniaturas, reCAPTCHA, gestión de usuarios y categorías desde la web.
