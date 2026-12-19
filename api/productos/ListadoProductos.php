<?php
session_start();
require_once "../../config/conexion.php";


if($_SESSION['autenticado']){

    try {   

        $conexion = new Conexion();
        $pdo = $conexion->conectar();

        $sql = "SELECT * FROM productos";
        $consulta = $pdo->prepare($sql);
        $consulta->execute();

        $productos = $consulta->fetchAll(PDO::FETCH_ASSOC);

        $respuesta = [
            'status' => true,
            'mensaje' => 'Productos obtenidos correctamente',
            'total' => count($productos),
            'productos' => $productos
        ];

        echo json_encode($respuesta);


        } catch (PDOException $e) {

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'mensaje' => 'Error al consultar los productos '.$e
            ]);

        }

}
