<?php

/**
 * Gestión de Pagos - NutriVida
 * Muestra el historial de pagos y permite a nutricionistas gestionar nuevas entradas.
 */
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: Login.php");
  exit();
}
include '../config/conexion.php';
$conn = obtenerConexion();

// Obtener pagos de la base de datos
$rol = isset($_SESSION['rol']) ? strtolower($_SESSION['rol']) : null;
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;
if ($rol === 'usuario' && $user_id) {
  $query = "SELECT pagos.ID, pagos.Concepto, pagos.Fecha, pagos.Monto, pagos.Estado, pagos.Usuario_ID, usuarios.Nombre as nombre_usuario,
            (SELECT Nutricionista FROM consulta_nutricionales WHERE consulta_nutricionales.Usuario_ID = pagos.Usuario_ID LIMIT 1) as Nutricionista
            FROM pagos
            LEFT JOIN usuarios ON pagos.Usuario_ID = usuarios.ID 
            WHERE pagos.Usuario_ID = $user_id ORDER BY pagos.Fecha DESC";
} else {
  $query = "SELECT pagos.ID, pagos.Concepto, pagos.Fecha, pagos.Monto, pagos.Estado, pagos.Usuario_ID, usuarios.Nombre as nombre_usuario,
            (SELECT Nutricionista FROM consulta_nutricionales WHERE consulta_nutricionales.Usuario_ID = pagos.Usuario_ID LIMIT 1) as Nutricionista
            FROM pagos
            LEFT JOIN usuarios ON pagos.Usuario_ID = usuarios.ID 
            ORDER BY pagos.Fecha DESC";
}
$result = $conn->query($query);

$pagosDB = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $pagosDB[] = [
      'id' => $row['ID'],
      'concepto' => $row['Concepto'],
      'fecha' => $row['Fecha'],
      'monto' => $row['Monto'],
      'estado' => $row['Estado'],
      'usuario_id' => isset($row['Usuario_ID']) ? $row['Usuario_ID'] : null,
      'nombre_usuario' => isset($row['nombre_usuario']) ? $row['nombre_usuario'] : 'Sin asignar',
      'nutricionista' => isset($row['Nutricionista']) ? $row['Nutricionista'] : 'Sin asignar'
    ];
  }
}

// Obtener lista de nutricionistas únicos para el select de filtros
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
    $pacientes[] = $row['Nombre'];
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NutriVida - Pagos</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="pagos-body">

  <!-- ==========================================
        BARRA DE NAVEGACIÓN (NAVBAR)
  ========================================== -->
  <nav class="navbar navbar-expand-lg navbar-dark header-custom fixed-top">
    <div class="container-fluid">

      <a class="navbar-brand d-flex align-items-center gap-2" href="Inicio.php">
        <img src="../public/img/nutrivida.png" class="logo-icon">
        <span class="logo-text">NutriVida</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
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
                <a href="Recetas Saludables.php" class="dropdown-item">Recetas</a>
                <a href="Recordatorios.php" class="dropdown-item">Recordatorios</a>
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
                <a href="Recetas Saludables.php" class="dropdown-item">Recetas</a>
                <a href="Recordatorios.php" class="dropdown-item">Recordatorios</a>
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
        SECCIÓN PRINCIPAL - LISTADO DE PAGOS
  ========================================== -->
  <div class="container py-5">

    <h1 class="text-center fw-bold">Pagos</h1>
    <p class="text-center">Visualiza el historial y estado de tus pagos.</p>

    <div class="d-flex flex-column flex-md-row justify-content-end align-items-center mt-4 gap-2">
      <input type="text" id="buscarPagoInput" class="form-control"
        style="max-width: <?php echo ($rol === 'usuario') ? '1100px' : '840px'; ?>;"
        placeholder="🔍 Buscar por <?php echo ($rol === 'usuario') ? 'nutricionista' : 'usuario'; ?>, concepto, fecha o estado...">
      <div class="d-flex gap-2 mt-2 mt-md-0">
        <button class="btn btn-gradient px-4" onclick="abrirModalBuscar()" title="Búsqueda avanzada"><i
            class="fas fa-filter"></i></button>
        <?php if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Usuario'): ?>
          <button class="btn btn-gradient px-4" onclick="abrirModalAgregarPago()">Agregar</button>
          <?php
        endif; ?>
      </div>
    </div>

    <div id="pagosContainer" class="row g-4 mt-2 mb-5">
      <!-- Las tarjetas de pagos se renderizarán aquí mediante JS -->
    </div>
  </div>

  <!-- ==========================================
        MODALES DE GESTIÓN (BÚSQUEDA Y EDICIÓN)
  ========================================== -->
  <!-- MODAL BUSCAR -->
  <div id="modalBuscar" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg text-start" style="max-width:520px;margin:auto;">
      <h2 class="fw-bold mb-3 text-center">🔍 Buscar Pagos</h2>

      <?php if ($rol !== 'usuario'): ?>
        <label class="fw-bold">Usuario (Paciente)</label>
        <select id="buscarUsuarioFil" class="form-select mb-2">
          <option value="">Cualquiera</option>
          <?php foreach ($pacientes as $nombre_pac): ?>
            <option value="<?php echo htmlspecialchars($nombre_pac); ?>"><?php echo htmlspecialchars($nombre_pac); ?>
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

      <label class="fw-bold">Estado</label>
      <select id="buscarEstadoFil" class="form-select mb-2">
        <option value="">Cualquiera</option>
        <option value="Pagado">Pagado</option>
        <option value="Pendiente">Pendiente</option>
        <option value="Vencido">Vencido</option>
        <option value="Cancelado">Cancelado</option>
      </select>

      <label class="fw-bold">Fecha</label>
      <input type="date" id="buscarFechaFil" class="form-control mb-3">

      <div class="d-flex justify-content-between">
        <button class="btn btn-primary" onclick="aplicarFiltros()">Buscar</button>
        <button class="btn btn-gradient" onclick="verTodosPagos()">Ver todos</button>
        <button class="btn btn-danger" onclick="cerrarModalBuscar()">Cancelar</button>
      </div>
    </div>
  </div>

  <!-- Modal para agregar/editar pago -->
  <div id="modalPago" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg" style="max-width:520px;margin:auto;">
      <form id="formPago">
        <h2 id="modalTituloPago" class="fw-bold mb-3 text-center">✏️ Editar Pago</h2>
        <?php if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Usuario'): ?>
          <label class="fw-bold">Usuario</label>
          <select id="usuarioPago" name="usuario_id" class="form-control mb-2">
            <option value="">Cargando usuarios...</option>
          </select>
          <?php
        else: ?>
          <input type="hidden" id="usuarioPago" name="usuario_id"
            value="<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; ?>">
          <?php
        endif; ?>
        <label class="fw-bold">Concepto</label>
        <input type="text" id="conceptoPago" name="concepto" class="form-control mb-2" placeholder="Concepto del pago"
          required>
        <label class="fw-bold">Fecha</label>
        <input type="date" id="fechaPago" name="fecha" class="form-control mb-2" required>
        <label class="fw-bold">Monto</label>
        <input type="number" id="montoPago" name="monto" class="form-control mb-2" placeholder="Monto" min="0"
          step="0.01" required>
        <label class="fw-bold">Estado</label>
        <select id="estadoPago" name="estado" class="form-select mb-3" required>
          <option value="" disabled selected>Seleccione estado</option>
          <option value="Pagado">Pagado</option>
          <option value="Pendiente">Pendiente</option>
          <option value="Vencido">Vencido</option>
          <option value="Cancelado">Cancelado</option>
        </select>
        <div class="d-flex justify-content-between">
          <button type="submit" class="btn btn-success">💾 Guardar</button>
          <button type="button" class="btn btn-danger" onclick="cerrarModalPago()">✖ Cancelar</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../public/js/nutrivida-alerts.js"></script>

  <!-- Datos PHP para JavaScript -->
  <script>
    window.NV_PAGOS = <?php echo json_encode($pagosDB); ?>;
    window.NV_SHOW_ACTIONS = <?php echo (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Usuario') ? 'true' : 'false'; ?>;
  </script>

  <!-- JS externos -->
  <script src="../public/js/pagos.js?v=<?php echo time(); ?>"></script>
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