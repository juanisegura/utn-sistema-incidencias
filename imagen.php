<?php
// Entrega la imagen de una incidencia. La carpeta subidas/ no se puede abrir desde el navegador, así que el
// mismo control de ver_incidencia.php (dueño o administrador) protege también las imágenes.
require __DIR__ . '/includes/sesion.php';
require __DIR__ . '/includes/imagenes.php';

requiere_login();

$id = $_GET['id'] ?? '';
if (!is_string($id) || !ctype_digit($id)) {
    http_response_code(404);
    exit;
}

$sql = 'SELECT imagen FROM incidencias WHERE id = ?';
$parametros = [(int) $id];
if (!es_admin()) {
    $sql .= ' AND usuario_id = ?';
    $parametros[] = usuario_actual();
}

$fila = consultar_uno($sql, $parametros);
$relativa = $fila['imagen'] ?? null;
$ruta = CARPETA_SUBIDAS . '/' . $relativa;

if (!ruta_valida($relativa) || !is_file($ruta)) {
    http_response_code(404);
    exit;
}

$extension = pathinfo($relativa, PATHINFO_EXTENSION);

header('Content-Type: ' . TIPOS_MIME[$extension]);
header('Content-Length: ' . filesize($ruta));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=3600');
readfile($ruta);
