<?php
/**
 * modelo/mdlogin.php
 * 
 * Este archivo contiene las funciones de acceso a datos para la autenticación.
 * Su única responsabilidad es comunicarse con la base de datos (consultas SQL).
 * No debe contener HTML ni lógica de presentación.
 */

// Incluimos la conexión a la base de datos.
// Usamos __DIR__ para que la ruta sea absoluta y no dependa de dónde se ejecute el script.
require_once __DIR__ . '/../configuracion/conexion.php';

/**
 * Verifica si un usuario existe en la base de datos y si su contraseña es correcta.
 * 
 * @param string $documento El número de documento ingresado en el formulario.
 * @param string $password  La contraseña en texto plano ingresada en el formulario.
 * 
 * @return array|false Devuelve un arreglo con los datos del usuario si el login es exitoso,
 *                     o `false` si el usuario no existe o la contraseña es incorrecta.
 */
function verificarUsuario(string $documento, string $password) {
    // Hacemos global la variable $pdo para poder usarla dentro de esta función.
    global $pdo;

    try {
        // 1. Preparamos la consulta SQL con un marcador de posición (:documento).
        // Usar consultas preparadas es OBLIGATORIO para prevenir inyecciones SQL.
        $sql = "SELECT id, nombre, documento, password, rol FROM usuarios WHERE documento = :documento";
        $stmt = $pdo->prepare($sql);

        // 2. Ejecutamos la consulta pasando el valor real del documento.
        $stmt->execute(['documento' => $documento]);

        // 3. Obtenemos la primera fila como un arreglo asociativo.
        $usuario = $stmt->fetch();

        // 4. Si no se encontró ningún usuario, devolvemos false inmediatamente.
        if (!$usuario) {
            return false;
        }

        // 5. Verificamos la contraseña.
        // La contraseña en la BD está encriptada (hash), así que usamos password_verify.
        // Compara el texto plano ($password) con el hash ($usuario['password']).
        if (password_verify($password, $usuario['password'])) {
            return $usuario; // Login exitoso: devolvemos los datos del usuario.
        }

        // Si la contraseña no coincide, devolvemos false.
        return false;

    } catch (PDOException $e) {
        // Si hay un error en la consulta (ej. tabla no existe), lo registramos y devolvemos false.
        error_log("Error en verificarUsuario: " . $e->getMessage());
        return false;
    }
}

/**
 * Registra un nuevo usuario (aprendiz) en la base de datos.
 * 
 * @param string $nombre    El nombre completo del aprendiz.
 * @param string $documento El número de documento (debe ser único).
 * @param string $password  La contraseña en texto plano.
 * 
 * @return bool Devuelve `true` si el registro fue exitoso, `false` en caso contrario.
 */
function registrarUsuario(string $nombre, string $documento, string $password) {
    global $pdo;

    try {
        // 1. Encriptamos la contraseña antes de guardarla.
        // password_hash genera un hash seguro usando el algoritmo por defecto (bcrypt).
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // 2. Preparamos la consulta INSERT.
        // Asignamos el rol 'aprendiz' por defecto para los nuevos registros.
        $sql = "INSERT INTO usuarios (nombre, documento, password, rol) VALUES (:nombre, :documento, :password, 'aprendiz')";
        $stmt = $pdo->prepare($sql);

        // 3. Ejecutamos la consulta con los valores.
        return $stmt->execute([
            'nombre'    => $nombre,
            'documento' => $documento,
            'password'  => $hash
        ]);

    } catch (PDOException $e) {
        // Si el documento ya existe (violación de UNIQUE), o hay otro error, lo registramos.
        error_log("Error en registrarUsuario: " . $e->getMessage());
        return false;
    }
}
?>