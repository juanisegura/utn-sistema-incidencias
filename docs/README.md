# Documentación interna

Documentación de trabajo del proyecto. No forma parte del ZIP de entrega
([ADR-0011](adr/0011-contenido-del-zip-de-entrega.md)).

| Documento | Qué contiene |
|---|---|
| [`../ESTADO.md`](../ESTADO.md) | Foto actual del proyecto: única fuente del estado |
| [`consigna.md`](consigna.md) | Consigna textual, interpretaciones y matriz de trazabilidad |
| [`roadmap.md`](roadmap.md) | Hitos H0 a H6 con su criterio de cierre |
| [`arquitectura.md`](arquitectura.md) | Estructura de carpetas, recorrido de un pedido y convenciones |
| [`contratos/datos.md`](contratos/datos.md) | Tablas, reglas y consultas de las estadísticas |
| [`contratos/pantallas.md`](contratos/pantallas.md) | Permisos por archivo y rol, formularios y validaciones |
| [`adr/`](adr/README.md) | Decisiones de diseño, una por archivo |
| [`riesgos.md`](riesgos.md) | Riesgos abiertos y aceptados |
| [`pruebas.md`](pruebas.md) | Plan de pruebas manuales, con negativas |
| [`diseno/criterio-visual.md`](diseno/criterio-visual.md) | Guía visual y de textos |
| [`consultas-ia.md`](consultas-ia.md) | Registro real de consultas a IA, base de `USO_IA.txt` |

## Precedencia

Si dos documentos se contradicen: la consigna manda sobre todo; después los ADR aceptados; después los
contratos; después el resto. `ESTADO.md` es la única fuente de qué está hecho; los demás documentos enlazan
ahí en lugar de copiar el estado.
