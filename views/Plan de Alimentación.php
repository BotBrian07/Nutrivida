<?php
/**
 * Planes de Alimentación - NutriVida
 * Visualización de planes disponibles y gestión de contrataciones.
 */
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: Login.php");
  exit();
}

include '../config/conexion.php';
$conn = obtenerConexion();

// Obtener planes según el rol
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
$rol = $_SESSION['rol'] ?? '';

$whereClause = "";
if ($rol === 'Nutricionista') {
    $whereClause = "WHERE planes_alimentacion.Nutricionista_ID = $user_id";
} else {
    // Admin y Usuarios ven el catálogo (vía JS), no traemos nada por PHP para la sección de asignados
    $whereClause = "WHERE 1=0";
}

$query = "SELECT planes_alimentacion.ID, planes_alimentacion.Tipo_de_Plan, planes_alimentacion.Precio, planes_alimentacion.Duración, planes_alimentacion.Descripción, planes_alimentacion.Usuario_ID, planes_alimentacion.Nutricionista_ID, usuarios.Nombre as UsuarioNombre 
          FROM planes_alimentacion 
          LEFT JOIN usuarios ON planes_alimentacion.Usuario_ID = usuarios.ID 
          $whereClause
          ORDER BY planes_alimentacion.ID DESC";
$result = $conn->query($query);

$planesDB = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $planesDB[] = [
      'id' => $row['ID'],
      'nombre' => $row['Tipo_de_Plan'],
      'precio' => $row['Precio'],
      'duracion' => $row['Duración'],
      'descripcion' => $row['Descripción'],
      'usuario_id' => $row['Usuario_ID'],
      'usuario_nombre' => $row['UsuarioNombre']
    ];
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NutriVida - Planes</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="planes-alimentacion-body">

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
                <a href="Seguimiento Nutricional.php" class="dropdown-item">Seguimiento</a>
                <a href="Recetas Saludables.php" class="dropdown-item">Recetas</a>
                <a href="Recordatorios.php" class="dropdown-item">Recordatorios</a>
                <a href="Pagos.php" class="dropdown-item">Pagos</a>
                <a href="Recetas Logueado.php" class="dropdown-item">Repositorio</a>
                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Admin'): ?>
                  <a href="admin_planes.php" class="dropdown-item" style="color: #4b9e25; font-weight: bold;"><i
                      class="fas fa-cogs me-2"></i> CMS Planes</a>
                <?php endif; ?>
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
                <a href="Seguimiento Nutricional.php" class="dropdown-item">Seguimiento</a>
                <a href="Recetas Saludables.php" class="dropdown-item">Recetas</a>
                <a href="Recordatorios.php" class="dropdown-item">Recordatorios</a>
                <a href="Pagos.php" class="dropdown-item">Pagos</a>
                <a href="Recetas Logueado.php" class="dropdown-item">Repositorio</a>
                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Admin'): ?>
                  <a href="admin_planes.php" class="dropdown-item" style="color: #4b9e25; font-weight: bold;"><i
                      class="fas fa-cogs me-2"></i> CMS Planes</a>
                <?php endif; ?>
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
        SECCIÓN PRINCIPAL - CATÁLOGO DE PLANES
  ========================================== -->
  <section class="container py-5">
    <div>
      <h1 class="text-center fw-bold">Planes de Alimentación</h1>
      <p class="text-center">Aquí encontrarás nuestros planes disponibles.</p>
    </div>
    <?php if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Nutricionista'): ?>
      <div class="mt-4">
        <div id="planesContainer" class="row g-3 mb-5">
          <!-- Las tarjetas de planes se renderizarán aquí -->
        </div>
        <?php
    endif; ?>

      <!-- ==========================================
            MODALES DE GESTIÓN
      ========================================== -->
      <!-- Modal Contratar Plan -->
      <div class="modal" id="modalContratarPlan" tabindex="-1" style="display:none;">
        <div class="modal-dialog">
          <div class="modal-content p-4 rounded-4 shadow-lg">
            <div class="modal-header">
              <h5 class="modal-title fw-bold">Contratar Plan</h5>
              <button type="button" class="btn-close" onclick="cerrarModalContratar()"></button>
            </div>
            <div class="modal-body">
              <form id="formContratarPlan">
                <div class="mb-3">
                  <label class="form-label fw-bold">Asignar a Nutricionista</label>
                  <select id="nutricionistaSelect" class="form-select" required>
                    <option value="">Selecciona un nutricionista</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-bold">Tipo de plan</label>
                  <input type="text" id="tipoPlanInput" class="form-control" readonly>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-bold">Precio</label>
                  <input type="text" id="precioPlanInput" class="form-control" readonly>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-bold">Duración</label>
                  <input type="text" id="duracionPlanInput" class="form-control" readonly>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-bold">Descripción</label>
                  <textarea id="descripcionPlanInput" class="form-control" rows="2" readonly></textarea>
                </div>
                <div class="d-flex justify-content-end">
                  <button type="submit" class="btn btn-success">Confirmar</button>
                  <button type="button" class="btn btn-danger ms-2" onclick="cerrarModalContratar()">Cancelar</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <?php if ($rol === 'Nutricionista'): ?>
        <div id="planesAsignadosContainer" class="row g-4 mb-5">
          <?php if (empty($planesDB)): ?>
            <div class="col-12 text-center py-5">
              <div class="p-4 bg-light rounded-4 shadow-sm">
                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                <p class="text-muted fw-bold">No tienes planes asignados en este momento.</p>
              </div>
            </div>
            <?php
          endif; ?>

          <?php foreach ($planesDB as $plan): ?>
            <div class="col-12 col-md-6 col-lg-4">
              <div class="card card-custom h-100 shadow-green border-0 rounded-4 overflow-hidden"
                style="transition: transform 0.3s ease;">
                <div class="card-header text-white py-3"
                  style="background: linear-gradient(135deg, #6FBE4A 0%, #4b9e25 100%); border-bottom: none;">
                  <h5 class="card-title mb-0 fw-bold d-flex align-items-center">
                    <i class="fas fa-file-invoice me-2"></i> <?php echo htmlspecialchars($plan['nombre']); ?>
                  </h5>
                </div>
                <div class="card-body d-flex flex-column p-4" style="background-color: #ffffff;">
                  <div class="mb-3 d-flex align-items-center">
                    <div class="avatar-sm me-3 bg-light rounded-circle p-2"
                      style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                      <i class="fas fa-user-circle text-success fs-3"></i>
                    </div>
                    <div>
                      <p class="mb-0 text-muted small"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Asignado por</p>
                      <h6 class="mb-0 fw-bold" style="color: #2c3e50;">
                        <?php echo !empty($plan['usuario_id']) ? htmlspecialchars($plan['usuario_nombre']) : '-'; ?>
                      </h6>
                    </div>
                  </div>

                  <div class="price-tag mb-3 p-2 rounded-3 bg-light d-inline-block align-self-start">
                    <span
                      class="fs-4 fw-bold text-success">$<?php echo isset($plan['precio']) ? number_format($plan['precio'], 0, ',', '.') : '0'; ?></span>
                    <span class="text-muted small"> / <?php echo htmlspecialchars($plan['duracion']); ?></span>
                  </div>

                  <div class="description-box mb-4 p-3 rounded-3"
                    style="background-color: #fdfdfd; border: 1px dashed #e0e0e0; min-height: 80px;">
                    <p class="card-text text-secondary mb-0" style="font-size: 0.9rem; font-style: italic;">
                      "<?php echo htmlspecialchars($plan['descripcion']); ?>"
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <?php
          endforeach; ?>
        </div>

        <style>
          #planesAsignadosContainer .card-custom:hover {
            transform: translateY(-8px);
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
        </style>
        <?php
      endif; ?>
    </div>
  </section>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../public/js/nutrivida-alerts.js"></script>

  <!-- ==========================================
      LÓGICA JAVASCRIPT (FUNCIONALIDADES)
========================================== -->
  <script>
    window.APP_USER_ID = <?php echo isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 'null'; ?>;
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../public/js/nutrivida-alerts.js"></script>
  <script src="../public/js/plan-alimentacion.js"></script>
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

    #profileBtnMobile,
    #profileBtnDesktop {
      text-decoration: none !important;
      cursor: pointer;
    }

    #profileBtnMobile:hover,
    #profileBtnDesktop:hover {
      color: rgba(255, 255, 255, 0.75) !important;
    }

    /* Estilos para el modal */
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
    }

    .modal-dialog {
      max-width: 500px;
      margin: 1.75rem auto;
    }

    .modal-content {
      background-color: #fff;
      border-radius: 0.5rem;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
      border-bottom: 1px solid #dee2e6;
    }

    .modal-title {
      margin: 0;
      font-size: 1.25rem;
      font-weight: 500;
    }

    .modal-body {
      padding: 1.5rem;
    }

    .modal-footer {
      display: flex;
      justify-content: flex-end;
      padding: 1rem;
      border-top: 1px solid #dee2e6;
    }

    .btn-close {
      padding: 0.5rem 1rem;
      cursor: pointer;
    }
  </style>
  <?php $conn->close(); ?>
</body>

</html>