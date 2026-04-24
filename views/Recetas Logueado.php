<?php

/**
 * Repositorio Privado de Recetas - NutriVida
 * Acceso exclusivo para usuarios registrados y gestión para nutricionistas.
 */
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: Login.php");
  exit();
}

include '../config/conexion.php';
$conn = obtenerConexion();
$rolActual = isset($_SESSION['rol']) ? $_SESSION['rol'] : '';
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NutriVida - Repositorio</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="recetas-logueado-body">

  <!-- ==========================================
        BARRA DE NAVEGACIÓN (NAVBAR)
  ========================================== -->
  <nav class="navbar navbar-expand-lg navbar-dark header-custom fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center gap-2" href="Inicio.php">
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
              <a href="#" class="nav-link fw-bold text-secondary" id="menuBtnMobile" aria-expanded="false" style="cursor: pointer;">
                ☰ Secciones
              </a>
              <div class="profile-dropdown" id="menuDropdownMobile">
                <a href="Inicio.php" class="dropdown-item">Inicio</a>
                <a href="Usuarios.php" class="dropdown-item">Usuarios</a>
                <a href="Consulta Nutricional.php" class="dropdown-item">Consulta</a>
                <a href="Seguimiento Nutricional.php" class="dropdown-item">Seguimiento</a>
                <a href="Plan de Alimentación.php" class="dropdown-item">Planes</a>
                <a href="Recetas Saludables.php" class="dropdown-item">Recetas</a>
                <a href="Recordatorios.php" class="dropdown-item">Recordatorios</a>
                <a href="Pagos.php" class="dropdown-item">Pagos</a>
              </div>
            </div>
          </li>

          <!-- Menú Desplegable Secciones en Desktop -->
          <li class="nav-item d-none d-lg-block">
            <div class="position-relative">
              <a href="#" class="nav-link fw-bold text-secondary" id="menuBtnDesktop" aria-expanded="false" style="cursor: pointer;">
                ☰ Secciones
              </a>
              <div class="profile-dropdown" id="menuDropdownDesktop">
                <a href="Inicio.php" class="dropdown-item">Inicio</a>
                <a href="Usuarios.php" class="dropdown-item">Usuarios</a>
                <a href="Consulta Nutricional.php" class="dropdown-item">Consulta</a>
                <a href="Seguimiento Nutricional.php" class="dropdown-item">Seguimiento</a>
                <a href="Plan de Alimentación.php" class="dropdown-item">Planes</a>
                <a href="Recetas Saludables.php" class="dropdown-item">Recetas</a>
                <a href="Recordatorios.php" class="dropdown-item">Recordatorios</a>
                <a href="Pagos.php" class="dropdown-item">Pagos</a>
              </div>
            </div>
          </li>

          <li class="nav-item d-none d-lg-block">
            <span class="vr mx-2" style="opacity:.2;"></span>
          </li>

          <?php
// Obtener avatar del usuario logueado para mostrar en navbar
$avatarUrl = null;
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != 0) {
  $user_id = $_SESSION['user_id'];
  $stmt = $conn->prepare("SELECT avatar FROM perfil_usuario WHERE usuario_id = ?");
  if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($avatar);
    if ($stmt->fetch() && !empty($avatar)) {
      $avatarUrl = '../public/' . $avatar;
    }
    $stmt->close();
  }
}
if (!$avatarUrl) {
  // Avatar por defecto (dicebear)
  $nombre = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'Perfil';
  $avatarUrl = 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($nombre) . '&backgroundColor=e0e0e0';
}
?>

          <!-- Perfil Mobile -->
          <li class="nav-item d-lg-none">
            <div class="position-relative">
              <a href="#" class="nav-link fw-bold text-secondary d-flex align-items-center gap-2" id="profileBtnMobile" aria-expanded="false" style="cursor: pointer;">
                <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar" style="width:40px; height:40px; object-fit:cover; border-radius:50%; border:2px solid #6FBE4A;">
                <span><?php echo isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : 'Perfil'; ?></span>
              </a>
              <div class="profile-dropdown" id="profileDropdownMobile">
                <a href="perfiluser.php" class="dropdown-item"><i class="fas fa-user-circle"></i> Mi Perfil</a>
                <a href="Login.php" class="dropdown-item logout-btn" onclick="confirmarCerrarSesion(event)"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
              </div>
            </div>
          </li>

          <!-- Perfil Desktop -->
          <li class="nav-item d-none d-lg-block">
            <div class="position-relative">
              <a href="#" class="nav-link fw-bold text-secondary d-flex align-items-center gap-2" id="profileBtnDesktop" aria-expanded="false" style="cursor: pointer;">
                <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar" style="width:40px; height:40px; object-fit:cover; border-radius:50%; border:2px solid #6FBE4A;">
                <span><?php echo isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : 'Perfil'; ?></span>
              </a>
              <div class="profile-dropdown" id="profileDropdownDesktop">
                <a href="perfiluser.php" class="dropdown-item"><i class="fas fa-user-circle"></i> Mi Perfil</a>
                <a href="Login.php" class="dropdown-item logout-btn" onclick="confirmarCerrarSesion(event)"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
              </div>
            </div>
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
      <input type="text" id="buscarInput" class="form-control form-control-recetas w-100" placeholder="🔍 Buscar por nombre, tipo o descripción..." style="min-width:200px; max-width: <?php echo($rolActual === 'Usuario') ? '1100px' : 'none'; ?>;">
      <?php if (isset($_SESSION['rol']) && ($_SESSION['rol'] === 'Administrador' || $_SESSION['rol'] === 'Recepcionista')): ?>
        <button class="btn btn-gradient flex-shrink-0 mt-2 mt-md-0" onclick="abrirModalAgregar()">➕ Agregar</button>
      <?php
endif; ?>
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
        MODALES DE GESTIÓN Y DETALLES
  ========================================== -->
  <div id="modalDetalleReceta" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg" style="max-width:700px;margin:auto;">
      <h2 class="fw-bold mb-3 text-center">🍳 Detalles de la Receta</h2>
      <div class="text-center mb-4">
        <img id="detalleRecetaImagen" src="" alt="Receta" style="max-width:100%;height:250px;object-fit:cover;border-radius:12px;" onerror="this.src='../public/img/recetas.jpg'">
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
      <input type="text" id="tipoPersonalizado" class="form-control mb-2" placeholder="Especifica tipo..." style="display:none;">
      
      <label class="fw-bold">Tiempo de Preparación</label>
      <input type="text" id="tiempo" class="form-control mb-2" placeholder="Ej: 20 min">
      
      <label class="fw-bold">Descripción</label>
      <textarea id="descripcion" class="form-control mb-2" rows="3" placeholder="Descripción breve de la receta"></textarea>
      
      <label class="fw-bold">Ingredientes</label>
      <textarea id="ingredientes" class="form-control mb-2" rows="4" placeholder="Lista de ingredientes (uno por línea)"></textarea>
      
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
    background: rgba(53,122,189,0.06);
    padding-left: 18px;
  }
  
  .profile-dropdown .logout-btn:hover {
    background: rgba(220, 53, 69, 0.06);
  }

  .position-relative {
    position: relative;
  }
</style>
<?php $conn->close(); ?>
</body>
</html>
