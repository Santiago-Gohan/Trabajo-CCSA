<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador</title>
</head>
<body>
    <h1>Bienvenido Administrador: <?php echo $_SESSION['usuario']; ?></h1>
    <p>Aquí iría el panel de control para gestionar los almuerzos.</p>
    <a href="../controlador/ctrllogout.php">Cerrar Sesión</a>
</body>
</html>