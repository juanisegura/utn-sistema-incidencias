<?php
require __DIR__ . '/includes/sesion.php';

if (!function_exists('imagecreatetruecolor')) {
    http_response_code(404);
    exit;
}

// Sin 0/O ni 1/I/L, que en la imagen se confunden.
$caracteres = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
$codigo = '';
for ($i = 0; $i < 5; $i++) {
    $codigo .= $caracteres[random_int(0, strlen($caracteres) - 1)];
}
$_SESSION['captcha'] = $codigo;

// Se dibuja chico con la fuente interna de GD y se agranda al doble: no hace falta un archivo .ttf.
$chica = imagecreatetruecolor(80, 28);
$fondo = imagecolorallocate($chica, 242, 242, 243);
imagefilledrectangle($chica, 0, 0, 79, 27, $fondo);

for ($i = 0; $i < 5; $i++) {
    $color = imagecolorallocate($chica, random_int(20, 70), random_int(40, 90), random_int(70, 120));
    imagestring($chica, 5, 6 + $i * 14 + random_int(-1, 1), random_int(3, 9), $codigo[$i], $color);
}

$ancho = 160;
$alto = 56;
$imagen = imagecreatetruecolor($ancho, $alto);
imagecopyresized($imagen, $chica, 0, 0, 0, 0, $ancho, $alto, 80, 28);

for ($i = 0; $i < 6; $i++) {
    $linea = imagecolorallocate($imagen, random_int(120, 190), random_int(130, 190), random_int(140, 200));
    imageline($imagen, random_int(0, $ancho), 0, random_int(0, $ancho), $alto, $linea);
}
for ($i = 0; $i < 250; $i++) {
    $punto = imagecolorallocate($imagen, random_int(90, 200), random_int(90, 200), random_int(90, 200));
    imagesetpixel($imagen, random_int(0, $ancho - 1), random_int(0, $alto - 1), $punto);
}

header('Content-Type: image/png');
header('Cache-Control: no-store');
imagepng($imagen);
// Sin imagedestroy(): desde PHP 8 la memoria se libera sola y en PHP 8.5 la función está deprecada.
