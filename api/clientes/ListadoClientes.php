<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

if (empty($_SESSION['autenticado'])) {
    http_response_code(401);
    echo json_encode([
        'status' => false,
        'mensaje' => 'Sesión no autorizada. Inicia sesión nuevamente.'
    ]);
    exit;
}

require_once "../../config/conexion.php";

try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();

    $sql = "SELECT Id,
                   NombreCompleto,
                   Correo,
                   Telefono,
                   DATE_FORMAT(FechaAlta, '%Y-%m-%d %H:%i') AS FechaAlta,
                   Estado
            FROM clientes
            ORDER BY Id DESC";

    $consulta = $pdo->prepare($sql);
    $consulta->execute();
    $clientes = $consulta->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => true,
        'mensaje' => 'Clientes obtenidos correctamente.',
        'clientes' => $clientes
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'mensaje' => 'Error al consultar el catálogo de clientes.'
    ]);
}