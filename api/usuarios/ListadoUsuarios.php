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

if (($_SESSION['rol'] ?? '') !== 'Administrador') {
    http_response_code(403);
    echo json_encode([
        'status' => false,
        'mensaje' => 'Acceso denegado. Solo los administradores pueden consultar usuarios.'
    ]);
    exit;
}

require_once "../../config/conexion.php";

try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();

    // Se omite intencionalmente la columna Password para no exponer contraseñas ni hashes
    $sql = "SELECT Id,
                   NombreCompleto,
                   Correo,
                   Rol,
                   DATE_FORMAT(FechaAlta, '%Y-%m-%d %H:%i') AS FechaAlta,
                   Estado
            FROM usuarios
            ORDER BY Id DESC";

    $consulta = $pdo->prepare($sql);
    $consulta->execute();
    $usuarios = $consulta->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => true,
        'mensaje' => 'Usuarios obtenidos correctamente.',
        'usuarios' => $usuarios
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'mensaje' => 'Error al consultar el catálogo de usuarios.'
    ]);
}