<?php
/**
 * controlador/ctrlogin.php
 * 
 * Este archivo actúa como intermediario entre la vista (formulario) y el modelo (base de datos).
 * Recibe los datos por POST, valida, llama a las funciones del modelo y redirige al usuario.
 */

// 1. Iniciamos la sesión.
// Es obligatorio para poder guardar los datos del usuario (id, rol) y usarlos en otras páginas.
session_start();

// 2. Incluimos el modelo para tener acceso a las funciones de autenticación.
require_once __DIR__ . '/../modelo/mdlogin.php';

// 3. Verificamos que la petición sea de tipo POST (es decir, que venga de un formulario).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 4. Identificamos qué acción se quiere realizar: 'login' o 'registro'.
    // Usaremos un campo oculto llamado 'action' en el formulario.
    $accion = $_POST['action'] ?? '';

    // ============================================================
    // FLUJO DE LOGIN
    // ============================================================
    if ($accion === 'login') {
        // Recibimos los datos y los limpiamos con trim() para quitar espacios en blanco.
        $documento = trim($_POST['documento'] ?? '');
        $password  = trim($_POST['password'] ?? '');

        // Validación básica en el servidor: que no estén vacíos.
        if (empty($documento) || empty($password)) {
            // Si están vacíos, redirigimos al login con un código de error.
            header('Location: ../vista/login.php?error=campos_vacios');
            exit();
        }

        // Llamamos a la función del modelo para verificar al usuario.
        $usuario = verificarUsuario($documento, $password);

        if ($usuario) {
            // LOGIN EXITOSO:
            // Guardamos los datos del usuario en la sesión para usarlos en otras páginas.
            $_SESSION['usuario_id']   = $usuario['id'];
            $_SESSION['usuario_rol']  = $usuario['rol'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];

            // Redirigimos según el rol.
            if ($usuario['rol'] === 'admin') {
                header('Location: ../vista/administrador.php');
            } else {
                header('Location: ../vista/cliente.php');
            }
            exit();

        } else {
            // LOGIN FALLIDO:
            // Redirigimos al login con un código de error para mostrar el mensaje.
            header('Location: ../vista/login.php?error=credenciales');
            exit();
        }
    }

    // ============================================================
    // FLUJO DE REGISTRO
    // ============================================================
    if ($accion === 'registro') {
        $nombre    = trim($_POST['nombre'] ?? '');
        $documento = trim($_POST['documento'] ?? '');
        $password  = trim($_POST['password'] ?? '');

        // Validación básica: todos los campos son obligatorios.
        if (empty($nombre) || empty($documento) || empty($password)) {
            header('Location: ../vista/login.php?error=campos_vacios');
            exit();
        }

        // Llamamos a la función del modelo para registrar al usuario.
        $registroExitoso = registrarUsuario($nombre, $documento, $password);

        if ($registroExitoso) {
            // REGISTRO EXITOSO:
            // Redirigimos al login con un mensaje de éxito.
            header('Location: ../vista/login.php?registro=exitoso');
            exit();
        } else {
            // REGISTRO FALLIDO (ej. el documento ya existe).
            header('Location: ../vista/login.php?error=registro_fallido');
            exit();
        }
    }
}

// Si alguien intenta acceder a este archivo sin enviar el formulario (GET), lo devolvemos al login.
header('Location: ../vista/login.php');
exit();
?>