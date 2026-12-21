<?php
require __DIR__ . '/includes/sesion.php';

if (usuario_logueado()) {
    redirigir('panel.php');
}

$formulario = recuperar_formulario();
$valores = $formulario['valores'];
$errores = $formulario['errores'];

// Con GD el código se dibuja en captcha.php. Sin GD (algunos XAMPP la traen desactivada) se pide una
// suma, como el ejemplo de la unidad de CAPTCHA.
$captcha_con_imagen = function_exists('imagecreatetruecolor');
if (!$captcha_con_imagen) {
    $a = random_int(1, 9);
    $b = random_int(1, 9);
    $_SESSION['captcha'] = (string) ($a + $b);
}

$titulo = 'Crear cuenta';
require __DIR__ . '/includes/cabecera.php';
?>
<div class="hoja">
    <h1>Crear cuenta</h1>
    <form method="post" action="guardar_usuario.php" novalidate>
        <?= campo_csrf() ?>
        <div class="<?= clase_campo($errores, 'nombre') ?>">
            <label for="nombre">Nombre y apellido</label>
            <input type="text" id="nombre" name="nombre" maxlength="80" autocomplete="name"
                   value="<?= htmlspecialchars($valores['nombre'] ?? '') ?>" required>
            <?= error_campo($errores, 'nombre') ?>
        </div>
        <div class="<?= clase_campo($errores, 'usuario') ?>">
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" maxlength="30" autocomplete="username" autocapitalize="none"
                   value="<?= htmlspecialchars($valores['usuario'] ?? '') ?>" required>
            <small class="ayuda">De 3 a 30 caracteres: minúsculas, números, punto o guion bajo.</small>
            <?= error_campo($errores, 'usuario') ?>
        </div>
        <div class="<?= clase_campo($errores, 'clave') ?>">
            <label for="clave">Contraseña</label>
            <input type="password" id="clave" name="clave" autocomplete="new-password" required>
            <small class="ayuda">Al menos 8 caracteres.</small>
            <?= error_campo($errores, 'clave') ?>
        </div>
        <div class="<?= clase_campo($errores, 'clave2') ?>">
            <label for="clave2">Repetí la contraseña</label>
            <input type="password" id="clave2" name="clave2" autocomplete="new-password" required>
            <?= error_campo($errores, 'clave2') ?>
        </div>
        <div class="<?= clase_campo($errores, 'captcha') ?>">
<?php if ($captcha_con_imagen): ?>
            <label for="captcha">Escribí el código de la imagen</label>
            <div class="captcha">
                <img src="captcha.php?<?= time() ?>" width="160" height="56" alt="Código de verificación">
                <a href="registro.php">Otra imagen</a>
            </div>
<?php else: ?>
            <label for="captcha">¿Cuánto es <span class="captcha-suma"><?= $a ?> + <?= $b ?></span>?</label>
<?php endif; ?>
            <input type="text" id="captcha" name="captcha" maxlength="5" autocomplete="off" autocapitalize="characters" required>
            <?= error_campo($errores, 'captcha') ?>
        </div>
        <button type="submit" class="boton-ancho">Crear cuenta</button>
    </form>
</div>
<p class="alternativa">¿Ya tenés cuenta? <a href="index.php">Iniciá sesión</a></p>
<?php require __DIR__ . '/includes/pie.php'; ?>
