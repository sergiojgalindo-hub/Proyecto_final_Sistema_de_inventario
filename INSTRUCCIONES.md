# Proyecto Final del Diplomado — Vivero del Jardín Botánico
**Sistema de Inventario y Tienda de Regalos (Productos, Clientes y Usuarios)**  
**Autores:** Sergio Jesus Galindo Meléndrez & Jocelyn Guadalupe Higuera Medina  
**Tecnologías:** PHP, MySQL (PDO con consultas preparadas), Bootstrap 5, jQuery/AJAX, Font Awesome

---

## 1. Descripción general y proceso de desarrollo

El proyecto amplía el sistema web desarrollado durante el diplomado adaptándolo a la operación de **Vivero del Jardín Botánico** (vivero y tienda de regalos), conservando el **Catálogo de Productos** e integrando los módulos de **Catálogo de Clientes** y **Catálogo de Usuarios** con seguridad basada en sesiones, contraseñas cifradas y control de acceso por roles.

### Etapas implementadas
1. **Base de datos (`proyecto_final.sql`):**
   - Creación de la base de datos `tienda` (`utf8mb4`).
   - Conservación de la tabla `productos` precargada con artículos de vivero y tienda de regalos.
   - Creación de la tabla `clientes` con `Id` autoincremental, `NombreCompleto`, `Correo`, `Telefono` (`VARCHAR`), `FechaAlta` automática (`CURRENT_TIMESTAMP`) y `Estado` (`Activo` / `Inactivo`, valor inicial `Activo`).
   - Actualización de la tabla `usuarios` con `Correo` único (`UNIQUE`), `Password` de tipo `VARCHAR(255)` para almacenar hashes seguros de `password_hash()`, `Rol` (`Administrador` / `Usuario`), `FechaAlta` automática y `Estado` (`Activo` / `Inactivo`).
2. **Autenticación segura y sesiones (`api/valida-usuario.php` y `login.html`):**
   - Migración del inicio de sesión a consultas preparadas con PDO.
   - Validación en servidor de campos obligatorios y formato de correo electrónico.
   - Verificación de contraseña mediante `password_verify()` y acceso restringido exclusivamente a cuentas con estado `Activo`.
   - Almacenamiento en `$_SESSION` de identificador, nombre, correo y rol del usuario autenticado.
3. **Interfaz unificada y navegación por rol (`index.php` y `pages/productos.php`):**
   - Identidad visual de *Vivero del Jardín Botánico* y barra de navegación con acceso a **Inicio**, **Productos**, **Clientes** y **Usuarios**.
   - La opción **Usuarios** se renderiza únicamente para cuentas con rol `Administrador`.
4. **Catálogo de Clientes (`pages/clientes.php` y `api/clientes/`):**
   - Operaciones de listado, registro, edición, desactivación (baja lógica con modal de confirmación) y reactivación.
   - Validación de datos en PHP, consultas preparadas PDO y verificación de sesión en la vista y en todos los endpoints.
5. **Catálogo de Usuarios (`pages/usuarios.php` y `api/usuarios/`):**
   - Acceso protegido por sesión y rol `Administrador` tanto en la pantalla (redirección a `index.php`) como en todos los endpoints de la API (respuesta HTTP `403`).
   - Listado mostrando rol y estado; la contraseña y su hash quedan fuera del listado y del formulario de edición.
   - Control de correos duplicados con mensajes claros de error, modal dedicado para cambio de contraseña con `password_hash()`, y baja lógica/reactivación sin eliminar registros de MySQL.

---

## 2. Requisitos previos

- **XAMPP** (o entorno equivalente con Apache, PHP 8+ y MySQL/MariaDB).
- Navegador web moderno.

---

## 3. Instrucciones de instalación

1. **Ubicar el proyecto en el servidor local:**
   - Descomprime la carpeta del proyecto dentro del directorio raíz de Apache en XAMPP:
     `C:\xampp\htdocs\Proyecto_final_Sistema_de_inventario`
2. **Iniciar servicios:**
   - Abre el **Panel de Control de XAMPP** e inicia los módulos **Apache** y **MySQL**.
3. **Verificar la configuración de conexión a MySQL:**
   - Abre el archivo `config/conexion.php` y confirma que los parámetros coincidan con tu servidor local (por defecto en XAMPP):
     - **Host:** `localhost`
     - **Base de datos:** `tienda`
     - **Usuario:** `root`
     - **Contraseña:** *(vacía `""`)*
4. **Importar la base de datos (`proyecto_final.sql`):**
   - Abre phpMyAdmin en `http://localhost/phpmyadmin`.
   - Haz clic en la pestaña **Importar**.
   - Selecciona el archivo `proyecto_final.sql` ubicado en la raíz del proyecto.
   - Haz clic en **Importar** (o **Continuar**) al final de la página.
   - Verifica que se haya creado la base `tienda` con las tablas `productos`, `clientes` y `usuarios`.
5. **Acceder al sistema:**
   - Ingresa desde el navegador a:
     `http://localhost/Proyecto_final_Sistema_de_inventario/login.html`

---

## 4. Cuentas de prueba precargadas

| Rol | Nombre completo | Correo electrónico | Contraseña | Estado |
| :--- | :--- | :--- | :--- | :--- |
| **Administrador** | Sergio Galindo Meléndrez | `admin@jardin.com` | `Admin123*` | Activo |
| **Usuario** | Jocelyn Higuera Medina | `vendedor@jardin.com` | `Usuario123*` | Activo |

---

## 5. Guía de uso y comprobaciones para evaluación

1. **Inicio de sesión como Administrador:**
   - Accede con `admin@jardin.com` / `Admin123*`.
   - Verifica que en el menú superior aparezcan **Inicio**, **Productos**, **Clientes** y **Usuarios**, y que el pie de página muestre el nombre y rol de la sesión activa.
2. **Catálogo de Productos:**
   - Entra a **Productos** y confirma que los artículos del vivero se listan correctamente y las operaciones de alta, edición y eliminación siguen operativas.
3. **Catálogo de Clientes (alta, edición, desactivación y reactivación):**
   - Entra a **Clientes** y registra un cliente nuevo; verifica que la fecha de alta y el estado **Activo** se asignen automáticamente.
   - Edita los datos del cliente y guarda los cambios.
   - Haz clic en el botón rojo de desactivar, confirma en el modal y verifica que cambia a **Inactivo** conservando el registro en MySQL.
   - Haz clic en el botón verde para reactivarlo y verifica que vuelve a **Activo**.
4. **Catálogo de Usuarios (alta, cambio de contraseña, bloqueo por estado y correo duplicado):**
   - Entra a **Usuarios** e intenta registrar un correo existente (por ejemplo `vendedor@jardin.com`) para comprobar el mensaje de error por correo duplicado.
   - Registra una cuenta nueva activa (por ejemplo `prueba@jardin.com`), cierra sesión (o abre una ventana en incógnito) e inicia sesión con ella.
   - Desde la cuenta administradora, prueba el botón azul de **Cambiar contraseña** y luego desactiva la cuenta de prueba; confirma que el inicio de sesión rechaza el acceso mientras esté inactiva.
   - Reactiva la cuenta y confirma que recupera el acceso.
5. **Restricción de permisos para rol `Usuario`:**
   - Inicia sesión con `vendedor@jardin.com` / `Usuario123*`.
   - Comprueba que la opción **Usuarios** no aparece en el menú principal ni en los accesos rápidos.
   - Intenta acceder manualmente a `pages/usuarios.php` (redirige a `index.php`) y a `api/usuarios/ListadoUsuarios.php` (responde con acceso denegado HTTP `403`).

---

## 6. Estructura principal del proyecto

```text
Proyecto_final_Sistema_de_inventario/
├── api/
│   ├── clientes/
│   │   ├── AltaClientes.php
│   │   ├── CambiarEstadoCliente.php
│   │   ├── EditarClientes.php
│   │   └── ListadoClientes.php
│   ├── productos/
│   │   ├── AltaProductos.php
│   │   ├── EditarProductos.php
│   │   ├── EliminarProductos.php
│   │   └── ListadoProductos.php
│   ├── usuarios/
│   │   ├── AltaUsuarios.php
│   │   ├── CambiarEstadoUsuario.php
│   │   ├── CambiarPasswordUsuario.php
│   │   ├── EditarUsuarios.php
│   │   └── ListadoUsuarios.php
│   ├── logout.php
│   └── valida-usuario.php
├── config/
│   └── conexion.php
├── css/
├── img/
├── js/
├── pages/
│   ├── clientes.php
│   ├── productos.php
│   └── usuarios.php
├── index.php
├── login.html
├── proyecto_final.sql
└── INSTRUCCIONES.md