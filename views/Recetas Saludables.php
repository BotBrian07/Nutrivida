<?php

/**
 * Repositorio de Recetas Saludables - NutriVida
 * Espacio para visualizar y compartir recetas nutritivas según el usuario.
 */
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: Login.php");
  exit();
}
include '../config/conexion.php';
$conn = obtenerConexion();

// Obtener recetas de la base de datos
$rol = isset($_SESSION['rol']) ? strtolower($_SESSION['rol']) : null;
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;
if ($rol === 'usuario' && $user_id) {
  $query = "SELECT ID, Nombre, Tipo, Descripcion, Usuario_ID FROM recetas_saludables WHERE Usuario_ID = $user_id ORDER BY ID";
} else {
  $query = "SELECT ID, Nombre, Tipo, Descripcion, Usuario_ID FROM recetas_saludables ORDER BY ID";
}
$result = $conn->query($query);

$recetasDB = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $recetasDB[] = [
      'id' => $row['ID'],
      'nombre' => $row['Nombre'],
      'tipo' => $row['Tipo'],
      'descripcion' => $row['Descripcion'],
      'usuario_id' => isset($row['Usuario_ID']) ? $row['Usuario_ID'] : null
    ];
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NutriVida - Recetas</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="recetas-saludables-body">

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
              <a href="#" class="nav-link fw-bold text-secondary" id="menuBtnMobile" aria-expanded="false"
                style="cursor: pointer;">
                ☰ Secciones
              </a>
              <div class="profile-dropdown" id="menuDropdownMobile">
                <a href="Inicio.php" class="dropdown-item">Inicio</a>
                <a href="Usuarios.php" class="dropdown-item">Usuarios</a>
                <a href="Consulta Nutricional.php" class="dropdown-item">Consulta</a>
                <a href="Plan de Alimentación.php" class="dropdown-item">Planes</a>
                <a href="Seguimiento Nutricional.php" class="dropdown-item">Seguimiento</a>
                <a href="Recordatorios.php" class="dropdown-item">Recordatorios</a>
                <a href="Pagos.php" class="dropdown-item">Pagos</a>
                <a href="Recetas Logueado.php" class="dropdown-item">Repositorio</a>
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
                <a href="Inicio.php" class="dropdown-item">Inicio</a>
                <a href="Usuarios.php" class="dropdown-item">Usuarios</a>
                <a href="Consulta Nutricional.php" class="dropdown-item">Consulta</a>
                <a href="Plan de Alimentación.php" class="dropdown-item">Planes</a>
                <a href="Seguimiento Nutricional.php" class="dropdown-item">Seguimiento</a>
                <a href="Recordatorios.php" class="dropdown-item">Recordatorios</a>
                <a href="Pagos.php" class="dropdown-item">Pagos</a>
                <a href="Recetas Logueado.php" class="dropdown-item">Repositorio</a>
              </div>
            </div>
          </li>

          <li class="nav-item d-none d-lg-block">
            <span class="vr mx-2" style="opacity:.2;"></span>
          </li>

          <li class="nav-item d-lg-none">
            <div class="position-relative">
              <?php
              // Obtener avatar del usuario
              $avatarUrl = null;
              if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != 0) {
                $user_id = $_SESSION['user_id'];
                $stmt = $conn->prepare("SELECT avatar FROM perfil_usuario WHERE usuario_id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $stmt->bind_result($avatar);
                if ($stmt->fetch() && !empty($avatar)) {
                  $avatarUrl = '../public/' . $avatar;
                }
                $stmt->close();
              }
              if (!$avatarUrl) {
                // Avatar por defecto (dicebear)
                $nombre = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'Perfil';
                $avatarUrl = 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($nombre) . '&backgroundColor=e0e0e0';
              }
              ?>
              <a href="#" class="nav-link fw-bold text-secondary d-flex align-items-center gap-2" id="profileBtnMobile"
                aria-expanded="false" style="cursor: pointer;">
                <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar"
                  style="width:44px; height:44px; object-fit:cover; border-radius:50%; border:2px solid #6FBE4A;">
                <span><?php echo isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : 'Perfil'; ?></span>
              </a>
              <div class="profile-dropdown" id="profileDropdownMobile">
                <a href="perfiluser.php" class="dropdown-item"><i class="fas fa-user-circle"></i> Mi Perfil</a>
                <a href="Login.php" class="dropdown-item logout-btn" onclick="confirmarCerrarSesion(event)"><i
                    class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
              </div>
            </div>
          </li>

          <li class="nav-item d-none d-lg-block">
            <div class="position-relative">
              <?php
              // Obtener avatar del usuario
              $avatarUrl = null;
              if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != 0) {
                $user_id = $_SESSION['user_id'];
                $stmt = $conn->prepare("SELECT avatar FROM perfil_usuario WHERE usuario_id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $stmt->bind_result($avatar);
                if ($stmt->fetch() && !empty($avatar)) {
                  $avatarUrl = '../public/' . $avatar;
                }
                $stmt->close();
              }
              if (!$avatarUrl) {
                // Avatar por defecto (dicebear)
                $nombre = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'Perfil';
                $avatarUrl = 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($nombre) . '&backgroundColor=e0e0e0';
              }
              ?>
              <a href="#" class="nav-link fw-bold text-secondary d-flex align-items-center gap-2" id="profileBtnDesktop"
                aria-expanded="false" style="cursor: pointer;">
                <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar"
                  style="width:44px; height:44px; object-fit:cover; border-radius:50%; border:2px solid #6FBE4A;">
                <span><?php echo isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : 'Perfil'; ?></span>
              </a>
              <div class="profile-dropdown" id="profileDropdownDesktop">
                <a href="perfiluser.php" class="dropdown-item"><i class="fas fa-user-circle"></i> Mi Perfil</a>
                <a href="Login.php" class="dropdown-item logout-btn" onclick="confirmarCerrarSesion(event)"><i
                    class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ==========================================
        SECCIÓN PRINCIPAL - LISTADO DE RECETAS
  ========================================== -->
  <section class="container py-5">
    <div>
      <h1 class="text-center fw-bold">Recetas</h1>
      <p class="text-center">Visualiza recetas saludables.</p>
    </div>

    <div class="d-flex flex-column flex-md-row align-items-center justify-content-end gap-3 mt-4">
      <input type="text" id="buscarInput" class="form-control"
        style="max-width: <?php echo ($rol === 'usuario') ? '1100px' : '840px'; ?>;"
        placeholder="🔍 Buscar por nombre, tipo o descripción...">
      <?php if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Usuario'): ?>
        <button class="btn btn-gradient px-4 flex-shrink-0" onclick="abrirModalAgregar()">Agregar</button>
        <?php
      endif; ?>
    </div>

    <div class="mt-2 d-flex justify-content-start" style="max-width: 1100px; margin: 0 auto; width: 100%;">
      <div id="filtrosTipos" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;"></div>
    </div>

    <div id="recetasContainer" class="row g-3 mt-2 mb-5">
      <!-- Las tarjetas de recetas se renderizarán aquí mediante JS -->
    </div>
  </section>

  <!-- ==========================================
        MODALES DE GESTIÓN Y DETALLES
  ========================================== -->
  <!-- MODAL DETALLES -->
  <div id="modalDetalleReceta" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg" style="max-width:700px;margin:auto;">
      <h2 class="fw-bold mb-3 text-center">🍳 Detalles de la Receta</h2>
      <div class="text-center mb-4">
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

  <!-- MODAL AGREGAR/EDITAR -->

  <div id="modalReceta" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg" style="max-width:520px;margin:auto;">
      <h2 id="modalTitulo" class="fw-bold mb-3 text-center">➕ Agregar Receta</h2>
      <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Nutricionista'): ?>
        <label class="fw-bold">Usuario</label>
        <select id="usuarioReceta" class="form-control mb-2">
          <option value="">Cargando usuarios...</option>
        </select>
        <?php
      endif; ?>

      <label class="fw-bold">Nombre de la Receta</label>
      <input type="text" id="nombreReceta" class="form-control mb-2" placeholder="Nombre de la receta">

      <label class="fw-bold">Tipo</label>
      <select id="tipoReceta" class="form-select mb-2">
        <option value="" disabled selected>Seleccione tipo...</option>
        <option value="Desayuno">Desayuno</option>
        <option value="Almuerzo">Almuerzo</option>
        <option value="Cena">Cena</option>
        <option value="Merienda">Merienda</option>
        <option value="Postre">Postre</option>
        <option value="Otro">Otro</option>
      </select>

      <label class="fw-bold">Tiempo de Preparación</label>
      <input type="text" id="tiempoReceta" class="form-control mb-2" placeholder="Ej: 20 min">

      <label class="fw-bold">Descripción Corta</label>
      <textarea id="descripcionReceta" class="form-control mb-2" rows="2" placeholder="Descripción breve"></textarea>

      <label class="fw-bold">Ingredientes</label>
      <textarea id="ingredientesReceta" class="form-control mb-2" rows="4"
        placeholder="Lista de ingredientes (uno por línea)"></textarea>

      <label class="fw-bold">Preparación</label>
      <textarea id="preparacionReceta" class="form-control mb-3" rows="4" placeholder="Pasos de preparación"></textarea>

      <div class="d-flex justify-content-between">
        <button class="btn btn-success" onclick="guardarReceta()">💾 Guardar</button>
        <button class="btn btn-danger" onclick="cerrarModal()">✖ Cancelar</button>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../public/js/nutrivida-alerts.js"></script>

  <!-- ==========================================
      LÓGICA JAVASCRIPT (FUNCIONALIDADES)
========================================== -->
  <!-- Datos PHP para JavaScript -->
  <script>
    window.NV_RECETAS = <?php echo json_encode($recetasDB); ?>;
    window.NV_SHOW_ACTIONS = <?php echo (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Usuario') ? 'true' : 'false'; ?>;
  </script>

  <!-- JS externos -->
  <script src="../public/js/recetas-saludables.js"></script>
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

    .profile-dropdown .logout-btn:hover {
      background: rgba(220, 53, 69, 0.06);
    }

    .position-relative {
      position: relative;
    }

    .d-lg-none,
    .d-none.d-lg-block {
      position: relative;
    }

    #profileBtnMobile,
    #profileBtnDesktop {
      text-decoration: none !important;
      cursor: pointer;
    }

    #profileBtnMobile:hover,
    #profileBtnDesktop:hover {
      color: rgba(255, 255, 255, 0.75) !important;
    }

    /* MODAL ESTÁNDAR (IGUAL QUE RECORDATORIOS/SEGUIMIENTO/CONSULTA) */
    .modal {
      display: none;
      position: fixed;
      z-index: 1050;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0, 0, 0, 0.5);
      align-items: center;
      justify-content: center;
    }

    .modal-content {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
      border: none;
      padding: 2rem !important;
    }

    /* Estilos para tarjetas de recetas */
    .card-recipe {
      transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
      box-shadow: 0 8px 32px rgba(46, 204, 113, 0.18), 0 3px 12px rgba(0, 0, 0, 0.13) !important;
      background-color: #ffffff;
      border: none !important;
    }


    .card-recipe:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 25px rgba(111, 190, 74, 0.15) !important;
    }

    .btn-gradient {
      background: linear-gradient(135deg, #6FBE4A 0%, #4b9e25 100%);
      color: white;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-gradient:hover {
      background: linear-gradient(135deg, #7ad152 0%, #56b32b 100%);
      color: white;
      transform: scale(1.02);
      box-shadow: 0 5px 15px rgba(111, 190, 74, 0.3);
    }

    .recipe-actions .btn {
      width: 32px;
      height: 32px;
      padding: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
    }

    .description-box {
      overflow: hidden;
      display: -webkit-box;
      -webkit-line-clamp: 4;
      -webkit-box-orient: vertical;
    }
  </style>
  <?php $conn->close(); ?>
</body>

</html>