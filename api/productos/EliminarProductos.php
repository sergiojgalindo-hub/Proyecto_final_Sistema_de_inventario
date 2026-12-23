<?php
session_start();
require_once "../../config/conexion.php";

$conexion = new Conexion();
$pdo = $conexion->conectar();

$id = $_POST['id'];

$sql = "DELETE FROM productos WHERE id = :id";

$consulta = $pdo->prepare($sql);

$consulta->bindParam(':id', $id);

if ($consulta->execute()) {

    $respuesta = [
        'status' => true,
        'mensaje' => 'Producto eliminado correctamente',
        'id' => $pdo->lastInsertId()
    ];

} else {

    $respuesta = [
        'status' => false,
        'mensaje' => 'Error al eliminar el producto'
    ];

}

echo json_encode($respuesta);