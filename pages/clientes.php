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
    <title>Catálogo de Clientes - Vivero del Jardín Botánico</title>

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
                        <a class="nav-link" href="productos.php">
                            <i class="fa-solid fa-seedling me-1"></i> Productos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="clientes.php">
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
                        <i class="fa-solid fa-users me-2"></i>Catálogo de Clientes
                    </h2>
                    <small class="text-muted">Registro y administración de clientes del vivero y tienda de regalos</small>
                </div>

                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <button type="button"
                        id="btn-mostrar-formulario"
                        class="btn btn-botanico"
                        data-bs-toggle="modal"
                        data-bs-target="#modal-registrar-cliente">
                        <i class="fa-solid fa-user-plus me-1"></i> Registrar Cliente
                    </button>
                </div>
            </div>

            <!-- CONTENEDOR DE ALERTAS -->
            <div id="zona-alertas"></div>

            <!-- TABLA DE CLIENTES -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th width="6%">ID</th>
                                    <th>Nombre Completo</th>
                                    <th>Correo Electrónico</th>
                                    <th>Teléfono</th>
                                    <th>Fecha de Alta</th>
                                    <th width="10%" class="text-center">Estado</th>
                                    <th width="14%" class="text-center">Acciones</th>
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

    <!-- MODAL REGISTRAR CLIENTE -->
    <div class="modal fade" tabindex="-1" id="modal-registrar-cliente">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formulario-registrar-cliente">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" style="color: #1b4332;">Registrar cliente</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                        <div class="alert alert-danger py-2 small" id="error-registrar" style="display: none;"></div>

                        <div class="mb-3">
                            <label for="nombre-completo" class="form-label">Nombre completo:</label>
                            <input type="text" id="nombre-completo" maxlength="150" required class="form-control" placeholder="Ej. Ana Laura Beltrán">
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo electrónico:</label>
                            <input type="email" id="correo" maxlength="120" required class="form-control" placeholder="cliente@ejemplo.com">
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono:</label>
                            <input type="text" id="telefono" maxlength="25" required class="form-control" placeholder="Ej. 6671234567">
                        </div>

                        <p class="text-muted small mb-0">
                            <i class="fa-solid fa-circle-info me-1"></i>La fecha de alta y el estado inicial (<strong>Activo</strong>) se asignan automáticamente.
                        </p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-botanico" id="btn-guardar">Guardar cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDITAR CLIENTE -->
    <div class="modal fade" tabindex="-1" id="modal-editar-cliente">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formulario-editar-cliente">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" style="color: #1b4332;">Editar cliente</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                        <div class="alert alert-danger py-2 small" id="error-editar" style="display: none;"></div>
                        <input type="hidden" id="editar-id">

                        <div class="mb-3">
                            <label for="editar-nombre-completo" class="form-label">Nombre completo:</label>
                            <input type="text" id="editar-nombre-completo" maxlength="150" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="editar-correo" class="form-label">Correo electrónico:</label>
                            <input type="email" id="editar-correo" maxlength="120" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="editar-telefono" class="form-label">Teléfono:</label>
                            <input type="text" id="editar-telefono" maxlength="25" required class="form-control">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-botanico" id="btn-actualizar">Actualizar cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMAR DESACTIVACIÓN -->
    <div class="modal fade" tabindex="-1" id="modal-desactivar-cliente">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger fw-bold">Desactivar cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-2">¿Estás seguro de que deseas desactivar a este cliente?</p>
                    <p class="mb-2">
                        Cliente: <strong id="nombre-cliente-desactivar"></strong>
                    </p>
                    <p class="text-muted small mb-0">
                        El registro se conservará en la base de datos con estado <strong>Inactivo</strong> y podrás reactivarlo cuando lo necesites.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btn-confirmar-desactivar">Confirmar desactivación</button>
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
            let clientesPorId = {};
            let idDesactivar = null;

            function escaparHtml(texto) {
                return $("<div>").text(texto ?? "").html();
            }

            function mostrarAlerta(tipo, mensaje) {
                const icono = tipo === "success"
                    ? '<i class="fa-solid fa-circle-check me-2"></i>'
                    : '<i class="fa-solid fa-circle-exclamation me-2"></i>';

                const alertaHtml = `
                    <div class="alert alert-${tipo} alert-dismissible fade show shadow-sm" role="alert">
                        ${icono}${escaparHtml(mensaje)}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                `;
                $("#zona-alertas").html(alertaHtml);
            }

            function manejarErrorAjax(xhr, mensajePorDefecto) {
                if (xhr.status === 401) {
                    window.location.href = "../login.html";
                    return;
                }
                const mensaje = (xhr.responseJSON && xhr.responseJSON.mensaje)
                    ? xhr.responseJSON.mensaje
                    : mensajePorDefecto;
                mostrarAlerta("danger", mensaje);
            }

            function listadoClientes() {
                $.ajax({
                    url: "../api/clientes/ListadoClientes.php",
                    type: "GET",
                    dataType: "json",
                    success: function (respuesta) {
                        if (respuesta.status) {
                            $("#cuerpo-tabla").empty();
                            clientesPorId = {};

                            if (!respuesta.clientes || respuesta.clientes.length === 0) {
                                $("#cuerpo-tabla").append(`
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-3">
                                            No hay clientes registrados.
                                        </td>
                                    </tr>
                                `);
                                return;
                            }

                            $.each(respuesta.clientes, function (indice, cliente) {
                                clientesPorId[cliente.Id] = cliente;

                                const esActivo = cliente.Estado === "Activo";
                                const badgeEstado = esActivo
                                    ? '<span class="badge text-bg-success">Activo</span>'
                                    : '<span class="badge text-bg-secondary">Inactivo</span>';

                                const botonEstado = esActivo
                                    ? `<button type="button"
                                            data-accion="desactivar"
                                            data-id="${cliente.Id}"
                                            class="btn btn-outline-danger btn-sm"
                                            title="Desactivar cliente">
                                            <i class="fa-solid fa-user-slash"></i>
                                       </button>`
                                    : `<button type="button"
                                            data-accion="reactivar"
                                            data-id="${cliente.Id}"
                                            class="btn btn-outline-success btn-sm"
                                            title="Reactivar cliente">
                                            <i class="fa-solid fa-user-check"></i>
                                       </button>`;

                                const fila = `
                                    <tr data-id="${cliente.Id}">
                                        <td>${escaparHtml(cliente.Id)}</td>
                                        <td>${escaparHtml(cliente.NombreCompleto)}</td>
                                        <td>${escaparHtml(cliente.Correo)}</td>
                                        <td>${escaparHtml(cliente.Telefono)}</td>
                                        <td>${escaparHtml(cliente.FechaAlta)}</td>
                                        <td class="text-center">${badgeEstado}</td>
                                        <td class="text-center text-nowrap">
                                            <button type="button"
                                                data-accion="editar"
                                                data-id="${cliente.Id}"
                                                class="btn btn-outline-warning btn-sm me-1"
                                                title="Editar cliente">
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            ${botonEstado}
                                        </td>
                                    </tr>
                                `;

                                $("#cuerpo-tabla").append(fila);
                            });
                        } else {
                            mostrarAlerta("danger", respuesta.mensaje || "No se pudo cargar el listado de clientes.");
                        }
                    },
                    error: function (xhr) {
                        manejarErrorAjax(xhr, "Error al comunicarse con el servidor al consultar clientes.");
                    }
                });
            }

            listadoClientes();

            // Registrar cliente
            $("#formulario-registrar-cliente").on("submit", function (event) {
                event.preventDefault();
                const formulario = this;

                if (!formulario.checkValidity()) {
                    formulario.reportValidity();
                    return;
                }

                const boton = $("#btn-guardar");
                $("#error-registrar").hide().text("");
                boton.prop("disabled", true);

                $.ajax({
                    url: "../api/clientes/AltaClientes.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        nombre_completo: $("#nombre-completo").val().trim(),
                        correo: $("#correo").val().trim(),
                        telefono: $("#telefono").val().trim()
                    },
                    success: function (respuesta) {
                        if (respuesta.status) {
                            formulario.reset();
                            const modal = bootstrap.Modal.getInstance(
                                document.getElementById("modal-registrar-cliente")
                            );
                            if (modal) {
                                modal.hide();
                            }
                            mostrarAlerta("success", respuesta.mensaje);
                            listadoClientes();
                        } else {
                            $("#error-registrar").text(respuesta.mensaje || "No se pudo registrar el cliente.").show();
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 401) {
                            window.location.href = "../login.html";
                            return;
                        }
                        $("#error-registrar").text("Error al comunicarse con el servidor.").show();
                    },
                    complete: function () {
                        boton.prop("disabled", false);
                    }
                });
            });

            // Abrir modal de edición
            $("#cuerpo-tabla").on("click", '[data-accion="editar"]', function () {
                const id = $(this).attr("data-id");
                const cliente = clientesPorId[id];

                if (!cliente) {
                    mostrarAlerta("danger", "No se encontraron los datos del cliente seleccionado.");
                    return;
                }

                $("#error-editar").hide().text("");
                $("#editar-id").val(cliente.Id);
                $("#editar-nombre-completo").val(cliente.NombreCompleto);
                $("#editar-correo").val(cliente.Correo);
                $("#editar-telefono").val(cliente.Telefono);

                const modal = bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("modal-editar-cliente")
                );
                modal.show();
            });

            // Guardar edición
            $("#formulario-editar-cliente").on("submit", function (event) {
                event.preventDefault();
                const formulario = this;

                if (!formulario.checkValidity()) {
                    formulario.reportValidity();
                    return;
                }

                const boton = $("#btn-actualizar");
                $("#error-editar").hide().text("");
                boton.prop("disabled", true);

                $.ajax({
                    url: "../api/clientes/EditarClientes.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: $("#editar-id").val(),
                        nombre_completo: $("#editar-nombre-completo").val().trim(),
                        correo: $("#editar-correo").val().trim(),
                        telefono: $("#editar-telefono").val().trim()
                    },
                    success: function (respuesta) {
                        if (respuesta.status) {
                            const modal = bootstrap.Modal.getInstance(
                                document.getElementById("modal-editar-cliente")
                            );
                            if (modal) {
                                modal.hide();
                            }
                            formulario.reset();
                            mostrarAlerta("success", respuesta.mensaje);
                            listadoClientes();
                        } else {
                            $("#error-editar").text(respuesta.mensaje || "No se pudo actualizar el cliente.").show();
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 401) {
                            window.location.href = "../login.html";
                            return;
                        }
                        $("#error-editar").text("Error al comunicarse con el servidor.").show();
                    },
                    complete: function () {
                        boton.prop("disabled", false);
                    }
                });
            });

            // Abrir modal de confirmación para desactivar
            $("#cuerpo-tabla").on("click", '[data-accion="desactivar"]', function () {
                const id = $(this).attr("data-id");
                const cliente = clientesPorId[id];

                if (!cliente) {
                    mostrarAlerta("danger", "No se pudo identificar el cliente.");
                    return;
                }

                idDesactivar = cliente.Id;
                $("#nombre-cliente-desactivar").text(cliente.NombreCompleto);

                const modal = bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("modal-desactivar-cliente")
                );
                modal.show();
            });

            // Confirmar desactivación
            $("#btn-confirmar-desactivar").on("click", function () {
                if (!idDesactivar) {
                    return;
                }

                const boton = $(this);
                boton.prop("disabled", true);

                $.ajax({
                    url: "../api/clientes/CambiarEstadoCliente.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: idDesactivar,
                        estado: "Inactivo"
                    },
                    success: function (respuesta) {
                        const modal = bootstrap.Modal.getInstance(
                            document.getElementById("modal-desactivar-cliente")
                        );
                        if (modal) {
                            modal.hide();
                        }

                        if (respuesta.status) {
                            mostrarAlerta("success", respuesta.mensaje);
                            listadoClientes();
                        } else {
                            mostrarAlerta("danger", respuesta.mensaje || "No se pudo desactivar el cliente.");
                        }
                    },
                    error: function (xhr) {
                        manejarErrorAjax(xhr, "Error al desactivar el cliente.");
                    },
                    complete: function () {
                        boton.prop("disabled", false);
                    }
                });
            });

            // Reactivar cliente
            $("#cuerpo-tabla").on("click", '[data-accion="reactivar"]', function () {
                const id = $(this).attr("data-id");
                const boton = $(this);
                boton.prop("disabled", true);

                $.ajax({
                    url: "../api/clientes/CambiarEstadoCliente.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: id,
                        estado: "Activo"
                    },
                    success: function (respuesta) {
                        if (respuesta.status) {
                            mostrarAlerta("success", respuesta.mensaje);
                            listadoClientes();
                        } else {
                            mostrarAlerta("danger", respuesta.mensaje || "No se pudo reactivar el cliente.");
                        }
                    },
                    error: function (xhr) {
                        manejarErrorAjax(xhr, "Error al reactivar el cliente.");
                    },
                    complete: function () {
                        boton.prop("disabled", false);
                    }
                });
            });

            // Limpiar estados al cerrar modales
            $("#modal-registrar-cliente").on("hidden.bs.modal", function () {
                $("#formulario-registrar-cliente")[0].reset();
                $("#error-registrar").hide().text("");
            });

            $("#modal-editar-cliente").on("hidden.bs.modal", function () {
                $("#error-editar").hide().text("");
            });

            $("#modal-desactivar-cliente").on("hidden.bs.modal", function () {
                idDesactivar = null;
                $("#nombre-cliente-desactivar").text("");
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