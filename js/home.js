// ==========================================================================
// LOGICA DE LA PAGINA PRINCIPAL (HOME)
// ==========================================================================

// 1. Saludo con el nombre de usuario guardado en la sesion al hacer login
const usuarioGuardado = sessionStorage.getItem("usuario");

if (usuarioGuardado) {
    document.getElementById("saludo").textContent = "Bienvenido, " + usuarioGuardado;
}

// 2. Datos del perfil de usuario
// (En modulos futuros estos datos vendran de un backend/base de datos)
const datosUsuario = {
    nombre: "Sergio Galindo",
    correo: "sj.galindo21@infop.uas.edu.mx",
    telefono: "6677550910",
    ciudad: "Culiacan, Sinaloa"
};

// 3. Colocar los datos del usuario en la interfaz (UI)
document.getElementById("perfil-nombre").textContent = datosUsuario.nombre;
document.getElementById("perfil-correo").textContent = datosUsuario.correo;
document.getElementById("perfil-telefono").textContent = datosUsuario.telefono;
document.getElementById("perfil-ciudad").textContent = datosUsuario.ciudad;