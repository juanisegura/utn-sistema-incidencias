# ADR-0013 — Categoría con más incidencias por subconsulta, con empates

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

La consigna pide al menos una estadística resuelta con subconsulta. La forma corta de obtener la categoría
con más incidencias es `GROUP BY … ORDER BY COUNT(*) DESC LIMIT 1`, pero si dos categorías empatan devuelve
una cualquiera y el panel muestra un dato engañoso.

## Decisión

- La categoría con más incidencias se calcula comparando el total de cada categoría con el máximo obtenido en
  una subconsulta (`HAVING COUNT(*) = (SELECT MAX(…) FROM (…) AS t)`). Es el mismo patrón que el ejemplo
  `WHERE monto = (SELECT MAX(monto) FROM facturas)` de la unidad 1.
- Si hay empate, el panel muestra todas las categorías empatadas («Red y Wi-Fi e Impresoras, 4 cada una»).
- Sin incidencias, muestra «Sin datos todavía».
- Los totales (total, pendientes, en proceso, finalizadas) también salen de una consulta con subconsultas
  escalares.

Las consultas completas están en [contratos/datos.md](../contratos/datos.md#consultas-de-las-estadísticas).

## Alternativas descartadas

- **`ORDER BY … LIMIT 1`:** no usa subconsulta y esconde los empates.
- **`RANK()` o `WITH`:** no existen en MySQL 5.7.

## Consecuencias

- La subconsulta de la consigna resuelve un problema concreto, no está puesta para cumplir.
- La prueba P-26 carga un empate a propósito.
