<?php
require __DIR__ . '/includes/sesion.php';
require __DIR__ . '/includes/imagenes.php';

requiere_rol('cliente');
requiere_post('crear_incidencia.php');

// Si el pedido supera post_max_size, PHP descarta todo el formulario (también el token) y el error parecería
// de CSRF. Se detecta antes para dar el mensaje correcto.
if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    recordar_formulario([], ['imagen' => 'La imagen supera el máximo de 3 MB.']);
    guardar_mensaje('error', 'El archivo es demasiado grande y no se pudo recibir el formulario.');
    redirigir('crear_incidencia.php');
}

verificar_csrf();

$categoria_id = texto_post('categoria_id');
$titulo = texto_post('titulo');
$descripcion = texto_post('descripcion');
$prioridad = texto_post('prioridad');

$errores = [];

if (!ctype_digit($categoria_id) || consultar_uno('SELECT id FROM categorias WHERE id = ?', [(int) $categoria_id]) === null) {
    $errores['categoria_id'] = 'Elegí una categoría de la lista.';
}

if (largo($titulo) < 5 || largo($titulo) > 120) {
    $errores['titulo'] = 'El título tiene que tener entre 5 y 120 caracteres.';
}

if (largo($descripcion) < 10 || largo($descripcion) > 2000) {
    $errores['descripcion'] = 'La descripción tiene que tener entre 10 y 2000 caracteres.';
}

if (!array_key_exists($prioridad, PRIORIDADES)) {
    $errores['prioridad'] = 'Elegí una prioridad de la lista.';
}

$con_imagen = se_envio_imagen();
if ($con_imagen) {
    $error = error_imagen($_FILES['imagen']);
    if ($error !== null) {
        $errores['imagen'] = $error;
    }
}

$valores = compact('categoria_id', 'titulo', 'descripcion', 'prioridad');

if ($errores) {
    recordar_formulario($valores, $errores);
    guardar_mensaje('error', 'Revisá los datos marcados.' . ($con_imagen ? ' La imagen hay que elegirla de nuevo.' : ''));
    redirigir('crear_incidencia.php');
}

$imagen = null;
if ($con_imagen) {
    $imagen = guardar_imagen($_FILES['imagen']);
    if ($imagen === null) {
        recordar_formulario($valores, ['imagen' => 'No se pudo guardar la imagen. Probá de nuevo o enviá la incidencia sin imagen.']);
        redirigir('crear_incidencia.php');
    }
}

// El estado no se manda: la columna tiene DEFAULT 'pendiente'.
try {
    ejecutar(
        'INSERT INTO incidencias (usuario_id, categoria_id, titulo, descripcion, prioridad, imagen, creada_en)
         VALUES (?, ?, ?, ?, ?, ?, ?)',
        [usuario_actual(), (int) $categoria_id, $titulo, $descripcion, $prioridad, $imagen, ahora()]
    );
} catch (PDOException $e) {
    borrar_imagen($imagen);
    throw $e;
}

$id = (int) conexion()->lastInsertId();
guardar_mensaje('exito', 'Incidencia ' . numero_incidencia($id) . ' creada. El laboratorio la va a revisar.');
redirigir('ver_incidencia.php?id=' . $id);
