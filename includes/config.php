<?php
// Datos de conexión de la consigna, para la corrección local.
// En el hosting existe además config.local.php (fuera de git), que devuelve un arreglo con los valores que
// cambian allá.
$config = [
    'db_servidor' => 'localhost',
    'db_puerto'   => 3306,
    'db_usuario'  => 'root',
    'db_clave'    => '',
    'db_nombre'   => 'phpintermedio',
    'modo'        => 'local',
];

if (is_file(__DIR__ . '/config.local.php')) {
    $config = array_merge($config, require __DIR__ . '/config.local.php');
}

define('DB_SERVIDOR', $config['db_servidor']);
define('DB_PUERTO', (int) $config['db_puerto']);
define('DB_USUARIO', $config['db_usuario']);
define('DB_CLAVE', $config['db_clave']);
define('DB_NOMBRE', $config['db_nombre']);
define('MODO', $config['modo']);

// Las páginas de admin/ definen RAIZ como '../' antes de incluir este archivo.
if (!defined('RAIZ')) {
    define('RAIZ', '');
}

define('TAMANIO_MAXIMO_IMAGEN', 3 * 1024 * 1024);

date_default_timezone_set('America/Argentina/Buenos_Aires');

if (MODO === 'produccion') {
    ini_set('display_errors', '0');
    set_exception_handler(function (Throwable $error) {
        error_log((string) $error);
        http_response_code(500);
        echo 'Ocurrió un error inesperado. Probá de nuevo en unos minutos.';
    });
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

unset($config);
