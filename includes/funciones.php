<?php
const ESTADOS = [
    'pendiente'  => 'Pendiente',
    'en_proceso' => 'En proceso',
    'resuelta'   => 'Resuelta',
    'rechazada'  => 'Rechazada',
];

const PRIORIDADES = [
    'baja'  => 'Baja',
    'media' => 'Media',
    'alta'  => 'Alta',
];

const ESTADOS_ABIERTOS = ['pendiente', 'en_proceso'];
const ESTADOS_FINALIZADOS = ['resuelta', 'rechazada'];

function redirigir(string $ruta): never
{
    header('Location: ' . RAIZ . $ruta);
    exit;
}

function ahora(): string
{
    return date('Y-m-d H:i:s');
}

function fecha_corta(?string $fecha): string
{
    if ($fecha === null) {
        return '';
    }
    return date('d/m/Y H:i', strtotime($fecha));
}

function numero_incidencia(int $id): string
{
    return '#' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
}

function etiqueta_estado(string $estado): string
{
    return '<span class="estado estado-' . htmlspecialchars($estado) . '">'
        . htmlspecialchars(ESTADOS[$estado] ?? $estado) . '</span>';
}

function etiqueta_prioridad(string $prioridad): string
{
    return '<span class="prioridad prioridad-' . htmlspecialchars($prioridad) . '">'
        . htmlspecialchars(PRIORIDADES[$prioridad] ?? $prioridad) . '</span>';
}

// Los mensajes sobreviven a la redirección: se guardan en la sesión y se muestran una sola vez.
function guardar_mensaje(string $tipo, string $texto): void
{
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
}

function tomar_mensaje(): ?array
{
    if (session_status() !== PHP_SESSION_ACTIVE || !isset($_SESSION['mensaje'])) {
        return null;
    }
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
    return $mensaje;
}

function texto_post(string $campo): string
{
    $valor = $_POST[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

function texto_get(string $campo): string
{
    $valor = $_GET[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

function largo(string $texto): int
{
    return mb_strlen($texto, 'UTF-8');
}

// Cuando un formulario vuelve con errores, los valores cargados y los errores por campo pasan por la sesión
// para que el usuario no tenga que escribir todo de nuevo.
function recordar_formulario(array $valores, array $errores): void
{
    $_SESSION['formulario'] = ['valores' => $valores, 'errores' => $errores];
}

function recuperar_formulario(): array
{
    $formulario = $_SESSION['formulario'] ?? ['valores' => [], 'errores' => []];
    unset($_SESSION['formulario']);
    return $formulario;
}

function clase_campo(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? 'campo campo-con-error' : 'campo';
}

function error_campo(array $errores, string $campo): string
{
    if (!isset($errores[$campo])) {
        return '';
    }
    return '<p class="error-campo" id="error-' . $campo . '">' . htmlspecialchars($errores[$campo]) . '</p>';
}
