<?php

/**
 * Repositorio Público de Recetas - NutriVida
 * Visualización de recetas saludables para visitantes.
 */
include '../config/conexion.php';
$conn = obtenerConexion();
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NutriVida - Repositorio</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/styles.css">
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="recetas-publicas-body">

  <!-- ==========================================
        BARRA DE NAVEGACIÓN (NAVBAR)
  ========================================== -->
  <nav class="navbar navbar-expand-lg navbar-dark header-custom fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center gap-2" href="Index.html">
        <img src="../public/img/nutrivida.png" alt="NutriVida" class="logo-icon" />
        <span class="logo-text">NutriVida</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapse"
        aria-controls="navCollapse" aria-expanded="false" aria-label="Alternar navegación">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navCollapse">
        <ul class="navbar-nav align-items-lg-center mb-2 mb-lg-0">

          <!-- Menú Desplegable Secciones en Mobile -->
          <li class="nav-item d-lg-none">
            <div class="position-relative">
              <a href="#" class="nav-link fw-bold text-secondary" id="menuBtnMobile" aria-expanded="false"
                style="cursor: pointer;">
                ☰ Secciones
              </a>
              <div class="profile-dropdown" id="menuDropdownMobile">
                <a href="Index.html" class="dropdown-item">Inicio</a>
                <a href="Planes.php" class="dropdown-item">Planes</a>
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
                <a href="Planes.php" class="dropdown-item">Planes</a>
              </div>
            </div>
          </li>

          <li class="nav-item d-none d-lg-block">
            <span class="vr mx-2" style="opacity:.2;"></span>
          </li>

          <li class="nav-item">
            <a class="nav-link fw-bold d-flex align-items-center text-secondary" href="Login.php">
              <img src="../public/img/Ingresar.png" class="icono-salir me-2"> Iniciar Sesión
            </a>
          </li>

        </ul>
      </div>
    </div>
  </nav>

  <!-- ==========================================
        SECCIÓN PRINCIPAL - REPOSITORIO DE RECETAS
  ========================================== -->
  <section class="container py-5">
    <div>
      <h1 class="text-center fw-bold">Repositorio de Recetas</h1>
      <p class="text-center">Visualiza las recetas saludables.</p>
    </div>

    <div class="d-flex flex-column flex-md-row align-items-center gap-3 mt-4">
      <input type="text" id="buscarInput" class="form-control form-control-recetas w-100"
        placeholder="🔍 Buscar por nombre, tipo o descripción..." style="min-width:200px;">
    </div>

    <div class="mt-2">
      <div id="filtrosTipos" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;"></div>
    </div>

    <div id="tarjetasWrapper" class="mt-4">
      <div id="tarjetasRecetas" class="row g-3"></div>
    </div>

    <input type="file" id="recetaFileInput" accept="image/*" style="display:none" />
  </section>

  <!-- ==========================================
        MODALES DE DETALLES
  ========================================== -->
  <div id="modalDetalleReceta" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg" style="max-width:700px;margin:auto;">
      <h2 class="fw-bold mb-3 text-center">🍳 Detalles de la Receta</h2>
      <div class="text-center mb-4">
        <img id="detalleRecetaImagen" src="" alt="Receta"
          style="max-width:100%;height:250px;object-fit:cover;border-radius:12px;"
          onerror="this.src='../public/img/recetas.jpg'">
        <h3 id="detalleRecetaNombre" class="fw-bold text-primary mt-3"></h3>
        <h5 id="detalleRecetaTipo" class="text-muted"></h5>
      </div>
      <div class="mb-3">
        <h5 class="fw-bold">⏱️ Tiempo de preparación:</h5>
        <p id="detalleRecetaTiempo" class="text-muted"></p>
      </div>
      <div class="mb-3">
        <h5 class="fw-bold">🛒 Ingredientes:</h5>
        <p id="detalleRecetaIngredientes" class="text-muted" style="line-height: 1.8; white-space: pre-line;"></p>
      </div>
      <div class="mb-4">
        <h5 class="fw-bold">📖 Preparación:</h5>
        <p id="detalleRecetaPreparacion" class="text-muted" style="line-height: 1.8; white-space: pre-line;"></p>
      </div>
      <div class="d-flex justify-content-center">
        <button class="btn btn-danger" onclick="cerrarModalDetalle()">✖ Cerrar</button>
      </div>
    </div>
  </div>

  <div id="modalReceta" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg" style="max-width:520px;margin:auto;">
      <h2 id="modalTitulo" class="fw-bold mb-3 text-center">➕ Agregar Receta</h2>

      <label class="fw-bold">Nombre de la Receta</label>
      <input type="text" id="nombreReceta" class="form-control mb-2" placeholder="Nombre de la receta">

      <label class="fw-bold">Tipo</label>
      <select id="tipoSelect" class="form-select mb-2" onchange="mostrarTipoPersonalizado()">
        <option value="">Seleccione tipo...</option>
        <option value="Desayuno">Desayuno</option>
        <option value="Almuerzo">Almuerzo</option>
        <option value="Cena">Cena</option>
        <option value="Otro">Otro</option>
      </select>
      <input type="text" id="tipoPersonalizado" class="form-control mb-2" placeholder="Especifica tipo..."
        style="display:none;">

      <label class="fw-bold">Tiempo de Preparación</label>
      <input type="text" id="tiempo" class="form-control mb-2" placeholder="Ej: 20 min">

      <label class="fw-bold">Descripción</label>
      <textarea id="descripcion" class="form-control mb-2" rows="3"
        placeholder="Descripción breve de la receta"></textarea>

      <label class="fw-bold">Ingredientes</label>
      <textarea id="ingredientes" class="form-control mb-2" rows="4"
        placeholder="Lista de ingredientes (uno por línea)"></textarea>

      <label class="fw-bold">Preparación</label>
      <textarea id="preparacion" class="form-control mb-3" rows="4" placeholder="Pasos de preparación"></textarea>

      <div class="d-flex justify-content-between">
        <button class="btn btn-success" onclick="guardarReceta()">💾 Guardar</button>
        <button class="btn btn-danger" onclick="cerrarModal()">✖ Cancelar</button>
      </div>
    </div>
  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- ==========================================
      LÓGICA JAVASCRIPT (FUNCIONALIDADES)
========================================== -->
  <!-- JS externos -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../public/js/nutrivida-alerts.js"></script>
  <script src="../public/js/recetas.js"></script>
  <script src="../public/js/dropdown-menu.js"></script>
  <style>
    /* ==========================================
      ESTILOS ESPECÍFICOS DE LA PÁGINA
  ========================================== */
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