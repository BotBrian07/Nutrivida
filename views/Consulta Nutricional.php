<?php
/**
 * Consulta Nutricional - NutriVida
 * Gestión de citas y consultas con nutricionistas certificados.
 */
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: Login.php");
  exit();
}
include '../config/conexion.php';
$conn = obtenerConexion();

// Obtener lista de nutricionistas únicos para el select
$nutricionistas = [];
$queryNutri = "SELECT DISTINCT Nutricionista FROM consulta_nutricionales ORDER BY Nutricionista";
$resultNutri = $conn->query($queryNutri);
if ($resultNutri && $resultNutri->num_rows > 0) {
  while ($row = $resultNutri->fetch_assoc()) {
    $nutricionistas[] = $row['Nutricionista'];
  }
}

// Obtener datos del nutricionista actual (si está logueado)
$nombre_actual = $_SESSION['usuario'] ?? '';
$especialidad_actual = '';
if (isset($_SESSION['user_id'])) {
  $stmt_esp = $conn->prepare("SELECT Especialidad FROM perfil_usuario WHERE usuario_id = ?");
  $stmt_esp->bind_param("i", $_SESSION['user_id']);
  $stmt_esp->execute();
  $result_esp = $stmt_esp->get_result();
  if ($row_esp = $result_esp->fetch_assoc()) {
    $especialidad_actual = $row_esp['Especialidad'];
  }
  $stmt_esp->close();
}

// Obtener lista de usuarios para asignar
$pacientes = [];
$queryPac = "SELECT ID, Nombre FROM usuarios WHERE Rol = 'Usuario' ORDER BY Nombre";
$resultPac = $conn->query($queryPac);
if ($resultPac && $resultPac->num_rows > 0) {
  while ($row = $resultPac->fetch_assoc()) {
    $pacientes[] = $row;
  }
}

// Obtener todas las consultas inicialmente (Filtradas según rol)
$user_id_sesion = $_SESSION['user_id'] ?? 0;
$rol_sesion = $_SESSION['rol'] ?? 'Usuario';

if ($rol_sesion === 'Nutricionista') {
  // Si es nutricionista, ve las consultas que ÉL creó
  $query = "SELECT c.ID, c.Usuario_ID, u.Nombre as Nombre_Usuario, c.Nutricionista, c.Especialidad, c.Fecha_Disponible, c.Horario, c.Link_Sesion, c.Estado 
              FROM consulta_nutricionales c 
              LEFT JOIN usuarios u ON c.Usuario_ID = u.ID 
              WHERE c.Nutricionista = '$nombre_actual' 
              ORDER BY c.ID";
} else {
  // Si es usuario, solo ve las consultas que TIENE ASIGNADAS
  $query = "SELECT c.ID, c.Usuario_ID, c.Nutricionista, c.Especialidad, c.Fecha_Disponible, c.Horario, c.Link_Sesion, c.Estado 
              FROM consulta_nutricionales c 
              WHERE c.Usuario_ID = '$user_id_sesion' 
              ORDER BY c.ID";
}

$result = $conn->query($query);

$consultasDB = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $consultasDB[] = [
      'id' => $row['ID'],
      'usuario_id' => $row['Usuario_ID'] ?? null,
      'nombre_usuario' => $row['Nombre_Usuario'] ?? 'Sin asignar',
      'nutricionista' => $row['Nutricionista'],
      'especialidad' => $row['Especialidad'],
      'fecha' => $row['Fecha_Disponible'],
      'horario' => $row['Horario'],
      'link_sesion' => $row['Link_Sesion'],
      'estado' => $row['Estado']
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
  <title>NutriVida - Consulta</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="consulta-nutricional-body">

  <!-- ==========================================
        BARRA DE NAVEGACIÓN (NAVBAR)
        ========================================== -->
  <nav class="navbar navbar-expand-lg navbar-dark header-custom fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center gap-2" href="Inicio.php">
        <img src="../public/img/NutriVida.png" alt="NutriVida" class="logo-icon" />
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
                <a href="Usuarios.php" class="dropdown-item">Usuarios</a>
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

          <!-- Perfil Mobile -->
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

          <!-- Perfil Desktop -->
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
        SECCIÓN PRINCIPAL - GESTIÓN DE CONSULTAS
        ========================================== -->
  <section class="container py-5">
    <div>
      <h1 class="text-center fw-bold">Consulta Nutricional</h1>
      <p class="text-center">Gestión de consultas con nutricionistas certificados.</p>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-end align-items-center mt-4 gap-2">
      <input type="text" id="buscarInput" class="form-control"
        style="max-width: <?php echo ($rol_sesion === 'Usuario') ? '973px' : '840px'; ?>;"
        placeholder="🔍 Buscar por <?php echo ($rol_sesion === 'Usuario') ? 'nutricionista' : 'paciente'; ?>, especialidad o estado...">
      <div class="d-flex gap-2 mt-2 mt-md-0">
        <div class="view-toggle-premium p-1 rounded-pill bg-light border me-1">
          <button id="btnListView" class="btn btn-toggle active rounded-pill px-3 py-1" onclick="switchView('list')"
            title="Vista de Tarjetas"><i class="fas fa-th-large"></i></button>
          <button id="btnCalendarView" class="btn btn-toggle rounded-pill px-3 py-1" onclick="switchView('calendar')"
            title="Vista de Calendario"><i class="fas fa-calendar-alt"></i></button>
        </div>

        <button class="btn btn-gradient px-4" onclick="abrirModalBuscar()" title="Búsqueda avanzada"><i
            class="fas fa-filter"></i></button>
        <?php if ($rol_sesion === 'Nutricionista' || strtolower($rol_sesion) === 'admin'): ?>
          <button class="btn btn-gradient px-4" onclick="abrirModalAgregar()"><i class="fas fa-plus"></i></button>
          <?php
        endif; ?>
      </div>
    </div>

    <!-- VISTA DE LISTA (DEFAULT) -->
    <div id="consultasContainer" class="row g-4 mt-2 mb-5">
      <!-- Las tarjetas de consultas se renderizarán aquí mediante JS -->
    </div>

    <!-- VISTA DE CALENDARIO (HIDDEN) -->
    <div id="calendarContainer" class="mt-4 mb-5 d-none">
      <div class="calendar-glass-wrapper p-4 rounded-5">
        <div id="calendar"></div>
      </div>
    </div>
  </section>

  <!-- ==========================================
        MODALES DE GESTIÓN (BÚSQUEDA Y EDICIÓN)
  ========================================== -->
  <!-- MODAL BUSCAR -->
  <div id="modalBuscar" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg" style="max-width:520px;margin:auto;">
      <h2 class="fw-bold mb-3 text-center">🔍 Buscar Consultas</h2>
      <?php if ($rol_sesion !== 'Nutricionista'): ?>
        <label class="fw-bold">Nutricionista</label>
        <select id="buscarNutricionista" class="form-select mb-2">
          <option value="">Cualquiera</option>
          <?php foreach ($nutricionistas as $nutri): ?>
            <option value="<?php echo htmlspecialchars($nutri); ?>"><?php echo htmlspecialchars($nutri); ?></option>
            <?php
          endforeach; ?>
        </select>
        <?php
      endif; ?>

      <?php if ($rol_sesion === 'Nutricionista' || $rol_sesion === 'Admin'): ?>
        <label class="fw-bold">Usuario (Paciente)</label>
        <select id="buscarUsuario" class="form-select mb-2">
          <option value="">Cualquiera</option>
          <?php foreach ($pacientes as $pac): ?>
            <option value="<?php echo $pac['ID']; ?>"><?php echo htmlspecialchars($pac['Nombre']); ?></option>
            <?php
          endforeach; ?>
        </select>
        <?php
      endif; ?>

      <label class="fw-bold">Especialidad</label>
      <input type="text" id="buscarEspecialidad" class="form-control mb-2" placeholder="Ej: Deportiva">

      <label class="fw-bold">Fecha</label>
      <input type="date" id="buscarFecha" class="form-control mb-3">

      <div class="d-flex justify-content-between">
        <button class="btn btn-primary" onclick="buscarConsultas()">Buscar</button>
        <button class="btn btn-gradient" onclick="verTodasConsultas()">Ver todas</button>
        <button class="btn btn-danger" onclick="cerrarModalBuscar()">Cancelar</button>
      </div>
    </div>
  </div>

  <!-- MODAL AGREGAR / EDITAR -->
  <div id="modalAgregar" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg" style="max-width:520px;margin:auto;">
      <h2 id="modalTitulo" class="fw-bold mb-3 text-center">➕ Agregar Consulta</h2>
      <label class="fw-bold">Nutricionista</label>
      <input type="text" id="nombreNutricionista" class="form-control mb-2"
        value="<?php echo htmlspecialchars($nombre_actual); ?>" readonly>

      <label class="fw-bold">Especialidad</label>
      <input type="text" id="especialidad" class="form-control mb-2"
        value="<?php echo htmlspecialchars($especialidad_actual); ?>">

      <label class="fw-bold">Asignar a Usuario</label>
      <select id="usuarioAsignado" class="form-select mb-2">
        <option value="">Seleccione...</option>
        <?php foreach ($pacientes as $pac): ?>
          <option value="<?php echo $pac['ID']; ?>"><?php echo htmlspecialchars($pac['Nombre']); ?></option>
          <?php
        endforeach; ?>
      </select>

      <label class="fw-bold">Fecha Disponible</label>
      <input type="date" id="fechaDisponible" class="form-control mb-2">

      <label class="fw-bold">Horario</label>
      <input type="time" id="horario" class="form-control mb-2">

      <label class="fw-bold">Link Sesión (Meet/Zoom)</label>
      <input type="text" id="linkSesion" class="form-control mb-2" placeholder="https://meet.google.com/xxx">

      <label class="fw-bold">Estado</label>
      <select id="estado" class="form-select mb-3">
        <option value="Pendiente">Pendiente</option>
        <option value="Completado">Completado</option>
        <option value="Cancelado">Cancelado</option>
      </select>

      <div class="d-flex justify-content-between">
        <button class="btn btn-success" onclick="guardarConsulta()">💾 Guardar</button>
        <button class="btn btn-danger" onclick="cerrarModalAgregar()">✖ Cancelar</button>
      </div>
    </div>
  </div>


  <!-- ==========================================
      LÓGICA DE MENÚ PERFIL Y SECCIONES
    ========================================== -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../public/js/nutrivida-alerts.js"></script>
  <script>
    window.NV_CONSULTAS = <?php echo json_encode($consultasDB); ?>;
    window.NV_ROL = <?php echo isset($_SESSION['rol']) ? json_encode($_SESSION['rol']) : 'null'; ?>;
    window.NV_NOMBRE_ACTUAL = <?php echo json_encode($nombre_actual); ?>;
    window.NV_ESPECIALIDAD_ACTUAL = <?php echo json_encode($especialidad_actual); ?>;
  </script>
  <!-- JS externos -->
  <script src="../public/js/consulta-nutricional.js?v=<?php echo time(); ?>"></script>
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

    /* --- PREMIUM CALENDAR & TOGGLE UI --- */
    .view-toggle-premium {
      background: #f1f5f9;
      display: inline-flex;
      border: 1px solid #e2e8f0;
    }

    .btn-toggle {
      border: none;
      background: transparent;
      color: #64748b;
      font-size: 0.9rem;
      font-weight: 700;
      transition: all 0.3s;
    }

    .btn-toggle.active {
      background: #fff;
      color: #0f172a;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    /* --- PREMIUM CALENDAR OVERHAUL --- */
    .calendar-glass-wrapper {
      background: #0f172a !important;
      /* Base sólida oscura */
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 40px 100px rgba(0, 0, 0, 0.4);
      overflow: hidden;
    }

    #calendar {
      color: #f1f5f9;
      padding: 10px;
    }

    /* Grid Styling */
    .fc-theme-standard td,
    .fc-theme-standard th {
      border: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    .fc-daygrid-day {
      transition: background 0.2s;
    }

    .fc-daygrid-day:hover {
      background: rgba(255, 255, 255, 0.02);
    }

    /* Numbers and Headings */
    .fc-daygrid-day-number {
      font-size: 0.95rem;
      font-weight: 600;
      color: #94a3b8;
      padding: 12px !important;
      text-decoration: none !important;
    }

    .fc-col-header-cell {
      background: rgba(15, 23, 42, 0.5);
      padding: 15px 0 !important;
      border: none !important;
    }

    .fc-col-header-cell-cushion {
      text-transform: uppercase;
      font-size: 0.7rem;
      letter-spacing: 1.5px;
      font-weight: 800;
      color: rgba(15, 23, 42, 0.5) !important;
      /* Emerald Headers */
      text-decoration: none !important;
    }

    /* Toolbar */
    .fc-toolbar-title {
      font-size: 1.4rem !important;
      font-weight: 800 !important;
      color: #fff;
      text-transform: capitalize;
    }

    .fc-button-primary {
      background: rgba(255, 255, 255, 0.05) !important;
      border: 1px solid rgba(255, 255, 255, 0.1) !important;
      padding: 8px 16px !important;
      font-size: 0.85rem !important;
      font-weight: 700 !important;
      border-radius: 10px !important;
      transition: all 0.3s !important;
      margin-right: 5px !important;
      /* Separar botones individuales */
    }

    .fc-button-group {
      gap: 10px;
      /* Separar grupos de botones (las flechas entre sí) */
    }

    .fc-toolbar-chunk:nth-child(1) {
      display: flex;
      gap: 15px;
      /* Más espacio entre flechas y el botón 'Hoy' */
    }

    .fc-toolbar-chunk:nth-child(3) {
      display: flex;
      gap: 10px;
      /* Separar Mes, Semana, Día */
    }

    .fc-button-primary:hover {
      background: rgba(255, 255, 255, 0.1) !important;
      border-color: #10b981 !important;
    }

    .fc-button-active {
      background: #10b981 !important;
      border-color: #10b981 !important;
      box-shadow: 0 0 15px rgba(16, 185, 129, 0.3) !important;
    }

    /* --- LIMPIEZA Y AJUSTE DE CITAS --- */
    .fc-daygrid-event-dot {
      display: none !important;
      /* Eliminar el punto rojo/verde genérico */
    }

    /* Asegurar que el número del día esté bien posicionado */
    .fc-daygrid-day-top {
      display: flex;
      justify-content: flex-end;
      padding: 2px !important;
    }

    .fc-event-title {
      font-weight: 700;
      padding-left: 2px;
    }

    /* Events (Citas) - Diseño Profesional Premium */
    .fc-event {
      background: rgba(16, 185, 129, 0.25) !important;
      /* Más oscuro para contraste */
      border: none !important;
      border-left: 4px solid #10b981 !important;
      border-radius: 4px !important;
      padding: 6px 12px !important;
      margin: 4px 6px !important;
      font-weight: 800 !important;
      /* Más negrita */
      font-size: 0.75rem !important;
      color: #ffffff !important;
      text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
      /* Sombra para legibilidad */
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
      transition: all 0.2s ease;
      cursor: pointer;
    }

    .fc-v-event {
      border-left: 4px solid #10b981 !important;
    }

    /* Solo ver la hora, ocultar el título */
    .fc-event-title {
      display: none !important;
    }

    /* Centrar la hora en el centro de la píldora para un look más limpio */
    .fc-event-time {
      font-size: 0.85rem !important;
      font-weight: 800 !important;
      width: 100% !important;
      text-align: center !important;
      color: #10b981 !important;
      /* Hora en Verde Esmeralda */
      text-shadow: none !important;
      /* Quitamos sombra para que sea más limpio */
    }

    .fc-event:hover {
      transform: translateX(4px);
      background: rgba(16, 185, 129, 0.2) !important;
      box-shadow: 0 6px 15px rgba(16, 185, 129, 0.2);
    }

    /* Today Highlight */
    .fc-day-today {
      background: rgba(16, 185, 129, 0.03) !important;
    }

    .fc-day-today .fc-daygrid-day-number {
      background: #10b981;
      color: #fff !important;
      border-radius: 6px;
      padding: 4px 8px !important;
      margin: 8px;
    }

    .btn-gradient {
      background: linear-gradient(135deg, #6FBE4A 0%, #4b9e25 100%);
      color: white;
      border: none;
      transition: all 0.3s ease;
      border-radius: 100px;
    }

    /* --- OPTIMIZACIÓN RESPONSIVE CALENDARIO --- */
    @media (max-width: 768px) {
      .fc-toolbar {
        flex-direction: column !important;
        gap: 1rem;
      }

      /* Forzar que el título (chunk del centro) aparezca primero */
      .fc-toolbar-chunk:nth-child(2) {
        order: -1;
        text-align: center;
        width: 100%;
      }

      .fc-toolbar-chunk:nth-child(1),
      .fc-toolbar-chunk:nth-child(3) {
        width: 100%;
        display: flex;
        justify-content: center;
        gap: 5px;
      }

      .fc-button-primary {
        padding: 6px 12px !important;
        font-size: 0.8rem !important;
        flex-grow: 1;
        /* Botones más grandes en móvil */
      }

      .calendar-glass-wrapper {
        padding: 15px 10px !important;
      }

      /* Evitar que la hora se salga en celdas pequeñas */
      .fc-event {
        margin: 1px !important;
        padding: 2px 4px !important;
        max-width: 95% !important;
        overflow: hidden !important;
      }

      .fc-event-time {
        font-size: 0.65rem !important;
        letter-spacing: -0.5px !important;
      }
    }

    /* MODAL ESTÁNDAR (IGUAL QUE RECORDATORIOS/SEGUIMIENTO) */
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
      /* Fondo oscuro al abrir */
      align-items: center;
      justify-content: center;
    }

    .modal-content {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
      border: none;
    }
  </style>
  <?php $conn->close(); ?>
</body>

</html>