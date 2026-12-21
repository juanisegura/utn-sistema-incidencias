<?php
require __DIR__ . '/includes/sesion.php';

requiere_post('registro.php');
verificar_csrf();

$nombre = texto_post('nombre');
$usuario = texto_post('usuario');
$clave = is_string($_POST['clave'] ?? null) ? $_POST['clave'] : '';
$clave2 = is_string($_POST['clave2'] ?? null) ? $_POST['clave2'] : '';
$captcha = strtoupper(texto_post('captcha'));

// El código vale para un solo intento, salga bien o mal.
$captcha_esperado = $_SESSION['captcha'] ?? '';
unset($_SESSION['captcha']);

$errores = [];

if (largo($nombre) < 2 || largo($nombre) > 80) {
    $errores['nombre'] = 'Escribí tu nombre y apellido (de 2 a 80 caracteres).';
}

if (!preg_match('/^[a-z0-9._]{3,30}$/', $usuario)) {
    $errores['usuario'] = 'El usuario tiene que tener de 3 a 30 caracteres: minúsculas, números, punto o guion bajo.';
} elseif (consultar_uno('SELECT id FROM usuarios WHERE usuario = ?', [$usuario]) !== null) {
    $errores['usuario'] = 'Ese usuario ya existe. Elegí otro.';
}

if (strlen($clave) < 8) {
    $errores['clave'] = 'La contraseña tiene que tener al menos 8 caracteres.';
} elseif ($clave !== $clave2) {
    $errores['clave2'] = 'Las contraseñas no coinciden.';
}

if ($captcha_esperado === '' || !hash_equals($captcha_esperado, $captcha)) {
    $errores['captcha'] = 'El código no coincide. Probá con el nuevo.';
}

if ($errores) {
    recordar_formulario(['nombre' => $nombre, 'usuario' => $usuario], $errores);
    guardar_mensaje('error', 'Revisá los datos marcados.');
    redirigir('registro.php');
}

try {
    ejecutar(
        'INSERT INTO usuarios (nombre, usuario, clave_hash, rol, creado_en) VALUES (?, ?, ?, ?, ?)',
        [$nombre, $usuario, password_hash($clave, PASSWORD_DEFAULT), 'cliente', ahora()]
    );
} catch (PDOException $e) {
    // 23000: otro registro tomó el mismo usuario entre la verificación y el INSERT.
    if ($e->getCode() !== '23000') {
        throw $e;
    }
    recordar_formulario(['nombre' => $nombre, 'usuario' => $usuario], ['usuario' => 'Ese usuario ya existe. Elegí otro.']);
    redirigir('registro.php');
}

guardar_mensaje('exito', 'Cuenta creada. Ya podés iniciar sesión.');
recordar_formulario(['usuario' => $usuario], []);
redirigir('index.php');
