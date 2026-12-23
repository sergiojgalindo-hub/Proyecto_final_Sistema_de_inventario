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
        'mensaje' => 'Acceso denegado. Solo los administradores pueden editar usuarios.'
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
$nombreCompleto = trim($_POST['nombre_completo'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$rol = trim($_POST['rol'] ?? '');

if (!$id || $id <= 0) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'El identificador del usuario no es válido.'
    ]);
    exit;
}

if ($nombreCompleto === '' || $correo === '' || $rol === '') {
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

if (!in_array($rol, ['Administrador', 'Usuario'], true)) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'El rol seleccionado no es válido.'
    ]);
    exit;
}

if ((int)($_SESSION['idUsuario'] ?? 0) === (int)$id && $rol !== 'Administrador') {
    echo json_encode([
        'status' => false,
        'mensaje' => 'No puedes quitarte el rol de Administrador a tu propia cuenta activa.'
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

    $verificaCorreo = $pdo->prepare("SELECT Id FROM usuarios WHERE Correo = :correo AND Id <> :id LIMIT 1");
    $verificaCorreo->bindParam(':correo', $correo, PDO::PARAM_STR);
    $verificaCorreo->bindParam(':id', $id, PDO::PARAM_INT);
    $verificaCorreo->execute();

    if ($verificaCorreo->fetch(PDO::FETCH_ASSOC)) {
        echo json_encode([
            'status' => false,
            'mensaje' => 'Ya existe otra cuenta registrada con ese correo electrónico.'
        ]);
        exit;
    }

    $sql = "UPDATE usuarios
            SET NombreCompleto = :nombre_completo,
                Correo = :correo,
                Rol = :rol
            WHERE Id = :id";

    $consulta = $pdo->prepare($sql);
    $consulta->bindParam(':nombre_completo', $nombreCompleto, PDO::PARAM_STR);
    $consulta->bindParam(':correo', $correo, PDO::PARAM_STR);
    $consulta->bindParam(':rol', $rol, PDO::PARAM_STR);
    $consulta->bindParam(':id', $id, PDO::PARAM_INT);
    $consulta->execute();

    if ((int)($_SESSION['idUsuario'] ?? 0) === (int)$id) {
        $_SESSION['nombreUsuario'] = $nombreCompleto;
        $_SESSION['correoUsuario'] = $correo;
    }

    echo json_encode([
        'status' => true,
        'mensaje' => 'Usuario actualizado correctamente.'
    ]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        echo json_encode([
            'status' => false,
            'mensaje' => 'Ya existe otra cuenta registrada con ese correo electrónico.'
        ]);
        exit;
    }

    http_response_code(500);
    echo json_encode([
        'status' => false,
        'mensaje' => 'Error al actualizar el usuario en la base de datos.'
    ]);
}