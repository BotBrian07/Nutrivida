<?php
/**
 * Cambio de Contraseña - NutriVida
 * Formulario para establecer una nueva contraseña tras validación de token.
 */
if (!isset($_GET["token"])) {
  header("Location: recuperarcontraseña.php");
  exit();
}

$token = $_GET["token"];
include '../config/conexion.php';
$conn = obtenerConexion();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Nutrivida - Nueva contraseña</title>

  <link rel="stylesheet" href="../public/css/Login.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>
<body id="nueva-pass-body">

  <!-- ==========================================
        FORMULARIO DE NUEVA CONTRASEÑA
  ========================================== -->
  <a href="Index.php" class="btn-volver-inicio" style="font-family: texto, serif;">⬅ Volver al inicio</a>

  <div class="container" style="max-width:560px; height:auto; padding:36px;">
    <div class="form-box login" style="position:relative; width:100%; box-shadow:none; background:transparent; padding:0;">
      <form id="passwordForm" action="../app/controllers/guardar_password.php" method="POST" style="width:100%; max-width:420px; margin:0 auto;">
        <h1 style="font-family: titulo,serif;">Nueva contraseña</h1>

        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

        <div class="input-box">
          <input id="password" name="password" type="password" placeholder="Contraseña" required />
          <i class='bx bxs-lock-alt'></i>
          <i class='bx bx-hide' id="nv-toggle-password" style="cursor: pointer; position: absolute; right: 45px; top: 50%; transform: translateY(-50%); display: none; color: #666; font-size: 20px; transition: all 0.3s ease; opacity: 0;"></i>
        </div>

        <div id="requirements-box" style="margin:16px 0; padding:12px; background:#f8f9fa; border-radius:8px; display:none;">
          <p style="margin:0 0 8px 0; font-weight:600; font-size:0.9rem; color:#333;">Requisitos:</p>
          <div style="font-size:0.85rem; line-height:1.6; color:#333;">
            <div id="req-length" style="color:#dc3545;"><i class='bx bx-x' style="vertical-align:middle; margin-right:4px;"></i>Al menos 8 caracteres</div>
            <div id="req-uppercase" style="color:#dc3545;"><i class='bx bx-x' style="vertical-align:middle; margin-right:4px;"></i>Al menos 2 mayúsculas</div>
            <div id="req-numbers" style="color:#dc3545;"><i class='bx bx-x' style="vertical-align:middle; margin-right:4px;"></i>Al menos 4 números</div>
            <div id="req-symbols" style="color:#dc3545;"><i class='bx bx-x' style="vertical-align:middle; margin-right:4px;"></i>Al menos 1 símbolo</div>
          </div>
        </div>

        <p id="error-msg" role="status" aria-live="polite" style="display:none; margin:12px 0; color:#dc3545; font-size: 0.9rem; text-align: center;"></p>

        <button id="submitBtn" class="btn" style="font-family: texto, serif; margin-top: 8px;" type="submit" disabled>Guardar contraseña</button>

        <p style="text-align:center; margin-top:16px; font-family: texto, serif; font-size:0.95rem;">¿Recordaste tu contraseña? <a href="Login.php" style="color:#7494ec; text-decoration:none; font-weight:600;">Inicia sesión</a></p>
      </form>
    </div>
  </div>

<?php $conn->close(); ?>

<!-- JS externo -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../public/js/nutrivida-alerts.js"></script>
<script src="../public/js/nueva-password.js"></script>

<?php if (isset($_GET["error"]) && $_GET["error"] == "corta"): ?>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof NV !== 'undefined') {
      NV.error('La contraseña no cumple los requisitos mínimos de seguridad.');
    } else {
      alert('❌ La contraseña no cumple los requisitos mínimos de seguridad.');
    }
  });
</script>
<?php endif; ?>

</body>
</html>