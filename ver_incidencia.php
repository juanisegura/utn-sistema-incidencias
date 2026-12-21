<?php
require __DIR__ . '/includes/sesion.php';

requiere_login();

$id = $_GET['id'] ?? '';
if (!is_string($id) || !ctype_digit($id)) {
    mostrar_error(404, 'La incidencia no existe', 'Revisá el número o volvé al listado.');
}

$sql = 'SELECT i.*, c.nombre AS categoria, u.nombre AS usuario
        FROM incidencias i
        INNER JOIN categorias c ON c.id = i.categoria_id
        INNER JOIN usuarios u ON u.id = i.usuario_id
        WHERE i.id = ?';
$parametros = [(int) $id];

// Un cliente solo ve las suyas. El control va en la consulta: una incidencia ajena responde igual que una
// que no existe, así no se puede averiguar qué números hay.
if (!es_admin()) {
    $sql .= ' AND i.usuario_id = ?';
    $parametros[] = usuario_actual();
}

$incidencia = consultar_uno($sql, $parametros);
if ($incidencia === null) {
    mostrar_error(404, 'La incidencia no existe', 'Revisá el número o volvé al listado.');
}

$finalizada = in_array($incidencia['estado'], ESTADOS_FINALIZADOS, true);

if (es_admin()) {
    $volver = ['admin/incidencias.php', 'Volver a las incidencias'];
    $seccion = 'incidencias';
} elseif ($finalizada) {
    $volver = ['finalizadas.php', 'Volver a finalizadas'];
    $seccion = 'finalizadas';
} else {
    $volver = ['ver_incidencias.php', 'Volver a pendientes'];
    $seccion = 'pendientes';
}

$titulo = 'Incidencia ' . numero_incidencia($incidencia['id']);
require __DIR__ . '/includes/cabecera.php';
?>
<a class="volver" href="<?= htmlspecialchars($volver[0]) ?>"><?= htmlspecialchars($volver[1]) ?></a>
<div class="encabezado-pagina">
    <div>
        <p class="bajada mono"><?= numero_incidencia($incidencia['id']) ?></p>
        <h1 class="titulo-pagina"><?= htmlspecialchars($incidencia['titulo']) ?></h1>
    </div>
    <?= etiqueta_estado($incidencia['estado']) ?>
</div>

<div class="hoja media">
    <dl class="datos">
<?php if (es_admin()): ?>
        <dt>Usuario</dt>
        <dd><?= htmlspecialchars($incidencia['usuario']) ?></dd>
<?php endif; ?>
        <dt>Categoría</dt>
        <dd><?= htmlspecialchars($incidencia['categoria']) ?></dd>
        <dt>Prioridad</dt>
        <dd><?= etiqueta_prioridad($incidencia['prioridad']) ?></dd>
        <dt>Creada</dt>
        <dd class="mono"><?= fecha_corta($incidencia['creada_en']) ?></dd>
<?php if ($incidencia['finalizada_en'] !== null): ?>
        <dt>Finalizada</dt>
        <dd class="mono"><?= fecha_corta($incidencia['finalizada_en']) ?></dd>
<?php endif; ?>
    </dl>

    <h2 class="titulo-seccion">Descripción</h2>
    <p class="descripcion"><?= htmlspecialchars($incidencia['descripcion']) ?></p>

<?php if ($incidencia['respuesta'] !== null && $incidencia['respuesta'] !== ''): ?>
    <h2 class="titulo-seccion">Respuesta del laboratorio</h2>
    <p class="respuesta"><?= htmlspecialchars($incidencia['respuesta']) ?></p>
<?php endif; ?>

<?php if ($incidencia['imagen'] !== null): ?>
    <figure class="adjunto">
        <img src="imagen.php?id=<?= (int) $incidencia['id'] ?>" alt="Imagen adjunta a la incidencia <?= numero_incidencia($incidencia['id']) ?>">
        <figcaption>Imagen adjunta</figcaption>
    </figure>
<?php endif; ?>

<?php if (!es_admin() && $incidencia['estado'] === 'pendiente'): ?>
    <form class="acciones" method="post" action="eliminar_incidencia.php" onsubmit="return confirm('¿Eliminar esta incidencia?');">
        <?= campo_csrf() ?>
        <input type="hidden" name="id" value="<?= (int) $incidencia['id'] ?>">
        <button type="submit" class="boton-peligro">Eliminar incidencia</button>
    </form>
<?php endif; ?>
</div>
<?php require __DIR__ . '/includes/pie.php'; ?>
