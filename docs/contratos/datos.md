# Modelo de datos

Base `phpintermedio`, motor InnoDB (lo necesitan las claves foráneas), `utf8mb4` con collation
`utf8mb4_unicode_ci`. El SQL tiene que importar sin errores en MySQL 5.7, MySQL 8 y MariaDB 10.4 o superior
(la versión que trae XAMPP): nada de funciones de ventana, CTE ni `CHECK`.

## Tablas

### `categorias`

| Columna | Tipo | Notas |
|---|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK |
| `nombre` | `VARCHAR(50) NOT NULL` | `UNIQUE` |

Datos iniciales: Hardware, Red y Wi-Fi, Impresoras, Software y licencias, Cuentas y accesos
([ADR-0002](../adr/0002-contexto-mesa-de-ayuda-del-laboratorio.md)).

### `usuarios`

| Columna | Tipo | Notas |
|---|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK |
| `nombre` | `VARCHAR(80) NOT NULL` | nombre y apellido, para mostrar |
| `usuario` | `VARCHAR(30) NOT NULL` | `UNIQUE`; el que se escribe en el login |
| `clave_hash` | `VARCHAR(255) NOT NULL` | resultado de `password_hash(…, PASSWORD_DEFAULT)` |
| `rol` | `ENUM('cliente','admin') NOT NULL DEFAULT 'cliente'` | |
| `creado_en` | `DATETIME NOT NULL` | |

`clave_hash` es de 255 porque `PASSWORD_DEFAULT` puede cambiar de algoritmo y el manual de PHP recomienda ese
largo.

### `incidencias`

| Columna | Tipo | Notas |
|---|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK |
| `usuario_id` | `INT UNSIGNED NOT NULL` | FK → `usuarios.id`, `ON DELETE CASCADE` |
| `categoria_id` | `INT UNSIGNED NOT NULL` | FK → `categorias.id`, `ON DELETE RESTRICT` |
| `titulo` | `VARCHAR(120) NOT NULL` | |
| `descripcion` | `TEXT NOT NULL` | |
| `prioridad` | `ENUM('baja','media','alta') NOT NULL` | |
| `estado` | `ENUM('pendiente','en_proceso','resuelta','rechazada') NOT NULL DEFAULT 'pendiente'` | |
| `imagen` | `VARCHAR(255) NULL` | ruta relativa a `subidas/`, por ejemplo `2026-12/9f3c….jpg` |
| `respuesta` | `TEXT NULL` | la escribe el administrador |
| `creada_en` | `DATETIME NOT NULL` | |
| `finalizada_en` | `DATETIME NULL` | se completa al pasar a `resuelta` o `rechazada` |

Índices: `(usuario_id)` y `(categoria_id)` los crean las FK; además `(estado)` y `(creada_en)` para los
filtros del administrador.

Por qué `ON DELETE RESTRICT` en la categoría: borrar una categoría con incidencias dejaría historial sin
clasificar; MySQL tiene que impedirlo. Por qué `CASCADE` en el usuario: si alguna vez se da de baja un
usuario, sus incidencias no tienen sentido solas. No hay pantalla para borrar usuarios; la regla queda
escrita en la base. Ojo: un `CASCADE` borra las filas pero no las imágenes del disco; si algún día se borra un
usuario, hay que borrar antes sus imágenes desde PHP.

Estado y prioridad son `ENUM` y no tablas: ver [ADR-0006](../adr/0006-estado-y-prioridad-como-enum.md).

## Reglas que cuida PHP (no la base)

- Una incidencia nueva no recibe `estado` desde el formulario: se usa el `DEFAULT`.
- `finalizada_en` se completa al pasar a `resuelta` o `rechazada` y vuelve a `NULL` si se reabre
  ([ADR-0007](../adr/0007-ciclo-de-vida-de-la-incidencia.md)).
- `respuesta` no puede quedar vacía cuando el estado nuevo es `resuelta` o `rechazada`.
- El cliente solo puede borrar filas con `estado = 'pendiente'` y `usuario_id` igual al de su sesión; las dos
  condiciones van en el mismo `DELETE … WHERE`.

## Consultas de las estadísticas

Viven en `includes/estadisticas.php`. Los totales salen en una sola consulta con subconsultas escalares:

```sql
SELECT
  (SELECT COUNT(*) FROM incidencias) AS total,
  (SELECT COUNT(*) FROM incidencias WHERE estado IN ('pendiente','en_proceso')) AS pendientes,
  (SELECT COUNT(*) FROM incidencias WHERE estado = 'en_proceso') AS en_proceso,
  (SELECT COUNT(*) FROM incidencias WHERE estado IN ('resuelta','rechazada')) AS finalizadas;
```

La categoría con más incidencias compara cada total con el máximo, como el ejemplo de facturas de la
unidad 1, y así devuelve todas las categorías empatadas en lugar de elegir una al azar
([ADR-0013](../adr/0013-estadistica-con-subconsulta-y-empates.md)):

```sql
SELECT c.nombre, COUNT(*) AS cantidad
FROM incidencias i
INNER JOIN categorias c ON c.id = i.categoria_id
GROUP BY c.id, c.nombre
HAVING COUNT(*) = (
  SELECT MAX(t.cantidad)
  FROM (SELECT COUNT(*) AS cantidad FROM incidencias GROUP BY categoria_id) AS t
);
```

## Datos de prueba

`sql/phpintermedio.sql` crea la base y carga:

- el usuario `admin` / `admin123` con rol `admin` (hash generado con `password_hash`);
- dos clientes de prueba, con sus credenciales en el README;
- alrededor de ocho incidencias repartidas entre los cuatro estados y varias categorías, con respuestas reales
  en las finalizadas. Sin imágenes: las imágenes de prueba se suben desde la aplicación.
