<?php
require __DIR__ . '/includes/sesion.php';

requiere_login();

$sql = "SELECT i.id, i.titulo, i.estado, i.respuesta, i.finalizada_en, u.nombre AS usuario
        FROM incidencias i
        INNER JOIN usuarios u ON u.id = i.usuario_id
        WHERE i.estado IN ('resuelta', 'rechazada')";
$parametros = [];

if (!es_admin()) {
    $sql .= ' AND i.usuario_id = ?';
    $parametros[] = usuario_actual();
}

$incidencias = consultar($sql . ' ORDER BY i.finalizada_en DESC', $parametros);

$titulo = 'Incidencias finalizadas';
$seccion = 'finalizadas';
require __DIR__ . '/includes/cabecera.php';
?>
<div class="encabezado-pagina">
    <div>
        <h1 class="titulo-pagina">Incidencias finalizadas</h1>
        <p class="bajada"><?= es_admin() ? 'Resueltas o rechazadas, de todos los usuarios.' : 'Las que el laboratorio resolvió o rechazó, con su respuesta.' ?></p>
    </div>
</div>

<?php if (!$incidencias): ?>
<div class="vacio">
    <p><strong>Todavía no hay incidencias finalizadas.</strong> Cuando el laboratorio resuelva o rechace una, va a
        aparecer acá con la respuesta.</p>
</div>
<?php else: ?>
<div class="marco-tabla">
    <table class="tabla">
        <thead>
            <tr>
                <th scope="col">N.º</th>
                <th scope="col">Título</th>
<?php if (es_admin()): ?>
                <th scope="col">Usuario</th>
<?php endif; ?>
                <th scope="col">Estado</th>
                <th scope="col">Finalizada</th>
                <th scope="col">Respuesta</th>
            </tr>
        </thead>
        <tbody>
<?php foreach ($incidencias as $incidencia): ?>
            <tr>
                <td class="numero" data-etiqueta="N.º"><?= numero_incidencia($incidencia['id']) ?></td>
                <td data-etiqueta="Título"><a class="titulo-fila" href="ver_incidencia.php?id=<?= (int) $incidencia['id'] ?>"><?= htmlspecialchars($incidencia['titulo']) ?></a></td>
<?php if (es_admin()): ?>
                <td data-etiqueta="Usuario"><?= htmlspecialchars($incidencia['usuario']) ?></td>
<?php endif; ?>
                <td data-etiqueta="Estado"><?= etiqueta_estado($incidencia['estado']) ?></td>
                <td class="fecha" data-etiqueta="Finalizada"><?= fecha_corta($incidencia['finalizada_en']) ?></td>
                <td class="celda-respuesta" data-etiqueta="Respuesta"><?= htmlspecialchars($incidencia['respuesta'] ?? '') ?></td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/pie.php'; ?>
