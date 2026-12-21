# Criterio visual

Es una herramienta interna: se entra a cargar un problema o a atenderlo. La interfaz es un panel de trabajo
con menú lateral fijo, como las aplicaciones de gestión que ya conocen alumnos y docentes. No es una página de
venta.

> Revisión 2026-12-21: la primera versión (barra superior oscura, fondo cálido, fuentes del sistema) se
> reemplazó por este esquema de panel con menú lateral, tinta y acero, a pedido del autor.

## Estructura

- **Con sesión:** menú lateral fijo de 228 px (marca, usuario y rol, secciones, «Cerrar sesión» al pie),
  barra superior con el título de la página y el contenido a la derecha, con un ancho máximo de 72 rem.
- **Sin sesión** (login, registro): una caja centrada con la marca arriba.
- **Celular** (hasta 768 px): el menú se esconde y se abre con el botón «Menú». Funciona con un checkbox
  oculto y CSS, sin JavaScript.

## Color

Tres planos de fondo: canvas gris (`#f2f2f3`) < menú lateral un paso más oscuro (`#e9e9ea`) < superficies
blancas (tablas, formularios, tarjetas). Bordes con la tinta al 24 % de opacidad, para que se vean sin ser
gruesos.

| Uso | Color |
|---|---|
| Texto | tinta `#1d1f20`, al 72 % y al 58 % para texto secundario y terciario |
| Acento (botón principal, enlace, foco, sección activa) | acero `#416180`, oscuro `#1d2d3d` al pasar el mouse |
| Pendiente | ámbar `#b45309` |
| Resuelta | verde `#15803d` |
| Rechazada | gris de la tinta |
| Error y eliminar | rojo `#b91c1c` |

El acero aparece en lo que se puede hacer (botón principal, la opción «Crear incidencia», la sección activa
del menú), no en todos lados.

## Tipografía

Incluida en `assets/fuentes/` (licencia OFL), sin pedir nada a Internet:

- **Inter** para el texto.
- **Barlow Condensed** para títulos de página, la marca y las opciones del panel.
- **JetBrains Mono** para números de incidencia (`#0042`), fechas y cifras de las estadísticas, con cifras
  tabulares para que las columnas queden alineadas.

Rótulos chicos en mayúsculas con espaciado (encabezados de tabla, nombres de las cifras, etiquetas de estado):
ordenan la lectura sin competir con los datos.

## Componentes

- **Estados:** etiqueta chica en mayúsculas con fondo tenue y borde del mismo tono. La prioridad «alta» va en
  negrita; «baja» en gris.
- **Tablas:** dentro de un marco blanco con bordes redondeados de 10 px, líneas finas entre filas, el título
  de la incidencia como enlace al detalle. En pantallas angostas cada fila se apila con el nombre de cada dato.
- **Formularios:** rótulo arriba, ayuda corta debajo, error en el mismo campo y resumen arriba; foco con borde
  acero y halo suave.
- **Panel del cliente:** cuatro opciones grandes en grilla (la botonera de la consigna).
- **Panel del administrador:** cifras grandes en monoespaciada; la de pendientes en ámbar.
- **Radios:** 10 px en contenedores, 6 px en botones y campos, 4 px en etiquetas.

## Textos

- Cortos y concretos: «Crear incidencia», «Pendientes», «Finalizadas».
- Mensajes que digan qué pasó y qué hacer: «La imagen pesa 4,1 MB; el máximo es 3 MB».
- Voseo rioplatense en todo el sitio: «Iniciá sesión», «Elegí una categoría».
- Fechas `21/12/2026 14:05`; números de incidencia `#0042`.

## Lo que no va

- Gradientes, sombras grandes (la única es la del menú abierto en el celular), efectos de vidrio, brillos.
- Emojis, íconos decorativos, ilustraciones, imágenes de stock.
- Portada con frase de venta.
- Frameworks CSS y bibliotecas de íconos.
- Animaciones que no comuniquen nada (solo la transición del menú en el celular).
- Textos de relleno y «Lorem ipsum» en los datos de prueba.
