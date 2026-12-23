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
    <title>Catálogo de Productos - Vivero del Jardín Botánico</title>

    <link rel="stylesheet" href="../css/bootstrap.min.css" />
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

        .table thead th {
            background-color: #e9f5ee;
            color: #1b4332;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-botanico shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-semibold" href="../index.php">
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
                        <a class="nav-link" href="../index.php">
                            <i class="fa-solid fa-house me-1"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="productos.php">
                            <i class="fa-solid fa-seedling me-1"></i> Productos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="clientes.php">
                            <i class="fa-solid fa-users me-1"></i> Clientes
                        </a>
                    </li>
                    <?php if ($esAdmin): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="usuarios.php">
                            <i class="fa-solid fa-user-shield me-1"></i> Usuarios
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>

                <div class="d-flex align-items-center gap-3 ms-auto">
                    <span class="badge text-bg-light text-success">
                        <i class="fa-solid fa-id-badge me-1"></i><?= htmlspecialchars($rolUsuario, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <a href="../api/logout.php" class="btn btn-outline-light btn-sm">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar sesión
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <div class="container py-4">
            <!-- CABECERA -->
            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <h2 class="fw-bold mb-0" style="color: #1b4332;">
                        <i class="fa-solid fa-seedling me-2"></i>Catálogo de Productos
                    </h2>
                    <small class="text-muted">Inventario del vivero y tienda de regalos</small>
                </div>

                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <button type="button"
                        id="btn-mostrar-formulario"
                        class="btn btn-botanico"
                        data-bs-toggle="modal"
                        data-bs-target="#modal-registrar-producto">
                        <i class="fa-solid fa-plus me-1"></i> Registrar Producto
                    </button>
                </div>
            </div>

            <!-- TABLA DE PRODUCTOS -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Marca</th>
                                    <th>Precio Unitario</th>
                                    <th>Cantidad</th>
                                    <th>Precio de Venta</th>
                                    <th>Fecha de Alta</th>
                                    <th>Cantidad de Ganancia</th>
                                    <th width="10%" class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="cuerpo-tabla">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL REGISTRAR PRODUCTO -->
    <div class="modal fade" tabindex="-1" id="modal-registrar-producto">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" style="color: #1b4332;">Registrar producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form id="formulario-producto">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre:</label>
                            <input type="text" id="nombre" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="marca" class="form-label">Marca:</label>
                            <input type="text" id="marca" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="precio-unitario" class="form-label">Precio Unitario:</label>
                            <input type="number" id="precio-unitario" step="0.01" min="0" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="cantidad" class="form-label">Cantidad:</label>
                            <input type="number" id="cantidad" min="0" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="precio-venta" class="form-label">Precio de Venta:</label>
                            <input type="number" id="precio-venta" step="0.01" min="0" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="fecha-alta" class="form-label">Fecha de Alta:</label>
                            <input type="date" id="fecha-alta" required class="form-control">
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btn-cancelar">Salir</button>
                    <button type="button" class="btn btn-botanico" id="btn-guardar">Guardar producto</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDITAR PRODUCTO -->
    <div class="modal fade" tabindex="-1" id="modal-editar-producto">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" style="color: #1b4332;">Editar producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="formulario-editar-producto">
                        <input type="hidden" id="editar-id">

                        <div class="mb-3">
                            <label for="editar-nombre" class="form-label">Nombre:</label>
                            <input type="text" id="editar-nombre" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="editar-marca" class="form-label">Marca:</label>
                            <input type="text" id="editar-marca" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="editar-precio-unitario" class="form-label">Precio Unitario:</label>
                            <input type="number" id="editar-precio-unitario" step="0.01" min="0" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="editar-cantidad" class="form-label">Cantidad:</label>
                            <input type="number" id="editar-cantidad" min="0" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="editar-precio-venta" class="form-label">Precio de Venta:</label>
                            <input type="number" id="editar-precio-venta" step="0.01" min="0" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="editar-fecha-alta" class="form-label">Fecha de Alta:</label>
                            <input type="date" id="editar-fecha-alta" required class="form-control">
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-botanico" id="btn-actualizar">Actualizar producto</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL ELIMINAR PRODUCTO -->
    <div class="modal fade" tabindex="-1" id="modal-eliminar-producto">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger fw-bold">Eliminar producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <h5>¿Está seguro de que desea eliminar este producto?</h5>
                    <p class="mt-3">
                        Producto: <strong id="nombre-producto-eliminar"></strong>
                    </p>
                    <p class="text-danger mb-0">
                        Esta acción no se puede deshacer.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Salir</button>
                    <button type="button" class="btn btn-danger" id="btn-confirmar-eliminar">Confirmar eliminación</button>
                </div>
            </div>
        </div>
    </div>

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

    <!-- LIBRERIAS -->
    <script src="../js/jquery-4.1.0.min.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {

            function escaparHtml(texto) {
                return $("<div>").text(texto ?? "").html();
            }

            function formatoPrecio(valor) {
                const numero = parseFloat(valor) || 0;
                return "$" + numero.toLocaleString("en-US", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function listadoProductos() {
                $.ajax({
                    url: "../api/productos/ListadoProductos.php",
                    type: "GET",
                    dataType: "json",
                    success: function (respuesta) {
                        if (respuesta.status) {
                            $("#cuerpo-tabla").empty();

                            if (!respuesta.productos || respuesta.productos.length === 0) {
                                $("#cuerpo-tabla").append(`
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-3">
                                            No hay productos registrados.
                                        </td>
                                    </tr>
                                `);
                                return;
                            }

                            $.each(respuesta.productos, function (indice, producto) {
                                let fila = `
                                    <tr data-id="${producto.Id}">
                                        <td>${escaparHtml(producto.Nombre)}</td>
                                        <td>${escaparHtml(producto.Marca)}</td>
                                        <td>${formatoPrecio(producto.PrecioUnitario)}</td>
                                        <td>${escaparHtml(producto.Cantidad)}</td>
                                        <td>${formatoPrecio(producto.PrecioVenta)}</td>
                                        <td>${escaparHtml(producto.FechaAlta)}</td>
                                        <td>${formatoPrecio(producto.CantidadGanancia)}</td>
                                        <td class="text-center text-nowrap">
                                            <button type="button"
                                                data-accion="editar"
                                                data-id="${producto.Id}"
                                                class="btn btn-outline-warning btn-sm me-1"
                                                title="Editar">
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            <button type="button"
                                                data-accion="eliminar"
                                                data-id="${producto.Id}"
                                                class="btn btn-outline-danger btn-sm"
                                                title="Eliminar">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </td>
                                    </tr>
                                `;

                                $("#cuerpo-tabla").append(fila);
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error en AJAX:", error);
                    }
                });
            }

            listadoProductos();

            $("#btn-guardar").on("click", function () {
                const formulario = $("#formulario-producto")[0];

                if (!formulario.checkValidity()) {
                    formulario.reportValidity();
                    return;
                }

                let nombre = $("#nombre").val().trim();
                let marca = $("#marca").val().trim();
                let precioUnitario = parseFloat($("#precio-unitario").val());
                let cantidad = parseInt($("#cantidad").val(), 10);
                let precioVenta = parseFloat($("#precio-venta").val());
                let fechaAlta = $("#fecha-alta").val();

                $.ajax({
                    url: "../api/productos/AltaProductos.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        nombre: nombre,
                        marca: marca,
                        precio_unitario: precioUnitario,
                        cantidad: cantidad,
                        precio_venta: precioVenta,
                        fecha_alta: fechaAlta
                    },
                    success: function (respuesta) {
                        if (respuesta.status) {
                            formulario.reset();

                            let modal = bootstrap.Modal.getInstance(
                                document.getElementById("modal-registrar-producto")
                            );
                            if (modal) {
                                modal.hide();
                            }

                            alert(respuesta.mensaje);
                            listadoProductos();
                        } else {
                            alert(respuesta.mensaje || "No se pudo registrar el producto.");
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error AJAX:", error);
                        console.error(xhr.responseText);
                        alert("Error al comunicarse con el servidor.");
                    }
                });
            });

            let filaEliminar = null;
            let idEliminar = null;

            $("#cuerpo-tabla").on("click", '[data-accion="eliminar"]', function () {
                filaEliminar = $(this).closest("tr");
                idEliminar = $(this).attr("data-id") || filaEliminar.attr("data-id");

                const nombreProducto = filaEliminar.find("td:eq(0)").text().trim();
                $("#nombre-producto-eliminar").text(nombreProducto);

                const modal = bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("modal-eliminar-producto")
                );
                modal.show();
            });

            $("#btn-confirmar-eliminar").on("click", function () {
                if (!idEliminar || !filaEliminar) {
                    alert("No se pudo identificar el producto que deseas eliminar.");
                    return;
                }

                const boton = $(this);
                boton.prop("disabled", true);

                $.ajax({
                    url: "../api/productos/EliminarProductos.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: idEliminar
                    },
                    success: function (respuesta) {
                        if (respuesta.status) {
                            const modal = bootstrap.Modal.getInstance(
                                document.getElementById("modal-eliminar-producto")
                            );
                            if (modal) {
                                modal.hide();
                            }

                            alert(respuesta.mensaje || "Producto eliminado correctamente.");
                            listadoProductos();
                        } else {
                            alert(respuesta.mensaje || "No se pudo eliminar el producto.");
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error AJAX al eliminar:", error);
                        console.error(xhr.responseText);
                        alert("Error al comunicarse con el servidor al eliminar.");
                    },
                    complete: function () {
                        boton.prop("disabled", false);
                    }
                });
            });

            $("#cuerpo-tabla").on("click", '[data-accion="editar"]', function () {
                let fila = $(this).closest("tr");
                let id = $(this).attr("data-id") || fila.attr("data-id");

                let nombre = fila.find("td:eq(0)").text().trim();
                let marca = fila.find("td:eq(1)").text().trim();
                let precioUnitario = fila.find("td:eq(2)").text().replace(/[$,]/g, "").trim();
                let cantidad = fila.find("td:eq(3)").text().trim();
                let precioVenta = fila.find("td:eq(4)").text().replace(/[$,]/g, "").trim();
                let fechaAlta = fila.find("td:eq(5)").text().trim();

                $("#editar-id").val(id);
                $("#editar-nombre").val(nombre);
                $("#editar-marca").val(marca);
                $("#editar-precio-unitario").val(precioUnitario);
                $("#editar-cantidad").val(cantidad);
                $("#editar-precio-venta").val(precioVenta);
                $("#editar-fecha-alta").val(fechaAlta);

                let modal = bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("modal-editar-producto")
                );
                modal.show();
            });

            $("#btn-actualizar").on("click", function () {
                const formulario = $("#formulario-editar-producto")[0];

                if (!formulario.checkValidity()) {
                    formulario.reportValidity();
                    return;
                }

                let id = $("#editar-id").val();
                let nombre = $("#editar-nombre").val().trim();
                let marca = $("#editar-marca").val().trim();
                let precioUnitario = parseFloat($("#editar-precio-unitario").val());
                let cantidad = parseInt($("#editar-cantidad").val(), 10);
                let precioVenta = parseFloat($("#editar-precio-venta").val());
                let fechaAlta = $("#editar-fecha-alta").val();

                if (!id) {
                    alert("No se pudo identificar el producto que deseas actualizar.");
                    return;
                }

                $.ajax({
                    url: "../api/productos/EditarProductos.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: id,
                        nombre: nombre,
                        marca: marca,
                        precio_unitario: precioUnitario,
                        cantidad: cantidad,
                        precio_venta: precioVenta,
                        fecha_alta: fechaAlta
                    },
                    success: function (respuesta) {
                        if (respuesta.status) {
                            let modal = bootstrap.Modal.getInstance(
                                document.getElementById("modal-editar-producto")
                            );
                            if (modal) {
                                modal.hide();
                            }

                            formulario.reset();
                            alert(respuesta.mensaje);
                            listadoProductos();
                        } else {
                            alert(respuesta.mensaje || "No se pudo actualizar el producto.");
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error AJAX al actualizar:", error);
                        console.error(xhr.responseText);
                        alert("Error al comunicarse con el servidor al actualizar.");
                    }
                });
            });

            $("#modal-eliminar-producto").on("hidden.bs.modal", function () {
                filaEliminar = null;
                idEliminar = null;
                $("#nombre-producto-eliminar").text("");
            });

        });
    </script>

</body>
</html>

<?php
    } else {
        header('Location: ../login.html');
        exit;
    }
?>