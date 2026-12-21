<?php
require __DIR__ . '/includes/sesion.php';

requiere_post('index.php');
verificar_csrf();

$usuario = texto_post('usuario');
$clave = is_string($_POST['clave'] ?? null) ? $_POST['clave'] : '';

if ($usuario === '' || $clave === '') {
    recordar_formulario(['usuario' => $usuario], []);
    guardar_mensaje('error', 'Completá el usuario y la contraseña.');
    redirigir('index.php');
}

$fila = consultar_uno('SELECT id, nombre, clave_hash, rol FROM usuarios WHERE usuario = ?', [$usuario]);

// Si el usuario no existe igual se calcula un hash, para que la respuesta tarde lo mismo y no delate qué
// usuarios están registrados.
$hash = $fila['clave_hash'] ?? '$2y$12$kYdLRE4QZEmHWIK.T8P6a.tlZ4KMG/6mTkLPL683Xd49t9euzgWmi';
$clave_correcta = password_verify($clave, $hash);

if ($fila === null || !$clave_correcta) {
    recordar_formulario(['usuario' => $usuario], []);
    guardar_mensaje('error', 'Usuario o contraseña incorrectos.');
    redirigir('index.php');
}

iniciar_sesion_usuario($fila);
redirigir('panel.php');
