<?php
// Manejo de las imágenes adjuntas: validación del tipo real, nombre único, carpeta por mes y borrado.

const CARPETA_SUBIDAS = __DIR__ . '/../subidas';

const EXTENSIONES_IMAGEN = [
    IMAGETYPE_JPEG => 'jpg',
    IMAGETYPE_PNG  => 'png',
    IMAGETYPE_WEBP => 'webp',
];

const TIPOS_MIME = [
    'jpg'  => 'image/jpeg',
    'png'  => 'image/png',
    'webp' => 'image/webp',
];

function se_envio_imagen(): bool
{
    $archivo = $_FILES['imagen'] ?? null;
    return is_array($archivo) && ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
}

// getimagesize() lee la cabecera del archivo; no le importa el nombre ni el tipo que mandó el navegador.
// Devuelve la extensión que corresponde al tipo detectado, o null si no es JPEG, PNG ni WebP.
function extension_imagen(string $temporal): ?string
{
    $datos = @getimagesize($temporal);
    if ($datos === false) {
        return null;
    }
    return EXTENSIONES_IMAGEN[$datos[2]] ?? null;
}

// Devuelve el mensaje de error para el usuario, o null si la imagen se puede guardar.
function error_imagen(array $archivo): ?string
{
    if (!is_int($archivo['error'] ?? null) || !is_string($archivo['tmp_name'] ?? null)) {
        return 'No se pudo recibir la imagen.';
    }

    switch ($archivo['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return 'La imagen supera el máximo de 3 MB.';
        case UPLOAD_ERR_PARTIAL:
            return 'La imagen llegó incompleta. Probá de nuevo.';
        default:
            return 'No se pudo recibir la imagen.';
    }

    if (!is_uploaded_file($archivo['tmp_name'])) {
        return 'No se pudo recibir la imagen.';
    }

    $tamanio = filesize($archivo['tmp_name']);
    if ($tamanio > TAMANIO_MAXIMO_IMAGEN) {
        // Redondeado hacia arriba: con 3 MB y un byte tiene que decir 3,1 y no 3,0.
        $mb = number_format(ceil($tamanio / 1024 / 1024 * 10) / 10, 1, ',', '');
        return "La imagen pesa {$mb} MB; el máximo es 3 MB.";
    }

    if (extension_imagen($archivo['tmp_name']) === null) {
        return 'El archivo no es una imagen JPEG, PNG o WebP.';
    }

    return null;
}

// Guarda la imagen ya validada en subidas/AAAA-MM/ y devuelve la ruta relativa que va a la base.
function guardar_imagen(array $archivo): ?string
{
    $mes = date('Y-m');
    $carpeta = CARPETA_SUBIDAS . '/' . $mes;

    // El tercer is_dir() cubre el caso de que otro pedido haya creado la carpeta al mismo tiempo.
    if (!is_dir($carpeta) && !mkdir($carpeta, 0755, true) && !is_dir($carpeta)) {
        error_log('No se pudo crear la carpeta ' . $carpeta);
        return null;
    }

    $nombre = bin2hex(random_bytes(16)) . '.' . extension_imagen($archivo['tmp_name']);

    if (!move_uploaded_file($archivo['tmp_name'], $carpeta . '/' . $nombre)) {
        error_log('No se pudo mover la imagen a ' . $carpeta);
        return null;
    }

    return $mes . '/' . $nombre;
}

function ruta_valida(?string $relativa): bool
{
    return $relativa !== null && preg_match('#^\d{4}-\d{2}/[a-f0-9]{32}\.(jpg|png|webp)$#', $relativa) === 1;
}

function borrar_imagen(?string $relativa): void
{
    if (!ruta_valida($relativa)) {
        return;
    }
    $ruta = CARPETA_SUBIDAS . '/' . $relativa;
    if (is_file($ruta) && !unlink($ruta)) {
        error_log('No se pudo borrar la imagen ' . $ruta);
    }
}
