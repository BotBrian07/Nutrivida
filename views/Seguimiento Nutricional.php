<?php

/**
 * Seguimiento Nutricional - NutriVida
 * Monitoreo del progreso físico (peso, IMC, grasa) mediante tablas y gráficas.
 */
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: Login.php");
  exit();
}
include '../config/conexion.php';
$conn = obtenerConexion();

// Obtener seguimientos de la base de datos
// Filtrar por usuario si es rol usuario
// Obtener lista de nutricionistas únicos para el select
$nutricionistas = [];
$queryNutri = "SELECT DISTINCT Nutricionista FROM consulta_nutricionales ORDER BY Nutricionista";
$resultNutri = $conn->query($queryNutri);
if ($resultNutri && $resultNutri->num_rows > 0) {
  while ($row = $resultNutri->fetch_assoc()) {
    $nutricionistas[] = $row['Nutricionista'];
  }
}

// Obtener lista de usuarios para asignar/buscar
$pacientes = [];
$queryPac = "SELECT ID, Nombre FROM usuarios WHERE Rol = 'Usuario' ORDER BY Nombre";
$resultPac = $conn->query($queryPac);
if ($resultPac && $resultPac->num_rows > 0) {
  while ($row = $resultPac->fetch_assoc()) {
    $pacientes[] = $row;
  }
}

$rol = isset($_SESSION['rol']) ? strtolower($_SESSION['rol']) : null;
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;
if ($rol === 'usuario' && $user_id) {
  $query = "SELECT seguimiento_nutricional.ID, Fecha, Peso, IMC, Grasa_Corporal, Observaciones, Usuario_ID, usuarios.Nombre as Nombre_Usuario,
            (SELECT Nutricionista FROM consulta_nutricionales WHERE consulta_nutricionales.Usuario_ID = seguimiento_nutricional.Usuario_ID LIMIT 1) as Nutricionista
            FROM seguimiento_nutricional
            LEFT JOIN usuarios ON seguimiento_nutricional.Usuario_ID = usuarios.ID 
            WHERE seguimiento_nutricional.Usuario_ID = $user_id ORDER BY Fecha DESC";
} else {
  $query = "SELECT seguimiento_nutricional.ID, Fecha, Peso, IMC, Grasa_Corporal, Observaciones, Usuario_ID, usuarios.Nombre as Nombre_Usuario,
            (SELECT Nutricionista FROM consulta_nutricionales WHERE consulta_nutricionales.Usuario_ID = seguimiento_nutricional.Usuario_ID LIMIT 1) as Nutricionista
            FROM seguimiento_nutricional
            LEFT JOIN usuarios ON seguimiento_nutricional.Usuario_ID = usuarios.ID 
            ORDER BY Fecha DESC";
}
$result = $conn->query($query);

$seguimientosDB = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $seguimientosDB[] = [
      'id' => $row['ID'],
      'fecha' => $row['Fecha'],
      'peso' => $row['Peso'],
      'imc' => $row['IMC'],
      'grasa' => $row['Grasa_Corporal'],
      'observaciones' => $row['Observaciones'],
      'usuario_id' => isset($row['Usuario_ID']) ? $row['Usuario_ID'] : null,
      'nombre_usuario' => isset($row['Nombre_Usuario']) ? $row['Nombre_Usuario'] : 'Desconocido',
      'nutricionista' => isset($row['Nutricionista']) ? $row['Nutricionista'] : 'Sin Asignar'
    ];
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NutriVida - Seguimiento</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="seguimiento-nutricional-body">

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
                <a href="Usuarios.php" class="dropdown-item">Usuarios</a>
                <a href="Consulta Nutricional.php" class="dropdown-item">Consulta</a>
                <a href="Plan de Alimentación.php" class="dropdown-item">Planes</a>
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
        SECCIÓN PRINCIPAL - GRÁFICA Y PROGRESO
        ========================================== -->
  <section class="container py-5">
    <div>
      <h1 class="text-center fw-bold">Seguimiento</h1>
      <p class="text-center">Aquí podrás visualizar tu progreso nutricional.</p>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-end align-items-center mt-4 gap-2">
      <input type="text" id="buscarInput" class="form-control"
        style="max-width: <?php echo ($rol === 'usuario') ? '973px' : '840px'; ?>;"
        placeholder="🔍 Buscar por <?php echo ($rol === 'usuario') ? 'nutricionista' : 'paciente'; ?>, fecha u observaciones...">
      <div class="d-flex gap-2 mt-2 mt-md-0">
        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Usuario'): ?>
          <button class="btn btn-pdf-report px-4" onclick="descargarReportePDF()" title="Descargar reporte PDF">
            <i class="fas fa-file-pdf"></i>
          </button>
        <?php endif; ?>
        <button class="btn btn-gradient px-4" onclick="abrirModalBuscar()" title="Búsqueda avanzada"><i
            class="fas fa-filter"></i></button>
        <?php if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Usuario'): ?>
          <button class="btn btn-gradient px-4" onclick="abrirModalAgregar()">Agregar</button>
        <?php endif; ?>
      </div>
    </div>

    <div id="seguimientosContainer" class="row g-4 mt-2 mb-5">
      <!-- Las tarjetas se renderizarán aquí mediante JS -->
    </div>
  </section>

  <!-- ==========================================
        MODALES DE GESTIÓN
        ========================================== -->
  <!-- MODAL BUSCAR -->
  <div id="modalBuscar" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg text-start" style="max-width:520px;margin:auto;">
      <h2 class="fw-bold mb-3 text-center">🔍 Buscar Seguimientos</h2>
      <?php if ($rol !== 'usuario'): ?>
        <label class="fw-bold">Usuario (Paciente)</label>
        <select id="buscarUsuarioFil" class="form-select mb-2">
          <option value="">Cualquiera</option>
          <?php foreach ($pacientes as $pac): ?>
            <option value="<?php echo htmlspecialchars($pac['Nombre']); ?>"><?php echo htmlspecialchars($pac['Nombre']); ?>
            </option>
            <?php
          endforeach; ?>
        </select>
        <?php
      else: ?>
        <label class="fw-bold">Nutricionista</label>
        <select id="buscarNutricionistaFil" class="form-select mb-2">
          <option value="">Cualquiera</option>
          <?php foreach ($nutricionistas as $nutri): ?>
            <option value="<?php echo htmlspecialchars($nutri); ?>"><?php echo htmlspecialchars($nutri); ?></option>
            <?php
          endforeach; ?>
        </select>
        <?php
      endif; ?>
      <label class="fw-bold">Fecha</label>
      <input type="date" id="buscarFechaFil" class="form-control mb-3">
      <div class="d-flex justify-content-between">
        <button class="btn btn-primary" onclick="aplicarFiltros()">Buscar</button>
        <button class="btn btn-gradient" onclick="verTodosSeguimientos()">Ver todos</button>
        <button class="btn btn-danger" onclick="cerrarModalBuscar()">Cancelar</button>
      </div>
    </div>
  </div>

  <!-- MODAL AGREGAR/EDITAR -->
  <div id="modalSeguimiento" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg" style="max-width:520px;margin:auto;">
      <h2 id="modalTitulo" class="fw-bold mb-3 text-center">➕ Agregar Seguimiento</h2>
      <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] !== 'Usuario'): ?>
        <label class="fw-bold">Usuario</label>
        <select id="usuarioSeguimiento" class="form-control mb-2">
          <option value="">Cargando usuarios...</option>
        </select>
        <?php
      endif; ?>
      <label class="fw-bold">Fecha</label>
      <input type="date" id="fechaSeguimiento" class="form-control mb-2">
      <label class="fw-bold">Peso (kg)</label>
      <input type="number" id="pesoSeguimiento" class="form-control mb-2" placeholder="Ej: 70.5" step="0.1">
      <label class="fw-bold">IMC</label>
      <input type="number" id="imcSeguimiento" class="form-control mb-2" placeholder="Ej: 24.5" step="0.1">
      <label class="fw-bold">Grasa Corporal (%)</label>
      <input type="number" id="grasaSeguimiento" class="form-control mb-2" placeholder="Ej: 18.5" step="0.1">
      <label class="fw-bold">Observaciones</label>
      <textarea id="observacionesSeguimiento" class="form-control mb-3" rows="3"
        placeholder="Observaciones adicionales"></textarea>
      <div class="d-flex justify-content-between">
        <button class="btn btn-success" onclick="guardarSeguimiento()">💾 Guardar</button>
        <button class="btn btn-danger" onclick="cerrarModal()">✖ Cancelar</button>
      </div>
    </div>
  </div>

  <!-- MODAL PARA LA GRÁFICA -->
  <!-- MODAL PARA LA GRÁFICA (DASHBOARD PREMIUM - DARK MODE GLASSMORPISM) -->
  <div class="modal fade" id="modalGrafica" tabindex="-1" aria-labelledby="modalGraficaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content border-0 rounded-5 overflow-hidden dashboard-glass-wrapper">

        <div class="modal-header border-0 p-4 pb-2">
          <div class="d-flex align-items-center gap-3">
            <div class="glass-icon-box p-3 rounded-4">
              <i class="fas fa-chart-line fa-2x text-emerald"></i>
            </div>
            <div>
              <h4 class="modal-title fw-bold mb-0 text-white" id="modalGraficaLabel">NutriVida <span
                  class="text-emerald">Analytics</span> Dashboard</h4>
              <p class="text-slate-400 small mb-0">Paciente: <span id="nombreUsuarioGrafica"
                  class="text-white fw-bold"></span></p>
            </div>
          </div>
          <button type="button" class="btn-close-glass rounded-circle position-absolute top-0 end-0 m-4"
            data-bs-dismiss="modal" aria-label="Cerrar"><i class="fas fa-times"></i></button>
        </div>

        <div class="modal-body p-4 pt-2">

          <div class="row g-4 mb-4">
            <!-- PESO -->
            <div class="col-md-4">
              <div class="glass-stat-card p-4 rounded-5">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <div class="stat-label text-slate-400 small fw-medium">Peso Actual</div>
                  <div class="stat-icon-circle bg-emerald-glow"><i class="fas fa-weight-hanging"></i></div>
                </div>
                <div class="d-flex align-items-baseline gap-2 mt-3">
                  <h2 class="fw-bold text-white mb-0" id="currentWeight">-- kg</h2>
                  <span class="trend-badge" id="weightDiff">--</span>
                </div>
                <div class="progress-mini mt-3 rounded-pill overflow-hidden">
                  <div class="progress-mini-bar bg-emerald" style="width: 75%"></div>
                </div>
              </div>
            </div>

            <!-- IMC -->
            <div class="col-md-4">
              <div class="glass-stat-card p-4 rounded-5">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <div class="stat-label text-slate-400 small fw-medium">Estatus Metabólico</div>
                  <div class="stat-icon-circle bg-blue-glow"><i class="fas fa-heartbeat"></i></div>
                </div>
                <div class="d-flex align-items-baseline gap-2 mt-3">
                  <h2 class="fw-bold text-white mb-0" id="currentIMC">--</h2>
                  <span class="status-pill-glass" id="imcStatus">--</span>
                </div>
                <div class="progress-mini mt-3 rounded-pill overflow-hidden">
                  <div class="progress-mini-bar bg-blue" style="width: 60%"></div>
                </div>
              </div>
            </div>

            <!-- GRASA -->
            <div class="col-md-4">
              <div class="glass-stat-card p-4 rounded-5">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <div class="stat-label text-slate-400 small fw-medium">Grasa Corporal</div>
                  <div class="stat-icon-circle bg-rose-glow"><i class="fas fa-fire-alt"></i></div>
                </div>
                <div class="d-flex align-items-baseline gap-2 mt-3">
                  <h2 class="fw-bold text-white mb-0" id="currentFat">-- %</h2>
                  <span class="trend-badge" id="fatDiff">--</span>
                </div>
                <div class="progress-mini mt-3 rounded-pill overflow-hidden">
                  <div class="progress-mini-bar bg-rose" style="width: 45%"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- CHart Area with Border Glow -->
          <div class="glass-chart-wrapper rounded-5 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h6 class="fw-bold text-white mb-0"><i class="fas fa-project-diagram me-2 text-emerald"></i> Historial de
                Evolución</h6>
              <div class="glass-filter-pills">
                <span class="glass-pill active">3 Meses</span>
                <span class="glass-pill">Anual</span>
              </div>
            </div>
            <div style="height: 380px;">
              <canvas id="seguimientoChart"></canvas>
            </div>
          </div>

        </div>

        <div class="modal-footer border-0 p-4 pt-1">
          <button type="button" class="btn-glass-primary w-100 py-3 rounded-4 fw-bold" data-bs-dismiss="modal">REVISIÓN
            FINALIZADA</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../public/js/nutrivida-alerts.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

  <!-- ==========================================
      LÓGICA JAVASCRIPT (FUNCIONALIDADES)
========================================== -->
  <script>
    window.NV_SEGUIMIENTOS = <?php echo json_encode($seguimientosDB); ?>;
    window.NV_SHOW_ACTIONS = <?php echo (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Usuario') ? 'true' : 'false'; ?>;
  </script>
  <!-- JS externos -->
  <script src="../public/js/seguimiento-nutricional.js?v=<?php echo time(); ?>"></script>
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

    /* --- NUTRIVIDA PREMIUM GLASS DASHBOARD THEME --- */
    .dashboard-glass-wrapper {
      background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%) !important;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5);
    }

    .text-emerald {
      color: #10b981;
    }

    .text-slate-400 {
      color: #94a3b8;
    }

    .bg-emerald {
      background-color: #10b981;
    }

    .bg-blue {
      background-color: #3b82f6;
    }

    .bg-rose {
      background-color: #f43f5e;
    }

    .glass-icon-box {
      background: rgba(16, 185, 129, 0.1);
      border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .glass-stat-card {
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(12px);
      transition: all 0.3s ease;
    }

    .glass-stat-card:hover {
      transform: translateY(-8px);
      background: rgba(255, 255, 255, 0.05);
      border-color: rgba(255, 255, 255, 0.15);
    }

    .stat-icon-circle {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
    }

    .bg-emerald-glow {
      background: rgba(16, 185, 129, 0.2);
      box-shadow: 0 0 20px rgba(16, 185, 129, 0.3);
    }

    .bg-blue-glow {
      background: rgba(59, 130, 246, 0.2);
      box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
    }

    .bg-rose-glow {
      background: rgba(244, 63, 94, 0.2);
      box-shadow: 0 0 20px rgba(244, 63, 94, 0.3);
    }

    .trend-badge {
      font-size: 0.75rem;
      padding: 2px 8px;
      border-radius: 6px;
      font-weight: bold;
    }

    .status-pill-glass {
      background: rgba(255, 255, 255, 0.1);
      color: white;
      padding: 4px 12px;
      border-radius: 100px;
      font-size: 0.75rem;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .progress-mini {
      height: 6px;
      background: rgba(255, 255, 255, 0.05);
    }

    .progress-mini-bar {
      height: 100%;
      box-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
    }

    .glass-chart-wrapper {
      background: rgba(0, 0, 0, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.05);
      box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .glass-filter-pills {
      display: flex;
      gap: 8px;
      background: rgba(255, 255, 255, 0.05);
      padding: 4px;
      border-radius: 100px;
      border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .glass-pill {
      padding: 4px 16px;
      border-radius: 100px;
      font-size: 0.7rem;
      cursor: pointer;
      color: #94a3b8;
      transition: all 0.2s;
    }

    .glass-pill.active {
      background: white;
      color: #0f172a;
      font-weight: bold;
    }

    .btn-glass-primary {
      background: linear-gradient(90deg, #10b981 0%, #059669 100%);
      border: none;
      color: white;
      letter-spacing: 1px;
      transition: all 0.3s;
      box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
    }

    .btn-glass-primary:hover {
      transform: scale(1.01);
      filter: brightness(1.1);
      box-shadow: 0 15px 35px rgba(16, 185, 129, 0.4);
    }

    .btn-close-glass {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      color: #94a3b8;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s;
      z-index: 1060;
      /* Asegurar que esté sobre todo */
    }

    .btn-close-glass:hover {
      background: rgba(244, 63, 94, 0.2);
      color: #f43f5e;
      border-color: rgba(244, 63, 94, 0.3);
    }

    /* MODAL ESTÁNDAR (IGUAL QUE RECORDATORIOS) */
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
    }

    /* BOTÓN REPORTE PDF */
    .btn-pdf-report {
      background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
      color: white;
      border: none;
      font-weight: 600;
      border-radius: 8px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
    }

    .btn-pdf-report:hover {
      background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(220, 38, 38, 0.35);
    }

    .btn-pdf-report:active {
      transform: translateY(0);
    }
  </style>
  <?php $conn->close(); ?>
</body>

</html>