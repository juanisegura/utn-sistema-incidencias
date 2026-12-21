# ADR-0004 — Tipo real de la imagen con `getimagesize()`

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

La consigna pide validar el tipo **real** del archivo. `$_FILES['imagen']['type']` y la extensión del nombre
los manda el navegador y se pueden falsificar: un `shell.php` renombrado a `foto.jpg` pasa cualquier control
que mire solo eso.

## Decisión

En `includes/imagenes.php`, en este orden:

1. `$_FILES['imagen']['error']`: `UPLOAD_ERR_NO_FILE` significa «sin imagen» (es opcional); cualquier otro
   error se traduce a un mensaje claro (`UPLOAD_ERR_INI_SIZE` → «supera el máximo»).
2. `is_uploaded_file()` sobre el temporal.
3. Tamaño: `filesize()` del temporal ≤ 3 MB (3 × 1024 × 1024 bytes).
4. `getimagesize()` sobre el temporal y comparar el índice 2 con `IMAGETYPE_JPEG`, `IMAGETYPE_PNG` o
   `IMAGETYPE_WEBP`. `getimagesize()` lee la cabecera del archivo, no el nombre.
5. La extensión del archivo guardado sale del tipo detectado (`jpg`, `png`, `webp`), nunca del nombre
   original.

## Alternativas descartadas

- **`finfo_file()` / `mime_content_type()`:** necesitan la extensión `fileinfo`, que en algunas
  instalaciones de XAMPP para Windows viene comentada en `php.ini`. `getimagesize()` es parte del núcleo de
  PHP y es la función que se vio en la unidad 1 del módulo 2.
- **Volver a generar la imagen con GD** (`imagecreatefromjpeg` + `imagejpeg`): limpia metadatos, pero suma
  dependencia de GD justo en la funcionalidad principal y empeora la calidad. Fuera de alcance.

## Consecuencias

- Un archivo de texto o PHP con extensión de imagen se rechaza: lo cubre la prueba P-32.
- Como además el archivo se guarda con nombre y extensión propios y la carpeta no ejecuta PHP
  ([ADR-0005](0005-almacenamiento-y-entrega-de-imagenes.md)), un archivo políglota tampoco se puede ejecutar.
