# Estado

> Foto al **2026-12-21**. Es la única fuente de qué está hecho; el resto de la documentación enlaza acá. El
> plan está en [`docs/roadmap.md`](docs/roadmap.md).

## Resumen

H0 a H4 terminados: el sistema hace todo lo que pide la consigna. El cliente se registra, crea incidencias con
imagen, las ve, elimina las pendientes y ve las finalizadas con la respuesta. El administrador ve todas, las
filtra por estado, categoría y fechas, cambia el estado (con respuesta obligatoria para resolver o rechazar) y
tiene las estadísticas en el panel. Falta H5 (revisión completa, prueba con Apache/XAMPP del bloqueo de
`subidas/` y de una categoría nueva) y H6 (entrega: ZIP, subdominio, `USO_IA.txt`).

## Hitos

| Hito | Estado | Evidencia o pendiente |
|---|---|---|
| H0 Definición | Terminado | `docs/` completo; ADR-0001 a 0013 aceptados |
| H1 Base | Terminado | SQL probado en MariaDB 10.4, MariaDB 11 y MySQL 8.4 (P-52); hashes de los tres usuarios verificados con `password_verify`; estadísticas de prueba: 8 total, 5 pendientes, 3 finalizadas, Red y Wi-Fi con 3; estilos revisados en escritorio y celular; `scripts/verificar.sh` en verde |
| H2 Acceso | Terminado | 22 pruebas con curl en verde (login, mensaje genérico, CSRF, CAPTCHA de un solo uso, validaciones del registro, cierre de sesión, ID de sesión nuevo, cookie `HttpOnly`/`SameSite`); 403 por rol; capturas en escritorio y celular. Diseño cambiado a panel con menú lateral |
| H3 Cliente | Terminado | 33 pruebas con curl en verde: crear con y sin imagen, validaciones, tipo real, límite de 3 MB, nombres únicos, eliminar con `unlink()`, ID ajeno, `imagen.php` por rol, CSRF. Capturas en escritorio y celular. Diseño rehecho |
| H4 Administración | Terminado | 30 pruebas con curl en verde: 403 al cliente, filtros simples y combinados, fechas inválidas, respuesta obligatoria, `finalizada_en`, vuelta con filtros, CSRF, estadísticas contra `COUNT` a mano y empate de categorías. Capturas en escritorio y celular |
| H5 Revisión | Vigente | — |
| H6 Entrega | Vigente | Subdominio de Hostinger a definir; deploy solo con autorización |

## Entregables

| Entregable | Estado |
|---|---|
| URL online | Sin publicar |
| ZIP | Sin armar |
| `sql/phpintermedio.sql` | Escrito y probado; puede sumar datos en H3/H4 |
| `README.md` | Borrador con la instalación prevista |
| `USO_IA.txt` | Sin escribir; registro en `docs/consultas-ia.md` |

## Datos de la entrega

- Fecha de entrega: a definir.
- Repositorio: público en GitHub.
- Hosting: subdominio de Hostinger ([ADR-0010](docs/adr/0010-hosting-en-hostinger.md)).
