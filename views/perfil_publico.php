<?php
/**
 * Perfil Público - NutriVida
 * Visualización de información de usuario para consulta administrativa o pública.
 */
include '../config/conexion.php';
$conn = obtenerConexion();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id === 0) {
  // Perfil público para admin: valores por defecto
  $usuario = [
    'ID' => 0,
    'Nombre' => 'Administrador',
    'Correo' => 'admin@nutrivida.com',
    'Rol' => 'Admin',
    'Fecha_registro' => 'No disponible',
    'Fecha_nacimiento' => '',
    'Genero' => '-',
    'Telefono' => 'No registrado',
    'Direccion' => 'No registrada',
    'Altura' => 170,
    'Peso' => '-',
    'Objetivo' => 'Mantener peso saludable'
  ];
}
else {
  $stmt = $conn->prepare("SELECT ID, Nombre, Correo, Rol, Fecha_registro FROM usuarios WHERE ID = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($result->num_rows === 0) {
    echo "Usuario no encontrado.";
    exit;
  }
  $usuario = $result->fetch_assoc();
  $stmt->close();
  $stmt2 = $conn->prepare("SELECT fecha_nacimiento, genero, telefono, direccion, altura, peso, objetivo, Especialidad, avatar, Enfermedades, Estado FROM perfil_usuario WHERE usuario_id = ?");
  $stmt2->bind_param("i", $id);
  $stmt2->execute();
  $result2 = $stmt2->get_result();
  if ($result2->num_rows > 0) {
    $perfil = $result2->fetch_assoc();
    $usuario = array_merge($usuario, $perfil);
  }
  $stmt2->close();
  $conn->close();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NutriVida - Perfil Público</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="perfil-publico-body" style="padding-top: 70px;">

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
              <a href="#" class="nav-link fw-bold text-secondary" id="menuBtnMobile" aria-expanded="false" style="cursor: pointer;">
                ☰ Secciones
              </a>
              <div class="profile-dropdown" id="menuDropdownMobile">
                <a href="Inicio.php" class="dropdown-item">Inicio</a>
                <a href="Usuarios.php" class="dropdown-item">Usuarios</a>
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
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ==========================================
        SECCIÓN PRINCIPAL - INFORMACIÓN DE PERFIL
  ========================================== -->
  <section class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
          <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #6FBE4A 0%, #4b9e25 100%);">
            <h2 class="mb-0 fw-bold">
              <i class="fas fa-user-circle me-2"></i>Perfil Público
            </h2>
          </div>
          <div class="card-body p-4" style="background-color: #ecdcac;">
            <div class="row">
              <div class="col-md-4 text-center mb-4 mb-md-0">
                <div class="mb-3">
                    <?php
// Obtener avatar de los datos ya cargados
$avatarPath = null;
if (!empty($usuario['avatar'])) {
  $avatarPath = $usuario['avatar'];
  if (strpos($avatarPath, 'http') !== 0 && strpos($avatarPath, '/') !== 0 && strpos($avatarPath, './') !== 0) {
    $avatarPath = '../public/' . $avatarPath;
  }
}
?>
                    <?php if ($avatarPath): ?>
                      <img src="<?php echo htmlspecialchars($avatarPath); ?>"
                          alt="Avatar" class="img-fluid rounded-circle shadow"
                          style="width: 200px; height: 200px; object-fit: cover; border: 5px solid #6FBE4A;">
                    <?php
else: ?>
                      <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=<?php echo urlencode($usuario['Nombre']); ?>&backgroundColor=e0e0e0"
                          alt="Avatar" class="img-fluid rounded-circle shadow"
                          style="width: 200px; height: 200px; object-fit: cover; border: 5px solid #6FBE4A;">
                    <?php
endif; ?>
                </div>
                <h3 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($usuario['Nombre']); ?></h3>
                <p class="text-muted mb-3">
                  <i class="fas fa-briefcase me-1"></i>
                  <span class="badge bg-success"><?php echo htmlspecialchars($usuario['Rol']); ?></span>
                </p>
              </div>
              <div class="col-md-8">
                <div class="mb-4">
                  <h4 class="fw-bold text-success mb-3">
                    <i class="fas fa-info-circle me-2"></i>Información Personal
                  </h4>
                  <div class="row g-3">
                    <div class="col-12">
                      <div class="info-item p-3 rounded bg-light">
                        <label class="text-muted small mb-1"><i class="fas fa-envelope me-1"></i>Correo Electrónico</label>
                        <p class="mb-0 fw-bold"><?php echo htmlspecialchars($usuario['Correo']); ?></p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="info-item p-3 rounded bg-light">
                        <label class="text-muted small mb-1"><i class="fas fa-birthday-cake me-1"></i>Edad</label>
                        <p class="mb-0 fw-bold">
                          <?php
if (!empty($usuario['fecha_nacimiento'])) {
  $nacimiento = new DateTime($usuario['fecha_nacimiento']);
  $hoy = new DateTime();
  $edad = $hoy->diff($nacimiento)->y;
  echo $edad;
}
else {
  echo '-';
}
?>
                        </p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="info-item p-3 rounded bg-light">
                        <label class="text-muted small mb-1"><i class="fas fa-venus-mars me-1"></i>Género</label>
                        <p class="mb-0 fw-bold"><?php echo !empty($usuario['genero']) ? htmlspecialchars($usuario['genero']) : '-'; ?></p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="info-item p-3 rounded bg-light">
                        <label class="text-muted small mb-1"><i class="fas fa-phone me-1"></i>Teléfono</label>
                        <p class="mb-0 fw-bold"><?php echo !empty($usuario['telefono']) ? htmlspecialchars($usuario['telefono']) : 'No registrado'; ?></p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="info-item p-3 rounded bg-light">
                        <label class="text-muted small mb-1"><i class="fas fa-map-marker-alt me-1"></i>Dirección</label>
                        <p class="mb-0 fw-bold"><?php echo !empty($usuario['direccion']) ? htmlspecialchars($usuario['direccion']) : 'No registrada'; ?></p>
                      </div>
                    </div>
                  </div>
                </div>
                <?php if ($usuario['Rol'] !== 'Nutricionista'): ?>
                <div class="mb-4">
                  <h4 class="fw-bold text-success mb-3">
                    <i class="fas fa-heartbeat me-2"></i>Datos de Salud
                  </h4>
                  <div class="row g-3">
                    <div class="col-md-3 col-6">
                      <div class="info-item p-3 rounded bg-light text-center">
                        <label class="text-muted small mb-1"><i class="fas fa-ruler-vertical me-1"></i>Altura</label>
                        <p class="mb-0 fw-bold fs-5 text-info"><?php echo !empty($usuario['altura']) ? htmlspecialchars($usuario['altura']) . ' cm' : '-'; ?></p>
                      </div>
                    </div>
                    <div class="col-md-3 col-6">
                      <div class="info-item p-3 rounded bg-light text-center">
                        <label class="text-muted small mb-1"><i class="fas fa-weight me-1"></i>Peso</label>
                        <p class="mb-0 fw-bold fs-5 text-primary">
                          <?php echo !empty($usuario['peso']) ? htmlspecialchars($usuario['peso']) . ' kg' : '-'; ?>
                        </p>
                      </div>
                    </div>
                    <div class="col-md-3 col-6">
                      <div class="info-item p-3 rounded bg-light text-center">
                        <label class="text-muted small mb-1"><i class="fas fa-chart-line me-1"></i>IMC</label>
                        <p class="mb-0 fw-bold fs-5 text-warning">
                          <?php
  if (!empty($usuario['peso']) && !empty($usuario['altura'])) {
    $alturaM = floatval($usuario['altura']) / 100;
    $imc = $alturaM > 0 ? floatval($usuario['peso']) / ($alturaM * $alturaM) : 0;
    echo number_format($imc, 1);
  }
  else {
    echo '-';
  }
?>
                        </p>
                      </div>
                    </div>
                    <div class="col-md-3 col-6">
                      <div class="info-item p-3 rounded bg-light text-center">
                        <label class="text-muted small mb-1"><i class="fas fa-bullseye me-1"></i>Estado</label>
                        <p class="mb-0 fw-bold fs-6 text-success">
                          <?php
  if (!empty($usuario['peso']) && !empty($usuario['altura'])) {
    $alturaM = floatval($usuario['altura']) / 100;
    $imc = $alturaM > 0 ? floatval($usuario['peso']) / ($alturaM * $alturaM) : 0;
    if ($imc < 18.5)
      echo 'Bajo peso';
    elseif ($imc < 25)
      echo 'Normal';
    elseif ($imc < 30)
      echo 'Sobrepeso';
    else
      echo 'Obesidad';
  }
  else {
    echo '-';
  }
?>
                        </p>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="info-item p-3 rounded bg-light">
                        <label class="text-muted small mb-1"><i class="fas fa-hospital me-1"></i>Enfermedades</label>
                        <p class="mb-0 fw-bold"><?php echo !empty($usuario['Enfermedades']) ? htmlspecialchars($usuario['Enfermedades']) : '-'; ?></p>
                      </div>
                    </div>
                  </div>
                </div>
                <?php
endif; ?>
                <div>
                  <h4 class="fw-bold text-success mb-3">
                    <i class="fas fa-clipboard-list me-2"></i>Información Adicional
                  </h4>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <div class="info-item p-3 rounded bg-light">
                        <label class="text-muted small mb-1"><i class="fas fa-flag me-1"></i><?php echo($usuario['Rol'] === 'Nutricionista') ? 'Especialidad' : 'Objetivo'; ?></label>
                        <p class="mb-0 fw-bold">
                          <?php
if ($usuario['Rol'] === 'Nutricionista') {
  echo !empty($usuario['Especialidad']) ? htmlspecialchars($usuario['Especialidad']) : 'No definida';
}
else {
  echo !empty($usuario['objetivo']) ? htmlspecialchars($usuario['objetivo']) : 'Mantener peso saludable';
}
?>
                        </p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="info-item p-3 rounded bg-light">
                        <label class="text-muted small mb-1"><i class="fas fa-calendar-alt me-1"></i>Fecha de Registro</label>
                        <p class="mb-0 fw-bold"><?php echo htmlspecialchars($usuario['Fecha_registro']); ?></p>
                      </div>
                    </div>
                    <?php if ($usuario['Rol'] === 'Nutricionista'): ?>
                    <div class="col-md-12">
                      <div class="info-item p-3 rounded bg-light">
                        <label class="text-muted small mb-1"><i class="fas fa-briefcase me-1"></i>Estado</label>
                        <p class="mb-0 fw-bold"><?php echo !empty($usuario['Estado']) ? htmlspecialchars($usuario['Estado']) : 'Libre'; ?></p>
                      </div>
                    </div>
                    <?php
endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Botón 'Volver a usuarios' eliminado -->
  </section>

  <!-- ==========================================
        LÓGICA JAVASCRIPT (FUNCIONALIDADES)
  ========================================== -->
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
    background: rgba(53,122,189,0.06);
    padding-left: 18px;
  }

  .profile-dropdown .logout-btn:hover {
    background: rgba(220, 53, 69, 0.06);
  }

  .position-relative {
    position: relative;
  }

  .d-lg-none, .d-none.d-lg-block { 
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
