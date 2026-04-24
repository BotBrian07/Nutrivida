<?php

/**
 * Gestión de Usuarios - NutriVida
 * Permite visualizar la lista de usuarios según el rol del usuario logueado.
 */
include '../config/conexion.php';
$conn = obtenerConexion();

session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: Login.php");
  exit();
}
$rolActual = isset($_SESSION['rol']) ? $_SESSION['rol'] : '';
if ($rolActual === 'Usuario') {
  $query = "SELECT ID, Nombre, Correo, Rol FROM usuarios WHERE Rol = 'Nutricionista' ORDER BY ID";
} elseif ($rolActual === 'Nutricionista') {
  $query = "SELECT ID, Nombre, Correo, Rol FROM usuarios WHERE Rol = 'Usuario' ORDER BY ID";
} else {
  $query = "SELECT ID, Nombre, Correo, Rol FROM usuarios ORDER BY ID";
}
$result = $conn->query($query);

$usuariosDB = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    // Buscar avatar en la tabla perfil_usuario
    $avatarUrl = null;
    $stmt = $conn->prepare("SELECT avatar FROM perfil_usuario WHERE usuario_id = ?");
    $stmt->bind_param("i", $row['ID']);
    $stmt->execute();
    $stmt->bind_result($avatar);
    if ($stmt->fetch() && !empty($avatar)) {
      $avatarUrl = '../public/' . $avatar;
    }
    $stmt->close();
    if (!$avatarUrl) {
      // Avatar por defecto (dicebear)
      $avatarUrl = 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($row['Nombre']) . '&backgroundColor=e0e0e0';
    }
    $usuariosDB[] = [
      'id' => $row['ID'],
      'nombre' => $row['Nombre'],
      'correo' => $row['Correo'],
      'rol' => $row['Rol'],
      'avatar' => $avatarUrl
    ];
  }
}

/**
 * ESTRUCTURA HTML Y DISEÑO FRONTEND
 */
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NutriVida - Usuarios</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="usuarios-body">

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
                <a href="Consulta Nutricional.php" class="dropdown-item">Consulta</a>
                <a href="Plan de Alimentación.php" class="dropdown-item">Planes</a>
                <a href="Seguimiento Nutricional.php" class="dropdown-item">Seguimiento</a>
                <a href="Recetas Saludables.php" class="dropdown-item">Recetas</a>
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
                <a href="Consulta Nutricional.php" class="dropdown-item">Consulta</a>
                <a href="Plan de Alimentación.php" class="dropdown-item">Planes</a>
                <a href="Seguimiento Nutricional.php" class="dropdown-item">Seguimiento</a>
                <a href="Recetas Saludables.php" class="dropdown-item">Recetas</a>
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
                if ($user_id == 0) {
                  // Admin: avatar por defecto
                  $nombre = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'Administrador';
                  $avatarUrl = 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($nombre) . '&backgroundColor=e0e0e0';
                } else {
                  $stmt = $conn->prepare("SELECT avatar FROM perfil_usuario WHERE usuario_id = ?");
                  $stmt->bind_param("i", $user_id);
                  $stmt->execute();
                  $stmt->bind_result($avatar);
                  if ($stmt->fetch() && !empty($avatar)) {
                    $avatarUrl = '../public/' . $avatar;
                  }
                  $stmt->close();
                  if (!$avatarUrl) {
                    $nombre = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'Perfil';
                    $avatarUrl = 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($nombre) . '&backgroundColor=e0e0e0';
                  }
                }
              } else {
                // Si no hay sesión, avatar por defecto
                $nombre = 'Perfil';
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
        SECCIÓN PRINCIPAL - LISTADO DE USUARIOS
  ========================================== -->
  <section class="container py-5">
    <div>
      <h1 class="text-center fw-bold">Usuarios</h1>
      <p class="text-center">Aquí se podrá visualizar los usuarios.</p>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-end align-items-center mt-4 gap-2">
      <input type="text" id="buscarInput" class="form-control"
        style="max-width: <?php echo ($rolActual === 'Usuario') ? '1100px' : '840px'; ?>;"
        placeholder="🔍 Buscar por nombre, correo o rol...">
    </div>

    <div id="usuariosContainer" class="row g-4 mt-2 mb-5">
      <!-- Las tarjetas de usuarios se renderizarán aquí mediante JS -->
    </div>
  </section>



  <!-- ==========================================
        MODALES Y OVERLAYS
  ========================================== -->
  <!-- MODAL / OVERLAY PARA VER PERFIL DE USUARIO -->
  <div id="perfilOverlay" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg" style="max-width:640px;margin:auto;">
      <div class="d-flex gap-3 align-items-start">
        <img id="fotoPerfil" src="https://api.dicebear.com/7.x/bottts/svg?seed=Anonymous&backgroundColor=e0e0e0"
          alt="Avatar" style="width:120px;height:120px;object-fit:cover;border-radius:12px;">
        <div style="flex:1;">
          <h3 id="p_name" class="mb-1"></h3>
          <div style="font-size:0.95rem;color:#555;" class="mb-2">
            <div><strong>Correo:</strong> <span id="p_correo"></span></div>
            <div><strong>Rol:</strong> <span id="p_rol"></span></div>
            <div><strong>Dirección:</strong> <span id="p_address"></span></div>
            <div><strong>Teléfono:</strong> <span id="p_telefono"></span></div>
            <div><strong>Estado:</strong> <span id="p_estado"></span></div>
          </div>
          <div style="font-size:0.95rem;color:#333;">
            <div><strong>Peso:</strong> <span id="p_weight"></span></div>
            <div><strong>Talla:</strong> <span id="p_talla"></span></div>
            <div><strong>IMC:</strong> <span id="p_imc"></span></div>
            <div><strong>Destino:</strong> <span id="p_destino"></span></div>
            <div id="p_estadoNutricional" style="margin-top:8px;"></div>
            <div style="margin-top:8px;color:#666;"><strong>Registrado:</strong> <span id="p_fechaRegistro"></span>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-end mt-3">
        <button class="btn btn-danger" onclick="cerrarPerfil()">Cerrar</button>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../public/js/nutrivida-alerts.js"></script>

  <!-- ==========================================
      LÓGICA JAVASCRIPT (FUNCIONALIDADES)
========================================== -->
  <script>
    window.NV_USUARIOS = <?php echo json_encode($usuariosDB); ?>;
  </script>
  <!-- JS externos -->
  <script src="../public/js/usuarios.js"></script>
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
      z-index: 9999;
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
    }

    /* ============ ESTILOS PARA ROL Y BOTÓN ============ */
    .role-badge {
      display: inline-block;
      padding: 6px 14px;
      border-radius: 20px;
      font-weight: 600;
      font-size: 0.88rem;
      letter-spacing: 0.2px;
      white-space: nowrap;
    }

    .role-badge.role-nutricionista {
      background: #fff3cd;
      color: #856404;
      border: 1.5px solid #ffeaa7;
    }

    .role-badge.role-usuario {
      background: #d1ecf1;
      color: #0c5460;
      border: 1.5px solid #bee5eb;
    }

    .role-badge.role-admin {
      background: #f8d7da;
      color: #721c24;
      border: 1.5px solid #f5c6cb;
    }

    .btn-ver-perfil {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      background: linear-gradient(135deg, #6FBE4A 0%, #5a9a3a 100%);
      color: white;
      border: none;
      border-radius: 20px;
      font-weight: 600;
      font-size: 0.9rem;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.25s ease;
      box-shadow: 0 4px 12px rgba(111, 190, 74, 0.25);
    }

    .btn-ver-perfil:hover {
      background: linear-gradient(135deg, #5a9a3a 0%, #4a7a2a 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(111, 190, 74, 0.35);
      text-decoration: none;
      color: white;
    }

    .btn-ver-perfil:active {
      transform: translateY(0);
    }

    @media (max-width: 768px) {
      .btn-ver-perfil {
        padding: 6px 12px;
        font-size: 0.8rem;
      }
    }
  </style>
  <?php $conn->close(); ?>
</body>

</html>