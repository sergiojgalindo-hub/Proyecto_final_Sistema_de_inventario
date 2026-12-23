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
        'mensaje' => 'Acceso denegado. Solo los administradores pueden registrar usuarios.'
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
$password = $_POST['password'] ?? '';
$rol = trim($_POST['rol'] ?? '');

if ($nombreCompleto === '' || $correo === '' || $password === '' || $rol === '') {
    echo json_encode([
        'status' => false,
        'mensaje' => 'Todos los campos obligatorios deben completarse.'
    ]);
    exit;
}

if (mb_strlen($nombreCompleto) > 150 || mb_strlen($correo) > 120) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'El nombre o el correo exceden la longitud máxima permitida.'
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

if (strlen($password) < 6) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'La contraseña debe tener al menos 6 caracteres.'
    ]);
    exit;
}

if (!in_array($rol, ['Administrador', 'Usuario'], true)) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'El rol seleccionado no es válido.'
    ]);
    exit;
}

try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();

    $verificaCorreo = $pdo->prepare("SELECT Id FROM usuarios WHERE Correo = :correo LIMIT 1");
    $verificaCorreo->bindParam(':correo', $correo, PDO::PARAM_STR);
    $verificaCorreo->execute();

    if ($verificaCorreo->fetch(PDO::FETCH_ASSOC)) {
        echo json_encode([
            'status' => false,
            'mensaje' => 'Ya existe una cuenta registrada con ese correo electrónico.'
        ]);
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (NombreCompleto, Correo, Password, Rol)
            VALUES (:nombre_completo, :correo, :password, :rol)";

    $consulta = $pdo->prepare($sql);
    $consulta->bindParam(':nombre_completo', $nombreCompleto, PDO::PARAM_STR);
    $consulta->bindParam(':correo', $correo, PDO::PARAM_STR);
    $consulta->bindParam(':password', $passwordHash, PDO::PARAM_STR);
    $consulta->bindParam(':rol', $rol, PDO::PARAM_STR);
    $consulta->execute();

    echo json_encode([
        'status' => true,
        'mensaje' => 'Usuario registrado correctamente.',
        'id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        echo json_encode([
            'status' => false,
            'mensaje' => 'Ya existe una cuenta registrada con ese correo electrónico.'
        ]);
        exit;
    }

    http_response_code(500);
    echo json_encode([
        'status' => false,
        'mensaje' => 'Error al registrar el usuario en la base de datos.'
    ]);
}