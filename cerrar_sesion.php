<?php
require __DIR__ . '/includes/sesion.php';

requiere_post('panel.php');
verificar_csrf();

cerrar_sesion_usuario();

session_start();
guardar_mensaje('exito', 'Cerraste la sesión.');
redirigir('index.php');
