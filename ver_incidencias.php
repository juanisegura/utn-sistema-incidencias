<?php
require __DIR__ . '/includes/sesion.php';

requiere_login();
if (es_admin()) {
    redirigir('admin/incidencias.php');
}

$incidencias = consultar(
    "SELECT i.id, i.titulo, i.prioridad, i.estado, i.imagen, i.creada_en, c.nombre AS categoria
     FROM incidencias i
     INNER JOIN categorias c ON c.id = i.categoria_id
     WHERE i.usuario_id = ? AND i.estado IN ('pendiente', 'en_proceso')
     ORDER BY i.creada_en DESC",
    [usuario_actual()]
);

$titulo = 'Incidencias pendientes';
$seccion = 'pendientes';
require __DIR__ . '/includes/cabecera.php';
?>
<div class="encabezado-pagina">
    <div>
        <h1 class="titulo-pagina">Incidencias pendientes</h1>
        <p class="bajada">Las que todavía no se terminaron. Mientras una esté pendiente la podés eliminar; cuando
            el laboratorio la toma pasa a «en proceso».</p>
    </div>
    <a class="boton" href="crear_incidencia.php">Crear incidencia</a>
</div>

<?php if (!$incidencias): ?>
<div class="vacio">
    <p><strong>No tenés incidencias pendientes.</strong> Las que ya se resolvieron están en
        <a href="finalizadas.php">Finalizadas</a>.</p>
</div>
<?php else: ?>
<div class="marco-tabla">
    <table class="tabla">
        <thead>
            <tr>
                <th scope="col">N.º</th>
                <th scope="col">Título</th>
                <th scope="col">Categoría</th>
                <th scope="col">Prioridad</th>
                <th scope="col">Estado</th>
                <th scope="col">Creada</th>
                <th scope="col">Imagen</th>
                <th scope="col"><span class="solo-lectores">Acciones</span></th>
            </tr>
        </thead>
        <tbody>
<?php foreach ($incidencias as $incidencia): ?>
            <tr>
                <td class="numero" data-etiqueta="N.º"><?= numero_incidencia($incidencia['id']) ?></td>
                <td data-etiqueta="Título"><a class="titulo-fila" href="ver_incidencia.php?id=<?= (int) $incidencia['id'] ?>"><?= htmlspecialchars($incidencia['titulo']) ?></a></td>
                <td data-etiqueta="Categoría"><?= htmlspecialchars($incidencia['categoria']) ?></td>
                <td data-etiqueta="Prioridad"><?= etiqueta_prioridad($incidencia['prioridad']) ?></td>
                <td data-etiqueta="Estado"><?= etiqueta_estado($incidencia['estado']) ?></td>
                <td class="fecha" data-etiqueta="Creada"><?= fecha_corta($incidencia['creada_en']) ?></td>
                <td data-etiqueta="Imagen">
<?php if ($incidencia['imagen'] !== null): ?>
                    <a href="ver_incidencia.php?id=<?= (int) $incidencia['id'] ?>"><img class="miniatura" src="imagen.php?id=<?= (int) $incidencia['id'] ?>" alt="Imagen de la incidencia <?= numero_incidencia($incidencia['id']) ?>" loading="lazy"></a>
<?php else: ?>
                    <span class="sin-dato" aria-hidden="true">—</span><span class="solo-lectores">Sin imagen</span>
<?php endif; ?>
                </td>
                <td class="celda-accion" data-etiqueta="">
<?php if ($incidencia['estado'] === 'pendiente'): ?>
                    <form method="post" action="eliminar_incidencia.php" onsubmit="return confirm('¿Eliminar la incidencia <?= numero_incidencia($incidencia['id']) ?>?');">
                        <?= campo_csrf() ?>
                        <input type="hidden" name="id" value="<?= (int) $incidencia['id'] ?>">
                        <button type="submit" class="boton-peligro">Eliminar</button>
                    </form>
<?php endif; ?>
                </td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/pie.php'; ?>
