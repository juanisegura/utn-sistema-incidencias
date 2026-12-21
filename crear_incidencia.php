<?php
require __DIR__ . '/includes/sesion.php';

requiere_rol('cliente');

$categorias = consultar('SELECT id, nombre FROM categorias ORDER BY nombre');

$formulario = recuperar_formulario();
$valores = $formulario['valores'];
$errores = $formulario['errores'];

$titulo = 'Crear incidencia';
$seccion = 'nueva';
require __DIR__ . '/includes/cabecera.php';
?>
<div class="encabezado-pagina">
    <div>
        <h1 class="titulo-pagina">Crear incidencia</h1>
        <p class="bajada">Contá qué pasa y en qué equipo o aula, así el laboratorio lo puede ubicar.</p>
    </div>
</div>

<form class="hoja media" method="post" action="guardar_incidencia.php" enctype="multipart/form-data" novalidate>
    <?= campo_csrf() ?>
    <div class="fila-campos">
        <div class="<?= clase_campo($errores, 'categoria_id') ?>">
            <label for="categoria_id">Categoría</label>
            <select id="categoria_id" name="categoria_id" required>
                <option value="">Elegí una categoría</option>
<?php foreach ($categorias as $categoria): ?>
                <option value="<?= (int) $categoria['id'] ?>"<?= (string) $categoria['id'] === ($valores['categoria_id'] ?? '') ? ' selected' : '' ?>><?= htmlspecialchars($categoria['nombre']) ?></option>
<?php endforeach; ?>
            </select>
            <?= error_campo($errores, 'categoria_id') ?>
        </div>
        <div class="<?= clase_campo($errores, 'prioridad') ?>">
            <label for="prioridad">Prioridad</label>
            <select id="prioridad" name="prioridad" required>
<?php foreach (PRIORIDADES as $clave => $texto): ?>
                <option value="<?= $clave ?>"<?= $clave === ($valores['prioridad'] ?? 'media') ? ' selected' : '' ?>><?= $texto ?></option>
<?php endforeach; ?>
            </select>
            <small class="ayuda">Alta: no se puede trabajar en ese equipo o aula.</small>
            <?= error_campo($errores, 'prioridad') ?>
        </div>
    </div>
    <div class="<?= clase_campo($errores, 'titulo') ?>">
        <label for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo" maxlength="120" required
               value="<?= htmlspecialchars($valores['titulo'] ?? '') ?>">
        <small class="ayuda">Una línea, por ejemplo: «La PC 14 no da video».</small>
        <?= error_campo($errores, 'titulo') ?>
    </div>
    <div class="<?= clase_campo($errores, 'descripcion') ?>">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" maxlength="2000" required><?= htmlspecialchars($valores['descripcion'] ?? '') ?></textarea>
        <small class="ayuda">Qué pasa, desde cuándo y qué probaste.</small>
        <?= error_campo($errores, 'descripcion') ?>
    </div>
    <div class="<?= clase_campo($errores, 'imagen') ?>">
        <label for="imagen">Imagen (opcional)</label>
        <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp">
        <small class="ayuda">Una foto de la pantalla o del error. JPEG, PNG o WebP, hasta 3 MB.</small>
        <?= error_campo($errores, 'imagen') ?>
    </div>
    <div class="acciones">
        <button type="submit">Guardar incidencia</button>
        <a class="boton boton-secundario" href="panel.php">Cancelar</a>
    </div>
</form>
<?php require __DIR__ . '/includes/pie.php'; ?>
