# Criterio visual

Es una herramienta interna: se entra a cargar un problema o a atenderlo. La interfaz es la de una aplicación
de gestión, sobria y con mucho aire, no una página de venta.

> Revisiones: la primera versión (barra oscura arriba, fondo cálido, fuentes del sistema) y la segunda (menú
> lateral fijo, tinta y acero, títulos condensados) se reemplazaron por este esquema el 2026-12-21, a pedido
> del autor.

## Estructura

- **Con sesión:**
  - encabezado blanco de punta a punta, con la marca a la izquierda y, a la derecha, el lugar («Laboratorio
    de Informática») y la persona;
  - debajo, un cuerpo centrado de hasta 1200 px con el menú en una columna de 220 px a la izquierda y la
    sección a la derecha.
- **Persona:** una pastilla con las iniciales y el nombre. Al tocarla se abre un menú con el nombre, el rol y
  «Cerrar sesión». Está hecho con `<details>`, sin JavaScript.
- **Menú:** ítems de texto gris. El activo lleva fondo verde azulado claro, texto del color principal y peso
  medio, sin barras ni íconos.
- **Sin sesión** (login y registro): una tarjeta blanca centrada de 480 px con la marca arriba.
- **Pantallas angostas:**
  - hasta 860 px, el menú pasa arriba del contenido como una fila de ítems;
  - hasta 640 px, se ocultan el lugar y el nombre de la persona (quedan las iniciales) y las tablas se apilan
    fila por fila.

## Color

Fondo gris claro (`#f4f5f7`), superficies blancas con borde gris (`#d5dae0`) y texto casi negro (`#1b1f24`),
con gris (`#4f5966`) para lo secundario. Un solo color de acción: **verde azulado `#0f6b73`**. Se usa en el
botón principal, los enlaces, el foco, el ítem activo del menú y la opción «Crear incidencia».

| Uso | Color |
|---|---|
| Pendiente | ámbar: texto `#5c3d00` sobre `#fff6e5` |
| En proceso | verde azulado claro: texto `#0a4b51` sobre `#eef7f8` |
| Resuelta | verde: texto `#14532b` sobre `#ecf7ef` |
| Rechazada | gris |
| Error, prioridad alta, eliminar | rojo `#b42318` |

Los estados van en pastillas con borde del mismo tono. Los mensajes después de una acción van en franjas con
el mismo criterio: verde si salió bien, rojo si falló.

## Tipografía

IBM Plex Sans para todo el texto e IBM Plex Mono para números de incidencia (`#0042`) y fechas. Las dos
fuentes están incluidas en `assets/fuentes/` (licencia OFL), así el sitio no pide nada a Internet.

| Elemento | Tamaño |
|---|---|
| Texto | 15 px |
| Rótulos, encabezados de tabla, ayudas | 13 a 14 px |
| Título de página | 26 px, peso 600 |
| Marca | 18 px, peso 600 |

## Medidas

- Botones y campos de 44 px de alto.
- Radios de 8 px en botones, campos e ítems del menú; de 12 px en tarjetas, tablas y el menú de la persona.
- Celdas de tabla de 12 × 16 px. La cabecera va sobre gris (`#eef1f4`) en 13 px.
- Márgenes de 32 px alrededor de la página (16 px en el celular) y 20 a 24 px entre bloques.
- Sombra solo en el menú de la persona, que flota sobre la página. El resto va plano, con borde.

## Componentes

- **Botones:**
  - principal: relleno verde azulado;
  - secundario: blanco con borde gris;
  - peligro: rojo relleno en el detalle; en las filas de una tabla, blanco con texto rojo para no cargar la
    lista.
- **Formularios:** el rótulo va arriba y la ayuda corta abajo. Si hay un error, aparece en rojo debajo del
  campo y además hay un resumen en la franja de arriba.
- **Panel del cliente:** las cuatro opciones de la consigna como tarjetas. «Crear incidencia» va resaltada.
- **Panel del administrador:** cifras grandes en tarjetas blancas. La de pendientes va en ámbar.
- **Estado vacío:** tarjeta blanca centrada que dice por qué no hay nada y adónde ir.

## Textos

- Cortos y concretos: «Crear incidencia», «Pendientes», «Finalizadas».
- Mensajes que digan qué pasó y qué hacer: «La imagen pesa 3,5 MB; el máximo es 3 MB».
- Voseo rioplatense: «Iniciá sesión», «Elegí una categoría».
- Fechas `21/12/2026 14:05`; números de incidencia `#0042`.

## Lo que no va

- Gradientes, efectos de vidrio, brillos, sombras repartidas por toda la página.
- Emojis, íconos decorativos, ilustraciones, imágenes de stock.
- Portada con frase de venta.
- Frameworks CSS, bibliotecas de íconos, JavaScript para la interfaz (solo el `confirm()` antes de eliminar).
- Animaciones.
- Textos de relleno y «Lorem ipsum» en los datos de prueba.
