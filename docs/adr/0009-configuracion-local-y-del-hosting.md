# ADR-0009 — `config.php` con los datos de la consigna y `config.local.php` opcional

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

El corrector va a usar `localhost`, `root`, sin contraseña y la base `phpintermedio`. El hosting tiene otros
datos, que no deben quedar en el repositorio público ni en el ZIP.

## Decisión

- `includes/config.php` define las constantes con los valores de la consigna y `MODO = 'local'`.
- Al final, si existe `includes/config.local.php`, lo incluye y sus valores reemplazan a los anteriores. Ese
  archivo está en `.gitignore`, no entra al ZIP y solo existe en el hosting (con `MODO = 'produccion'`).
- Con `MODO = 'produccion'` no se muestran errores en pantalla (`display_errors = 0`) y la cookie de sesión
  lleva `Secure`.

## Alternativas descartadas

- **Archivo `.env` con un parser propio:** más código para el mismo resultado.
- **Detectar el entorno por `$_SERVER['HTTP_HOST']`:** frágil y deja los datos del hosting en el código.

## Consecuencias

- El ZIP funciona en XAMPP sin tocar nada.
- Las credenciales del hosting nunca están en git. Se cargan a mano una vez en el servidor.
