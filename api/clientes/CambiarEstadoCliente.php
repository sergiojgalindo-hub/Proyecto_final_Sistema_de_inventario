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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => false,
        'mensaje' => 'Método no permitido.'
    ]);
    exit;
}

require_once "../../config/conexion.php";

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$estado = trim($_POST['estado'] ?? '');

if (!$id || $id <= 0) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'El identificador del cliente no es válido.'
    ]);
    exit;
}

if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'El estado solicitado no es válido.'
    ]);
    exit;
}

try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();

    $verifica = $pdo->prepare("SELECT Id FROM clientes WHERE Id = :id LIMIT 1");
    $verifica->bindParam(':id', $id, PDO::PARAM_INT);
    $verifica->execute();

    if (!$verifica->fetch(PDO::FETCH_ASSOC)) {
        echo json_encode([
            'status' => false,
            'mensaje' => 'El cliente seleccionado no existe.'
        ]);
        exit;
    }

    $sql = "UPDATE clientes SET Estado = :estado WHERE Id = :id";
    $consulta = $pdo->prepare($sql);
    $consulta->bindParam(':estado', $estado, PDO::PARAM_STR);
    $consulta->bindParam(':id', $id, PDO::PARAM_INT);
    $consulta->execute();

    $mensaje = ($estado === 'Inactivo')
        ? 'Cliente desactivado correctamente.'
        : 'Cliente reactivado correctamente.';

    echo json_encode([
        'status' => true,
        'mensaje' => $mensaje
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'mensaje' => 'Error al actualizar el estado del cliente.'
    ]);
}