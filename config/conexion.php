
<?php

class Conexion {

    private $host = "localhost";
    private $bd = "tienda";
    private $usuario = "root";
    private $password = "";
    private $conexion = null;

    public function conectar() {

        try {

            $this->conexion = new PDO(
                "mysql:host={$this->host};dbname={$this->bd};charset=utf8mb4",
                $this->usuario,
                $this->password
            );

            $this->conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $this->conexion;

        } catch (PDOException $e) {

            die("Error de conexión: " . $e->getMessage());

        }

    }

}
