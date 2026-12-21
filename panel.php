<?php
require __DIR__ . '/includes/sesion.php';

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

<?php if (es_admin()): ?>
<div class="vacio">
    <p>Las estadísticas se suman en la próxima etapa. Mientras tanto, entrá a <a href="admin/incidencias.php">Incidencias</a>.</p>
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
