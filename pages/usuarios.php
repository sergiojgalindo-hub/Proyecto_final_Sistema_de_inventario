<?php
    error_reporting(E_ERROR | E_PARSE);
    session_start();

    if (empty($_SESSION['autenticado'])) {
        header('Location: ../login.html');
        exit;
    }

    $rolUsuario = $_SESSION['rol'] ?? 'Usuario';
    if ($rolUsuario !== 'Administrador') {
        header('Location: ../index.php');
        exit;
    }

    $nombreUsuario = $_SESSION['nombreUsuario'] ?? 'Usuario';
    $idUsuarioActual = (int)($_SESSION['idUsuario'] ?? 0);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Usuarios - Vivero del Jardín Botánico</title>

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
                        <a class="nav-link" href="clientes.php">
                            <i class="fa-solid fa-users me-1"></i> Clientes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="usuarios.php">
                            <i class="fa-solid fa-user-shield me-1"></i> Usuarios
                        </a>
                    </li>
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
                        <i class="fa-solid fa-user-shield me-2"></i>Catálogo de Usuarios
                    </h2>
                    <small class="text-muted">Administración de cuentas de acceso, roles y contraseñas del sistema</small>
                </div>

                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <button type="button"
                        id="btn-mostrar-formulario"
                        class="btn btn-botanico"
                        data-bs-toggle="modal"
                        data-bs-target="#modal-registrar-usuario">
                        <i class="fa-solid fa-user-plus me-1"></i> Registrar Usuario
                    </button>
                </div>
            </div>

            <!-- CONTENEDOR DE ALERTAS -->
            <div id="zona-alertas"></div>

            <!-- TABLA DE USUARIOS -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th width="6%">ID</th>
                                    <th>Nombre Completo</th>
                                    <th>Correo Electrónico</th>
                                    <th width="13%" class="text-center">Rol</th>
                                    <th>Fecha de Alta</th>
                                    <th width="10%" class="text-center">Estado</th>
                                    <th width="16%" class="text-center">Acciones</th>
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

    <!-- MODAL REGISTRAR USUARIO -->
    <div class="modal fade" tabindex="-1" id="modal-registrar-usuario">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formulario-registrar-usuario">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" style="color: #1b4332;">Registrar usuario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                        <div class="alert alert-danger py-2 small" id="error-registrar" style="display: none;"></div>

                        <div class="mb-3">
                            <label for="nombre-completo" class="form-label">Nombre completo:</label>
                            <input type="text" id="nombre-completo" maxlength="150" required class="form-control" placeholder="Ej. Laura Pérez Soto">
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo electrónico:</label>
                            <input type="email" id="correo" maxlength="120" required class="form-control" placeholder="usuario@jardin.com">
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña:</label>
                            <input type="password" id="password" minlength="6" required class="form-control" placeholder="Mínimo 6 caracteres">
                        </div>

                        <div class="mb-3">
                            <label for="rol" class="form-label">Rol:</label>
                            <select id="rol" required class="form-select">
                                <option value="Usuario">Usuario</option>
                                <option value="Administrador">Administrador</option>
                            </select>
                        </div>

                        <p class="text-muted small mb-0">
                            <i class="fa-solid fa-lock me-1"></i>La contraseña se almacena cifrada y la cuenta se crea automáticamente como <strong>Activo</strong>.
                        </p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-botanico" id="btn-guardar">Guardar usuario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDITAR USUARIO (SIN CONTRASEÑA) -->
    <div class="modal fade" tabindex="-1" id="modal-editar-usuario">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formulario-editar-usuario">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" style="color: #1b4332;">Editar usuario</h5>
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
                            <label for="editar-rol" class="form-label">Rol:</label>
                            <select id="editar-rol" required class="form-select">
                                <option value="Usuario">Usuario</option>
                                <option value="Administrador">Administrador</option>
                            </select>
                        </div>

                        <p class="text-muted small mb-0">
                            <i class="fa-solid fa-key me-1"></i>Para modificar la contraseña de esta cuenta, utiliza el botón de <strong>Cambiar contraseña</strong> en la tabla.
                        </p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-botanico" id="btn-actualizar">Actualizar usuario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL CAMBIAR CONTRASEÑA -->
    <div class="modal fade" tabindex="-1" id="modal-password-usuario">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formulario-password-usuario">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" style="color: #1b4332;">Cambiar contraseña</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                        <div class="alert alert-danger py-2 small" id="error-password" style="display: none;"></div>
                        <input type="hidden" id="password-id">

                        <p class="mb-3">
                            Cuenta: <strong id="nombre-usuario-password"></strong>
                        </p>

                        <div class="mb-3">
                            <label for="nueva-password" class="form-label">Nueva contraseña:</label>
                            <input type="password" id="nueva-password" minlength="6" required class="form-control" placeholder="Mínimo 6 caracteres">
                        </div>

                        <div class="mb-3">
                            <label for="confirmar-password" class="form-label">Confirmar nueva contraseña:</label>
                            <input type="password" id="confirmar-password" minlength="6" required class="form-control" placeholder="Repite la nueva contraseña">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-botanico" id="btn-guardar-password">Actualizar contraseña</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMAR DESACTIVACIÓN -->
    <div class="modal fade" tabindex="-1" id="modal-desactivar-usuario">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger fw-bold">Desactivar usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-2">¿Estás seguro de que deseas desactivar esta cuenta de usuario?</p>
                    <p class="mb-2">
                        Usuario: <strong id="nombre-usuario-desactivar"></strong>
                    </p>
                    <p class="text-muted small mb-0">
                        El registro se conservará en MySQL con estado <strong>Inactivo</strong> y la cuenta no podrá iniciar sesión hasta ser reactivada.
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
                    <span class="fw-semibold" id="footer-nombre-usuario">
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
            const idUsuarioActual = <?= $idUsuarioActual ?>;
            let usuariosPorId = {};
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
                if (xhr.status === 403) {
                    window.location.href = "../index.php";
                    return;
                }
                const mensaje = (xhr.responseJSON && xhr.responseJSON.mensaje)
                    ? xhr.responseJSON.mensaje
                    : mensajePorDefecto;
                mostrarAlerta("danger", mensaje);
            }

            function listadoUsuarios() {
                $.ajax({
                    url: "../api/usuarios/ListadoUsuarios.php",
                    type: "GET",
                    dataType: "json",
                    success: function (respuesta) {
                        if (respuesta.status) {
                            $("#cuerpo-tabla").empty();
                            usuariosPorId = {};

                            if (!respuesta.usuarios || respuesta.usuarios.length === 0) {
                                $("#cuerpo-tabla").append(`
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-3">
                                            No hay usuarios registrados.
                                        </td>
                                    </tr>
                                `);
                                return;
                            }

                            $.each(respuesta.usuarios, function (indice, usuario) {
                                usuariosPorId[usuario.Id] = usuario;

                                const esCuentaActual = parseInt(usuario.Id, 10) === idUsuarioActual;
                                const esActivo = usuario.Estado === "Activo";

                                const badgeRol = usuario.Rol === "Administrador"
                                    ? '<span class="badge text-bg-primary">Administrador</span>'
                                    : '<span class="badge text-bg-info text-dark">Usuario</span>';

                                const badgeEstado = esActivo
                                    ? '<span class="badge text-bg-success">Activo</span>'
                                    : '<span class="badge text-bg-secondary">Inactivo</span>';

                                const etiquetaPropia = esCuentaActual
                                    ? ' <span class="badge text-bg-light border text-muted">Sesión actual</span>'
                                    : "";

                                let botonEstado = "";
                                if (esActivo) {
                                    botonEstado = esCuentaActual
                                        ? `<button type="button"
                                                class="btn btn-outline-secondary btn-sm"
                                                disabled
                                                title="No puedes desactivar tu propia cuenta activa">
                                                <i class="fa-solid fa-user-slash"></i>
                                           </button>`
                                        : `<button type="button"
                                                data-accion="desactivar"
                                                data-id="${usuario.Id}"
                                                class="btn btn-outline-danger btn-sm"
                                                title="Desactivar usuario">
                                                <i class="fa-solid fa-user-slash"></i>
                                           </button>`;
                                } else {
                                    botonEstado = `<button type="button"
                                            data-accion="reactivar"
                                            data-id="${usuario.Id}"
                                            class="btn btn-outline-success btn-sm"
                                            title="Reactivar usuario">
                                            <i class="fa-solid fa-user-check"></i>
                                       </button>`;
                                }

                                const fila = `
                                    <tr data-id="${usuario.Id}">
                                        <td>${escaparHtml(usuario.Id)}</td>
                                        <td>${escaparHtml(usuario.NombreCompleto)}${etiquetaPropia}</td>
                                        <td>${escaparHtml(usuario.Correo)}</td>
                                        <td class="text-center">${badgeRol}</td>
                                        <td>${escaparHtml(usuario.FechaAlta)}</td>
                                        <td class="text-center">${badgeEstado}</td>
                                        <td class="text-center text-nowrap">
                                            <button type="button"
                                                data-accion="editar"
                                                data-id="${usuario.Id}"
                                                class="btn btn-outline-warning btn-sm me-1"
                                                title="Editar usuario">
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            <button type="button"
                                                data-accion="password"
                                                data-id="${usuario.Id}"
                                                class="btn btn-outline-primary btn-sm me-1"
                                                title="Cambiar contraseña">
                                                <i class="fa-solid fa-key"></i>
                                            </button>
                                            ${botonEstado}
                                        </td>
                                    </tr>
                                `;

                                $("#cuerpo-tabla").append(fila);
                            });
                        } else {
                            mostrarAlerta("danger", respuesta.mensaje || "No se pudo cargar el listado de usuarios.");
                        }
                    },
                    error: function (xhr) {
                        manejarErrorAjax(xhr, "Error al comunicarse con el servidor al consultar usuarios.");
                    }
                });
            }

            listadoUsuarios();

            // Registrar usuario
            $("#formulario-registrar-usuario").on("submit", function (event) {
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
                    url: "../api/usuarios/AltaUsuarios.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        nombre_completo: $("#nombre-completo").val().trim(),
                        correo: $("#correo").val().trim(),
                        password: $("#password").val(),
                        rol: $("#rol").val()
                    },
                    success: function (respuesta) {
                        if (respuesta.status) {
                            formulario.reset();
                            const modal = bootstrap.Modal.getInstance(
                                document.getElementById("modal-registrar-usuario")
                            );
                            if (modal) {
                                modal.hide();
                            }
                            mostrarAlerta("success", respuesta.mensaje);
                            listadoUsuarios();
                        } else {
                            $("#error-registrar").text(respuesta.mensaje || "No se pudo registrar el usuario.").show();
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 401) {
                            window.location.href = "../login.html";
                            return;
                        }
                        if (xhr.status === 403) {
                            window.location.href = "../index.php";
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
                const usuario = usuariosPorId[id];

                if (!usuario) {
                    mostrarAlerta("danger", "No se encontraron los datos del usuario seleccionado.");
                    return;
                }

                $("#error-editar").hide().text("");
                $("#editar-id").val(usuario.Id);
                $("#editar-nombre-completo").val(usuario.NombreCompleto);
                $("#editar-correo").val(usuario.Correo);
                $("#editar-rol").val(usuario.Rol);

                const modal = bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("modal-editar-usuario")
                );
                modal.show();
            });

            // Guardar edición
            $("#formulario-editar-usuario").on("submit", function (event) {
                event.preventDefault();
                const formulario = this;

                if (!formulario.checkValidity()) {
                    formulario.reportValidity();
                    return;
                }

                const boton = $("#btn-actualizar");
                const idEditado = parseInt($("#editar-id").val(), 10);
                const nuevoNombre = $("#editar-nombre-completo").val().trim();

                $("#error-editar").hide().text("");
                boton.prop("disabled", true);

                $.ajax({
                    url: "../api/usuarios/EditarUsuarios.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: idEditado,
                        nombre_completo: nuevoNombre,
                        correo: $("#editar-correo").val().trim(),
                        rol: $("#editar-rol").val()
                    },
                    success: function (respuesta) {
                        if (respuesta.status) {
                            const modal = bootstrap.Modal.getInstance(
                                document.getElementById("modal-editar-usuario")
                            );
                            if (modal) {
                                modal.hide();
                            }
                            if (idEditado === idUsuarioActual) {
                                $("#footer-nombre-usuario").text("Usuario: " + nuevoNombre);
                            }
                            formulario.reset();
                            mostrarAlerta("success", respuesta.mensaje);
                            listadoUsuarios();
                        } else {
                            $("#error-editar").text(respuesta.mensaje || "No se pudo actualizar el usuario.").show();
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 401) {
                            window.location.href = "../login.html";
                            return;
                        }
                        if (xhr.status === 403) {
                            window.location.href = "../index.php";
                            return;
                        }
                        $("#error-editar").text("Error al comunicarse con el servidor.").show();
                    },
                    complete: function () {
                        boton.prop("disabled", false);
                    }
                });
            });

            // Abrir modal de cambio de contraseña
            $("#cuerpo-tabla").on("click", '[data-accion="password"]', function () {
                const id = $(this).attr("data-id");
                const usuario = usuariosPorId[id];

                if (!usuario) {
                    mostrarAlerta("danger", "No se pudo identificar el usuario.");
                    return;
                }

                $("#error-password").hide().text("");
                $("#formulario-password-usuario")[0].reset();
                $("#password-id").val(usuario.Id);
                $("#nombre-usuario-password").text(usuario.NombreCompleto + " (" + usuario.Correo + ")");

                const modal = bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("modal-password-usuario")
                );
                modal.show();
            });

            // Guardar nueva contraseña
            $("#formulario-password-usuario").on("submit", function (event) {
                event.preventDefault();
                const formulario = this;

                if (!formulario.checkValidity()) {
                    formulario.reportValidity();
                    return;
                }

                const nuevaPassword = $("#nueva-password").val();
                const confirmarPassword = $("#confirmar-password").val();

                if (nuevaPassword !== confirmarPassword) {
                    $("#error-password").text("Las contraseñas no coinciden.").show();
                    return;
                }

                const boton = $("#btn-guardar-password");
                $("#error-password").hide().text("");
                boton.prop("disabled", true);

                $.ajax({
                    url: "../api/usuarios/CambiarPasswordUsuario.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: $("#password-id").val(),
                        password: nuevaPassword,
                        confirmar_password: confirmarPassword
                    },
                    success: function (respuesta) {
                        if (respuesta.status) {
                            const modal = bootstrap.Modal.getInstance(
                                document.getElementById("modal-password-usuario")
                            );
                            if (modal) {
                                modal.hide();
                            }
                            formulario.reset();
                            mostrarAlerta("success", respuesta.mensaje);
                        } else {
                            $("#error-password").text(respuesta.mensaje || "No se pudo actualizar la contraseña.").show();
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 401) {
                            window.location.href = "../login.html";
                            return;
                        }
                        if (xhr.status === 403) {
                            window.location.href = "../index.php";
                            return;
                        }
                        $("#error-password").text("Error al comunicarse con el servidor.").show();
                    },
                    complete: function () {
                        boton.prop("disabled", false);
                    }
                });
            });

            // Abrir modal de confirmación para desactivar
            $("#cuerpo-tabla").on("click", '[data-accion="desactivar"]', function () {
                const id = $(this).attr("data-id");
                const usuario = usuariosPorId[id];

                if (!usuario) {
                    mostrarAlerta("danger", "No se pudo identificar el usuario.");
                    return;
                }

                idDesactivar = usuario.Id;
                $("#nombre-usuario-desactivar").text(usuario.NombreCompleto + " (" + usuario.Correo + ")");

                const modal = bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("modal-desactivar-usuario")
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
                    url: "../api/usuarios/CambiarEstadoUsuario.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: idDesactivar,
                        estado: "Inactivo"
                    },
                    success: function (respuesta) {
                        const modal = bootstrap.Modal.getInstance(
                            document.getElementById("modal-desactivar-usuario")
                        );
                        if (modal) {
                            modal.hide();
                        }

                        if (respuesta.status) {
                            mostrarAlerta("success", respuesta.mensaje);
                            listadoUsuarios();
                        } else {
                            mostrarAlerta("danger", respuesta.mensaje || "No se pudo desactivar el usuario.");
                        }
                    },
                    error: function (xhr) {
                        manejarErrorAjax(xhr, "Error al desactivar el usuario.");
                    },
                    complete: function () {
                        boton.prop("disabled", false);
                    }
                });
            });

            // Reactivar usuario
            $("#cuerpo-tabla").on("click", '[data-accion="reactivar"]', function () {
                const id = $(this).attr("data-id");
                const boton = $(this);
                boton.prop("disabled", true);

                $.ajax({
                    url: "../api/usuarios/CambiarEstadoUsuario.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: id,
                        estado: "Activo"
                    },
                    success: function (respuesta) {
                        if (respuesta.status) {
                            mostrarAlerta("success", respuesta.mensaje);
                            listadoUsuarios();
                        } else {
                            mostrarAlerta("danger", respuesta.mensaje || "No se pudo reactivar el usuario.");
                        }
                    },
                    error: function (xhr) {
                        manejarErrorAjax(xhr, "Error al reactivar el usuario.");
                    },
                    complete: function () {
                        boton.prop("disabled", false);
                    }
                });
            });

            // Limpiar modales al cerrar
            $("#modal-registrar-usuario").on("hidden.bs.modal", function () {
                $("#formulario-registrar-usuario")[0].reset();
                $("#error-registrar").hide().text("");
            });

            $("#modal-editar-usuario").on("hidden.bs.modal", function () {
                $("#error-editar").hide().text("");
            });

            $("#modal-password-usuario").on("hidden.bs.modal", function () {
                $("#formulario-password-usuario")[0].reset();
                $("#error-password").hide().text("");
            });

            $("#modal-desactivar-usuario").on("hidden.bs.modal", function () {
                idDesactivar = null;
                $("#nombre-usuario-desactivar").text("");
            });
        });
    </script>

</body>
</html>