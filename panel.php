<?php
require __DIR__ . '/includes/sesion.php';
require __DIR__ . '/includes/estadisticas.php';

requiere_login();

$titulo = 'Panel';
$seccion = 'panel';
require __DIR__ . '/includes/cabecera.php';
?>
<div class="encabezado-pagina">
    <div>
        <h1 class="titulo-pagina">Hola, <?= htmlspecialchars(explode(' ', $_SESSION['nombre'])[0]) ?></h1>
<?php if (es_admin()): ?>
        <p class="bajada">Resumen de las incidencias del laboratorio.</p>
<?php else: ?>
        <p class="bajada">¿Qué necesitás hacer?</p>
<?php endif; ?>
    </div>
</div>

<?php if (es_admin()):
    $totales = totales_incidencias();
    $mas_incidencias = categorias_con_mas_incidencias();
    $en_proceso = (int) $totales['en_proceso'];
?>
<dl class="cifras">
    <div class="cifra">
        <dt>Total</dt>
        <dd><?= (int) $totales['total'] ?></dd>
    </div>
    <div class="cifra cifra-pendiente">
        <dt>Pendientes<?= $en_proceso > 0 ? ", $en_proceso en proceso" : '' ?></dt>
        <dd><?= (int) $totales['pendientes'] ?></dd>
    </div>
    <div class="cifra">
        <dt>Finalizadas</dt>
        <dd><?= (int) $totales['finalizadas'] ?></dd>
    </div>
    <div class="cifra cifra-texto">
        <dt>Categoría con más incidencias</dt>
<?php if (!$mas_incidencias): ?>
        <dd>Sin datos</dd>
<?php else: ?>
        <dd><?= htmlspecialchars(implode(' y ', array_column($mas_incidencias, 'nombre'))) ?>
            <span><?= (int) $mas_incidencias[0]['cantidad'] ?> <?= (int) $mas_incidencias[0]['cantidad'] === 1 ? 'incidencia' : 'incidencias' ?><?= count($mas_incidencias) > 1 ? ' cada una' : '' ?></span></dd>
<?php endif; ?>
    </div>
</dl>

<div class="acciones">
    <a class="boton" href="admin/incidencias.php?estado=pendiente">Atender pendientes</a>
    <a class="boton boton-secundario" href="admin/incidencias.php">Ver todas</a>
</div>
<?php else: ?>
<ul class="botonera">
    <li>
        <a class="opcion opcion-principal" href="crear_incidencia.php">
            <strong>Crear incidencia</strong>
            <span>Reportá un problema del laboratorio.</span>
        </a>
    </li>
    <li>
        <a class="opcion" href="ver_incidencias.php">
            <strong>Ver incidencias pendientes</strong>
            <span>Las que todavía no se terminaron.</span>
        </a>
    </li>
    <li>
        <a class="opcion" href="finalizadas.php">
            <strong>Ver incidencias finalizadas</strong>
            <span>Resueltas o rechazadas, con la respuesta.</span>
        </a>
    </li>
    <li>
        <form method="post" action="cerrar_sesion.php">
            <?= campo_csrf() ?>
            <button type="submit" class="opcion">
                <strong>Cerrar sesión</strong>
                <span>Salir de la mesa de ayuda.</span>
            </button>
        </form>
    </li>
</ul>
<?php endif; ?>
<?php require __DIR__ . '/includes/pie.php'; ?>
