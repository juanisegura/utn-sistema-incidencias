<?php
require_once __DIR__ . '/config.php';

function conexion(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_SERVIDOR . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            if (MODO === 'produccion') {
                error_log($e->getMessage());
                exit('No se pudo conectar con la base de datos.');
            }
            exit('No se pudo conectar con la base de datos: ' . htmlspecialchars($e->getMessage())
                . '. Revisá que MySQL esté iniciado y que exista la base ' . htmlspecialchars(DB_NOMBRE) . '.');
        }
    }

    return $pdo;
}

function consultar(string $sql, array $parametros = []): array
{
    $sentencia = conexion()->prepare($sql);
    $sentencia->execute($parametros);
    return $sentencia->fetchAll();
}

function consultar_uno(string $sql, array $parametros = []): ?array
{
    $sentencia = conexion()->prepare($sql);
    $sentencia->execute($parametros);
    $fila = $sentencia->fetch();
    return $fila === false ? null : $fila;
}

function ejecutar(string $sql, array $parametros = []): int
{
    $sentencia = conexion()->prepare($sql);
    $sentencia->execute($parametros);
    return $sentencia->rowCount();
}
