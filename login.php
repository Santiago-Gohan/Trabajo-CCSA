<?php
session_start();
// Capturamos el error si es que existe y lo borramos
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ingresar · SENA</title>
  <link rel="stylesheet" href="../assets/styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <main class="login-card">  
    <header class="card-header">
      <div class="logo-badge"> 🚓</div>
      <div class="header-info">
        <h1>Almuerzos sena </h1>
        <p>CENTRO DE GESTIÓN AGROEMPRESARIAL DEL ORIENTE · VÉLEZ</p>
      </div>
    </header>

    <h2 class="form-title">INICIAR SESIÓN</h2>
    <p class="form-subtitle">Ingresa con tu usuario y tu PIN personal.</p>

    <!-- AQUÍ MOSTRAMOS EL ERROR SI FALLA EL LOGIN -->
    <?php if($error): ?>
        <div style="color: red; text-align: center; margin-bottom: 10px; font-weight: bold;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <!-- CAMBIAMOS EL ACTION PARA QUE APUNTE AL CONTROLADOR -->
    <form action="../controlador/ctrlogin.php" method="POST">
      <div class="form-group">
        <label for="usuario">USUARIO</label>
        <input type="text" id="usuario" name="usuario" placeholder="Ej. admin" required autocomplete="username">
      </div>

      <div class="form-group">
        <label for="pin">PIN</label>
        <input type="password" id="pin" name="pin" inputmode="numeric" maxlength="6" placeholder="••••" required autocomplete="current-password">
      </div>

      <button type="submit" class="btn-submit">ENTRAR</button>
    </form>

    <footer class="card-footer">
      DATOS PERSONALES PROTEGIDOS · LEY 1581 DE 2012 NO OLVIDE SU CUCHARITA 🤺 <br>

     <div> <link rel="stylesheet" href="https://sena-almuerzos.nnking919.workers.dev/?cb=1795697348238#/"> <
    </footer>
  </main>
</body>
</html>