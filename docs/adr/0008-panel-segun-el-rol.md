# ADR-0008 — Un solo `panel.php` que cambia según el rol

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

La consigna describe `panel.php` con la botonera del cliente y, por separado, pide estadísticas en «el panel
del administrador».

## Decisión

Después del login, los dos roles llegan a `panel.php`:

- **Cliente:** la botonera de la consigna (crear incidencia, ver pendientes, ver finalizadas, cerrar sesión).
- **Administrador:** las cuatro estadísticas, el desglose de «en proceso» y los accesos a
  `admin/incidencias.php`, a `finalizadas.php` y a cerrar sesión.

## Alternativas descartadas

- **`admin/panel.php` aparte:** dos archivos casi iguales y un desvío según el rol en el login. No agrega
  seguridad: lo que protege es `requiere_rol()` en cada página, no la carpeta.

## Consecuencias

- `panel.php` decide qué mostrar con `$_SESSION['rol']`; las páginas de destino vuelven a verificar el rol.
- El administrador no ve «Crear incidencia» y, si entra a mano, recibe 403
  ([contratos/pantallas.md](../contratos/pantallas.md)).
