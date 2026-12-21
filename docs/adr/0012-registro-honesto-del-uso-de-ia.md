# ADR-0012 — `USO_IA.txt` a partir de un registro real

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

La consigna permite usar IA y pide documentar al menos tres consultas: qué se preguntó, qué respuesta se usó
y cómo se verificó.

## Decisión

- Durante el desarrollo se anotan en [`docs/consultas-ia.md`](../consultas-ia.md) las consultas que
  efectivamente se hicieron y que cambiaron algo del trabajo, con la verificación que se hizo en cada caso.
- Al final se eligen las más representativas (por ejemplo: la subconsulta con empates, la validación del tipo
  real de la imagen, el token CSRF) y se redactan en primera persona en `USO_IA.txt`.
- Cada entrada indica la consulta, qué parte de la respuesta se usó, qué se cambió y la prueba concreta
  (con su identificador de [`pruebas.md`](../pruebas.md)).

## Alternativas descartadas

- **Escribir el archivo al final de memoria:** termina siendo genérico y no se puede respaldar.

## Consecuencias

- El archivo dice la verdad y se puede defender en una consulta del docente.
