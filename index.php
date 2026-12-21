<?php
require __DIR__ . '/includes/sesion.php';

if (usuario_logueado()) {
    redirigir('panel.php');
}

$formulario = recuperar_formulario();
$usuario = $formulario['valores']['usuario'] ?? '';

$titulo = 'Iniciar sesión';
require __DIR__ . '/includes/cabecera.php';
?>
<div class="hoja">
    <h1>Iniciar sesión</h1>
    <form method="post" action="iniciar_sesion.php">
        <?= campo_csrf() ?>
        <div class="campo">
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" value="<?= htmlspecialchars($usuario) ?>"
                   autocomplete="username" autocapitalize="none" required autofocus>
        </div>
        <div class="campo">
            <label for="clave">Contraseña</label>
            <input type="password" id="clave" name="clave" autocomplete="current-password" required>
        </div>
        <button type="submit" class="boton-ancho">Entrar</button>
    </form>
</div>
<p class="alternativa">¿No tenés cuenta? <a href="registro.php">Creá una</a></p>
<?php require __DIR__ . '/includes/pie.php'; ?>
