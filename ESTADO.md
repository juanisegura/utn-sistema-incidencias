# Estado

> Foto al **2026-12-21**. Es la única fuente de qué está hecho; el resto de la documentación enlaza acá. El
> plan está en [`docs/roadmap.md`](docs/roadmap.md).

## Resumen

H0 y H1 terminados. Hay base de datos con datos de prueba, conexión PDO, funciones comunes, plantilla
(cabecera y pie) y la hoja de estilos con todos los componentes que van a usar las pantallas. Todavía no hay
páginas: el próximo paso es H2 (login, registro con CAPTCHA, sesiones, roles y CSRF).

## Hitos

| Hito | Estado | Evidencia o pendiente |
|---|---|---|
| H0 Definición | Terminado | `docs/` completo; ADR-0001 a 0013 aceptados |
| H1 Base | Terminado | SQL probado en MariaDB 10.4, MariaDB 11 y MySQL 8.4 (P-52); hashes de los tres usuarios verificados con `password_verify`; estadísticas de prueba: 8 total, 5 pendientes, 3 finalizadas, Red y Wi-Fi con 3; estilos revisados en escritorio y celular; `scripts/verificar.sh` en verde |
| H2 Acceso | Vigente | — |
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
