<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once "../config/conexion.php";

$user = trim($_POST["usuario"] ?? "");
$password = $_POST["contrasenia"] ?? "";
$status = false;
$mensaje = "";

if ($user === "" || $password === "") {
    echo json_encode([
        'status' => false,
        'mensaje' => 'Ingresa tu correo electrónico y contraseña.'
    ]);
    exit;
}

if (!filter_var($user, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'status' => false,
        'mensaje' => 'El formato del correo electrónico no es válido.'
    ]);
    exit;
}

try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();

    $sql = "SELECT Id, NombreCompleto, Correo, Password, Rol, Estado
            FROM usuarios
            WHERE Correo = :correo
            LIMIT 1";

    $consulta = $pdo->prepare($sql);
    $consulta->bindParam(':correo', $user, PDO::PARAM_STR);
    $consulta->execute();

    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$usuario || !password_verify($password, $usuario['Password'])) {
        $mensaje = "Correo o contraseña incorrectos.";
    } elseif ($usuario['Estado'] !== 'Activo') {
        $mensaje = "Tu cuenta está inactiva. Contacta al administrador.";
    } else {
        session_regenerate_id(true);
        $status = true;
        $_SESSION['autenticado'] = true;
        $_SESSION['idUsuario'] = $usuario['Id'];
        $_SESSION['nombreUsuario'] = $usuario['NombreCompleto'];
        $_SESSION['correoUsuario'] = $usuario['Correo'];
        $_SESSION['rol'] = $usuario['Rol'];
        $mensaje = "Inicio de sesión exitoso.";
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'mensaje' => 'Error al validar el usuario en el servidor.'
    ]);
    exit;
}

echo json_encode([
    'status' => $status,
    'mensaje' => $mensaje
]);