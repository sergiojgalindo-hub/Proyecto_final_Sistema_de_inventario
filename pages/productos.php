<?php
    error_reporting(E_ERROR | E_PARSE);
    session_start();

if($_SESSION['autenticado']){

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogo de Productos - Proyecto Desarrollo Web</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css" />
    <!-- Font Awesome Free CSS -->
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
        }

        main {
            flex: 1;
        }

    </style>
</head>


<body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">Sistemas</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="../index.php">Home</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="#">Link</a>
            </li>
            <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Opciones
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Action</a></li>
                <li><a class="dropdown-item" href="#">Another action</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="./pages/productos/ListadoProductos.php">Productos</a></li>
            </ul>
            </li>
            <li class="nav-item">
            <a class="nav-link disabled" aria-disabled="true">Disabled</a>
            </li>
        </ul>
        <div class="d-flex ms-auto">
            <a href="../api/logout.php" class="btn btn-outline-danger">
                <i class="bi bi-box-arrow-right"></i> Cerrar sesión
            </a>
        </div>
        </div>
    </div>
    </nav>


    <main>

        <!-- Cabecera -->
        <div class="container mt-3">
            <div class="row">
                <div class="col-6">
                    <h2>Catalogo de Productos</h2>
                </div>
                <div class="col-6">
                    <div class="float-end">
                        <button type="button" 
                                id="btn-mostrar-formulario" 
                                class="btn btn-outline-primary" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modal-registrar-producto">
                                    Registrar Producto
                        </button>
                    </div>
                    <span class="clearfix"></span>
                </div>
            </div>
        </div>


        <div class="container">
            <div class="row">
                <div class="col-12">

                    <table class="table table-hover table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Marca</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad</th>
                            <th>Precio de Venta</th>
                            <th>Fecha de Alta</th>
                            <th>Cantidad de Ganancia</th>
                            <th width="8%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="cuerpo-tabla">
                        
                    </tbody>
                    </table>

                </div>
            </div>
        </div>
        
    </main>



    <!--MODAL DE PRODUCTOS-->
    <div class="modal fade" tabindex="-1" id="modal-registrar-producto">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formulario-producto">
                    <div class="mb-3">
                        <label for="nombre">Nombre:</label><br>
                        <input type="text" id="nombre" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="marca">Marca:</label><br>
                        <input type="text" id="marca" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="precio-unitario">Precio Unitario:</label><br>
                        <input type="number" id="precio-unitario" step="0.01" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="cantidad">Cantidad:</label><br>
                        <input type="number" id="cantidad" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="precio-venta">Precio de Venta:</label><br>
                        <input type="number" id="precio-venta" step="0.01" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="fecha-alta">Fecha de Alta:</label><br>
                        <input type="date" id="fecha-alta" required class="form-control">
                    </div>            
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btn-cancelar">Salir</button>
                <button type="button" class="btn btn-primary" id="btn-guardar">Guardar producto</button>
            </div>
            </div>
        </div>
    </div>



    <!-- MODAL EDITAR PRODUCTO -->
    <div class="modal fade" tabindex="-1" id="modal-editar-producto">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Editar producto</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="formulario-editar-producto">

                        <div class="mb-3">
                            <label>Nombre:</label>
                            <input type="text" id="editar-nombre"
                                required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Marca:</label>
                            <input type="text" id="editar-marca"
                                required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Precio Unitario:</label>
                            <input type="number" id="editar-precio-unitario"
                                step="0.01" min="0" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Cantidad:</label>
                            <input type="number" id="editar-cantidad"
                                min="0" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Precio de Venta:</label>
                            <input type="number" id="editar-precio-venta"
                                step="0.01" min="0" required class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Fecha de Alta:</label>
                            <input type="date" id="editar-fecha-alta"
                                required class="form-control">
                        </div>

                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="button" class="btn btn-primary"
                        id="btn-actualizar">
                        Actualizar producto
                    </button>
                </div>

            </div>
        </div>
    </div>

<!-- MODAL ELIMINAR PRODUCTO -->
<div class="modal fade" tabindex="-1" id="modal-eliminar-producto">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Eliminar producto</h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <h5>¿Está seguro de que desea eliminar este producto?</h5>

                <p class="mt-3">
                    Producto:
                    <strong id="nombre-producto-eliminar"></strong>
                </p>

                <p class="text-danger">
                    Esta acción no se puede deshacer.
                </p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Salir
                </button>

                <button type="button" class="btn btn-danger"
                    id="btn-confirmar-eliminar">
                    Confirmar eliminación
                </button>
            </div>

        </div>
    </div>
</div>

    <footer class="bg-dark text-white py-3 mt-auto">
        <div class="container-fluid">
            <div class="row align-items-center text-center">
                <div class="col-md-6 text-md-start">
                    <span class="fw-semibold">Usuario: <?=$_SESSION['nombreUsuario']?></span>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="text-white-50">
                    </small>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="../js/jquery-4.1.0.min.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>
    <!--<script src="../js/productos.js"></script>-->
    <script>
        $(document).ready(function(){


        listadoProductos();

        
        function listadoProductos(){
            $.ajax({
                url: '../api/productos/ListadoProductos.php',
                type: 'GET',
                dataType: 'json',
                success: function (respuesta) {

                     if (respuesta.status) {

                        console.log(respuesta);

                        $("#cuerpo-tabla").empty();
                        
                        $.each(respuesta.productos, function (indice, producto) {

                            let ganancia = producto.precio_venta - producto.precio_unitario;

                            let fila = `
                                <tr>
                                    <td>${producto.Nombre}</td>
                                    <td>${producto.Marca}</td>
                                    <td>$${producto.PrecioUnitario}</td>
                                    <td>${producto.Cantidad}</td>
                                    <td>$${producto.PrecioVenta}</td>
                                    <td>${producto.FechaAlta}</td>
                                    <td>$${producto.CantidadGanancia}</td>
                                    <td>
                                        <button type="button"
                                            data-accion="editar"
                                            data-id="${producto.id}"
                                            class="btn btn-outline-warning">
                                            <i class="fa-solid fa-pencil"></i>
                                        </button>

                                        <button type="button"
                                            data-accion="eliminar"
                                            data-id="${producto.id}"
                                            class="btn btn-outline-danger">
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
                    console.error('Error en AJAX:', error);
                }
            });
        }



        
    $("#btn-guardar").on("click", function () {

        const formulario = $("#formulario-producto")[0];

        // Validar campos obligatorios
        if (!formulario.checkValidity()) {
            formulario.reportValidity();
            return;
        }

        // Obtener valores del formulario
        let nombre = $("#nombre").val();
        let marca = $("#marca").val();
        let precioUnitario = parseFloat($("#precio-unitario").val());
        let cantidad = parseInt($("#cantidad").val());
        let precioVenta = parseFloat($("#precio-venta").val());
        let fechaAlta = $("#fecha-alta").val();

        // Enviar datos mediante AJAX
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

                    // Calcular ganancia por unidad
                    let ganancia = precioVenta - precioUnitario;

                    // Formatear precios
                    let formatoPrecio = function (precio) {
                        return "$" + precio.toLocaleString("en-US", {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                    };

                    // Crear nueva fila
                    let fila = $("<tr>");

                    fila.append($("<td>").text(nombre));
                    fila.append($("<td>").text(marca));
                    fila.append($("<td>").text(formatoPrecio(precioUnitario)));
                    fila.append($("<td>").text(cantidad));
                    fila.append($("<td>").text(formatoPrecio(precioVenta)));
                    fila.append($("<td>").text(fechaAlta));
                    fila.append($("<td>").text(formatoPrecio(ganancia)));

                    // Botones de acciones
                    let indice = $("#cuerpo-tabla tr").length;

                    let acciones = $("<td>");

                    let btnEditar = $("<button>", {
                        type: "button",
                        class: "btn btn-outline-warning me-1",
                        "data-accion": "editar",
                        "data-indice": indice
                    }).html('<i class="fa-solid fa-pencil"></i>');

                    let btnEliminar = $("<button>", {
                        type: "button",
                        class: "btn btn-outline-danger",
                        "data-accion": "eliminar",
                        "data-indice": indice,
                        "data-bs-toggle": "modal",
                        "data-bs-target": "#modal-eliminar-producto"
                    }).html('<i class="fa-regular fa-trash-can"></i>');

                    acciones.append(btnEditar, btnEliminar);
                    fila.append(acciones);

                    // Agregar producto a la tabla
                    $("#cuerpo-tabla").append(fila);

                    // Limpiar formulario
                    formulario.reset();

                    // Cerrar modal
                    let modal = bootstrap.Modal.getInstance(
                        document.getElementById("modal-registrar-producto")
                    );

                    if (modal) {
                        modal.hide();
                    }

                    alert(respuesta.mensaje);

                } else {
                    alert(respuesta.mensaje);
                }
            },

            error: function (xhr, status, error) {
                console.error("Error AJAX:", error);
                console.error(xhr.responseText);
                alert("Error al comunicarse con el servidor.");
            }
        });

    });



        // VARIABLE PARA IDENTIFICAR LA FILA QUE SE EDITARÁ
        let filaEditar = null;

        // ABRIR MODAL Y CARGAR LOS DATOS DEL PRODUCTO
        $("#cuerpo-tabla").on("click", '[data-accion="editar"]', function () {

            // Obtener la fila seleccionada
            filaEditar = $(this).closest("tr");

            // Obtener los valores de las columnas
            let nombre = filaEditar.find("td:eq(0)").text();
            let marca = filaEditar.find("td:eq(1)").text();
            let precioUnitario = filaEditar.find("td:eq(2)").text();
            let cantidad = filaEditar.find("td:eq(3)").text();
            let precioVenta = filaEditar.find("td:eq(4)").text();
            let fechaAlta = filaEditar.find("td:eq(5)").text();

            // Quitar formato de moneda
            precioUnitario = precioUnitario.replace(/[$,]/g, "");
            precioVenta = precioVenta.replace(/[$,]/g, "");

            // Cargar datos en el formulario
            $("#editar-nombre").val(nombre);
            $("#editar-marca").val(marca);
            $("#editar-precio-unitario").val(precioUnitario);
            $("#editar-cantidad").val(cantidad);
            $("#editar-precio-venta").val(precioVenta);
            $("#editar-fecha-alta").val(fechaAlta);

            // Mostrar modal
            let modal = new bootstrap.Modal(
                document.getElementById("modal-editar-producto")
            );

            modal.show();

        });


        // ACTUALIZAR PRODUCTO
        $("#btn-actualizar").on("click", function () {

            let formulario = $("#formulario-editar-producto")[0];

            // Validar formulario
            if (!formulario.checkValidity()) {
                formulario.reportValidity();
                return;
            }

            // Obtener nuevos valores
            let nombre = $("#editar-nombre").val();
            let marca = $("#editar-marca").val();
            let precioUnitario = parseFloat(
                $("#editar-precio-unitario").val()
            );
            let cantidad = parseInt($("#editar-cantidad").val());
            let precioVenta = parseFloat(
                $("#editar-precio-venta").val()
            );
            let fechaAlta = $("#editar-fecha-alta").val();

            // Calcular ganancia por unidad
            let ganancia = precioVenta - precioUnitario;

            // Formato de moneda
            function formatoPrecio(precio) {
                return "$" + precio.toLocaleString("en-US", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            // Actualizar columnas de la fila seleccionada
            filaEditar.find("td:eq(0)").text(nombre);
            filaEditar.find("td:eq(1)").text(marca);
            filaEditar.find("td:eq(2)").text(formatoPrecio(precioUnitario));
            filaEditar.find("td:eq(3)").text(cantidad);
            filaEditar.find("td:eq(4)").text(formatoPrecio(precioVenta));
            filaEditar.find("td:eq(5)").text(fechaAlta);
            filaEditar.find("td:eq(6)").text(formatoPrecio(ganancia));

            // Cerrar modal
            bootstrap.Modal.getInstance(
                document.getElementById("modal-editar-producto")
            ).hide();

            // Limpiar formulario
            formulario.reset();

            // Liberar fila seleccionada
            filaEditar = null;

        });


    
// VARIABLE PARA IDENTIFICAR EL PRODUCTO A ELIMINAR
let filaEliminar = null;


// SELECCIONAR PRODUCTO PARA ELIMINAR
$("#cuerpo-tabla").on("click", '[data-accion="eliminar"]', function () {

    // Obtener la fila seleccionada
    filaEliminar = $(this).closest("tr");

    // Obtener el nombre del producto
    let nombreProducto = filaEliminar.find("td:eq(0)").text();

    // Mostrar nombre en el modal
    $("#nombre-producto-eliminar").text(nombreProducto);

});


// CONFIRMAR ELIMINACIÓN
$("#btn-confirmar-eliminar").on("click", function () {

    if (filaEliminar !== null && filaEliminar.length > 0) {

        // Eliminar la fila seleccionada
        filaEliminar.remove();

        // Limpiar variables y texto
        filaEliminar = null;
        $("#nombre-producto-eliminar").text("");

        // Cerrar modal
        bootstrap.Modal.getInstance(
            document.getElementById("modal-eliminar-producto")
        ).hide();

    }

});


// LIMPIAR AL CERRAR EL MODAL SIN CONFIRMAR
$("#modal-eliminar-producto").on("hidden.bs.modal", function () {

    filaEliminar = null;
    $("#nombre-producto-eliminar").text("");

});



            $("#btn-cerrar-sesion").on("click",function(){
                if(confirm("Desea cerrar sesión?")){
                    window.location.href="../login.html";
                }//
            });
        });
    </script>
</body>

</html>

<?php

    }else
    {
        header('Location: ../login.html');
        exit;
    }

?>