<?php
require __DIR__ . '/includes/sesion.php';

// Sin sesión no hay nada que cerrar (por ejemplo, una pestaña vieja después de salir en otra).
if (!usuario_logueado()) {
    redirigir('index.php');
}

requiere_post('panel.php');
verificar_csrf();

cerrar_sesion_usuario();

session_start();
guardar_mensaje('exito', 'Cerraste la sesión.');
redirigir('index.php');
