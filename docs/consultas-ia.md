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
- **Verificación:** pendiente, en el deploy (P-50).
