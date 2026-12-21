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

if ($con_menu) {
    // Iniciales para el círculo de la persona: primera letra de las dos primeras palabras del nombre.
    $palabras = preg_split('/\s+/', trim($_SESSION['nombre']));
    $iniciales = mb_strtoupper(mb_substr($palabras[0], 0, 1) . mb_substr($palabras[1] ?? '', 0, 1));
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
<header class="encabezado">
    <a class="marca" href="<?= RAIZ ?>panel.php">Mesa de ayuda</a>
    <div class="encabezado-derecha">
        <span class="lugar">Laboratorio de Informática</span>
        <details class="persona">
            <summary>
                <span class="avatar" aria-hidden="true"><?= htmlspecialchars($iniciales) ?></span>
                <span class="persona-nombre"><?= htmlspecialchars($_SESSION['nombre']) ?></span>
            </summary>
            <div class="persona-menu">
                <p class="persona-cabecera">
                    <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong>
                    <span><?= es_admin() ? 'Administrador' : 'Cliente' ?></span>
                </p>
                <form method="post" action="<?= RAIZ ?>cerrar_sesion.php">
                    <?= campo_csrf() ?>
                    <button type="submit" class="persona-opcion">Cerrar sesión</button>
                </form>
            </div>
        </details>
    </div>
</header>
<div class="cuerpo">
    <nav class="menu" aria-label="Secciones">
<?php foreach ($menu as $clave => [$texto, $ruta]): ?>
        <a class="menu-item" href="<?= RAIZ . $ruta ?>"<?= $clave === $seccion ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($texto) ?></a>
<?php endforeach; ?>
    </nav>
    <main class="seccion">
<?php else: ?>
<main class="ingreso">
    <section class="ingreso-caja">
        <p class="marca">Mesa de ayuda <span>Laboratorio de Informática</span></p>
<?php endif; ?>
<?php if ($mensaje !== null): ?>
        <p class="franja franja-<?= htmlspecialchars($mensaje['tipo']) ?>" role="status"><?= htmlspecialchars($mensaje['texto']) ?></p>
<?php endif; ?>
