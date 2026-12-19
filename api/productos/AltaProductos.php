<?php
session_start();
require_once "../../config/conexion.php";

$conexion = new Conexion();
$pdo = $conexion->conectar();

$nombre = $_POST['nombre'];
$marca = $_POST['marca'];
$precio_unitario = $_POST['precio_unitario'];
$cantidad = $_POST['cantidad'];
$precio_venta = $_POST['precio_venta'];
$fecha_alta = $_POST['fecha_alta'];

$ganancia = $precio_venta - $precio_unitario;

$sql = "INSERT INTO productos
        (Nombre, Marca, PrecioUnitario, Cantidad, PrecioVenta, FechaAlta, CantidadGanancia)
        VALUES
        (:nombre, :marca, :precio_unitario, :cantidad, :precio_venta, :fecha_alta, :gananacia )";

$consulta = $pdo->prepare($sql);

$consulta->bindParam(':nombre', $nombre);
$consulta->bindParam(':marca', $marca);
$consulta->bindParam(':precio_unitario', $precio_unitario);
$consulta->bindParam(':cantidad', $cantidad);
$consulta->bindParam(':precio_venta', $precio_venta);
$consulta->bindParam(':fecha_alta', $fecha_alta);
$consulta->bindParam(':gananacia', $ganancia);

if ($consulta->execute()) {

    $respuesta = [
        'status' => true,
        'mensaje' => 'Producto agregado correctamente',
        'id' => $pdo->lastInsertId()
    ];

} else {

    $respuesta = [
        'status' => false,
        'mensaje' => 'Error al agregar el producto'
    ];

}

echo json_encode($respuesta);