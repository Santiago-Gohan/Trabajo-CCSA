<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Cliente</title>
</head>
<body>
    <h1>Bienvenido Cliente: <?php echo $_SESSION['usuario']; ?></h1>
    <p>Aquí podrías reservar tu almuerzo.</p>
    <a href="../controlador/ctrllogout.php">Cerrar Sesión</a>
</body>
</html>