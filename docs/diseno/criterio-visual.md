# Criterio visual

Es una herramienta interna que se usa para cargar un problema y ver en qué quedó. La interfaz tiene que
parecer eso: una aplicación de trabajo, ordenada y rápida de leer. No es una página de venta.

## Decisiones

- **Tipografía:** la del sistema (`system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`). Números de
  incidencia y fechas en monoespaciada (`ui-monospace, Consolas, monospace`), con cifras tabulares para que
  las columnas queden alineadas. Sin fuentes externas.
- **Color:** fondo gris muy claro, contenido sobre blanco, texto casi negro. Un único color de acento
  (azul petróleo, `#1f5f74`) para enlaces, botones principales y foco. Las variables viven en `:root`.
- **Estados:** etiquetas de texto con fondo suave y borde del mismo tono, sin íconos:
  pendiente (ámbar apagado), en proceso (azul), resuelta (verde), rechazada (gris neutro). La prioridad
  «alta» va en negrita, no en rojo.
- **Listados:** tablas de verdad (`<table>` con `<th scope="col">`), filas compactas, la fecha a la derecha.
  En pantallas angostas cada fila se apila como bloque, con la etiqueta de cada dato.
- **Formularios:** etiqueta arriba de cada campo, ayuda corta debajo cuando hace falta («JPEG, PNG o WebP,
  hasta 3 MB»), error en el mismo campo y resumen arriba del formulario.
- **Navegación:** barra superior con el nombre del sistema, el nombre del usuario y «Cerrar sesión». El panel
  del cliente es una botonera de cuatro botones grandes en grilla; no hay menú lateral.
- **Mensajes:** una franja arriba del contenido para «Incidencia #0042 creada» o el error correspondiente.
- **Accesibilidad:** contraste AA, foco visible, `label` asociado a cada campo, `alt` en las imágenes,
  `lang="es"`.

## Textos

- Cortos y concretos: «Nueva incidencia», «Mis incidencias», «Finalizadas». Nada de «Bienvenido a tu
  plataforma de gestión».
- Mensajes de error que digan qué pasó y qué hacer: «La imagen pesa 4,1 MB; el máximo es 3 MB».
- Tuteo neutro rioplatense («Iniciá sesión», «Elegí una categoría»), igual en todo el sitio.
- Fechas `21/12/2026 14:05`; números de incidencia `#0042`.

## Lo que no va

- Gradientes, sombras grandes, tarjetas flotantes, bordes muy redondeados.
- Emojis, íconos decorativos, ilustraciones, imágenes de stock.
- Portada con frase de venta o bloque «hero».
- Frameworks CSS (Bootstrap, Tailwind) y bibliotecas de íconos.
- Animaciones que no comuniquen nada.
- Textos de relleno, frases grandilocuentes, «Lorem ipsum» en los datos de prueba.
