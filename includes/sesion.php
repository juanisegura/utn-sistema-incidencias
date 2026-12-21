<?php
// Todas las páginas empiezan incluyendo este archivo.
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/csrf.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name('mesa_ayuda');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => MODO === 'produccion',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function usuario_logueado(): bool
{
    return isset($_SESSION['usuario_id']);
}

function es_admin(): bool
{
    return ($_SESSION['rol'] ?? '') === 'admin';
}

function usuario_actual(): int
{
    return (int) $_SESSION['usuario_id'];
}

function requiere_login(): void
{
    if (!usuario_logueado()) {
        guardar_mensaje('error', 'Iniciá sesión para continuar.');
        redirigir('index.php');
    }
}

function requiere_rol(string $rol): void
{
    requiere_login();
    if ($_SESSION['rol'] !== $rol) {
        mostrar_error(403, 'Sin permiso', 'Esta sección no está disponible para tu tipo de usuario.');
    }
}

function requiere_post(string $volver): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirigir($volver);
    }
}

function iniciar_sesion_usuario(array $usuario): void
{
    // Nuevo ID de sesión al entrar: un ID que alguien haya fijado antes del login no sirve después.
    session_regenerate_id(true);
    unset($_SESSION['csrf']);
    $_SESSION['usuario_id'] = (int) $usuario['id'];
    $_SESSION['nombre'] = $usuario['nombre'];
    $_SESSION['rol'] = $usuario['rol'];
}

function cerrar_sesion_usuario(): void
{
    $_SESSION = [];
    $parametros = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 3600,
        'path'     => $parametros['path'],
        'secure'   => $parametros['secure'],
        'httponly' => $parametros['httponly'],
        'samesite' => $parametros['samesite'],
    ]);
    session_destroy();
}

function mostrar_error(int $codigo, string $titulo, string $texto): never
{
    http_response_code($codigo);
    require __DIR__ . '/cabecera.php';
    echo '<div class="encabezado-pagina"><div><h1 class="titulo-pagina">' . htmlspecialchars($titulo) . '</h1></div></div>';
    echo '<div class="vacio"><p>' . htmlspecialchars($texto) . '</p>';
    echo '<p><a href="' . RAIZ . (usuario_logueado() ? 'panel.php' : 'index.php') . '">Volver al inicio</a></p></div>';
    require __DIR__ . '/pie.php';
    exit;
}
