<?php

/**
 * Página Principal del Sistema NutriVida (Logueado)
 * Maneja la visualización de servicios, herramientas interactivas y chatbot.
 */
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: Login.php");
  exit();
}
include '../config/conexion.php';
$conn = obtenerConexion();
include '../app/controllers/enviar_recordatorios.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NutriVida</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="inicio-body">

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
        SECCIÓN HERO / BANNER DE BIENVENIDA
  ========================================== -->
  <div class="banner">
    <section id="inicio" class="hero-section py-5">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 hero-content">
            <h1 class="display-4 fw-bold text-white mb-4" data-aos="fade-right">Tu camino hacia una vida más saludable
              comienza aquí</h1>
            <p class="lead text-white mb-5" data-aos="fade-right" data-aos-delay="100">
              En NutriVida te acompañamos en tu transformación a través de una alimentación equilibrada, planes
              personalizados y asesoramiento experto.
            </p>
            <div class="d-flex flex-wrap gap-3" data-aos="fade-right" data-aos-delay="200">

            </div>
          </div>
          <div class="col-lg-6 hero-image" data-aos="fade-left">
            <video src="../public/videos/Nutricion.mp4" class="img-fluid rounded-4 shadow" autoplay loop muted
              playsinline controls></video>
            <div class="copyright mt-3 p-3 rounded" style="background-color: rgba(0, 0, 0, 0.7);">
              <p class="text-white mb-0 text-center">
                © Ventanilla de salud - Todos los derechos reservados
                <a href="https://www.youtube.com/watch?v=z9ov3C7XM3o" target="_blank"
                  class="text-white text-decoration-underline">Ir...</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- ==========================================
        SECCIÓN ¿QUIÉNES SOMOS? (NOSOTROS)
  ========================================== -->
  <section id="nosotros" class="py-5">
    <div class="container py-5">
      <div class="row g-5 align-items-center">

        <h2 class="section-heading_1" style="color: #4b9e25; font-family: 'titulo', serif;   text-align: center;
  justify-content: center;
  align-items: center;"><b>¿Quiénes Somos?</b></h2><br>
        <div class="contenedor col-lg-6" data-aos="fade-right">
          <p class="lead mb-4 text-muted">
            Somos un equipo de jóvenes apasionados por la nutrición y el bienestar que busca transformar vidas a través
            de la alimentación consciente.
          </p>
          <p class="lead mb-4 text-muted">
            En NutriVida creemos que cada persona es única, por eso desarrollamos planes personalizados que se adaptan a
            tus necesidades, objetivos y estilo de vida. Combinamos ciencia, innovación y un enfoque humano para
            ayudarte a alcanzar tu mejor versión.
          </p>
          <div class="d-flex gap-4 mb-4">
            <div>
              <div class="fw-bold fs-1 text-dark">10+</div>
              <p class="text-muted mb-0">Años de experiencia</p>
            </div>
            <div>
              <div class="fw-bold fs-1 text-dark">5000+</div>
              <p class="text-muted mb-0">Clientes satisfechos</p>
            </div>
            <div>
              <div class="fw-bold fs-1 text-dark">98%</div>
              <p class="text-muted mb-0">Tasa de éxito</p>
            </div>
          </div>

        </div>
        <div class="col-lg-6" data-aos="fade-left">
          <div class="row g-4">
            <div class="col-6">
              <img
                src="https://concienciasaludable.uchile.cl/wp-content/uploads/2023/10/pexels-vanessa-loring-5966434-scaled-1.jpg"
                class="img-fluid rounded-4 shadow mb-4" alt="Comida saludable">
              <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTbDWRvkWI8fzhfVaZUc1SZglCPBdEltqX2fA&s"
                class="img-fluid rounded-4 shadow" alt="Vegetales frescos">
            </div>
            <div class="col-6 mt-5">
              <img src="https://qomer.eu/wp-content/uploads/2023/09/Impacto-ingredientes-naturales-Qomer-calidad-1.jpg"
                class="img-fluid rounded-4 shadow mb-4" alt="Ingredientes naturales">
              <img src="../public/img/smoothie bowl.png" class="img-fluid rounded-4 shadow" alt="Smoothie saludable">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
        SECCIÓN BENEFICIOS / VALOR AGREGADO
  ========================================== -->
  <section id="beneficios" class="py-5">
    <div class="container py-5">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="section-heading" style="color: #4b9e25; font-family: 'titulo', serif;">¿Por qué elegirnos?</h2>
        <p class="lead text-muted">Descubre los beneficios que NutriVida tiene para ofrecerte</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3" data-aos="fade-up">
          <div class="feature-box text-center p-4 rounded-4 shadow-sm h-100" style="background-color: #dbf8f8ff;">
            <div
              class="feature-icon mx-auto mb-3 d-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-circle"
              style="width: 80px; height: 80px;">
              <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor"
                class="bi bi-person-check text-primary" viewBox="0 0 16 16">
                <path
                  d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                <path
                  d="M8.256 14a4.5 4.5 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10q.39 0 .74.025c.226-.341.496-.65.804-.918Q8.844 9.002 8 9c-5 0-6 3-6 4s1 1 1 1z" />
              </svg>
            </div>
            <h4 class="mb-3 fw-bold">Profesionales Expertos</h4>
            <p class="text-muted mb-0">Nuestro equipo está formado por nutricionistas certificados con años de
              experiencia.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
          <div class="feature-box text-center p-4 rounded-4 shadow-sm h-100" style="background-color: #dbf8f8ff;">
            <div
              class="feature-icon mx-auto mb-3 d-flex align-items-center justify-content-center bg-success bg-opacity-10 rounded-circle"
              style="width: 80px; height: 80px;">
              <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor"
                class="bi bi-clipboard-check text-success" viewBox="0 0 16 16">
                <path fill-rule="evenodd"
                  d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0" />
                <path
                  d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z" />
                <path
                  d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z" />
              </svg>
            </div>
            <h4 class="mb-3 fw-bold">Planes Personalizados</h4>
            <p class="text-muted mb-0">Creamos planes únicos adaptados a tus necesidades, objetivos y estilo de vida.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
          <div class="feature-box text-center p-4 rounded-4 shadow-sm h-100" style="background-color: #dbf8f8ff;">
            <div
              class="feature-icon mx-auto mb-3 d-flex align-items-center justify-content-center bg-info bg-opacity-10 rounded-circle"
              style="width: 80px; height: 80px;">
              <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor"
                class="bi bi-phone text-info" viewBox="0 0 16 16">
                <path
                  d="M11 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM5 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z" />
                <path d="M8 14a1 1 0 1 0 0-2 1 1 0 0 0 0 2" />
              </svg>
            </div>
            <h4 class="mb-3 fw-bold">Seguimiento Continuo</h4>
            <p class="text-muted mb-0">Te acompañamos en cada paso del camino con soporte y ajustes cuando lo necesites.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
          <div class="feature-box text-center p-4 rounded-4 shadow-sm h-100" style="background-color: #dbf8f8ff;">
            <div
              class="feature-icon mx-auto mb-3 d-flex align-items-center justify-content-center bg-danger bg-opacity-10 rounded-circle"
              style="width: 80px; height: 80px;">
              <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor"
                class="bi bi-heart-pulse text-danger" viewBox="0 0 16 16">
                <path
                  d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053.918 3.995.78 5.323 1.508 7H.43c-2.128-5.697 4.165-8.83 7.394-5.857q.09.083.176.171a3 3 0 0 1 .176-.17c3.230-2.974 9.522.159 7.394 5.856h-1.078c.728-1.677.59-3.005.108-3.947C13.486.878 10.4.28 8.717 2.01zM2.212 10h1.315C4.593 11.183 6.05 12.458 8 13.795c1.949-1.337 3.407-2.612 4.473-3.795h1.315c-1.265 1.566-3.14 3.25-5.788 5-2.648-1.75-4.523-3.434-5.788-5" />
                <path
                  d="M10.464 3.314a.5.5 0 0 0-.945.049L7.921 8.956 6.464 5.314a.5.5 0 0 0-.88-.091L3.732 8H.5a.5.5 0 0 0 0 1H4a.5.5 0 0 0 .416-.223l1.473-2.209 1.647 4.118a.5.5 0 0 0 .945-.049l1.598-5.593 1.457 3.642A.5.5 0 0 0 12 9h3.5a.5.5 0 0 0 0-1h-3.162z" />
              </svg>
            </div>
            <h4 class="mb-3 fw-bold">Enfoque Integral</h4>
            <p class="text-muted mb-0">No solo nutrición, sino un abordaje completo para tu bienestar físico y mental.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
        SECCIÓN DE SERVICIOS PROFESIONALES
  ========================================== -->
  <section id="servicios" class="py-5 ">
    <div class="container py-5">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="section-heading" style="color: #4b9e25 ;">Nuestros Servicios</h2>
        <p class="lead text-muted">Soluciones profesionales para alcanzar tus objetivos de salud</p>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-md-6 col-lg-3" data-aos="fade-up">
          <div class="service-card h-100">
            <div class="service-card-img">
              <img src="../public/img/plan.png" alt="Planes de alimentación">
            </div>
            <div class="p-4 d-flex flex-column text-center" style="background-color: #dbf8f8ff;">
              <h4 class="mb-3">Planes de alimentación</h4>
              <p class="text-muted flex-grow-1">Planes personalizados según objetivos, peso y actividad física.</p>
              <a href="#" class="btn btn-sm btn-gradient mt-2" data-bs-toggle="modal" data-bs-target="#modalPlanes">Más
                información</a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
          <div class="service-card h-100">
            <div class="service-card-img">
              <img src="../public/img/consulta.jpg" alt="Consultas en línea">
            </div>
            <div class="p-4 d-flex flex-column text-center" style="background-color: #dbf8f8ff;">
              <h4 class="mb-3">Consultas en línea</h4>
              <p class="text-muted flex-grow-1">Asesoría with nutricionistas desde cualquier lugar.</p>
              <a href="#" class="btn btn-sm btn-gradient mt-2" data-bs-toggle="modal"
                data-bs-target="#modalConsultas">Más información</a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
          <div class="service-card h-100">
            <div class="service-card-img">
              <img src="../public/img/seguimiento.jpg" alt="Seguimiento continuo">
            </div>
            <div class="p-4 d-flex flex-column text-center" style="background-color: #dbf8f8ff;">
              <h4 class="mb-3">Seguimiento continuo</h4>
              <p class="text-muted flex-grow-1">Registra peso, IMC y progreso con herramientas prácticas.</p>
              <a href="#" class="btn btn-sm btn-gradient mt-2" data-bs-toggle="modal"
                data-bs-target="#modalSeguimiento">Más información</a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
          <div class="service-card h-100">
            <div class="service-card-img">
              <img src="../public/img/recetas.jpg" alt="Recetas saludables">
            </div>
            <div class="p-4 d-flex flex-column text-center" style="background-color: #dbf8f8ff;">
              <h4 class="mb-3">Recetas saludables</h4>
              <p class="text-muted flex-grow-1">Ideas fáciles y nutritivas para tus comidas diarias.</p>
              <a href="#" class="btn btn-sm btn-gradient mt-2" data-bs-toggle="modal" data-bs-target="#modalRecetas">Más
                información</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Herramientas Interactivas -->
  <!-- ==========================================
        SECCIÓN DE HERRAMIENTAS INTERACTIVAS
  ========================================== -->
  <section id="herramientas" class="py-5 ">
    <div class="container py-5">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="section-heading text-center" style="color: #4b9e25;">Herramientas Interactivas</h2>
        <p class="lead text-muted">Recursos útiles para acompañar tu camino hacia una vida saludable</p>
      </div>

      <div class="row g-4">
        <!-- Calculadora de Calorías -->
        <div class="col-lg-6" data-aos="fade-right">
          <div class="calculator-form" style="background-color:#ecdcac; height: auto;">
            <h4 class="mb-4" style="color: #4b9e25;">Calculadora de Calorías</h4>
            <p class="text-muted mb-4">Calcula tu requerimiento calórico diario según tu nivel de actividad física.</p>


            <form id="calorie-calculator">
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input type="number" class="form-control" id="age" placeholder="Edad" required min="15" max="100">
                    <label for="age">Edad</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <select class="form-select" id="gender" required>
                      <option value="">Selecciona</option>
                      <option value="male">Masculino</option>
                      <option value="female">Femenino</option>
                    </select>
                    <label for="gender">Género</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input type="number" class="form-control" id="weight" placeholder="Peso en kg" required step="0.1"
                      min="30" max="250">
                    <label for="weight">Peso (kg)</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input type="number" class="form-control" id="height" placeholder="Altura en cm" required step="0.1"
                      min="100" max="250">
                    <label for="height">Altura (cm)</label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-floating mb-3">
                    <select class="form-select" id="activity-level" required>
                      <option value="">Selecciona</option>
                      <option value="1.2">Sedentario (poco o nada de ejercicio)</option>
                      <option value="1.375">Ligero (ejercicio ligero 1-3 días/semana)</option>
                      <option value="1.55">Moderado (ejercicio moderado 3-5 días/semana)</option>
                      <option value="1.725">Activo (ejercicio intenso 6-7 días/semana)</option>
                      <option value="1.9">Muy activo (ejercicio muy intenso diario)</option>
                    </select>
                    <label for="activity-level">Nivel de Actividad Física</label>
                  </div>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-gradient w-100 py-3">Calcular Calorías</button>
                </div>
              </div>
            </form>

            <div id="calorie-result" class="calc-result-box mt-4" style="display: none;">
              <h5 class="mb-3">Tus Resultados</h5>
              <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                  <div class="text-center p-3 bg-white rounded shadow-sm">
                    <h6 class="text-muted mb-2">Mantener peso</h6>
                    <div class="fs-4 fw-bold text-success" id="maintain-calories">0</div>
                    <div class="small text-muted">calorías/día</div>
                  </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                  <div class="text-center p-3 bg-white rounded shadow-sm">
                    <h6 class="text-muted mb-2">Pérdida de peso</h6>
                    <div class="fs-4 fw-bold text-warning" id="lose-calories">0</div>
                    <div class="small text-muted">calorías/día</div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="text-center p-3 bg-white rounded shadow-sm">
                    <h6 class="text-muted mb-2">Ganar peso</h6>
                    <div class="fs-4 fw-bold text-primary" id="gain-calories">0</div>
                    <div class="small text-muted">calorías/día</div>
                  </div>
                </div>
              </div>
              <p class="mt-4 small text-muted">
                <i class="fas fa-info-circle me-2"></i>Estos cálculos son estimaciones basadas en fórmulas estándar.
                Para planes personalizados, consulta con un nutricionista profesional.
              </p>
            </div>
          </div>
        </div>

        <!-- Cuestionario de Hábitos -->
        <div class="col-lg-6" data-aos="fade-left">
          <div class="quiz-form" style="background-color:#ecdcac ;">
            <h4 class="mb-4" style="color: #4b9e25;">Cuestionario de Hábitos Alimenticios</h4>
            <p class="text-muted mb-4">Evalúa tus hábitos actuales y recibe recomendaciones básicas para mejorar.</p>

            <form id="habit-quiz">
              <!-- Página 1 -->
              <div class="quiz-step" id="quiz-step-1">
                <div class="mb-2">
                  <label class="mb-1">1. ¿Con qué frecuencia consumes frutas y verduras?</label>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question1" id="q1-a" value="1" required>
                    <label class="form-check-label" for="q1-a">Raramente o nunca</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question1" id="q1-b" value="2">
                    <label class="form-check-label" for="q1-b">1-2 veces por semana</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question1" id="q1-c" value="3">
                    <label class="form-check-label" for="q1-c">3-4 veces por semana</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="question1" id="q1-d" value="4">
                    <label class="form-check-label" for="q1-d">5 o más veces por semana</label>
                  </div>
                </div>

                <div class="mb-2">
                  <label class="mb-1">2. ¿Cuántos vasos de agua consumes diariamente?</label>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question2" id="q2-a" value="1" required>
                    <label class="form-check-label" for="q2-a">Menos de 3 vasos</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question2" id="q2-b" value="2">
                    <label class="form-check-label" for="q2-b">3-5 vasos</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question2" id="q2-c" value="3">
                    <label class="form-check-label" for="q2-c">6-8 vasos</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="question2" id="q2-d" value="4">
                    <label class="form-check-label" for="q2-d">Más de 8 vasos</label>
                  </div>
                </div>

                <button type="button" class="btn btn-gradient w-100 py-3 mt-1"
                  onclick="nextQuizStep(2)">Siguiente</button>
              </div>

              <!-- Página 2 -->
              <div class="quiz-step" id="quiz-step-2" style="display: none;">
                <div class="mb-2">
                  <label class="mb-1">3. ¿Con qué frecuencia consumes comida procesada o rápida?</label>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question3" id="q3-a" value="4" required>
                    <label class="form-check-label" for="q3-a">Raramente o nunca</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question3" id="q3-b" value="3">
                    <label class="form-check-label" for="q3-b">1-2 veces por semana</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question3" id="q3-c" value="2">
                    <label class="form-check-label" for="q3-c">3-4 veces por semana</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="question3" id="q3-d" value="1">
                    <label class="form-check-label" for="q3-d">5 o más veces por semana</label>
                  </div>
                </div>

                <div class="mb-2">
                  <label class="mb-1">4. ¿Cuántas veces a la semana realizas actividad física?</label>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question4" id="q4-a" value="1" required>
                    <label class="form-check-label" for="q4-a">Raramente o nunca</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question4" id="q4-b" value="2">
                    <label class="form-check-label" for="q4-b">1-2 veces por semana</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question4" id="q4-c" value="3">
                    <label class="form-check-label" for="q4-c">3-4 veces por semana</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="question4" id="q4-d" value="4">
                    <label class="form-check-label" for="q4-d">5 o más veces por semana</label>
                  </div>
                </div>

                <div class="d-flex gap-2 mt-1">
                  <button type="button" class="btn btn-gradient w-50 py-3" onclick="prevQuizStep(1)">Atrás</button>
                  <button type="button" class="btn btn-gradient w-50 py-3" onclick="nextQuizStep(3)">Siguiente</button>
                </div>
              </div>

              <!-- Página 3 -->
              <div class="quiz-step" id="quiz-step-3" style="display: none;">
                <div class="mb-2">
                  <label class="mb-1">5. ¿Planificas tus comidas con anticipación?</label>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question5" id="q5-a" value="1" required>
                    <label class="form-check-label" for="q5-a">Nunca</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question5" id="q5-b" value="2">
                    <label class="form-check-label" for="q5-b">Raramente</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="question5" id="q5-c" value="3">
                    <label class="form-check-label" for="q5-c">A veces</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="question5" id="q5-d" value="4">
                    <label class="form-check-label" for="q5-d">Casi siempre</label>
                  </div>
                </div>

                <div class="d-flex gap-2 mt-1">
                  <button type="button" class="btn btn-gradient w-50 py-3" onclick="prevQuizStep(2)">Atrás</button>
                  <button type="submit" class="btn btn-gradient w-50 py-3">Ver Resultados</button>
                </div>
              </div>
            </form>

            <div id="habit-result" class="calc-result-box mt-4" style="display: none;">
              <h5 class="mb-3">Tus Resultados de Hábitos Alimenticios</h5>
              <div class="progress mb-3" style="height: 30px;">
                <div id="habit-score-bar" class="progress-bar bg-success" role="progressbar" style="width: 0%"
                  aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
              <div class="d-flex justify-content-between mb-4">
                <span class="text-muted small">Necesita mejorar</span>
                <span class="text-muted small">Excelente</span>
              </div>
              <div class="p-4 rounded bg-white shadow-sm">
                <h6 class="mb-3">Recomendaciones personalizadas:</h6>
                <ul id="habit-recommendations" class="mb-0">
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <button id="contact">
    <img src="../public/img/Actsanus-icons-black-phone-1.webp" width="40px">
  </button>

  <div id="recuadro">
    <div id="msg">
      <div class="cerrar" onclick="cerrarMsg()">x</div>
      <h2>Contáctanos</h2>

      <form id="contactForm">

        <p class="saludo">
          Hola, <strong><?php echo htmlspecialchars($_SESSION['usuario'] ?? 'Usuario'); ?></strong>
        </p>

        <p class="info-pqr">
          Este espacio está destinado para enviar peticiones, quejas, reclamos o sugerencias relacionadas con el
          servicio.
        </p>

        <!-- Datos del usuario ocultos -->
        <input type="hidden" name="nombre" value="<?php echo htmlspecialchars($_SESSION['usuario'] ?? ''); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>">

        <textarea name="mensaje" rows="5" placeholder="Escribe tu mensaje aquí..." required></textarea>

        <button type="submit" class="enviar">Enviar</button>

      </form>

    </div>
  </div>

  <!-- ==========================================
        INTERFAZ DEL CHATBOT INTELIGENTE (EVA)
  ========================================== -->
  <!-- CHATBOT IA -->
  <button id="chatbotToggle" class="chatbot-toggle">
    <img src="../public/img/Eva.png" alt="Eva">
  </button>

  <div id="chatbotContainer" class="chatbot-container" style="display: none;">
    <div class="chatbot-header">
      <div class="chatbot-header-info">
        <img src="../public/img/Eva.png" alt="Eva" class="chatbot-avatar">
        <div class="chatbot-name">
          <strong>Hola, Soy Eva</strong>
          <small>Asistente Virtual</small>
        </div>
      </div>
      <button onclick="cerrarChatbot()" class="chatbot-close">✖</button>
    </div>
    <div class="chatbot-messages" id="chatbotMessages">
      <div class="chatbot-message bot-message">
        <img src="../public/img/Eva.png" alt="Eva" class="bot-avatar">
        <div>¡Hola! Soy Eva 👋. Puedo ayudarte con información sobre nutrición, recetas saludables, y planes
          alimenticios. ¿En qué puedo asistirte?</div>
      </div>
    </div>
    <div class="chatbot-input-container">
      <input type="text" id="chatbotInput" class="chatbot-input" placeholder="Escribe tu pregunta..."
        onkeypress="if(event.key==='Enter') enviarMensajeChatbot()">
      <button onclick="enviarMensajeChatbot()" class="chatbot-send-btn">
        <i class="fas fa-paper-plane"></i>
      </button>
    </div>
  </div>


  <!-- ==========================================
        EQUIPO DE DISEÑADORES Y DESARROLLADORES
  ========================================== -->
  <!-- Sección de Diseñadores -->
  <section id="diseniadores" class="py-5">
    <div class="container py-5">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="section-heading" style="color: white; font-family: 'titulo', serif;">Nuestro Equipo de Diseñadores
        </h2>
        <p class="lead text-muted">Conoce a los creativos detrás de NutriVida</p>
      </div>

      <div class="row g-4">
        <!-- Diseñador 1 -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up">
          <div class="card h-100 shadow-sm border-0 designer-card">
            <div class="card-img-wrapper position-relative overflow-hidden">
              <img src="../public/img/diseñador.png" class="card-img-top" alt="Diseñador 1">
              <div class="card-img-overlay d-flex align-items-end justify-content-center opacity-0 transition">
                <button class="btn_diseñadores btn-sm" data-bs-toggle="modal" data-bs-target="#modal1">
                  <i class="fas fa-info-circle me-2"></i>Saber más
                </button>
              </div>
            </div>
            <div class="card-body text-center">
              <h5 class="card-title fw-bold mb-1">Ricardo Martinez</h5>
              <p class="text-muted small mb-3">Desarrollador UI/UX</p>
              <div class="social-icons-small d-flex justify-content-center gap-2">
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-linkedin"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-github"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-behance"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Diseñador 2 -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="card h-100 shadow-sm border-0 designer-card">
            <div class="card-img-wrapper position-relative overflow-hidden">
              <img src="../public/img/diseñador.png" class="card-img-top" alt="Diseñador 2">
              <div class="card-img-overlay d-flex align-items-end justify-content-center opacity-0 transition">
                <button class="btn_diseñadores btn-sm" data-bs-toggle="modal" data-bs-target="#modal2">
                  <i class="fas fa-info-circle me-2"></i>Saber más
                </button>
              </div>
            </div>
            <div class="card-body text-center">
              <h5 class="card-title fw-bold mb-1">Briann Steven</h5>
              <p class="text-muted small mb-3">Desarrollador Backend</p>
              <div class="social-icons-small d-flex justify-content-center gap-2">
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-linkedin"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-dribbble"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-instagram"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Diseñador 3 -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="card h-100 shadow-sm border-0 designer-card">
            <div class="card-img-wrapper position-relative overflow-hidden">
              <img src="../public/img/diseñador.png" class="card-img-top" alt="Diseñador 3">
              <div class="card-img-overlay d-flex align-items-end justify-content-center opacity-0 transition">
                <button class="btn_diseñadores btn-sm" data-bs-toggle="modal" data-bs-target="#modal3">
                  <i class="fas fa-info-circle me-2"></i>Saber más
                </button>
              </div>
            </div>
            <div class="card-body text-center">
              <h5 class="card-title fw-bold mb-1">Camilo Rojas</h5>
              <p class="text-muted small mb-3">Tester</p>
              <div class="social-icons-small d-flex justify-content-center gap-2">
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-linkedin"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-github"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-twitter"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Diseñador 4 -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="card h-100 shadow-sm border-0 designer-card">
            <div class="card-img-wrapper position-relative overflow-hidden">
              <img src="../public/img/diseñador.png" class="card-img-top" alt="Diseñador 4">
              <div class="card-img-overlay d-flex align-items-end justify-content-center opacity-0 transition">
                <button class="btn_diseñadores btn-sm" data-bs-toggle="modal" data-bs-target="#modal4">
                  <i class="fas fa-info-circle me-2"></i>Saber más
                </button>
              </div>
            </div>
            <div class="card-body text-center">
              <h5 class="card-title fw-bold mb-1">Pirlo Portela</h5>
              <p class="text-muted small mb-3">Desarrollador Frontend</p>
              <div class="social-icons-small d-flex justify-content-center gap-2">
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-linkedin"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-behance"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-dribbble"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Modales de Diseñadores -->
  <!-- Modal Diseñador 1 -->
  <div class="modal fade" id="modal1" tabindex="-1" aria-labelledby="modal1Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold" id="modal1Label" style="color: #4b9e25;">Ricardo Martinez</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-4 text-center mb-3 mb-md-0">
              <img src="../public/img/diseñador.png" class="img-fluid rounded-circle shadow" alt="Carlos Rodríguez">
              <h6 class="mt-3 fw-bold">Desarollador UI/UX</h6>
              <div class="social-icons-small d-flex justify-content-center gap-2 mt-2">
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-linkedin"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-github"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-behance"></i></a>
              </div>
            </div>
            <div class="col-md-8">
              <h6 class="fw-bold mb-3">Acerca de mí</h6>
              <p class="text-muted">Desarrollador UI/UX con más de 5 años de experiencia en la creación de interfaces
                intuitivas y centradas en el usuario. Especializado en diseño de productos digitales para el sector
                salud y bienestar.</p>

              <h6 class="fw-bold mb-3 mt-4">Habilidades</h6>
              <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-success">HTML</span>
                <span class="badge bg-success">CSS</span>
                <span class="badge bg-success">Bootstrap</span>
                <span class="badge bg-success">JavaScript</span>
                <span class="badge bg-success">SQL</span>
                <span class="badge bg-success">PHP</span>
              </div>

              <h6 class="fw-bold mb-3 mt-4">Proyectos Destacados</h6>
              <ul class="text-muted">
                <li>Sistema de Información - NutriVida</li>
                <li>Inventario Laboratorio I.E JCM</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Diseñador 2 -->
  <div class="modal fade" id="modal2" tabindex="-1" aria-labelledby="modal2Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold" id="modal2Label" style="color: #4b9e25;">Briann Steven</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-4 text-center mb-3 mb-md-0">
              <img src="../public/img/diseñador.png" class="img-fluid rounded-circle shadow" alt="María González">
              <h6 class="mt-3 fw-bold">Desarrollador Backend</h6>
              <div class="social-icons-small d-flex justify-content-center gap-2 mt-2">
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-linkedin"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-dribbble"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-instagram"></i></a>
              </div>
            </div>
            <div class="col-md-8">
              <h6 class="fw-bold mb-3">Acerca de mí</h6>
              <p class="text-muted">Desarrollador Backend apasionado por construir sistemas robustos, eficientes y
                escalables. Especialista en APIs, bases de datos y automatización, con experiencia en soluciones
                tecnológicas para el sector salud y nutrición.</p>

              <h6 class="fw-bold mb-3 mt-4">Habilidades</h6>
              <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-success">HTML</span>
                <span class="badge bg-success">CSS</span>
                <span class="badge bg-success">Bootstrap</span>
                <span class="badge bg-success">JavaScript</span>
                <span class="badge bg-success">SQL</span>
                <span class="badge bg-success">PHP</span>
              </div>

              <h6 class="fw-bold mb-3 mt-4">Proyectos Destacados</h6>
              <ul class="text-muted">
                <li>Sistema de Información - NutriVida</li>
                <li>Inventario Laboratorio I.E JCM</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Diseñador 3 -->
  <div class="modal fade" id="modal3" tabindex="-1" aria-labelledby="modal3Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold" id="modal3Label" style="color: #4b9e25;">Camilo Rojas</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-4 text-center mb-3 mb-md-0">
              <img src="../public/img/diseñador.png" class="img-fluid rounded-circle shadow" alt="Juan Martínez">
              <h6 class="mt-3 fw-bold">Tester</h6>
              <div class="social-icons-small d-flex justify-content-center gap-2 mt-2">
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-linkedin"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-github"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-twitter"></i></a>
              </div>
            </div>
            <div class="col-md-8">
              <h6 class="fw-bold mb-3">Acerca de mí</h6>
              <p class="text-muted">Tester especializado en asegurar la calidad y confiabilidad de aplicaciones web.
                Experto en pruebas automatizadas, control de bugs y validación de experiencia de usuario, con enfoque en
                proyectos de salud y nutrición.</p>

              <h6 class="fw-bold mb-3 mt-4">Habilidades</h6>
              <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-success">HTML</span>
                <span class="badge bg-success">CSS</span>
                <span class="badge bg-success">Bootstrap</span>
                <span class="badge bg-success">Javascript</span>
                <span class="badge bg-success">SQL</span>
                <span class="badge bg-success">PHP</span>
              </div>

              <h6 class="fw-bold mb-3 mt-4">Proyectos Destacados</h6>
              <ul class="text-muted">
                <li>Sistema de Información - NutriVida</li>
                <li>Inventario Laboratorio I.E JCM</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Diseñador 4 -->
  <div class="modal fade" id="modal4" tabindex="-1" aria-labelledby="modal4Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold" id="modal4Label" style="color: #4b9e25;">Pirlo Portela</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-4 text-center mb-3 mb-md-0">
              <img src="../public/img/diseñador.png" class="img-fluid rounded-circle shadow" alt="Ana López">
              <h6 class="mt-3 fw-bold">Diseñador Web</h6>
              <div class="social-icons-small d-flex justify-content-center gap-2 mt-2">
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-linkedin"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-behance"></i></a>
                <a href="javascript:void(0)" class="text-muted"><i class="fab fa-dribbble"></i></a>
              </div>
            </div>
            <div class="col-md-8">
              <h6 class="fw-bold mb-3">Acerca de mí</h6>
              <p class="text-muted">Diseñador web creativo con un enfoque en la estética y funcionalidad. Especializado
                en crear experiencias visuales atractivas que comunican eficazmente el mensaje de marca.</p>

              <h6 class="fw-bold mb-3 mt-4">Habilidades</h6>
              <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-success">HTML</span>
                <span class="badge bg-success">CSS</span>
                <span class="badge bg-success">Bootstrap</span>
                <span class="badge bg-success">Javascript</span>
                <span class="badge bg-success">SQL</span>
                <span class="badge bg-success">PHP</span>
              </div>

              <h6 class="fw-bold mb-3 mt-4">Proyectos Destacados</h6>
              <ul class="text-muted">
                <li>Sistema de Información - NutriVida</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ==========================================
        PIE DE PÁGINA (FOOTER) Y COPYRIGHT
  ========================================== -->
  <footer class="footer">
    <div class="container">
      <div class="row">

        <div class="col-lg-4 mb-5 mb-lg-0">
          <h4 class="text-white mb-4" style="font-family: titulo, serif;">NutriVida</h4>

          <p class="text-white" style="font-family: texto, serif;">
            Transformamos vidas a través de la nutrición personalizada y el acompañamiento profesional.
            Tu camino hacia la salud integral comienza aquí.
          </p>

          <div class="social-links mt-4" style="font-family: texto, serif;">
            <a href="javascript:void(0)"><i class="fab fa-facebook-f"></i></a>
            <a href="javascript:void(0)"><i class="fab fa-instagram"></i></a>
            <a href="javascript:void(0)"><i class="fab fa-twitter"></i></a>
            <a href="javascript:void(0)"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 col-sm-6 mb-5 mb-md-0">
          <h5 class="text-white mb-4" style="font-family: titulo, serif;">Enlaces rápidos</h5>

          <ul class="list-unstyled footer-links" style="font-family: texto, serif;">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#nosotros">Nosotros</a></li>
            <li><a href="#servicios">Servicios</a></li>
            <li><a href="herramientas.php">Herramientas</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 col-sm-6 mb-5 mb-md-0">
          <h5 class="text-white mb-4" style="font-family: titulo, serif;">Servicios</h5>

          <ul class="list-unstyled footer-links" style="font-family: texto, serif;">
            <li><a href="Consulta Nutricional.php">Consulta Nutricional</a></li>
            <li><a href="Recordatorios.php">Recordatorios</a></li>
            <li><a href="Pagos.php">Pagos</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-6">
          <h5 class="text-white mb-4" style="font-family: titulo, serif;">Contacto</h5>

          <p class="text-white mb-3" style="font-family: texto, serif;">
            <i class="fas fa-phone me-2"></i>
            <a href="https://wa.me/573128814837" class="text-white text-decoration-none">+57 3128814837</a>
          </p>

          <p class="text-white mb-4" style="font-family: texto, serif;">
            <i class="fas fa-envelope me-2"></i>
            <a href="mailto:Companynutrivida@gmail.com" class="text-white text-decoration-none">
              Companynutrivida@gmail.com
            </a>
          </p>


        </div>

      </div>
    </div>
    <div class="footer-bottom text-center">
      <div class="container">
        <p class="mb-0 text-white" style="font-family: texto, serif;">
          © 2025 NutriVida. Todos los derechos reservados.
        </p>
      </div>
    </div>
  </footer>

  <!-- Modal Planes de alimentación -->
  <div class="modal fade" id="modalPlanes" tabindex="-1" aria-labelledby="modalPlanesLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 shadow-lg border-0">
        <div class="modal-header py-3"
          style="background: linear-gradient(90deg, #4b9e25 60%, #a8e063 100%); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
          <div class="d-flex align-items-center gap-2 w-100 position-relative">
            <span style="font-size:2rem; color:white;"><i class="fa-solid fa-apple-whole"></i></span>
            <h5 class="modal-title fw-bold text-white mb-0" id="modalPlanesLabel">Planes de alimentación</h5>
            <button type="button" class="btn-close btn-close-white position-absolute end-0 top-0 mt-2 me-2"
              style="z-index:2;" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
        </div>
        <div class="modal-body px-4 py-4" style="background: #f8fff4;">
          <ul class="list-unstyled mb-4">
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-success"><i
                  class="fa-solid fa-leaf"></i></span>Planes personalizados según tus objetivos y necesidades.</li>
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-success"><i
                  class="fa-solid fa-bowl-food"></i></span>Incluye recetas, menús y lista de compras.</li>
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-success"><i
                  class="fa-solid fa-user-doctor"></i></span>Elaborado y supervisado por nutricionistas expertos.</li>
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-success"><i
                  class="fa-solid fa-heart-pulse"></i></span>Seguimiento y ajustes según tu progreso.</li>
          </ul>
          <div class="text-center">
            <button type="button" class="btn btn-success px-4 py-2 rounded-pill fw-bold" data-bs-dismiss="modal">¡Quiero
              mi plan!</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Consultas en línea -->
  <div class="modal fade" id="modalConsultas" tabindex="-1" aria-labelledby="modalConsultasLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 shadow-lg border-0">
        <div class="modal-header py-3"
          style="background: linear-gradient(90deg, #007bff 60%, #6dd5fa 100%); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
          <div class="d-flex align-items-center gap-2 w-100 position-relative">
            <span style="font-size:2rem; color:white;"><i class="fa-solid fa-comments"></i></span>
            <h5 class="modal-title fw-bold text-white mb-0" id="modalConsultasLabel">Consultas en línea</h5>
            <button type="button" class="btn-close btn-close-white position-absolute end-0 top-0 mt-2 me-2"
              style="z-index:2;" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
        </div>
        <div class="modal-body px-4 py-4" style="background: #f8fbff;">
          <ul class="list-unstyled mb-4">
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-primary"><i
                  class="fa-solid fa-video"></i></span>Asesoría profesional por videollamada o chat.</li>
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-primary"><i
                  class="fa-solid fa-user-nurse"></i></span>Resuelve dudas y recibe recomendaciones personalizadas.</li>
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-primary"><i
                  class="fa-solid fa-calendar-check"></i></span>Agenda flexible y atención rápida.</li>
          </ul>
          <div class="text-center">
            <button type="button" class="btn btn-primary px-4 py-2 rounded-pill fw-bold"
              data-bs-dismiss="modal">¡Agendar consulta!</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Seguimiento continuo -->
  <div class="modal fade" id="modalSeguimiento" tabindex="-1" aria-labelledby="modalSeguimientoLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 shadow-lg border-0">
        <div class="modal-header py-3"
          style="background: linear-gradient(90deg, #17a2b8 60%, #a1c4fd 100%); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
          <div class="d-flex align-items-center gap-2 w-100 position-relative">
            <span style="font-size:2rem; color:white;"><i class="fa-solid fa-chart-line"></i></span>
            <h5 class="modal-title fw-bold text-white mb-0" id="modalSeguimientoLabel">Seguimiento continuo</h5>
            <button type="button" class="btn-close btn-close-white position-absolute end-0 top-0 mt-2 me-2"
              style="z-index:2;" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
        </div>
        <div class="modal-body px-4 py-4" style="background: #f8fdff;">
          <ul class="list-unstyled mb-4">
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-info"><i
                  class="fa-solid fa-scale-balanced"></i></span>Monitorea tu peso, IMC y progreso.</li>
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-info"><i
                  class="fa-solid fa-bell"></i></span>Recordatorios y retroalimentación constante.</li>
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-info"><i
                  class="fa-solid fa-pen-to-square"></i></span>Ajustes a tu plan según tus avances.</li>
          </ul>
          <div class="text-center">
            <button type="button" class="btn btn-info px-4 py-2 rounded-pill fw-bold text-white"
              data-bs-dismiss="modal">¡Quiero seguimiento!</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Recetas saludables -->
  <div class="modal fade" id="modalRecetas" tabindex="-1" aria-labelledby="modalRecetasLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 shadow-lg border-0">
        <div class="modal-header py-3"
          style="background: linear-gradient(90deg, #dc3545 60%, #ffb199 100%); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
          <div class="d-flex align-items-center gap-2 w-100 position-relative">
            <span style="font-size:2rem; color:white;"><i class="fa-solid fa-utensils"></i></span>
            <h5 class="modal-title fw-bold text-white mb-0" id="modalRecetasLabel">Recetas saludables</h5>
            <button type="button" class="btn-close btn-close-white position-absolute end-0 top-0 mt-2 me-2"
              style="z-index:2;" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
        </div>
        <div class="modal-body px-4 py-4" style="background: #fff8f8;">
          <ul class="list-unstyled mb-4">
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-danger"><i
                  class="fa-solid fa-carrot"></i></span>Ideas fáciles, deliciosas y nutritivas.</li>
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-danger"><i
                  class="fa-solid fa-book"></i></span>Recetario digital y menús semanales.</li>
            <li class="mb-3 d-flex align-items-start"><span class="me-2 text-danger"><i
                  class="fa-solid fa-bolt"></i></span>Preparaciones rápidas y balanceadas.</li>
          </ul>
          <div class="text-center">
            <button type="button" class="btn btn-danger px-4 py-2 rounded-pill fw-bold" data-bs-dismiss="modal">¡Ver
              recetas!</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../public/js/nutrivida-alerts.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <!-- JS externos -->
  <script src="../public/js/chatbot-eva.js"></script>
  <script src="../public/js/pagina-inicio.js"></script>
  <script src="../public/js/herramientas.js"></script>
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
  <?php $conn->close(); ?>
</body>

</html>