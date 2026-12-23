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

$nombreCompleto = trim($_POST['nombre_completo'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');

if ($nombreCompleto === '' || $correo === '' || $telefono === '') {
    echo json_encode([
        'status' => false,
        'mensaje' => 'Todos los campos obligatorios deben completarse.'
    ]);
    exit;
}

if (mb_strlen($nombreCompleto) > 150 || mb_strlen($correo) > 120 || mb_strlen($telefono) > 25) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'Uno o más campos exceden la longitud máxima permitida.'
    ]);
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'El correo electrónico no tiene un formato válido.'
    ]);
    exit;
}

try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();

    $sql = "INSERT INTO clientes (NombreCompleto, Correo, Telefono)
            VALUES (:nombre_completo, :correo, :telefono)";

    $consulta = $pdo->prepare($sql);
    $consulta->bindParam(':nombre_completo', $nombreCompleto, PDO::PARAM_STR);
    $consulta->bindParam(':correo', $correo, PDO::PARAM_STR);
    $consulta->bindParam(':telefono', $telefono, PDO::PARAM_STR);
    $consulta->execute();

    echo json_encode([
        'status' => true,
        'mensaje' => 'Cliente registrado correctamente.',
        'id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'mensaje' => 'Error al registrar el cliente en la base de datos.'
    ]);
}