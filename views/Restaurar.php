<?php

/**
 * Recuperación de Contraseña - NutriVida
 * Permite solicitar un enlace de restablecimiento de contraseña vía email.
 */
include '../config/conexion.php';
$conn = obtenerConexion();

?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>NutriVida - Recuperar contraseña</title>

  <link rel="stylesheet" href="../public/css/Login.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="recuperar-pass-body">

  <!-- ==========================================
        FORMULARIO DE RECUPERACIÓN
  ========================================== -->
  <a href="Index.html" class="btn-volver-inicio" style="font-family: texto, serif;">⬅ Volver al inicio</a>

  <div class="container" style="max-width:560px; height:auto; padding:36px;">
    <div class="form-box login"
      style="position:relative; width:100%; box-shadow:none; background:transparent; padding:0;">
      <form id="recoverForm" autocomplete="email" style="width:100%; max-width:420px; margin:0 auto;">
        <h1 style="font-family: titulo,serif;">Recuperar contraseña</h1>

        <div class="input-box" style="margin-top:18px;">
          <input id="recover-email" name="email" type="email" placeholder="Correo electrónico" required />
          <i class='bx bxs-envelope'></i>
        </div>

        <p id="recover-msg" role="status" aria-live="polite" style="display:none; margin:8px 0 12px; color:#4b9e25;">
          Enlace enviado.</p>

        <button class="btn" style="font-family: texto, serif;" type="submit">Enviar enlace de recuperación</button>

        <p style="text-align:center; margin-top:12px; font-family: texto, serif;">¿Recordaste tu contraseña? <a
            href="Login.php">Inicia sesión</a></p>
      </form>
    </div>
  </div>

  <!-- JS externo -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../public/js/nutrivida-alerts.js"></script>
  <script src="../public/js/restaurar.js"></script>
  <?php $conn->close(); ?>
</body>

</html>