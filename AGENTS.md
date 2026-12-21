# AGENTS.md

Instrucciones para quien trabaje en este repositorio, persona o asistente.

## Qué es

Trabajo práctico de PHP y MySQL (nivel intermedio): sistema de incidencias técnicas con clientes y un
administrador. La consigna y su trazabilidad están en [`docs/consigna.md`](docs/consigna.md); el estado, en
[`ESTADO.md`](ESTADO.md).

## Antes de tocar algo

1. Leer `ESTADO.md` y el hito del [roadmap](docs/roadmap.md) en curso.
2. Leer los ADR y el contrato que afecten al cambio ([`docs/adr/`](docs/adr/README.md),
   [`docs/contratos/`](docs/contratos/)).
3. Si un cambio contradice un ADR aceptado, no se implementa: se propone un ADR nuevo.

## Reglas del código

- PHP procedural compatible con PHP 8.1+. Sin clases propias, sin Composer, sin frameworks, sin bibliotecas
  de JavaScript ni frameworks CSS ([ADR-0001](docs/adr/0001-php-procedural-con-pdo.md)).
- Todo en español: archivos, tablas, columnas, variables, funciones, textos y comentarios. Minúsculas con
  guion bajo.
- Nombres de archivo de la consigna (`panel.php`, `guardar_incidencia.php`, `admin/incidencias.php`…). La
  estructura completa está en [`docs/arquitectura.md`](docs/arquitectura.md).
- SQL compatible con MySQL 5.7, MySQL 8 y MariaDB 10.4+.
- Comentarios solo donde la razón no se ve en el código. Nada de comentarios que repitan lo que hace la línea.

## Seguridad obligatoria

Toda página nueva cumple, sin excepción:

- `requiere_login()` o `requiere_rol()` según [`docs/contratos/pantallas.md`](docs/contratos/pantallas.md).
- Todo `POST` verifica el token CSRF antes de leer los datos.
- Toda consulta con datos externos usa sentencias preparadas con parámetros. Nunca variables dentro del SQL.
- Todo dato que se imprime pasa por `htmlspecialchars()`.
- El control de dueño va en el `WHERE` (`id = ? AND usuario_id = ?`). Lo ajeno responde igual que lo
  inexistente.
- Las validaciones se hacen en PHP; las de HTML son solo ayuda.
- Contraseñas con `password_hash()` / `password_verify()`.

## Estilo visual y de textos

Seguir [`docs/diseno/criterio-visual.md`](docs/diseno/criterio-visual.md). En resumen: herramienta interna
sobria, sin gradientes, sin emojis, sin íconos decorativos, sin portada de venta, sin textos de relleno.

## Verificación

- `scripts/verificar.sh`: `php -l` sobre todos los `.php` y chequeos rápidos.
- Las pruebas de [`docs/pruebas.md`](docs/pruebas.md) que correspondan al cambio, incluidas las negativas.
- «Sin errores» no es «funciona»: se prueba en el navegador.

## Documentación

- `ESTADO.md` es la única fuente del estado. Se actualiza al cerrar cada hito.
- Los ADR aceptados no se reescriben: se reemplazan con uno nuevo.
- Las consultas a IA que cambien algo del trabajo se anotan en [`docs/consultas-ia.md`](docs/consultas-ia.md)
  con su verificación.

## Git

- Una rama por hito o por tarea (`h1/base`, `h3/imagenes`), merge a `main` cuando el hito pasa sus pruebas.
- Mensajes de commit en español, cortos, en imperativo y con prefijo (`feat:`, `fix:`, `docs:`, `chore:`).
- Nunca versionar `includes/config.local.php` ni imágenes subidas.
