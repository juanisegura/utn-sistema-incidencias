# Decisiones (ADR)

Cada decisión de diseño tiene su archivo: contexto, decisión, alternativas descartadas y consecuencias. Un ADR
aceptado no se reescribe; si la decisión cambia, se escribe uno nuevo que lo reemplaza y el viejo pasa a
estado «Reemplazado por ADR-NNNN».

| ADR | Decisión | Estado |
|---|---|---|
| [0001](0001-php-procedural-con-pdo.md) | PHP procedural con PDO, sin frameworks | Aceptado |
| [0002](0002-contexto-mesa-de-ayuda-del-laboratorio.md) | El sistema es la mesa de ayuda de un laboratorio de informática | Aceptado |
| [0003](0003-captcha-con-gd-y-respaldo-matematico.md) | CAPTCHA de imagen con GD y respaldo matemático | Aceptado |
| [0004](0004-validacion-del-tipo-real-de-la-imagen.md) | Tipo real de la imagen con `getimagesize()` | Aceptado |
| [0005](0005-almacenamiento-y-entrega-de-imagenes.md) | Imágenes en carpetas por mes, entregadas por `imagen.php` | Aceptado |
| [0006](0006-estado-y-prioridad-como-enum.md) | Estado y prioridad como `ENUM` | Aceptado |
| [0007](0007-ciclo-de-vida-de-la-incidencia.md) | Pendientes, finalizadas, fecha de finalización y respuesta | Aceptado |
| [0008](0008-panel-segun-el-rol.md) | Un solo `panel.php` que cambia según el rol | Aceptado |
| [0009](0009-configuracion-local-y-del-hosting.md) | `config.php` con los datos de la consigna y `config.local.php` opcional | Aceptado |
| [0010](0010-hosting-en-hostinger.md) | Hosting PHP y MySQL en un subdominio de Hostinger | Aceptado |
| [0011](0011-contenido-del-zip-de-entrega.md) | El ZIP lleva solo lo que el corrector necesita | Aceptado |
| [0012](0012-registro-honesto-del-uso-de-ia.md) | `USO_IA.txt` a partir de un registro real | Aceptado |
| [0013](0013-estadistica-con-subconsulta-y-empates.md) | Categoría con más incidencias por subconsulta, con empates | Aceptado |
| [0014](0014-acceso-con-clave-al-sitio-online.md) | El sitio online pide un usuario y una clave antes de entrar | Aceptado |

## Plantilla

```markdown
# ADR-NNNN — Título

**Fecha:** AAAA-MM-DD · **Estado:** Propuesto | Aceptado | Reemplazado por ADR-NNNN

## Contexto
## Decisión
## Alternativas descartadas
## Consecuencias
```
