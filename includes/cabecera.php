<?php
// Espera $titulo definido por la página.
$mensaje = tomar_mensaje();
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
<header class="barra">
    <div class="contenedor barra-interior">
        <a class="marca" href="<?= RAIZ ?>index.php">
            <strong>Mesa de ayuda</strong>
            <span>Laboratorio de Informática</span>
        </a>
    </div>
</header>
<main class="contenedor">
<?php if ($mensaje !== null): ?>
    <p class="mensaje mensaje-<?= htmlspecialchars($mensaje['tipo']) ?>" role="status"><?= htmlspecialchars($mensaje['texto']) ?></p>
<?php endif; ?>
