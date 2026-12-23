<?php
session_start();
require_once "../../config/conexion.php";

$conexion = new Conexion();
$pdo = $conexion->conectar();

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$marca = $_POST['marca'];
$precio_unitario = $_POST['precio_unitario'];
$cantidad = $_POST['cantidad'];
$precio_venta = $_POST['precio_venta'];
$fecha_alta = $_POST['fecha_alta'];

$ganancia = $precio_venta - $precio_unitario;

$sql = "UPDATE productos SET
        Nombre = :nombre,
        Marca = :marca,
        PrecioUnitario = :precio_unitario,
        Cantidad = :cantidad,
        PrecioVenta = :precio_venta,
        FechaAlta = :fecha_alta,
        CantidadGanancia = :ganancia
        WHERE id = :id";

$consulta = $pdo->prepare($sql);

$consulta->bindParam(':id', $id);
$consulta->bindParam(':nombre', $nombre);
$consulta->bindParam(':marca', $marca);
$consulta->bindParam(':precio_unitario', $precio_unitario);
$consulta->bindParam(':cantidad', $cantidad);
$consulta->bindParam(':precio_venta', $precio_venta);
$consulta->bindParam(':fecha_alta', $fecha_alta);
$consulta->bindParam(':ganancia', $ganancia);


if ($consulta->execute()) {

    $respuesta = [
        'status' => true,
        'mensaje' => 'Producto actualizado correctamente',
        'id' => $pdo->lastInsertId()
    ];

} else {

    $respuesta = [
        'status' => false,
        'mensaje' => 'Error al actualizar el producto'
    ];

}

echo json_encode($respuesta);