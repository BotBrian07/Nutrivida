<?php
/**
 * Acceso y Registro - NutriVida
 * Maneja la autenticación de usuarios y el registro de nuevas cuentas con CAPTCHA.
 */
session_start();

// Si entramos a Login.php normalmente (GET) y no enviando datos (POST), destruimos cualquier sesión anterior.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    session_unset();
    session_destroy();
    session_start(); // Iniciar una nueva sesión limpia
}

require_once '../config/conexion.php';
// Procesar Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    header('Content-Type: application/json');
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];

    // Procesar Login mediante Base de Datos
    $conn = obtenerConexion();
    $stmt = $conn->prepare("SELECT ID, Nombre, Correo, Contraseña, Rol FROM usuarios WHERE Nombre = ? OR Correo = ?");
    $stmt->bind_param("ss", $usuario, $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['Contraseña'])) {
            $_SESSION['usuario'] = $user['Nombre'];
            $_SESSION['user_id'] = $user['ID'];
            $_SESSION['email'] = $user['Correo'];
            $_SESSION['rol'] = $user['Rol'];
            echo json_encode(['success' => true, 'redirect' => 'Inicio.php']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
    }
    $stmt->close();
    exit;
}

// Procesar Registro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    header('Content-Type: application/json');
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];
    $rol = trim($_POST['rol'] ?? 'usuario');
    // Capitalizar la primera letra del nombre y del rol
    $nombre = mb_convert_case($nombre, MB_CASE_TITLE, "UTF-8");
    $rol = ucfirst(strtolower($rol));

    // Validar que el rol sea válido (acepta mayúscula o minúscula)
    $rolValido = in_array(strtolower($rol), ['usuario', 'nutricionista']);
    if (!$rolValido) {
        echo json_encode(['success' => false, 'message' => 'Rol no válido']);
        exit;
    }

    $conn = obtenerConexion();
    $stmt = $conn->prepare("SELECT ID FROM usuarios WHERE Nombre = ? OR Correo = ?");
    $stmt->bind_param("ss", $nombre, $correo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Usuario o correo ya registrado']);
        $stmt->close();
        exit;
    }
    $stmt->close();

    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO usuarios (Nombre, Correo, Contraseña, Rol) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $correo, $password_hash, $rol);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Registro exitoso']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al registrar']);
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
    <title>NutriVida - Iniciar sesión</title>

    <link rel="stylesheet" href="../public/css/Login.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="../public/img/NutriVida.png">
</head>

<body id="login-registro-body">

    <!-- ==========================================
        CONTENEDOR PRINCIPAL (LOGIN / REGISTRO)
    ========================================== -->
    <div class="container" id="nv-container">
        <div class="form-box login">
            <form id="nv-login-form" action="#">
                <h1 style="font-family: titulo,serif;">Iniciar sesión</h1>
                <div class="input-box">
                    <input type="text" id="nv-login-user" placeholder="Usuario o correo" required>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="password" id="nv-login-pass" placeholder="Contraseña" required>
                    <i class='bx bxs-lock-alt'></i>
                    <i class='bx bx-hide' id="nv-toggle-login-pass"
                        style="cursor: pointer; position: absolute; right: 45px; top: 50%; transform: translateY(-50%); display: none; color: #666; font-size: 20px; transition: all 0.3s ease; opacity: 0;"></i>
                </div>
                <div class="forgot-link">
                    <a href="Restaurar.php" style="font-family: texto, serif;">¿Olvidaste tu contraseña?</a>
                </div>
                <button type="submit" class="btn">Entrar</button>
                <p style="font-family: texto, serif;">o ingresa con</p>
                <div class="social-icons">
                    <a href="#" aria-label="Google"><i class='bx bxl-google'></i></a>
                    <a href="#" aria-label="Facebook"><i class='bx bxl-facebook'></i></a>
                    <a href="#" aria-label="GitHub"><i class='bx bxl-github'></i></a>
                    <a href="#" aria-label="LinkedIn"><i class='bx bxl-linkedin'></i></a>
                </div>
            </form>
        </div>

        <div class="form-box register">
            <form id="nv-register-form" action="#">
                <h1 style="font-family: titulo, serif;">Registro</h1>
                <div class="input-box">
                    <input type="text" id="nv-reg-user" placeholder="Usuario" required>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="email" id="nv-reg-email" placeholder="Correo" required>
                    <i class='bx bxs-envelope'></i>
                </div>
                <div class="input-box">
                    <input type="password" id="nv-reg-pass" placeholder="Contraseña" required>
                    <i class='bx bxs-lock-alt'></i>
                    <i class='bx bx-hide' id="nv-toggle-reg-pass"
                        style="cursor: pointer; position: absolute; right: 45px; top: 50%; transform: translateY(-50%); display: none; color: #666; font-size: 20px; transition: all 0.3s ease; opacity: 0;"></i>
                </div>
                <div class="input-box">
                    <select id="nv-reg-rol" required style="font-family: texto, serif; color: #333;">
                        <option value="" disabled selected style="color: #888;">Selecciona tu rol</option>
                        <option value="usuario">Usuario</option>
                        <option value="nutricionista">Nutricionista</option>
                    </select>
                    <i class='bx bxs-user-badge'></i>
                </div>
                <button type="submit" class="btn" style="font-family: texto, serif;">Registrarse</button>
                <p style="font-family: texto, serif;">o regístrate con</p>
                <div class="social-icons">
                    <a href="#" aria-label="Google"><i class='bx bxl-google'></i></a>
                    <a href="#" aria-label="Facebook"><i class='bx bxl-facebook'></i></a>
                    <a href="#" aria-label="GitHub"><i class='bx bxl-github'></i></a>
                    <a href="#" aria-label="LinkedIn"><i class='bx bxl-linkedin'></i></a>
                </div>
            </form>
        </div>

        <div class="toggle-box" aria-hidden="true">
            <div class="toggle-panel toggle-left">
                <h1 style="font-family: titulo,serif;">¡Hola, bienvenido!</h1>
                <p style="font-family: texto, serif;">¿No tienes cuenta?</p>
                <button class="btn register-btn" id="nv-open-register"
                    style="font-family: texto, serif;">Registrarse</button>

                <br>

                <button type="button" style="font-family: texto, serif;" class="btn btn-light text-dark mt-2"
                    id="nv-volver-inicio" onclick="location.href='Index.html'">
                    Inicio
                </button>
            </div>

            <div class="toggle-panel toggle-right">
                <h1 style="font-family: titulo,serif;">¡Bienvenido!</h1>
                <p style="font-family: texto, serif;">¿Ya tienes cuenta?</p>
                <button class="btn login-btn" style="font-family: texto, serif;" id="nv-open-login">Iniciar
                    sesión</button>

                <br>

                <button type="button" style="font-family: texto, serif;" class="btn btn-light text-dark mt-2"
                    id="nv-volver-inicio-right" onclick="location.href='Index.html'">
                    Inicio
                </button>
            </div>
        </div>
    </div>

    <!-- Modal CAPTCHA -->
    <div id="nv-captcha-modal"
        style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);z-index:10000;align-items:center;justify-content:center;">
        <div
            style="background:white;border-radius:16px;padding:32px;box-shadow:0 10px 40px rgba(0,0,0,0.3);max-width:400px;width:90%;text-align:center;">
            <h2 style="font-family:titulo,serif;margin-bottom:20px;color:#333;">Verificación de Seguridad</h2>
            <p style="font-family:texto,serif;color:#666;margin-bottom:20px;">Por favor, completa el CAPTCHA para
                continuar con el registro</p>

            <!-- CAPTCHA Canvas -->
            <div style="display:flex;justify-content:center;margin-bottom:16px;">
                <div id="nv-captcha-container"
                    style="height:40px;display:flex;align-items:center;justify-content:center;overflow:hidden;border-radius:6px;box-shadow:0 1px 4px rgba(0,0,0,0.08);width:200px;">
                </div>
            </div>

            <!-- Input CAPTCHA -->
            <input type="text" id="nv-reg-captcha" class="form-control" placeholder="Escribe los caracteres"
                style="margin-bottom:20px;padding:12px;border:2px solid #ddd;border-radius:8px;font-size:16px;width:100%;box-sizing:border-box;">

            <!-- Botones -->
            <div style="display:flex;gap:12px;justify-content:center;">
                <button id="nv-captcha-verify" class="btn"
                    style="font-family:texto,serif;background:#6FBE4A;padding:12px 24px;">Verificar</button>
                <button id="nv-captcha-cancel" class="btn"
                    style="font-family:texto,serif;background:#6c757d;padding:12px 24px;">Cancelar</button>
            </div>

            <!-- Toast para mensajes -->
            <div id="nv-toast" style="margin-top:16px;color:#c0392b;font-size:14px;display:none;"></div>
        </div>
    </div>
    </div>

    <!-- JS externo -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../public/js/nutrivida-alerts.js"></script>
    <script src="../public/js/login.js"></script>

</body>

</html>