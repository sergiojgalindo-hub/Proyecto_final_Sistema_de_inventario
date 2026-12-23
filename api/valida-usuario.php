  <?php 

    $user = $_POST["usuario"];
    $password = $_POST["contrasenia"];
    $status = false;
    session_start();

    require_once "../config/conexion.php";


    try {

        $conexion = new Conexion();
        $pdo = $conexion->conectar();

        $sql = "SELECT * FROM usuarios where Correo = '".$user."' and Password = '".$password."'";

        $consulta = $pdo->prepare($sql);
        $consulta->execute();

        $usuarios = $consulta->fetchAll(PDO::FETCH_ASSOC);

        if(count($usuarios) > 0)
        {

            if($usuarios[0]["EstaActivo"])
            {
                $status = true;
                $_SESSION['autenticado'] = true;
                $_SESSION["nombreUsuario"] = $usuarios[0]["Nombre"] . " " . $usuarios[0]["PrimerApellido"] . " " . $usuarios[0]["SegundoApellido"];
                $mensaje = "";
            }else
            {
                $status = false;
                $mensaje = "Usuario inactivo";
            }
        }else{
            $mensaje = "Usuario no encontrado";
        }


    } catch (PDOException $e) {

        http_response_code(500);

        echo json_encode([
            'success' => false,
            'mensaje' => 'Error al consultar los productos'
        ]);

    }


    $respuesta = [
        'status' => $status,
        'mensaje' => $mensaje
    ];

    echo json_encode($respuesta);



