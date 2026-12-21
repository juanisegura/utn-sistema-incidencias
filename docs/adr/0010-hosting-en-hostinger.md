# ADR-0010 — Hosting PHP y MySQL en un subdominio de Hostinger

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

La entrega exige una URL online y funcional. Se evaluó Vercel con Supabase.

## Decisión

El sitio se publica en un subdominio de Hostinger con PHP y MySQL. El subdominio se elige en el hito de
entrega (H6). El deploy copia la aplicación sin `docs/`, `sql/`, `scripts/` ni los archivos internos, y deja
`includes/config.local.php` cargado a mano en el servidor.

## Alternativas descartadas

- **Vercel + Supabase:** Vercel no ejecuta PHP de forma nativa (solo con un runtime comunitario, en funciones
  efímeras con disco de solo lectura salvo `/tmp`, que no persiste: se pierden las imágenes y las sesiones) y
  Supabase es PostgreSQL. La versión online dejaría de ser PHP + MySQL con directorios, que es justamente lo
  que se evalúa.
- **Hosting gratuito:** cumple técnicamente, pero suele bloquear o suspender sitios sin aviso; el riesgo el día
  de la corrección es alto.

## Consecuencias

- El mismo código y el mismo SQL corren en local y online.
- Hostinger usa MariaDB o MySQL según el plan: el SQL tiene que ser compatible con ambos
  ([contratos/datos.md](../contratos/datos.md)).
