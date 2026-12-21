# Estado

> Foto al **2026-12-21**. Es la única fuente de qué está hecho; el resto de la documentación enlaza acá. El
> plan está en [`docs/roadmap.md`](docs/roadmap.md).

## Resumen

H0, H1 y H2 terminados. Funcionan el login, el registro con CAPTCHA, cerrar sesión y el panel con la
botonera del cliente, con el diseño de panel con menú lateral. Las opciones del panel todavía llevan a páginas
que no existen (crear, pendientes, finalizadas, incidencias del admin): se hacen en H3 y H4. El próximo paso es
H3 (incidencias del cliente e imágenes).

## Hitos

| Hito | Estado | Evidencia o pendiente |
|---|---|---|
| H0 Definición | Terminado | `docs/` completo; ADR-0001 a 0013 aceptados |
| H1 Base | Terminado | SQL probado en MariaDB 10.4, MariaDB 11 y MySQL 8.4 (P-52); hashes de los tres usuarios verificados con `password_verify`; estadísticas de prueba: 8 total, 5 pendientes, 3 finalizadas, Red y Wi-Fi con 3; estilos revisados en escritorio y celular; `scripts/verificar.sh` en verde |
| H2 Acceso | Terminado | 22 pruebas con curl en verde (login, mensaje genérico, CSRF, CAPTCHA de un solo uso, validaciones del registro, cierre de sesión, ID de sesión nuevo, cookie `HttpOnly`/`SameSite`); 403 por rol; capturas en escritorio y celular. Diseño cambiado a panel con menú lateral |
| H3 Cliente | Vigente | — |
| H4 Administración | Vigente | — |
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
