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
        'mensaje' => 'Acceso denegado. Solo los administradores pueden cambiar contraseñas.'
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
$password = $_POST['password'] ?? '';
$confirmarPassword = $_POST['confirmar_password'] ?? '';

if (!$id || $id <= 0) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'El identificador del usuario no es válido.'
    ]);
    exit;
}

if ($password === '' || $confirmarPassword === '') {
    echo json_encode([
        'status' => false,
        'mensaje' => 'Debes ingresar y confirmar la nueva contraseña.'
    ]);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'La nueva contraseña debe tener al menos 6 caracteres.'
    ]);
    exit;
}

if ($password !== $confirmarPassword) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'Las contraseñas no coinciden.'
    ]);
    exit;
}

try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();

    $verifica = $pdo->prepare("SELECT Id FROM usuarios WHERE Id = :id LIMIT 1");
    $verifica->bindParam(':id', $id, PDO::PARAM_INT);
    $verifica->execute();

    if (!$verifica->fetch(PDO::FETCH_ASSOC)) {
        echo json_encode([
            'status' => false,
            'mensaje' => 'El usuario seleccionado no existe.'
        ]);
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "UPDATE usuarios SET Password = :password WHERE Id = :id";
    $consulta = $pdo->prepare($sql);
    $consulta->bindParam(':password', $passwordHash, PDO::PARAM_STR);
    $consulta->bindParam(':id', $id, PDO::PARAM_INT);
    $consulta->execute();

    echo json_encode([
        'status' => true,
        'mensaje' => 'Contraseña actualizada correctamente.'
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'mensaje' => 'Error al actualizar la contraseña del usuario.'
    ]);
}