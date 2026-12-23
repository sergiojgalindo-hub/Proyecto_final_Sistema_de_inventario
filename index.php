<?php
    error_reporting(E_ERROR | E_PARSE);
    session_start();

    if (!empty($_SESSION['autenticado'])) {
        $nombreUsuario = $_SESSION['nombreUsuario'] ?? 'Usuario';
        $rolUsuario = $_SESSION['rol'] ?? 'Usuario';
        $esAdmin = ($rolUsuario === 'Administrador');
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Vivero del Jardín Botánico</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />

    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #f4f7f5;
        }

        main {
            flex: 1;
        }

        .navbar-botanico {
            background-color: #1b4332;
        }

        .carousel-item img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .carousel-caption {
            background: rgba(27, 67, 50, 0.72);
            border-radius: 0.75rem;
            padding: 0.75rem 1.25rem;
        }

        .card-acceso {
            border: none;
            border-radius: 0.75rem;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .card-acceso:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.5rem 1.25rem rgba(27, 67, 50, 0.14);
        }

        .btn-botanico {
            background-color: #1b4332;
            border-color: #1b4332;
            color: #ffffff;
        }

        .btn-botanico:hover {
            background-color: #2d6a4f;
            border-color: #2d6a4f;
            color: #ffffff;
        }
    </style>
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-botanico shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-semibold" href="index.php">
                <i class="fa-solid fa-leaf me-2"></i>Vivero del Jardín Botánico
            </a>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">
                            <i class="fa-solid fa-house me-1"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./pages/productos.php">
                            <i class="fa-solid fa-seedling me-1"></i> Productos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./pages/clientes.php">
                            <i class="fa-solid fa-users me-1"></i> Clientes
                        </a>
                    </li>
                    <?php if ($esAdmin): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="./pages/usuarios.php">
                            <i class="fa-solid fa-user-shield me-1"></i> Usuarios
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>

                <div class="d-flex align-items-center gap-3 ms-auto">
                    <span class="badge text-bg-light text-success">
                        <i class="fa-solid fa-id-badge me-1"></i><?= htmlspecialchars($rolUsuario, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <a href="./api/logout.php" class="btn btn-outline-light btn-sm">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar sesión
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <div class="container py-4">
            <!-- TARJETA DE BIENVENIDA -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body py-4 text-center">
                            <h1 class="h2 fw-bold mb-2" style="color: #1b4332;">
                                Bienvenido al Sistema de Inventario — Vivero y Tienda de Regalos
                            </h1>
                            <p class="text-muted mb-0">
                                Panel principal del Vivero del Jardín Botánico para la gestión de productos, clientes y cuentas de acceso.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CARRUSEL -->
            <div class="row mb-4">
                <div class="col-12">
                    <div id="carouselExampleCaptions" class="carousel slide shadow-sm rounded overflow-hidden" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="./img/jardin_botanico.jpg" class="d-block w-100" alt="Jardín Botánico">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5>Vivero del Jardín Botánico</h5>
                                    <p class="mb-0">Plantas ornamentales, macetas artesanales, terrarios y artículos de regalo.</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="./img/ayuntamiento.png" class="d-block w-100" alt="Culiacán">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5>Comunidad y Naturaleza</h5>
                                    <p class="mb-0">Atención personalizada a visitantes, clientes frecuentes y amantes de la jardinería.</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="./img/puente_negro.jpg" class="d-block w-100" alt="Puente Negro">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5>Control de Inventario</h5>
                                    <p class="mb-0">Administración centralizada de existencias, precios y márgenes de ganancia.</p>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Siguiente</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ACCESOS RÁPIDOS A CATÁLOGOS -->
            <div class="row g-3">
                <div class="col-md-<?= $esAdmin ? '4' : '6' ?>">
                    <div class="card card-acceso shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold" style="color: #1b4332;">
                                <i class="fa-solid fa-seedling me-2"></i>Catálogo de Productos
                            </h5>
                            <p class="card-text text-muted small flex-grow-1">
                                Administra plantas, macetas, sustratos y recuerdos de la tienda de regalos.
                            </p>
                            <a href="./pages/productos.php" class="btn btn-botanico btn-sm">Ir a Productos</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-<?= $esAdmin ? '4' : '6' ?>">
                    <div class="card card-acceso shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold" style="color: #1b4332;">
                                <i class="fa-solid fa-users me-2"></i>Catálogo de Clientes
                            </h5>
                            <p class="card-text text-muted small flex-grow-1">
                                Registra, edita, desactiva y reactiva clientes del vivero conservando su historial.
                            </p>
                            <a href="./pages/clientes.php" class="btn btn-botanico btn-sm">Ir a Clientes</a>
                        </div>
                    </div>
                </div>

                <?php if ($esAdmin): ?>
                <div class="col-md-4">
                    <div class="card card-acceso shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold" style="color: #1b4332;">
                                <i class="fa-solid fa-user-shield me-2"></i>Catálogo de Usuarios
                            </h5>
                            <p class="card-text text-muted small flex-grow-1">
                                Gestiona cuentas, roles, contraseñas encriptadas y estados de acceso al sistema.
                            </p>
                            <a href="./pages/usuarios.php" class="btn btn-botanico btn-sm">Ir a Usuarios</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-dark text-white py-3 mt-auto">
        <div class="container-fluid">
            <div class="row align-items-center text-center">
                <div class="col-md-6 text-md-start">
                    <span class="fw-semibold">
                        Usuario: <?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="text-white-50">
                        Rol: <?= htmlspecialchars($rolUsuario, ENT_QUOTES, 'UTF-8') ?> &middot; Vivero del Jardín Botánico
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/jquery-4.1.0.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
    } else {
        header('Location: login.html');
        exit;
    }
?>