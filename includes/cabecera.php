<?php
// La página define $titulo y, si tiene entrada en el menú, $seccion.
$mensaje = tomar_mensaje();
$seccion = $seccion ?? '';
$con_menu = usuario_logueado();

if ($con_menu && es_admin()) {
    $menu = [
        'panel'       => ['Panel', 'panel.php'],
        'incidencias' => ['Incidencias', 'admin/incidencias.php'],
        'finalizadas' => ['Finalizadas', 'finalizadas.php'],
    ];
} else {
    $menu = [
        'panel'       => ['Panel', 'panel.php'],
        'nueva'       => ['Crear incidencia', 'crear_incidencia.php'],
        'pendientes'  => ['Pendientes', 'ver_incidencias.php'],
        'finalizadas' => ['Finalizadas', 'finalizadas.php'],
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo) ?> · Mesa de ayuda</title>
    <link rel="stylesheet" href="<?= RAIZ ?>assets/css/estilos.css">
</head>
<body>
<?php if ($con_menu): ?>
<input type="checkbox" id="menu-abierto" class="menu-interruptor" aria-label="Mostrar el menú">
<aside class="lateral">
    <a class="lateral-marca" href="<?= RAIZ ?>panel.php">
        <strong>Mesa de ayuda</strong>
        <span>Laboratorio de Informática</span>
    </a>
    <div class="lateral-usuario">
        <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong>
        <span><?= es_admin() ? 'Administrador' : 'Cliente' ?></span>
    </div>
    <nav aria-label="Secciones">
        <ul class="menu">
<?php foreach ($menu as $clave => [$texto, $ruta]): ?>
            <li><a href="<?= RAIZ . $ruta ?>"<?= $clave === $seccion ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($texto) ?></a></li>
<?php endforeach; ?>
        </ul>
    </nav>
    <div class="lateral-pie">
        <form method="post" action="<?= RAIZ ?>cerrar_sesion.php">
            <?= campo_csrf() ?>
            <button type="submit" class="boton-enlace">Cerrar sesión</button>
        </form>
    </div>
</aside>
<label for="menu-abierto" class="velo" aria-hidden="true"></label>
<div class="principal">
    <header class="superior">
        <label for="menu-abierto" class="boton-menu">Menú</label>
        <span><?= htmlspecialchars($titulo) ?></span>
    </header>
    <main class="contenido">
<?php else: ?>
<main class="acceso">
    <div class="acceso-caja">
        <div class="acceso-marca">
            <strong>Mesa de ayuda</strong>
            <span>Laboratorio de Informática</span>
        </div>
<?php endif; ?>
<?php if ($mensaje !== null): ?>
        <p class="mensaje mensaje-<?= htmlspecialchars($mensaje['tipo']) ?>" role="status"><?= htmlspecialchars($mensaje['texto']) ?></p>
<?php endif; ?>
