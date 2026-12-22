# ADR-0014 — El sitio online pide un usuario y una clave antes de entrar

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

La consigna obliga a dejar habilitado `admin` / `admin123` y el repositorio es público. Sin otra barrera,
cualquier buscador o bot llega al formulario con una clave conocida.

## Decisión

El subdominio usa autenticación básica de Apache. El usuario (`utn`) y la clave están en el `README.md`, que va
en el ZIP. Es un acceso para la corrección, no un secreto: frena bots y buscadores, no a quien lea el repositorio.

`scripts/publicar.sh` genera el `.htaccess` y el archivo de claves en el servidor. No están en el ZIP, así que
en XAMPP no se pide nada.

## Alternativas descartadas

- **Cambiar la clave de `admin` online:** la consigna la fija.
- **Dejar el sitio abierto:** es más cómodo para corregir, pero expone el usuario administrador.

## Consecuencias

- Hay que mandar estos datos junto con la URL: son los primeros que pide el sitio, antes que el inicio de sesión.
- Las credenciales de la base siguen solo en `includes/config.local.php` del servidor
  ([ADR-0009](0009-configuracion-local-y-del-hosting.md)).
