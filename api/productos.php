<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once "../config/conexion.php";

if (!empty($_SESSION["autenticado"])) {
    try {
        $conexion = new Conexion();
        $pdo = $conexion->conectar();

        $sql = "SELECT * FROM productos";
        $consulta = $pdo->prepare($sql);
        $consulta->execute();

        $productos = $consulta->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'status' => true,
            'mensaje' => 'Productos obtenidos correctamente',
            'total' => count($productos),
            'productos' => $productos
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'status' => false,
            'mensaje' => 'Error al consultar los productos'
        ]);
    }
} else {
    http_response_code(401);
    echo json_encode([
        'status' => false,
        'mensaje' => 'Sesión no iniciada'
    ]);
}