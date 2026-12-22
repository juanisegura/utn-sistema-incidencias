# Registro de consultas a IA

Material de trabajo para armar `USO_IA.txt` ([ADR-0012](adr/0012-registro-honesto-del-uso-de-ia.md)). Se
anota solo lo que efectivamente se consultó y cambió algo del trabajo. Al final se eligen al menos tres y se
redactan en primera persona.

## Formato

```markdown
### AAAA-MM-DD — Tema

- **Consulta:** qué se preguntó, con las palabras reales o un resumen fiel.
- **Respuesta usada:** qué parte se tomó y qué se descartó.
- **Cambio en el proyecto:** archivo y commit.
- **Verificación:** qué prueba se hizo (ID de pruebas.md) y su resultado.
```

## Entradas

### 2026-12-21 — Hosting para la URL de entrega

- **Consulta:** si el sitio podía publicarse en Vercel con la base en Supabase.
- **Respuesta usada:** no conviene: Vercel no ejecuta PHP de forma nativa, su disco no persiste las imágenes
  ni las sesiones y Supabase es PostgreSQL, no MySQL. Se eligió un hosting PHP y MySQL.
- **Cambio en el proyecto:** [ADR-0010](adr/0010-hosting-en-hostinger.md).
- **Verificación:** imágenes y sesión probadas en Apache con PHP 8.1 y MariaDB 10.4 (H5); falta el recorrido
  online (P-50).

### 2026-12-21 — Plan a partir de la consigna

- **Consulta:** se pasó la consigna con las ocho unidades del curso y se pidió un plan antes del código.
- **Respuesta usada:** PHP procedural con PDO, «pendientes» incluye en proceso, trabajo por hitos.
- **Cambio en el proyecto:** `docs/` completo y ADR-0001 a 0013.
- **Verificación:** matriz de trazabilidad de [`consigna.md`](consigna.md).

### 2026-12-21 — Base de datos (H1)

- **Consulta:** «Avanza con H1»: el SQL, la conexión y la plantilla.
- **Respuesta usada:** tres tablas con claves foráneas, sin CTE ni funciones de ventana.
- **Cambio en el proyecto:** `sql/phpintermedio.sql`, `includes/`.
- **Verificación:** P-52 en tres motores; hash de `admin123` con `password_verify` (P-01).

### 2026-12-21 — Diseño (H2 y H3)

- **Consulta:** «No me gusta el estilo visual», con otro sistema como referencia y un menú lateral. La segunda
  versión tampoco se parecía a la referencia y se pidió corregirla.
- **Respuesta usada:** la tercera versión, con la estructura de la referencia y paleta propia.
- **Cambio en el proyecto:** `assets/css/estilos.css`, `includes/cabecera.php`.
- **Verificación:** capturas en escritorio y celular.

### 2026-12-21 — Imágenes adjuntas (H3)

- **Consulta:** el hito del cliente, con la carga de imágenes de la consigna.
- **Respuesta usada:** `getimagesize()`, nombre con `random_bytes()`, carpeta por mes y `unlink()`.
- **Cambio en el proyecto:** `includes/imagenes.php`.
- **Verificación:** P-30 a P-35. P-31 mostró un mensaje contradictorio («pesa 3,0 MB; el máximo es 3 MB»), corregido.

### 2026-12-21 — Filtros y estadísticas (H4)

- **Consulta:** «Arranca con H4»: listado, filtros, cambio de estado y estadísticas.
- **Respuesta usada:** `HAVING COUNT(*) = (SELECT MAX(...))`, que conserva los empates.
- **Cambio en el proyecto:** `admin/`, `includes/estadisticas.php`.
- **Verificación:** P-20 a P-26, con `COUNT` a mano y un empate cargado a propósito.

### 2026-12-21 — Revisión de seguridad (H5)

- **Consulta:** «Arranca con H5»: revisión completa antes de la entrega.
- **Respuesta usada:** recorrido de la matriz de pantallas en Apache.
- **Cambio en el proyecto:** `cerrar_sesion.php` sin sesión vuelve al inicio en lugar de dar 400.
- **Verificación:** P-40 a P-44 y la matriz de [`contratos/pantallas.md`](contratos/pantallas.md).
