<?php
define('RAIZ', '../');
require __DIR__ . '/../includes/sesion.php';

requiere_rol('admin');
requiere_post('admin/incidencias.php');
verificar_csrf();

// Se vuelve al listado con los mismos filtros. Solo se copian las cuatro claves conocidas, así el campo
// oculto no se puede usar para redirigir a otro lado.
parse_str(texto_post('filtros'), $recibidos);
$filtros = [];
foreach (['estado', 'categoria', 'desde', 'hasta'] as $clave) {
    if (isset($recibidos[$clave]) && is_string($recibidos[$clave]) && $recibidos[$clave] !== '') {
        $filtros[$clave] = $recibidos[$clave];
    }
}
$volver = 'admin/incidencias.php' . ($filtros ? '?' . http_build_query($filtros) : '');

$id = texto_post('id');
$estado = texto_post('estado');
$respuesta = texto_post('respuesta');

$incidencia = ctype_digit($id)
    ? consultar_uno('SELECT id, estado, respuesta, finalizada_en FROM incidencias WHERE id = ?', [(int) $id])
    : null;
if ($incidencia === null) {
    guardar_mensaje('error', 'La incidencia no existe.');
    redirigir($volver);
}

$errores = [];
if (!array_key_exists($estado, ESTADOS)) {
    $errores['estado'] = 'Elegí un estado de la lista.';
}
if (in_array($estado, ESTADOS_FINALIZADOS, true) && $respuesta === '') {
    $errores['respuesta'] = 'Para marcarla como ' . mb_strtolower(ESTADOS[$estado]) . ' escribí la respuesta al usuario.';
}
if (largo($respuesta) > 2000) {
    $errores['respuesta'] = 'La respuesta puede tener hasta 2000 caracteres.';
}

$numero = numero_incidencia((int) $incidencia['id']);

if ($errores) {
    recordar_formulario(['id' => $incidencia['id'], 'estado' => $estado, 'respuesta' => $respuesta], $errores);
    guardar_mensaje('error', "No se guardó el cambio de la $numero. Revisá lo marcado.");
    redirigir($volver);
}

$respuesta = $respuesta === '' ? null : $respuesta;

if ($estado === $incidencia['estado'] && $respuesta === $incidencia['respuesta']) {
    guardar_mensaje('exito', "La $numero no tenía cambios.");
    redirigir($volver);
}

// La fecha de finalización se pone al resolver o rechazar, se conserva si ya estaba finalizada (por ejemplo,
// al corregir la respuesta) y se borra si la incidencia se reabre.
if (in_array($estado, ESTADOS_FINALIZADOS, true)) {
    $finalizada_en = $incidencia['finalizada_en'] ?? ahora();
} else {
    $finalizada_en = null;
}

ejecutar(
    'UPDATE incidencias SET estado = ?, respuesta = ?, finalizada_en = ? WHERE id = ?',
    [$estado, $respuesta, $finalizada_en, (int) $incidencia['id']]
);

if ($estado === $incidencia['estado']) {
    guardar_mensaje('exito', "Se guardó la respuesta de la $numero.");
} else {
    guardar_mensaje('exito', "La $numero quedó como «" . ESTADOS[$estado] . '».');
}
redirigir($volver);
