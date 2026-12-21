# ADR-0006 — Estado y prioridad como `ENUM`

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

La consigna exige que la **categoría** venga de una tabla relacionada. Los estados los fija la propia
consigna (pendiente, en proceso, resuelta, rechazada) y la prioridad es una escala corta.

## Decisión

- `estado ENUM('pendiente','en_proceso','resuelta','rechazada') DEFAULT 'pendiente'`.
- `prioridad ENUM('baja','media','alta')`.
- Los textos que ve el usuario («En proceso», «Alta») salen de un arreglo en `includes/funciones.php`.
- PHP valida contra la misma lista antes de escribir; MySQL rechaza cualquier valor fuera del `ENUM` en modo
  estricto.

## Alternativas descartadas

- **Tablas `estados` y `prioridades`:** suman dos `JOIN` a cada listado para datos que nadie edita, y las
  reglas («resuelta exige respuesta») igual quedarían escritas en PHP con los nombres de los estados.

## Consecuencias

- Agregar un estado requiere tocar el esquema y el código, que es lo correcto: un estado nuevo cambia
  reglas, no es solo un dato.
- La única tabla relacionada por FK además de `usuarios` es `categorias`, que es la que pide la consigna.
