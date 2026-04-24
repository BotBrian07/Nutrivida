<?php

/**
 * Planes Públicos - NutriVida
 * Exposición de planes premium para visitantes no logueados.
 */
include '../config/conexion.php';
$conn = obtenerConexion();

?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>NutriVida - Planes</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../public/css/styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="planes-publicos-body">

  <!-- ==========================================
        BARRA DE NAVEGACIÓN (NAVBAR)
  ========================================== -->
  <nav class="navbar navbar-expand-lg navbar-dark header-custom fixed-top">
    <div class="container-fluid">

      <a class="navbar-brand d-flex align-items-center gap-2" href="Index.html">
        <img src="../public/img/nutrivida.png" class="logo-icon" alt="NutriVida Logo" />
        <span class="logo-text">NutriVida</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-label="Alternar navegación">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav align-items-lg-center">

          <!-- Menú Desplegable Secciones en Mobile -->
          <li class="nav-item d-lg-none">
            <div class="position-relative">
              <a href="#" class="nav-link fw-bold text-secondary" id="menuBtnMobile" aria-expanded="false"
                style="cursor: pointer;">
                ☰ Secciones
              </a>
              <div class="profile-dropdown" id="menuDropdownMobile">
                <a href="Index.html" class="dropdown-item">Inicio</a>
                <a href="Recetas.php" class="dropdown-item">Repositorio</a>
              </div>
            </div>
          </li>

          <!-- Menú Desplegable Secciones en Desktop -->
          <li class="nav-item d-none d-lg-block">
            <div class="position-relative">
              <a href="#" class="nav-link fw-bold text-secondary" id="menuBtnDesktop" aria-expanded="false"
                style="cursor: pointer;">
                ☰ Secciones
              </a>
              <div class="profile-dropdown" id="menuDropdownDesktop">
                <a href="Index.html" class="dropdown-item">Inicio</a>
                <a href="Recetas.php" class="dropdown-item">Repositorio</a>
              </div>
            </div>
          </li>

          <li class="nav-item d-none d-lg-block">
            <span class="vr mx-2" style="opacity:.2;"></span>
          </li>

          <li class="nav-item">
            <a class="nav-link fw-bold d-flex align-items-center text-secondary" href="Login.php"
              onclick="cerrarSesion()">
              <img src="../public/img/Ingresar.png" class="icono-salir me-2" alt="Ingresar" /> Iniciar Sesión
            </a>
          </li>

        </ul>
      </div>

    </div>
  </nav>

  <!-- ==========================================
        SECCIÓN PRINCIPAL - CATÁLOGO DE PLANES
  ========================================== -->
  <div class="container py-5" style="font-family: texto, serif;">
    <div>
      <h1 class="text-center fw-bold" style="font-family: titulo, serif;">Planes</h1>
      <p class="text-center" style="font-family: texto, serif;">Planes premium disponibles NutriVida.</p>
    </div>

    <div class="mt-4">
      <div id="planesContainer" class="row g-3" style="font-family: texto, serif;">
        <!-- Las tarjetas de planes se renderizarán aquí -->
      </div>
    </div>

  </div>

  <!-- Modal Detalle Plan -->
  <div id="modalDetallePlan" class="modal" style="display:none; font-family: texto, serif;">
    <div class="modal-content p-4 rounded-4 shadow-lg" style="max-width:600px;margin:auto;">
      <h2 class="fw-bold mb-3 text-center" style="font-family: titulo, serif;">📋 Detalles del Plan</h2>

      <div class="text-center mb-4" style="font-family: texto, serif;">
        <h3 id="detallePlanNombre" class="fw-bold text-primary" style="font-family: titulo, serif;"></h3>
        <h4 id="detallePlanPrecio" class="text-success" style="font-family: texto, serif;"></h4>
      </div>

      <div class="mb-3" style="font-family: texto, serif;">
        <h5 class="fw-bold" style="font-family: titulo, serif;">Características incluidas:</h5>
        <ul id="detallePlanCaracteristicas" class="list-unstyled" style="font-family: texto, serif;">
        </ul>
      </div>

      <div class="mb-4" style="font-family: texto, serif;">
        <h5 class="fw-bold" style="font-family: titulo, serif;">Información adicional:</h5>
        <p id="detallePlanInfo" class="text-muted" style="line-height: 1.6;"></p>
      </div>

      <div class="d-flex justify-content-center" style="font-family: texto, serif;">
        <button class="btn btn-danger" onclick="cerrarModalDetalle()" style="font-family: texto, serif;">✖
          Cerrar</button>
      </div>
    </div>
  </div>

  </div>

  <!-- ==========================================
        PIE DE PÁGINA (FOOTER)
  ========================================== -->
  <footer class="footer" style="font-family: texto, serif;">
    <div class="container">
      <div class="row">

        <div class="col-lg-4 mb-5 mb-lg-0">
          <h4 class="text-white mb-4" style="font-family: titulo, serif;">NutriVida</h4>

          <p class="text-white" style="font-family: texto, serif;">
            Transformamos vidas a través de la nutrición personalizada y el acompañamiento profesional.
            Tu camino hacia la salud integral comienza aquí.
          </p>

          <div class="social-links mt-4" style="font-family: texto, serif;">
            <a href="javascript:void(0)" style="font-family: texto, serif;"><i class="fab fa-facebook-f"></i></a>
            <a href="javascript:void(0)" style="font-family: texto, serif;"><i class="fab fa-instagram"></i></a>
            <a href="javascript:void(0)" style="font-family: texto, serif;"><i class="fab fa-twitter"></i></a>
            <a href="javascript:void(0)" style="font-family: texto, serif;"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 col-sm-6 mb-5 mb-md-0">
          <h5 class="text-white mb-4" style="font-family: titulo, serif;">Enlaces rápidos</h5>

          <ul class="list-unstyled footer-links" style="font-family: texto, serif;">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#nosotros">Nosotros</a></li>
            <li><a href="#servicios">Servicios</a></li>
            <li><a href="herramientas.php">Herramientas</a></li>
            <li><a href="Planes.php">Planes</a></li>
            <li><a href="Recetas Logueado.php">Repositorio</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 col-sm-6 mb-5 mb-md-0">
          <h5 class="text-white mb-4" style="font-family: titulo, serif;">Servicios</h5>

          <ul class="list-unstyled footer-links" style="font-family: texto, serif;">
            <li><a href="javascript:void(0)">Asesoría Online</a></li>
            <li><a href="javascript:void(0)">Planes Personalizados</a></li>
            <li><a href="javascript:void(0)">Seguimiento Continuo</a></li>
            <li><a href="javascript:void(0)">Recetas Saludables</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-6">
          <h5 class="text-white mb-4" style="font-family: titulo, serif;">Contacto</h5>

          <p class="text-white mb-3" style="font-family: texto, serif;">
            <i class="fas fa-phone me-2"></i>
            <a href="https://wa.me/573128814837" class="text-white text-decoration-none"
              style="font-family: texto, serif;">+57 3128814837</a>
          </p>

          <p class="text-white mb-4" style="font-family: texto, serif;">
            <i class="fas fa-envelope me-2"></i>
            <a href="mailto:Companynutrivida@gmail.com" class="text-white text-decoration-none"
              style="font-family: texto, serif;">
              Companynutrivida@gmail.com
            </a>
          </p>

        </div>
      </div>
    </div>
    <div class="footer-bottom text-center">
      <div class="container">
        <p class="mb-0 text-white" style="font-family: texto, serif;">
          © 2025 NutriVida. Todos los derechos reservados.
        </p>
      </div>
    </div>
  </footer>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- ==========================================
        LÓGICA JAVASCRIPT (FUNCIONALIDADES)
  ========================================== -->
  <!-- JS externos -->
  <script src="../public/js/planes.js"></script>
  <script src="../public/js/dropdown-menu.js"></script>
  <style>
    .profile-dropdown {
      min-width: 200px;
      background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
      border-radius: 12px;
      border: 1px solid rgba(15, 23, 42, 0.06);
      box-shadow: 0 14px 40px rgba(16, 24, 40, 0.12);
      backdrop-filter: blur(6px);
      overflow: hidden;
      padding: 6px 0;
      position: absolute;
      top: calc(100% + 10px);
      right: 0;
      transform-origin: top right;
      transform: translateY(-6px) scale(.98);
      opacity: 0;
      transition: transform .16s ease, opacity .16s ease;
      z-index: 1200;
      display: none;
    }

    .profile-dropdown.show {
      transform: translateY(0) scale(1);
      opacity: 1;
      display: block;
    }

    .profile-dropdown .dropdown-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 14px;
      color: #0f172a;
      text-decoration: none;
      transition: background .12s ease, padding-left .12s ease;
      white-space: nowrap;
    }

    .profile-dropdown .dropdown-item:hover {
      background: rgba(53, 122, 189, 0.06);
      padding-left: 18px;
    }

    .position-relative {
      position: relative;
    }
  </style>
  <?php $conn->close(); ?>
</body>

</html>