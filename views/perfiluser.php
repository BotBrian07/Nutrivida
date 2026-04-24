<?php
/**
 * Perfil de Usuario - NutriVida
 * Visualización y edición de datos personales, de salud y avatar.
 */
session_start();
require_once '../config/conexion.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario']) || !isset($_SESSION['user_id'])) {
  header('Location: Login.php');
  exit;
}

$user_id = $_SESSION['user_id'];
$conn = obtenerConexion();

// Obtener datos del usuario desde la base de datos
$stmt = $conn->prepare("SELECT ID, Nombre, Correo, Rol, Fecha_registro FROM usuarios WHERE ID = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  header('Location: Login.php');
  exit;
}

$usuario = $result->fetch_assoc();
$stmt->close();

// Obtener datos extendidos de perfil_usuario
$stmt2 = $conn->prepare("SELECT fecha_nacimiento, genero, telefono, direccion, altura, peso, objetivo, Especialidad, avatar, Enfermedades, Estado FROM perfil_usuario WHERE usuario_id = ?");
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$result2 = $stmt2->get_result();
if ($result2->num_rows > 0) {
  $perfil = $result2->fetch_assoc();
  $usuario['fecha_nacimiento'] = $perfil['fecha_nacimiento'] ?? null;
  $usuario['genero'] = $perfil['genero'] ?? null;
  $usuario['telefono'] = $perfil['telefono'] ?? null;
  $usuario['direccion'] = $perfil['direccion'] ?? null;
  $usuario['altura'] = $perfil['altura'] ?? null;
  $usuario['peso'] = $perfil['peso'] ?? null;
  $usuario['objetivo'] = $perfil['objetivo'] ?? null;
  $usuario['especialidad'] = $perfil['Especialidad'] ?? null;
  $usuario['avatar'] = $perfil['avatar'] ?? null;
  $usuario['enfermedades'] = $perfil['Enfermedades'] ?? null;
  $usuario['estado'] = $perfil['Estado'] ?? 'Libre';
} else {
  $usuario['fecha_nacimiento'] = null;
  $usuario['genero'] = null;
  $usuario['telefono'] = null;
  $usuario['direccion'] = null;
  $usuario['altura'] = null;
  $usuario['peso'] = null;
  $usuario['objetivo'] = null;
  $usuario['especialidad'] = null;
  $usuario['avatar'] = null;
  $usuario['enfermedades'] = null;
  $usuario['estado'] = 'Libre';
}
$stmt2->close();

// Procesar actualización del perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'actualizar_perfil') {
  header('Content-Type: application/json');

  $nombre = trim($_POST['nombre']);
  $correo = trim($_POST['correo']);

  $stmt = $conn->prepare("UPDATE usuarios SET Nombre = ?, Correo = ? WHERE ID = ?");
  $stmt->bind_param("ssi", $nombre, $correo, $user_id);

  if ($stmt->execute()) {
    $_SESSION['usuario'] = $nombre;
    $_SESSION['email'] = $correo;
    echo json_encode(['success' => true, 'message' => 'Perfil actualizado correctamente']);
  } else {
    echo json_encode(['success' => false, 'message' => 'Error al actualizar el perfil']);
  }
  $stmt->close();
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NutriVida - Mi Perfil</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="perfil-usuario-body">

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

          <!-- Botón perfil mobile -->
          <li class="nav-item d-lg-none">
            <div class="position-relative">
              <?php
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

          <!-- Botón perfil desktop -->
          <li class="nav-item d-none d-lg-block">
            <div class="position-relative">
              <?php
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
        SECCIÓN PRINCIPAL - TARJETA DE PERFIL
  ========================================== -->
  <section class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
          <!-- Header del perfil -->
          <div class="card-header text-white text-center py-4"
            style="background: linear-gradient(135deg, #6FBE4A 0%, #4b9e25 100%);">
            <h2 class="mb-0 fw-bold">
              <i class="fas fa-user-circle me-2"></i>Mi Perfil
            </h2>
          </div>

          <div class="card-body p-4" style="background-color: #ecdcac;">
            <div class="row">
              <!-- Columna izquierda - Avatar y acciones -->
              <div class="col-md-4 text-center mb-4 mb-md-0">
                <div class="mb-3">
                  <?php if (!empty($usuario['avatar'])): ?>
                    <?php
                    $avatarPath = $usuario['avatar'];
                    $avatarPath = '../public/' . $usuario['avatar'];
                    ?>
                    <img id="avatarPerfil" src="<?php echo htmlspecialchars($avatarPath); ?>" alt="Avatar"
                      class="img-fluid rounded-circle shadow"
                      style="width: 200px; height: 200px; object-fit: cover; border: 5px solid #6FBE4A;">
                  <?php else: ?>
                    <img id="avatarPerfil"
                      src="https://api.dicebear.com/7.x/avataaars/svg?seed=<?php echo urlencode($usuario['Nombre']); ?>&backgroundColor=e0e0e0"
                      alt="Avatar" class="img-fluid rounded-circle shadow"
                      style="width: 200px; height: 200px; object-fit: cover; border: 5px solid #6FBE4A;">
                  <?php endif; ?>
                </div>
                <form id="formAvatar" action="../app/controllers/subir_avatar.php" method="POST"
                  enctype="multipart/form-data" style="display:none;">
                  <input type="file" id="inputAvatar" name="avatar" accept="image/*">
                </form>
                <h3 id="nombreUsuario" class="fw-bold text-dark mb-2">
                  <?php echo htmlspecialchars($usuario['Nombre']); ?>
                </h3>
                <p id="rolUsuario" class="text-muted mb-3">
                  <i class="fas fa-briefcase me-1"></i>
                  <span class="badge bg-success"><?php echo htmlspecialchars($usuario['Rol']); ?></span>
                </p>
                <button class="btn btn-gradient w-100 mb-2" onclick="editarPerfil()">
                  <i class="fas fa-edit me-2"></i>Editar Perfil
                </button>
                <button class="btn btn-gradient w-100"
                  onclick="document.getElementById('inputAvatar').click(); return false;">
                  <i class="fas fa-camera me-2"></i>Cambiar Avatar
                </button>
                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Admin'): ?>
                  <button class="btn btn-gradient w-100 mt-2" onclick="location.href='admin_planes.php'">
                    <i class="fas fa-cogs me-2"></i>CMS
                  </button>
                <?php endif; ?>
                <script>
                  // Subida automática al seleccionar archivo
                  document.addEventListener('DOMContentLoaded', function () {
                    var inputAvatar = document.getElementById('inputAvatar');
                    if (inputAvatar) {
                      inputAvatar.addEventListener('change', function () {
                        if (inputAvatar.files.length > 0) {
                          document.getElementById('formAvatar').submit();
                        }
                      });
                    }
                  });
                </script>
              </div>

              <!-- Columna derecha - Información -->
              <div class="col-md-8">
                <div class="mb-4">
                  <h4 class="fw-bold text-success mb-3">
                    <i class="fas fa-info-circle me-2"></i>Información Personal
                  </h4>
                  <div class="row g-3">
                    <div class="col-12">
                      <div class="info-item p-3 rounded bg-light">
                        <label class="text-muted small mb-1"><i class="fas fa-envelope me-1"></i>Correo
                          Electrónico</label>
                        <p id="correoUsuario" class="mb-0 fw-bold"><?php echo htmlspecialchars($usuario['Correo']); ?>
                        </p>
                      </div>
                    </div>
                    <?php if ($usuario['Rol'] !== 'Admin'): ?>
                      <div class="col-md-6">
                        <div class="info-item p-3 rounded bg-light">
                          <label class="text-muted small mb-1"><i class="fas fa-birthday-cake me-1"></i>Edad</label>
                          <p id="edadUsuario" class="mb-0 fw-bold">-</p>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="info-item p-3 rounded bg-light">
                          <label class="text-muted small mb-1"><i class="fas fa-venus-mars me-1"></i>Género</label>
                          <p id="generoUsuario" class="mb-0 fw-bold">-</p>
                        </div>
                      </div>
                    <?php endif; ?>
                    <div class="<?php echo ($usuario['Rol'] === 'Admin') ? 'col-12' : 'col-md-6'; ?>">
                      <div class="info-item p-3 rounded bg-light">
                        <label class="text-muted small mb-1"><i class="fas fa-phone me-1"></i>Teléfono</label>
                        <p id="telefonoUsuario" class="mb-0 fw-bold">
                          <?php echo !empty($usuario['telefono']) ? htmlspecialchars($usuario['telefono']) : 'No registrado'; ?>
                        </p>
                      </div>
                    </div>
                    <?php if ($usuario['Rol'] !== 'Admin'): ?>
                      <div class="col-md-6">
                        <div class="info-item p-3 rounded bg-light">
                          <label class="text-muted small mb-1"><i class="fas fa-map-marker-alt me-1"></i>Dirección</label>
                          <p id="direccionUsuario" class="mb-0 fw-bold">
                            <?php echo !empty($usuario['direccion']) ? htmlspecialchars($usuario['direccion']) : 'No registrada'; ?>
                          </p>
                        </div>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>

                <?php if ($usuario['Rol'] === 'Usuario'): ?>
                  <div class="mb-4">
                    <h4 class="fw-bold text-success mb-3">
                      <i class="fas fa-heartbeat me-2"></i>Datos de Salud
                    </h4>
                    <div class="row g-3">
                      <div class="col-md-3 col-6">
                        <div class="info-item p-3 rounded bg-light text-center">
                          <label class="text-muted small mb-1"><i class="fas fa-ruler-vertical me-1"></i>Altura</label>
                          <p id="tallaUsuario" class="mb-0 fw-bold fs-5 text-info">
                            <?php echo !empty($usuario['altura']) ? htmlspecialchars($usuario['altura']) . ' cm' : '-'; ?>
                          </p>
                        </div>
                      </div>
                      <div class="col-md-3 col-6">
                        <div class="info-item p-3 rounded bg-light text-center">
                          <label class="text-muted small mb-1"><i class="fas fa-weight me-1"></i>Peso</label>
                          <p id="pesoUsuario" class="mb-0 fw-bold fs-5 text-primary">
                            <?php echo !empty($usuario['peso']) ? htmlspecialchars($usuario['peso']) . ' kg' : '-'; ?></p>
                        </div>
                      </div>
                      <div class="col-md-3 col-6">
                        <div class="info-item p-3 rounded bg-light text-center">
                          <label class="text-muted small mb-1"><i class="fas fa-chart-line me-1"></i>IMC</label>
                          <p id="imcUsuario" class="mb-0 fw-bold fs-5 text-warning">-</p>
                        </div>
                      </div>
                      <div class="col-md-3 col-6">
                        <div class="info-item p-3 rounded bg-light text-center">
                          <label class="text-muted small mb-1"><i class="fas fa-bullseye me-1"></i>Estado</label>
                          <p id="estadoUsuario" class="mb-0 fw-bold fs-6 text-success">-</p>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="info-item p-3 rounded bg-light">
                          <label class="text-muted small mb-1"><i class="fas fa-hospital me-1"></i>Enfermedades</label>
                          <p id="enfermedadesUsuario" class="mb-0 fw-bold">-</p>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endif; ?>

                <div>
                  <h4 class="fw-bold text-success mb-3">
                    <i class="fas fa-clipboard-list me-2"></i>Información Adicional
                  </h4>
                  <div class="row g-3">
                    <?php if ($usuario['Rol'] === 'Admin'): ?>
                      <div class="col-md-6"></div> <!-- Espacio de relleno para alinear la fecha a la derecha -->
                    <?php endif; ?>
                    <?php if ($usuario['Rol'] === 'Nutricionista'): ?>
                      <div class="col-md-6">
                        <div class="info-item p-3 rounded bg-light">
                          <label class="text-muted small mb-1"><i class="fas fa-flag me-1"></i>Especialidad</label>
                          <p id="objetivoUsuario" class="mb-0 fw-bold">
                            <?php echo !empty($usuario['especialidad']) ? htmlspecialchars($usuario['especialidad']) : 'No definida'; ?>
                          </p>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="info-item p-3 rounded bg-light">
                          <label class="text-muted small mb-1"><i class="fas fa-briefcase me-1"></i>Estado</label>
                          <p id="estadoDisponibilidad" class="mb-0 fw-bold">Libre</p>
                        </div>
                      </div>
                    <?php elseif ($usuario['Rol'] === 'Usuario'): ?>
                      <div class="col-md-6">
                        <div class="info-item p-3 rounded bg-light">
                          <label class="text-muted small mb-1"><i class="fas fa-flag me-1"></i>Objetivo</label>
                          <p id="objetivoUsuario" class="mb-0 fw-bold">
                            <?php echo !empty($usuario['objetivo']) ? htmlspecialchars($usuario['objetivo']) : 'No registrado'; ?>
                          </p>
                        </div>
                      </div>
                    <?php endif; ?>

                    <div class="<?php echo ($usuario['Rol'] === 'Admin') ? 'col-12' : 'col-md-6'; ?>">
                      <div class="info-item p-3 rounded bg-light">
                        <label class="text-muted small mb-1"><i class="fas fa-calendar-alt me-1"></i>Fecha de
                          Registro</label>
                        <p id="fechaRegistro" class="mb-0 fw-bold">
                          <?php echo !empty($usuario['Fecha_registro']) ? date('d/m/Y', strtotime($usuario['Fecha_registro'])) : '-'; ?>
                        </p>
                      </div>
                    </div>
                    <!-- Estado de la Cuenta eliminado -->
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
        MODALES DE GESTIÓN
  ========================================== -->
  <!-- Modal para editar perfil -->
  <div id="modalEditarPerfil" class="modal" style="display:none;">
    <div class="modal-content p-4 rounded-4 shadow-lg" style="max-width:640px;margin:auto;">
      <h3 class="fw-bold mb-3 text-center text-success">
        <i class="fas fa-edit me-2"></i>Editar Perfil
      </h3>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="fw-bold">Nombre Completo</label>
          <input type="text" id="editNombre" class="form-control" placeholder="Nombre completo">
        </div>
        <div class="col-md-6">
          <label class="fw-bold">Correo Electrónico</label>
          <input type="email" id="editCorreo" class="form-control" placeholder="correo@ejemplo.com">
        </div>
        <!-- Edad eliminada del modal, se calcula automáticamente con la fecha de nacimiento -->
        <?php if ($usuario['Rol'] !== 'Admin'): ?>
        <div class="col-md-4">
          <label class="fw-bold">Fecha de Nacimiento</label>
          <input type="date" id="editFechaNacimiento" class="form-control" placeholder="YYYY-MM-DD">
        </div>
        <div class="col-md-4">
          <label class="fw-bold">Género</label>
          <select id="editGenero" class="form-select">
            <option value="">Selecciona</option>
            <option value="Masculino">Masculino</option>
            <option value="Femenino">Femenino</option>
            <option value="Otro">Otro</option>
          </select>
        </div>
        <?php endif; ?>
        <div class="<?php echo ($usuario['Rol'] === 'Admin') ? 'col-md-12' : 'col-md-4'; ?>">
          <label class="fw-bold">Teléfono</label>
          <input type="tel" id="editTelefono" class="form-control" placeholder="+57 300 123 4567">
        </div>
        <?php if ($usuario['Rol'] !== 'Admin'): ?>
        <div class="col-md-6">
          <label class="fw-bold">Dirección</label>
          <input type="text" id="editDireccion" class="form-control" placeholder="Dirección completa">
        </div>
        <?php endif; ?>
        <?php if ($usuario['Rol'] === 'Usuario'): ?>
          <div class="col-md-3">
            <label class="fw-bold">Altura (cm)</label>
            <input type="number" id="editTalla" class="form-control" placeholder="170" step="1">
          </div>
          <div class="col-md-3">
            <label class="fw-bold">Peso (kg)</label>
            <input type="number" id="editPeso" class="form-control" placeholder="70" step="0.1">
          </div>
        <?php endif; ?>
        <?php if ($usuario['Rol'] !== 'Admin'): ?>
        <div class="col-md-6">
          <label class="fw-bold"><?php echo ($usuario['Rol'] === 'Nutricionista') ? 'Especialidad' : 'Objetivo'; ?></label>
          <select id="editObjetivo" class="form-select" onchange="verificarOtroObjetivo()">
            <?php if ($usuario['Rol'] === 'Nutricionista'): ?>
              <option value="" hidden>Seleccione especialidad</option>
              <option value="Pérdida de peso">Pérdida de peso</option>
              <option value="Nutrición deportiva">Nutrición deportiva</option>
              <option value="Nutrición infantil">Nutrición infantil</option>
              <option value="Nutrición clínica">Nutrición clínica</option>
              <option value="Nutrición vegana">Nutrición vegana</option>
              <option value="Otro">Otro</option>
            <?php else: ?>
              <option value="Mantener peso saludable">Mantener peso</option>
              <option value="Bajar de peso">Bajar de peso</option>
              <option value="Aumentar masa muscular">Ganar músculo</option>
              <option value="Mejorar alimentación">Mejorar alimentación</option>
              <option value="Otro">Otro</option>
            <?php endif; ?>
          </select>
          <input type="text" id="editOtroObjetivo" class="form-control mt-2" placeholder="Escriba su especialidad..." style="display: none;">
        </div>
        <?php endif; ?>
        <?php if ($usuario['Rol'] === 'Nutricionista'): ?>
          <div class="col-md-6">
            <label class="fw-bold">Estado</label>
            <select id="editEstado" class="form-select">
              <option value="Libre">Libre</option>
              <option value="Reservado">Reservado</option>
            </select>
          </div>
        <?php endif; ?>
        <?php if ($usuario['Rol'] === 'Usuario'): ?>
          <div class="col-md-12">
            <label class="fw-bold">Enfermedades</label>
            <select id="editEnfermedades" class="form-select">
              <option value="">Selecciona una enfermedad</option>
              <option value="Diabetes">Diabetes</option>
              <option value="Hipertensión">Hipertensión</option>
              <option value="Obesidad">Obesidad</option>
              <option value="Dislipidemia">Dislipidemia</option>
              <option value="Ninguna">Ninguna</option>
              <option value="Otra">Otra...</option>
            </select>
            <input type="text" id="editOtraEnfermedad" class="form-control mt-2" placeholder="Especifique otra enfermedad"
              style="display:none;">
          </div>
        <?php endif; ?>
      </div>

      <div class="separator-line" style="border-top: 1px solid #dee2e6; margin: 20px 0;"></div>

      <div class="row g-2 mt-2">
        <div class="col">
          <button class="btn btn-success w-100" onclick="guardarCambios()">
            <i class="fas fa-save me-2"></i>Guardar Cambios
          </button>
        </div>
        <div class="col">
          <button class="btn btn-danger w-100" onclick="cerrarModalEditar()">
            <i class="fas fa-times me-2"></i>Cancelar
          </button>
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
      // Obtener usuario actual del localStorage combinado con datos de PHP
      let usuarioActual = {
        id: <?php echo $usuario['ID']; ?>,
        nombre: "<?php echo addslashes($usuario['Nombre']); ?>",
        correo: "<?php echo addslashes($usuario['Correo']); ?>",
        rol: "<?php echo addslashes($usuario['Rol']); ?>",
        telefono: <?php echo $usuario['telefono'] ? '"' . addslashes($usuario['telefono']) . '"' : '"No registrado"'; ?>,
        direccion: <?php echo $usuario['direccion'] ? '"' . addslashes($usuario['direccion']) . '"' : '"No registrada"'; ?>,
        peso: <?php echo $usuario['peso'] ? (float) $usuario['peso'] : 'null'; ?>,
        talla: <?php echo $usuario['altura'] ? (int) $usuario['altura'] : 'null'; ?>,
        imc: 0,
        objetivo: <?php echo (!empty($usuario['objetivo'])) ? '"' . addslashes($usuario['objetivo']) . '"' : '"Mantener peso saludable"'; ?>,
        especialidad: <?php echo (!empty($usuario['especialidad']) && $usuario['especialidad'] !== 'No definida') ? '"' . addslashes($usuario['especialidad']) . '"' : '""'; ?>,
        estado: "Activa",
        fechaRegistro: <?php echo !empty($usuario['Fecha_registro']) ? '"' . addslashes($usuario['Fecha_registro']) . '"' : '"No disponible"'; ?>,
        fechaNacimiento: <?php echo !empty($usuario['fecha_nacimiento']) ? '"' . addslashes($usuario['fecha_nacimiento']) . '"' : '""'; ?>,
        genero: <?php echo !empty($usuario['genero']) ? '"' . addslashes($usuario['genero']) . '"' : '"-"'; ?>,
        enfermedades: <?php echo !empty($usuario['enfermedades']) ? '"' . addslashes($usuario['enfermedades']) . '"' : '"No registradas"'; ?>,
        estadoNutricionista: <?php echo !empty($usuario['estado']) ? '"' . addslashes($usuario['estado']) . '"' : '"Libre"'; ?>
      };

      // Solo cargar de localStorage si hay datos previos guardados Y coinciden con un perfil iniciado
      const datosLocales = JSON.parse(localStorage.getItem("usuarioPerfil_" + usuarioActual.id));
      if (datosLocales && usuarioActual.telefono !== "No registrado") {
        usuarioActual.telefono = datosLocales.telefono || usuarioActual.telefono;
        usuarioActual.direccion = datosLocales.direccion || usuarioActual.direccion;
        usuarioActual.peso = datosLocales.peso || usuarioActual.peso;
        usuarioActual.talla = datosLocales.talla || usuarioActual.talla;
        usuarioActual.objetivo = datosLocales.objetivo || usuarioActual.objetivo;
        usuarioActual.especialidad = datosLocales.especialidad || usuarioActual.especialidad;
        usuarioActual.fechaNacimiento = datosLocales.fechaNacimiento || usuarioActual.fechaNacimiento;
        usuarioActual.estadoNutricionista = datosLocales.estadoNutricionista || usuarioActual.estadoNutricionista;
      } else if (!usuarioActual.telefono || usuarioActual.telefono === "No registrado") {
        // Si es un usuario nuevo, limpiamos cualquier rastro viejo del localStorage para este ID
        localStorage.removeItem("usuarioPerfil_" + usuarioActual.id);
      }
    </script>

    <!-- JS externos -->
    <script src="../public/js/perfil-usuario.js?v=<?php echo time(); ?>"></script>
    <script src="../public/js/dropdown-menu.js"></script>

    <style>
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
        background-color: white;
        margin: auto;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        animation: slideDown 0.3s ease;
      }

      @keyframes slideDown {
        from {
          transform: translateY(-50px);
          opacity: 0;
        }

        to {
          transform: translateY(0);
          opacity: 1;
        }
      }

      .info-item {
        transition: transform 0.2s;
      }

      .info-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      }

      /* Dropdown Perfil */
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
    </style>
</body>

</html>