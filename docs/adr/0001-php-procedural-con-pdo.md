# ADR-0001 — PHP procedural con PDO, sin frameworks

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

La consigna pide PHP y MySQL con PDO y sentencias preparadas. El material del curso trabaja con PHP
procedural, un archivo por acción y `mysqli`. El corrector va a abrir el proyecto en XAMPP con la
configuración por defecto.

## Decisión

- PHP procedural, compatible con PHP 8.1 o superior. Nada de clases propias, Composer ni frameworks.
- PDO con `ERRMODE_EXCEPTION`, `FETCH_ASSOC` y `EMULATE_PREPARES = false`, envuelto en tres funciones
  (`consultar`, `consultar_uno`, `ejecutar`) en `includes/conexion.php`.
- Un archivo por pantalla o acción, con los nombres que propone la consigna.
- Lo repetido (sesión, CSRF, imágenes, cabecera) va a `includes/` como funciones.

## Alternativas descartadas

- **`mysqli` como en el material:** la consigna exige PDO.
- **MVC con front controller o un framework (Laravel, Slim):** más estructura de la que el trabajo necesita,
  fuera del nivel del curso, y obliga al corrector a instalar dependencias.
- **Clases para usuario e incidencia:** no agregan nada que unas funciones no resuelvan en este tamaño.

## Corrección (2026-12-21)

El mínimo pasa de PHP 8.0 a 8.1: desde 8.1 `htmlspecialchars()` escapa comillas simples por defecto y se puede
usar el tipo de retorno `never` en `redirigir()`. Los XAMPP actuales traen PHP 8.2.

## Consecuencias

- Cualquiera que hizo el curso puede leer el código de arriba abajo.
- La seguridad depende de que cada archivo llame a `requiere_login()`/`requiere_rol()` y a
  `verificar_csrf()`: lo cubre la matriz de [`contratos/pantallas.md`](../contratos/pantallas.md) y las
  pruebas negativas.
