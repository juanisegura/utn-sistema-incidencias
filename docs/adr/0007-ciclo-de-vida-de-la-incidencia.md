# ADR-0007 — Pendientes, finalizadas, fecha de finalización y respuesta

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

La botonera del cliente tiene «Ver incidencias pendientes» y «Ver incidencias finalizadas», y la consigna
define finalizadas como resueltas o rechazadas. Si «pendientes» fuera solo el estado `pendiente`, una
incidencia `en_proceso` no aparecería en ninguna de las dos listas.

## Decisión

- **Pendientes** (`ver_incidencias.php`) = estado `pendiente` o `en_proceso`. El estado se muestra en cada
  fila, así que el usuario igual ve cuáles ya están en proceso.
- **Finalizadas** (`finalizadas.php`) = estado `resuelta` o `rechazada`.
- La estadística «pendientes» del administrador usa la misma definición, y se muestra aparte cuántas están en
  proceso. Así total = pendientes + finalizadas.
- **Fecha de finalización:** se completa con la fecha y hora actuales cuando el estado pasa a `resuelta` o
  `rechazada`. Si el administrador reabre la incidencia (vuelve a `pendiente` o `en_proceso`),
  `finalizada_en` vuelve a `NULL`.
- **Respuesta:** un único campo por incidencia. El administrador puede escribirla o corregirla en cualquier
  estado; es obligatoria al pasar a `resuelta` o `rechazada`.
- El cliente solo puede eliminar en estado `pendiente`. Una vez que el laboratorio la tomó (`en_proceso`), ya
  no.

## Alternativas descartadas

- **Tabla de respuestas con historial:** la consigna habla de «la respuesta del administrador», en
  singular. Fuera de alcance.
- **Conservar `finalizada_en` al reabrir:** dejaría una incidencia abierta con fecha de cierre.

## Consecuencias

- Los números del panel cierran entre sí.
- La regla de cierre vive en un solo lugar (`admin/actualizar_incidencia.php`).
