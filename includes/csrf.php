<?php
// Un token por sesión. Viaja oculto en cada formulario POST y se compara con hash_equals para no filtrar
// información por el tiempo de respuesta.

function token_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . token_csrf() . '">';
}

function verificar_csrf(): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals(token_csrf(), $enviado)) {
        mostrar_error(400, 'No se pudo procesar el formulario',
            'El formulario venció o no se envió desde este sitio. Volvé a la página anterior, recargala y probá de nuevo.');
    }
}
