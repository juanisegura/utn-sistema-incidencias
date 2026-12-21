<?php
require __DIR__ . '/includes/sesion.php';
require __DIR__ . '/includes/imagenes.php';

requiere_rol('cliente');
requiere_post('ver_incidencias.php');
verificar_csrf();

$id = texto_post('id');
if (!ctype_digit($id)) {
    guardar_mensaje('error', 'No se indicó qué incidencia eliminar.');
    redirigir('ver_incidencias.php');
}

// Número, dueño y estado van en el WHERE: si alguna condición no se cumple, no se borra nada.
$parametros = [(int) $id, usuario_actual(), 'pendiente'];

$incidencia = consultar_uno(
    'SELECT imagen FROM incidencias WHERE id = ? AND usuario_id = ? AND estado = ?',
    $parametros
);
$borradas = ejecutar(
    'DELETE FROM incidencias WHERE id = ? AND usuario_id = ? AND estado = ?',
    $parametros
);

if ($borradas === 0) {
    guardar_mensaje('error', 'No se pudo eliminar: la incidencia no existe o el laboratorio ya la tomó.');
    redirigir('ver_incidencias.php');
}

borrar_imagen($incidencia['imagen'] ?? null);

guardar_mensaje('exito', 'Incidencia ' . numero_incidencia((int) $id) . ' eliminada.');
redirigir('ver_incidencias.php');
