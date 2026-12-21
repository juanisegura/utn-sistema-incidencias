<?php
define('RAIZ', '../');
require __DIR__ . '/../includes/sesion.php';

requiere_rol('admin');

$categorias = consultar('SELECT id, nombre FROM categorias ORDER BY nombre');
$ids_categorias = array_column($categorias, 'id');

// Los filtros llegan por GET. Un valor que no corresponde se ignora y se avisa, no se rompe la página.
$filtros = [
    'estado'    => texto_get('estado'),
    'categoria' => texto_get('categoria'),
    'desde'     => texto_get('desde'),
    'hasta'     => texto_get('hasta'),
];
$avisos = [];

if ($filtros['estado'] !== '' && !array_key_exists($filtros['estado'], ESTADOS)) {
    $filtros['estado'] = '';
}
if ($filtros['categoria'] !== '' && !in_array((int) $filtros['categoria'], $ids_categorias, true)) {
    $filtros['categoria'] = '';
}

function fecha_valida(string $fecha): bool
{
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $fecha, $partes) !== 1) {
        return false;
    }
    return checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1]);
}

foreach (['desde' => '«Desde»', 'hasta' => '«Hasta»'] as $campo => $nombre) {
    if ($filtros[$campo] !== '' && !fecha_valida($filtros[$campo])) {
        $avisos[] = "La fecha $nombre no es válida y no se tuvo en cuenta.";
        $filtros[$campo] = '';
    }
}
if ($filtros['desde'] !== '' && $filtros['hasta'] !== '' && $filtros['desde'] > $filtros['hasta']) {
    $avisos[] = 'La fecha «Desde» es posterior a «Hasta»: no se filtró por fecha.';
    $filtros['desde'] = '';
    $filtros['hasta'] = '';
}

// Cada filtro suma una condición fija; los valores van siempre como parámetros.
$condiciones = [];
$parametros = [];
if ($filtros['estado'] !== '') {
    $condiciones[] = 'i.estado = ?';
    $parametros[] = $filtros['estado'];
}
if ($filtros['categoria'] !== '') {
    $condiciones[] = 'i.categoria_id = ?';
    $parametros[] = (int) $filtros['categoria'];
}
if ($filtros['desde'] !== '') {
    $condiciones[] = 'i.creada_en >= ?';
    $parametros[] = $filtros['desde'] . ' 00:00:00';
}
if ($filtros['hasta'] !== '') {
    $condiciones[] = 'i.creada_en <= ?';
    $parametros[] = $filtros['hasta'] . ' 23:59:59';
}

$sql = 'SELECT i.id, i.titulo, i.prioridad, i.estado, i.respuesta, i.creada_en,
               c.nombre AS categoria, u.nombre AS usuario
        FROM incidencias i
        INNER JOIN categorias c ON c.id = i.categoria_id
        INNER JOIN usuarios u ON u.id = i.usuario_id';
if ($condiciones) {
    $sql .= ' WHERE ' . implode(' AND ', $condiciones);
}
$incidencias = consultar($sql . ' ORDER BY i.creada_en DESC', $parametros);

$hay_filtros = implode('', $filtros) !== '';
$filtros_url = http_build_query(array_filter($filtros, fn($valor) => $valor !== ''));

// Si el cambio de estado anterior tuvo un error, se reabre el formulario de esa incidencia con lo escrito.
$formulario = recuperar_formulario();
$con_error = (int) ($formulario['valores']['id'] ?? 0);

$titulo = 'Incidencias';
$seccion = 'incidencias';
require __DIR__ . '/../includes/cabecera.php';
?>
<div class="encabezado-pagina">
    <div>
        <h1 class="titulo-pagina">Incidencias</h1>
        <p class="bajada">Todas las incidencias del laboratorio. Para responder o cambiar el estado, usá «Cambiar
            estado» en la fila.</p>
    </div>
</div>

<?php foreach ($avisos as $aviso): ?>
<p class="franja franja-error"><?= htmlspecialchars($aviso) ?></p>
<?php endforeach; ?>

<form class="filtros" method="get" action="incidencias.php">
    <div class="campo">
        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <option value="">Todos</option>
<?php foreach (ESTADOS as $clave => $texto): ?>
            <option value="<?= $clave ?>"<?= $clave === $filtros['estado'] ? ' selected' : '' ?>><?= $texto ?></option>
<?php endforeach; ?>
        </select>
    </div>
    <div class="campo">
        <label for="categoria">Categoría</label>
        <select id="categoria" name="categoria">
            <option value="">Todas</option>
<?php foreach ($categorias as $categoria): ?>
            <option value="<?= (int) $categoria['id'] ?>"<?= (string) $categoria['id'] === $filtros['categoria'] ? ' selected' : '' ?>><?= htmlspecialchars($categoria['nombre']) ?></option>
<?php endforeach; ?>
        </select>
    </div>
    <div class="campo">
        <label for="desde">Desde</label>
        <input type="date" id="desde" name="desde" value="<?= htmlspecialchars($filtros['desde']) ?>">
    </div>
    <div class="campo">
        <label for="hasta">Hasta</label>
        <input type="date" id="hasta" name="hasta" value="<?= htmlspecialchars($filtros['hasta']) ?>">
    </div>
    <div class="filtros-acciones">
        <button type="submit">Filtrar</button>
<?php if ($hay_filtros): ?>
        <a class="boton boton-secundario" href="incidencias.php">Limpiar</a>
<?php endif; ?>
    </div>
</form>

<?php if (!$incidencias): ?>
<div class="vacio">
<?php if ($hay_filtros): ?>
    <p><strong>Ninguna incidencia cumple los filtros.</strong> Probá con otro estado o un rango de fechas más
        amplio, o <a href="incidencias.php">sacá los filtros</a>.</p>
<?php else: ?>
    <p><strong>Todavía no hay incidencias.</strong> Cuando un usuario cargue una, va a aparecer acá.</p>
<?php endif; ?>
</div>
<?php else: ?>
<p class="conteo"><?= count($incidencias) === 1 ? '1 incidencia' : count($incidencias) . ' incidencias' ?><?= $hay_filtros ? ' con estos filtros' : '' ?></p>
<div class="marco-tabla sin-recorte">
    <table class="tabla">
        <thead>
            <tr>
                <th scope="col">N.º</th>
                <th scope="col">Incidencia</th>
                <th scope="col">Prioridad</th>
                <th scope="col">Estado</th>
                <th scope="col">Creada</th>
                <th scope="col"><span class="solo-lectores">Acciones</span></th>
            </tr>
        </thead>
        <tbody>
<?php foreach ($incidencias as $incidencia):
    $id = (int) $incidencia['id'];
    $reabrir = $id === $con_error;
    $estado_form = $reabrir ? ($formulario['valores']['estado'] ?? $incidencia['estado']) : $incidencia['estado'];
    $respuesta_form = $reabrir ? ($formulario['valores']['respuesta'] ?? '') : ($incidencia['respuesta'] ?? '');
    $errores = $reabrir ? $formulario['errores'] : [];
?>
            <tr>
                <td class="numero" data-etiqueta="N.º"><?= numero_incidencia($id) ?></td>
                <td data-etiqueta="Incidencia">
                    <div>
                        <a class="titulo-fila" href="../ver_incidencia.php?id=<?= $id ?>"><?= htmlspecialchars($incidencia['titulo']) ?></a>
                        <small class="detalle-fila"><?= htmlspecialchars($incidencia['usuario']) ?> · <?= htmlspecialchars($incidencia['categoria']) ?></small>
                    </div>
                </td>
                <td data-etiqueta="Prioridad"><?= etiqueta_prioridad($incidencia['prioridad']) ?></td>
                <td data-etiqueta="Estado"><?= etiqueta_estado($incidencia['estado']) ?></td>
                <td class="fecha" data-etiqueta="Creada"><?= fecha_corta($incidencia['creada_en']) ?></td>
                <td class="celda-accion" data-etiqueta="">
                    <details class="cambio"<?= $reabrir ? ' open' : '' ?>>
                        <summary class="boton boton-secundario">Cambiar estado</summary>
                        <form class="cambio-panel" method="post" action="actualizar_incidencia.php" novalidate>
                            <?= campo_csrf() ?>
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <input type="hidden" name="filtros" value="<?= htmlspecialchars($filtros_url) ?>">
                            <p class="cambio-titulo"><?= numero_incidencia($id) ?> · <?= htmlspecialchars($incidencia['titulo']) ?></p>
                            <div class="<?= clase_campo($errores, 'estado') ?>">
                                <label for="estado-<?= $id ?>">Estado</label>
                                <select id="estado-<?= $id ?>" name="estado">
<?php foreach (ESTADOS as $clave => $texto): ?>
                                    <option value="<?= $clave ?>"<?= $clave === $estado_form ? ' selected' : '' ?>><?= $texto ?></option>
<?php endforeach; ?>
                                </select>
                                <?= error_campo($errores, 'estado') ?>
                            </div>
                            <div class="<?= clase_campo($errores, 'respuesta') ?>">
                                <label for="respuesta-<?= $id ?>">Respuesta</label>
                                <textarea id="respuesta-<?= $id ?>" name="respuesta" maxlength="2000"><?= htmlspecialchars($respuesta_form) ?></textarea>
                                <small class="ayuda">Obligatoria para resolver o rechazar. El usuario la ve en sus finalizadas.</small>
                                <?= error_campo($errores, 'respuesta') ?>
                            </div>
                            <button type="submit">Guardar</button>
                        </form>
                    </details>
                </td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/pie.php'; ?>
