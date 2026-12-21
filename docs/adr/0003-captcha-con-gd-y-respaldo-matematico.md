# ADR-0003 — CAPTCHA de imagen con GD y respaldo matemático

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

La consigna pide CAPTCHA en el registro. El curso vio tres opciones: el CAPTCHA de texto en imagen (unidad 3,
apoyado en la librería GD de la unidad 1), el CAPTCHA matemático y reCAPTCHA de Google.

## Decisión

- `captcha.php` genera un código de 5 caracteres, lo guarda en `$_SESSION['captcha']` y dibuja una imagen PNG
  con GD: texto levemente desplazado, algunas líneas y puntos de ruido. Se evitan caracteres que se confunden
  (`0/O`, `1/l/I`).
- El formulario tiene un enlace «Otra imagen» que vuelve a pedir `captcha.php`.
- `guardar_usuario.php` compara sin distinguir mayúsculas con `hash_equals` y borra el código de la sesión
  después de cada intento, bien o mal, para que no se pueda reutilizar.
- **Respaldo:** si `function_exists('imagecreatetruecolor')` da falso (GD desactivado), `registro.php` muestra
  el CAPTCHA matemático visto en clase (suma de dos números guardados en la sesión).

## Alternativas descartadas

- **reCAPTCHA:** necesita claves atadas a un dominio y conexión con Google; en la corrección local sobre
  `localhost` puede fallar y además saca el trabajo del alcance del curso.
- **Solo matemático:** cumple, pero deja sin usar lo visto sobre GD.

## Consecuencias

- Integra dos unidades del curso en una sola funcionalidad.
- El login no depende del CAPTCHA: aunque GD falle, el corrector puede iniciar sesión con `admin`.
