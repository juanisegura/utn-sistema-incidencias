# ADR-0005 — Imágenes en carpetas por mes, entregadas por `imagen.php`

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

La consigna pide generar un nombre único, crear el directorio de destino si no existe y borrar la imagen al
borrar la incidencia. También pide que nadie vea incidencias ajenas cambiando un ID. El material de la
unidad 4 guarda la imagen como `LONGBLOB` en la base; la consigna, en cambio, habla de archivos y directorios.

## Decisión

- **Ruta:** `subidas/AAAA-MM/<nombre>.<ext>`, con la carpeta del mes de la subida. `guardar_imagen()` crea la
  carpeta con `mkdir($ruta, 0755, true)` si `is_dir()` da falso.
- **Nombre:** `bin2hex(random_bytes(16))`: 32 caracteres hexadecimales, sin relación con el nombre original
  ni con el ID.
- **Guardado:** `move_uploaded_file()`. En la base se guarda la ruta relativa (`2026-12/9f3c….jpg`).
- **Orden al crear:** primero se guarda el archivo y después el `INSERT`; si el `INSERT` falla, se borra el
  archivo recién movido.
- **Orden al borrar:** primero el `DELETE` (con `usuario_id` y `estado = 'pendiente'` en el `WHERE`) y, si
  borró una fila, `unlink()` de la imagen. Si el `unlink()` falla, la incidencia igual queda borrada y se
  registra el error con `error_log()`.
- **Entrega:** `subidas/.htaccess` niega el acceso directo. Las imágenes se muestran con
  `imagen.php?id=N`, que aplica la misma regla que `ver_incidencia.php` (dueño o admin), envía el
  `Content-Type` según la extensión guardada y `X-Content-Type-Options: nosniff`, y hace `readfile()`.

## Alternativas descartadas

- **`LONGBLOB` como en la unidad 4:** la consigna pide manejar directorios y borrar el archivo; con BLOB no
  habría ni lo uno ni lo otro.
- **Una sola carpeta `subidas/` sin subcarpetas:** como ya existe en el ZIP, el «crear si no existe» nunca se
  ejecutaría de verdad.
- **Enlace directo a `subidas/…`:** quien tenga la URL ve la imagen aunque la incidencia no sea suya; el
  control por ID quedaría solo en la página.

## Consecuencias

- Las rutas `mkdir`, `move_uploaded_file` y `unlink` quedan en un solo archivo (`includes/imagenes.php`), que
  es lo que el README señala en la sección de manejo de archivos.
- Si el Apache del corrector ignora `.htaccess`, las imágenes siguen protegidas por el nombre aleatorio; la
  ruta normal de la aplicación es igualmente `imagen.php` (riesgo R-003).
