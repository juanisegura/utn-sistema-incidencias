<?php
// Consultas de las estadísticas del panel del administrador (docs/contratos/datos.md).

function totales_incidencias(): array
{
    return consultar_uno(
        "SELECT
            (SELECT COUNT(*) FROM incidencias) AS total,
            (SELECT COUNT(*) FROM incidencias WHERE estado IN ('pendiente', 'en_proceso')) AS pendientes,
            (SELECT COUNT(*) FROM incidencias WHERE estado = 'en_proceso') AS en_proceso,
            (SELECT COUNT(*) FROM incidencias WHERE estado IN ('resuelta', 'rechazada')) AS finalizadas"
    );
}

// Devuelve todas las categorías que tienen el máximo de incidencias: si hay empate, vienen todas.
// La subconsulta de adentro cuenta por categoría y la de afuera se queda con el mayor de esos conteos.
function categorias_con_mas_incidencias(): array
{
    return consultar(
        'SELECT c.nombre, COUNT(*) AS cantidad
         FROM incidencias i
         INNER JOIN categorias c ON c.id = i.categoria_id
         GROUP BY c.id, c.nombre
         HAVING COUNT(*) = (
             SELECT MAX(t.cantidad)
             FROM (SELECT COUNT(*) AS cantidad FROM incidencias GROUP BY categoria_id) AS t
         )
         ORDER BY c.nombre'
    );
}
