# Estado

> Foto al **2026-12-21**. Es la única fuente de qué está hecho; el resto de la documentación enlaza acá. El
> plan está en [`docs/roadmap.md`](docs/roadmap.md).

## Resumen

H0 a H5 terminados: el sistema hace todo lo que pide la consigna y las pruebas se repitieron en Apache con
PHP 8.1 y MariaDB 10.4, como un XAMPP. El cliente se registra, crea incidencias con imagen, las ve, elimina las
pendientes y ve las finalizadas con la respuesta. El administrador ve todas, las filtra por estado, categoría y
fechas, cambia el estado (con respuesta obligatoria para resolver o rechazar) y tiene las estadísticas en el
panel. De H6 (entrega) están el README, `USO_IA.txt`, el ZIP probado en limpio y el sitio publicado en
<https://incidencias.tuportafolio.com.ar>. Falta el recorrido online (P-50).

## Hitos

| Hito | Estado | Evidencia o pendiente |
|---|---|---|
| H0 Definición | Terminado | `docs/` completo; ADR-0001 a 0013 aceptados |
| H1 Base | Terminado | SQL probado en MariaDB 10.4, MariaDB 11 y MySQL 8.4 (P-52); hashes de los tres usuarios verificados con `password_verify`; estadísticas de prueba: 8 total, 5 pendientes, 3 finalizadas, Red y Wi-Fi con 3; estilos revisados en escritorio y celular; `scripts/verificar.sh` en verde |
| H2 Acceso | Terminado | 22 pruebas con curl en verde (login, mensaje genérico, CSRF, CAPTCHA de un solo uso, validaciones del registro, cierre de sesión, ID de sesión nuevo, cookie `HttpOnly`/`SameSite`); 403 por rol; capturas en escritorio y celular. Diseño cambiado a panel con menú lateral |
| H3 Cliente | Terminado | 33 pruebas con curl en verde: crear con y sin imagen, validaciones, tipo real, límite de 3 MB, nombres únicos, eliminar con `unlink()`, ID ajeno, `imagen.php` por rol, CSRF. Capturas en escritorio y celular. Diseño rehecho |
| H4 Administración | Terminado | 30 pruebas con curl en verde: 403 al cliente, filtros simples y combinados, fechas inválidas, respuesta obligatoria, `finalizada_en`, vuelta con filtros, CSRF, estadísticas contra `COUNT` a mano y empate de categorías. Capturas en escritorio y celular |
| H5 Revisión | Terminado | Las tres baterías en Apache + PHP 8.1 + MariaDB 10.4 sin GD; `.htaccess` de `includes/` y `subidas/` dan 403; categoría nueva en el desplegable; matriz de pantallas completa (se corrigió cerrar sesión sin sesión); accesibilidad del botón de la persona y de «sin imagen» |
| H6 Entrega | Parcial | ZIP probado en una carpeta y una base vacías (P-51); sitio publicado con base propia. `scripts/probar-sitio.sh` en verde el 2026-12-22. Falta un registro a mano online (P-07) y la revisión de `USO_IA.txt` por el autor |

## Entregables

| Entregable | Estado |
|---|---|
| URL online | <https://incidencias.tuportafolio.com.ar>, con el acceso del `README.md` ([ADR-0014](docs/adr/0014-acceso-con-clave-al-sitio-online.md)) |
| ZIP | `scripts/empaquetar.sh` lo arma en `dist/tp-incidencias.zip`; rearmarlo si cambia algo antes de entregar |
| `sql/phpintermedio.sql` | Terminado y probado |
| `README.md` | Terminado, con la URL y el acceso |
| `USO_IA.txt` | Escrito; falta la revisión del autor. Registro en `docs/consultas-ia.md` |

## Datos de la entrega

- Fecha de entrega: a definir.
- Repositorio: público en GitHub.
- Hosting: subdominio de Hostinger ([ADR-0010](docs/adr/0010-hosting-en-hostinger.md)).
