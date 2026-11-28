// ==========================================================================
// LOGICA DEL CATALOGO DE PRODUCTOS (CRUD EN LOCALSTORAGE + TECLA ENTER)
// ==========================================================================

let productos = JSON.parse(localStorage.getItem("productos")) || [];
let indiceEdicion = -1;

// Referencias a los elementos del DOM
const seccionFormulario = document.getElementById("seccion-formulario");
const formularioProducto = document.getElementById("formulario-producto");
const cuerpoTabla = document.getElementById("cuerpo-tabla");
const mensajeVacio = document.getElementById("mensaje-vacio");
const tituloFormulario = document.getElementById("titulo-formulario");
const btnGuardar = document.getElementById("btn-guardar");
const btnMostrarFormulario = document.getElementById("btn-mostrar-formulario");
const btnCancelar = document.getElementById("btn-cancelar");

// Mostrar formulario para registrar nuevo producto
function mostrarFormulario() {
    if (!formularioProducto || !seccionFormulario) return;

    formularioProducto.reset();
    indiceEdicion = -1;

    if (tituloFormulario) tituloFormulario.textContent = "Registrar Producto";
    if (btnGuardar) btnGuardar.textContent = "Guardar";

    seccionFormulario.hidden = false;
    seccionFormulario.style.display = "block";
}

// Cancelar y ocultar formulario
function cancelarFormulario() {
    if (!formularioProducto || !seccionFormulario) return;

    formularioProducto.reset();
    indiceEdicion = -1;

    seccionFormulario.hidden = true;
    seccionFormulario.style.display = "none";
}

// Guardar o actualizar producto
function guardarProducto() {
    if (!formularioProducto) return;

    // Respeta validacion nativa HTML5 (required, min, step, etc.)
    if (!formularioProducto.reportValidity()) {
        return;
    }

    const precioUnitario = parseFloat(document.getElementById("precio-unitario").value);
    const cantidad = parseInt(document.getElementById("cantidad").value, 10);
    const precioVenta = parseFloat(document.getElementById("precio-venta").value);

    const nuevoProducto = {
        nombre: document.getElementById("nombre").value.trim(),
        marca: document.getElementById("marca").value.trim(),
        precioUnitario: Number.isNaN(precioUnitario) ? 0 : precioUnitario,
        cantidad: Number.isNaN(cantidad) ? 0 : cantidad,
        precioVenta: Number.isNaN(precioVenta) ? 0 : precioVenta,
        fechaAlta: document.getElementById("fecha-alta").value
    };

    if (indiceEdicion === -1) {
        productos.push(nuevoProducto);
    } else {
        productos[indiceEdicion] = nuevoProducto;
    }

    localStorage.setItem("productos", JSON.stringify(productos));
    dibujarTabla();
    cancelarFormulario();
}

// Dibujar filas en la tabla
function dibujarTabla() {
    if (!cuerpoTabla) return;

    cuerpoTabla.innerHTML = "";

    if (productos.length === 0) {
        if (mensajeVacio) mensajeVacio.hidden = false;
        return;
    }

    if (mensajeVacio) mensajeVacio.hidden = true;

    productos.forEach(function (producto, indice) {
        const ganancia = producto.precioVenta - producto.precioUnitario;

        const fila = document.createElement("tr");
        fila.innerHTML = `
            <td>${producto.nombre}</td>
            <td>${producto.marca}</td>
            <td>$${Number(producto.precioUnitario).toFixed(2)}</td>
            <td>${producto.cantidad}</td>
            <td>$${Number(producto.precioVenta).toFixed(2)}</td>
            <td>${producto.fechaAlta}</td>
            <td>$${Number(ganancia).toFixed(2)}</td>
            <td>
                <button type="button" class="btn btn-sm btn-warning" data-accion="editar" data-indice="${indice}">Editar</button>
                <button type="button" class="btn btn-sm btn-danger" data-accion="eliminar" data-indice="${indice}">Eliminar</button>
            </td>
        `;
        cuerpoTabla.appendChild(fila);
    });
}

// Eliminar producto por indice
function eliminarProducto(indice) {
    if (Number.isNaN(indice) || indice < 0 || indice >= productos.length) return;

    productos.splice(indice, 1);
    localStorage.setItem("productos", JSON.stringify(productos));
    dibujarTabla();
}

// Cargar producto existente en el formulario para editar
function editarProducto(indice) {
    if (Number.isNaN(indice) || indice < 0 || indice >= productos.length) return;

    indiceEdicion = indice;
    const producto = productos[indice];

    document.getElementById("nombre").value = producto.nombre;
    document.getElementById("marca").value = producto.marca;
    document.getElementById("precio-unitario").value = producto.precioUnitario;
    document.getElementById("cantidad").value = producto.cantidad;
    document.getElementById("precio-venta").value = producto.precioVenta;
    document.getElementById("fecha-alta").value = producto.fechaAlta;

    if (tituloFormulario) tituloFormulario.textContent = "Editar Producto";
    if (btnGuardar) btnGuardar.textContent = "Actualizar";

    if (seccionFormulario) {
        seccionFormulario.hidden = false;
        seccionFormulario.style.display = "block";
    }
}

// Eventos principales
if (btnMostrarFormulario) {
    btnMostrarFormulario.addEventListener("click", mostrarFormulario);
}

if (btnCancelar) {
    btnCancelar.addEventListener("click", cancelarFormulario);
}

if (formularioProducto) {
    formularioProducto.addEventListener("submit", function (evento) {
        evento.preventDefault();
        guardarProducto();
    });

    // Evento al presionar Enter en cualquiera de las cajas del formulario
    formularioProducto.addEventListener("keydown", function (evento) {
        const esInput = evento.target && evento.target.tagName === "INPUT";
        if (esInput && evento.key === "Enter" && !evento.repeat) {
            evento.preventDefault();
            guardarProducto();
        }
    });
}

if (cuerpoTabla) {
    cuerpoTabla.addEventListener("click", function (evento) {
        const boton = evento.target.closest("button[data-accion]");
        if (!boton) return;

        const accion = boton.dataset.accion;
        const indice = parseInt(boton.dataset.indice, 10);

        if (accion === "eliminar") {
            eliminarProducto(indice);
        } else if (accion === "editar") {
            editarProducto(indice);
        }
    });
}

// Renderizado inicial al cargar la pagina
dibujarTabla();