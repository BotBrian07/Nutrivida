<?php
session_start();
include "../config/conexion.php";
$conn = obtenerConexion();

// Verificar admin
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "Admin") {
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS - NutriVida</title>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" type="image/png" href="../public/img/NutriVida.png">

</head>

<body>

    <!-- Navbar Global de NutriVida -->
    <nav class="navbar navbar-expand-lg navbar-dark header-custom fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2" href="Inicio.php">
                <img src="../public/img/NutriVida.png" alt="NutriVida" class="logo-icon" />
                <span class="logo-text">NutriVida</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navCollapse">
                <ul class="navbar-nav align-items-lg-center">

                    <!-- Menú Secciones Desktop -->
                    <li class="nav-item">
                        <div class="position-relative">
                            <a href="#" class="nav-link fw-bold text-secondary" id="menuBtnDesktop"
                                aria-expanded="false">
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

                    <li class="nav-item mx-2"><span class="vr d-none d-lg-block"
                            style="height: 25px; opacity: 0.2;"></span></li>

                    <!-- Perfil Desktop -->
                    <li class="nav-item">
                        <div class="position-relative">
                            <?php
                            $avatarUrl = null;
                            $user_id = $_SESSION['user_id'];
                            $stmt = $conn->prepare("SELECT avatar FROM perfil_usuario WHERE usuario_id = ?");
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $stmt->bind_result($avatar);
                            if ($stmt->fetch() && !empty($avatar))
                                $avatarUrl = '../public/' . $avatar;
                            $stmt->close();
                            if (!$avatarUrl)
                                $avatarUrl = 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($_SESSION['usuario']);
                            ?>
                            <a href="#" class="nav-link fw-bold text-secondary d-flex align-items-center gap-2"
                                id="profileBtnDesktop" aria-expanded="false">
                                <img src="<?php echo $avatarUrl; ?>" alt="Avatar"
                                    style="width:40px; height:40px; border-radius:50%; border:2px solid #6FBE4A; object-fit: cover;">
                                <span><?php echo $_SESSION['usuario']; ?></span>
                            </a>
                            <div class="profile-dropdown" id="profileDropdownDesktop">
                                <a href="perfiluser.php" class="dropdown-item"><i class="fas fa-user-circle"></i> Mi
                                    Perfil</a>
                                <a href="Login.php" class="dropdown-item logout-btn"
                                    onclick="confirmarCerrarSesion(event)"><i class="fas fa-sign-out-alt"></i> Cerrar
                                    Sesión</a>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="cms-wrapper">
        <div class="cms-header-box">
            <div class="cms-title">
                <h1>Gestión de Planes</h1>
                <p class="text-muted mb-0">Personaliza la oferta de planes alimenticios de NutriVida.</p>
            </div>
            <button class="btn-plus" onclick="mostrarModalCrear()">
                <i class="fas fa-plus me-2"></i> Nuevo Plan
            </button>
        </div>

        <!-- Lista de Planes -->
        <div id="tablaPlanes">
            <div class="text-center py-5">
                <div class="spinner-border text-success" role="status"></div>
                <p class="mt-3 text-muted">Cargando catálogo...</p>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modalPlan" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="fw-bold mb-0" id="modalTitle">Nuevo Plan</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formPlan">
                        <input type="hidden" id="planId" name="id">
                        <div class="mb-3">
                            <label class="form-label">Nombre del Plan</label>
                            <input type="text" class="form-control" name="tipo_plan" id="tipoPlan"
                                placeholder="Ej: Plan Básico" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label">Precio ($)</label>
                                <input type="number" step="0.01" class="form-control" name="precio" id="precio"
                                    placeholder="0.00" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Duración</label>
                                <input type="text" class="form-control" name="duracion" id="duracion"
                                    placeholder="Ej: Mensual" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Características (Separar por comas)</label>
                            <textarea class="form-control" name="descripcion" id="descripcion" rows="3"
                                placeholder="Plan semanal, 1 consulta, ..."></textarea>
                        </div>
                        <button type="submit" class="btn-save shadow">Guardar Cambios</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../public/js/dropdown-menu.js"></script>

    <script>
        const API_URL = '../app/controllers/admin_planes_backend.php';
        let modalPlan = null;

        document.addEventListener('DOMContentLoaded', () => {
            modalPlan = new bootstrap.Modal(document.getElementById('modalPlan'));
            cargarPlanes();
            document.getElementById('formPlan').addEventListener('submit', guardarPlan);
        });

        async function cargarPlanes() {
            try {
                const resp = await fetch(`${API_URL}?action=listar`);
                const res = await resp.json();
                const container = document.getElementById('tablaPlanes');
                container.innerHTML = '';

                if (res.data && res.data.length > 0) {
                    res.data.forEach(p => {
                        const item = document.createElement('div');
                        item.className = 'plan-item';
                        item.innerHTML = `
                        <div class="plan-id">${p.ID}</div>
                        <div class="plan-info">
                            <h3 class="plan-name">${p.Tipo_de_Plan}</h3>
                            <div class="plan-details">${p.Descripción.substring(0, 80)}${p.Descripción.length > 80 ? '...' : ''}</div>
                        </div>
                        <div class="plan-price-box">
                            <span class="plan-price">$${parseFloat(p.Precio).toLocaleString('es-CL')}</span>
                            <span class="plan-duration">${p.Duración}</span>
                        </div>
                        <div class="plan-status">
                            <span class="status-badge ${p.activo == 1 ? 'status-on' : 'status-off'}">
                                ${p.activo == 1 ? 'Activo' : 'Oculto'}
                            </span>
                        </div>
                        <div class="plan-actions">
                            <button class="action-btn btn-edit" title="Editar" onclick='abrirModalEditar(${JSON.stringify(p)})'>
                                <i class="fas fa-pen"></i>
                            </button>
                            <button class="action-btn btn-toggle" title="Visibilidad" onclick="toggleVisibilidad(${p.ID})">
                                <i class="fas ${p.activo == 1 ? 'fa-eye-slash' : 'fa-eye'}"></i>
                            </button>
                            <button class="action-btn btn-delete" title="Eliminar" onclick="confirmarEliminar(${p.ID})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                        container.appendChild(item);
                    });
                } else {
                    container.innerHTML = '<div class="text-center py-5 text-muted">No hay planes registrados. Empieza creando uno nuevo.</div>';
                }
            } catch (e) {
                console.error(e);
            }
        }

        function mostrarModalCrear() {
            document.getElementById('modalTitle').textContent = 'Crear Nuevo Plan';
            document.getElementById('formPlan').reset();
            document.getElementById('planId').value = '';
            modalPlan.show();
        }

        function abrirModalEditar(p) {
            document.getElementById('modalTitle').textContent = 'Editar Plan';
            document.getElementById('planId').value = p.ID;
            document.getElementById('tipoPlan').value = p.Tipo_de_Plan;
            document.getElementById('precio').value = p.Precio;
            document.getElementById('duracion').value = p.Duración;
            document.getElementById('descripcion').value = p.Descripción;
            modalPlan.show();
        }

        async function guardarPlan(e) {
            e.preventDefault();
            const fd = new FormData(e.target);
            const action = fd.get('id') ? 'editar' : 'crear';
            const resp = await fetch(`${API_URL}?action=${action}`, { method: 'POST', body: fd });
            const res = await resp.json();
            if (res.status === 'success') {
                Swal.fire({ title: '¡Perfecto!', text: res.message, icon: 'success', timer: 1500, showConfirmButton: false });
                modalPlan.hide();
                cargarPlanes();
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        }

        async function toggleVisibilidad(id) {
            await fetch(`${API_URL}?action=toggle`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            cargarPlanes();
        }

        async function confirmarEliminar(id) {
            const result = await Swal.fire({
                title: '¿Eliminar plan?',
                text: "Esta acción borrará el plan del catálogo.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e53e3e',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                border: 'none',
                borderRadius: '20px'
            });
            if (result.isConfirmed) {
                const resp = await fetch(`${API_URL}?action=eliminar`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const res = await resp.json();
                if (res.status === 'success') cargarPlanes();
            }
        }
    </script>
    <style>
        :root {
            --primary: #6FBE4A;
            --primary-dark: #4b9e25;
            --accent: #1da1b0;
            --bg-ui: #f8faf9;
            --card-radius: 20px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-ui);
            padding-top: 110px;
            color: #2c3e50;
        }

        .cms-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .cms-header-box {
            background: linear-gradient(135deg, white 0%, #f0f7ef 100%);
            border-radius: var(--card-radius);
            padding: 2.5rem;
            margin-bottom: 2.5rem;
            border: 1px solid rgba(111, 190, 74, 0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        }

        .cms-title h1 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(90deg, #2c3e50, var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        #tablaPlanes {
            display: grid;
            gap: 1.2rem;
        }

        .plan-item {
            background: white;
            border-radius: var(--card-radius);
            padding: 1.5rem 2rem;
            border: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
            position: relative;
            overflow: hidden;
        }

        .plan-item:hover {
            transform: scale(1.01) translateY(-3px);
            box-shadow: 0 15px 35px rgba(111, 190, 74, 0.1);
            border-color: var(--primary);
        }

        .plan-id {
            background: #f1f8ed;
            color: var(--primary-dark);
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            margin-right: 1.5rem;
            flex-shrink: 0;
        }

        .plan-info {
            flex-grow: 1;
        }

        .plan-name {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
            color: #1a202c;
        }

        .plan-details {
            font-size: 0.9rem;
            color: #718096;
            margin-top: 2px;
        }

        .plan-price-box {
            text-align: right;
            margin-right: 3rem;
            min-width: 140px;
        }

        .plan-price {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--primary);
            display: block;
        }

        .plan-duration {
            font-size: 0.8rem;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .plan-status {
            margin-right: 2rem;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-on {
            background: #E6FFFA;
            color: #2C7A7B;
        }

        .status-off {
            background: #FFF5F5;
            color: #C53030;
        }

        .plan-actions {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            background: #f7fafc;
            color: #4a5568;
        }

        .action-btn:hover {
            transform: scale(1.1);
        }

        .btn-edit:hover {
            background: #ebf8ff;
            color: #3182ce;
        }

        .btn-toggle:hover {
            background: #feffff;
            color: #d69e2e;
        }

        .btn-delete:hover {
            background: #fff5f5;
            color: #e53e3e;
        }

        .btn-plus {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white !important;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 700;
            border: none;
            box-shadow: 0 10px 20px rgba(111, 190, 74, 0.3);
            transition: var(--transition);
        }

        .btn-plus:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(111, 190, 74, 0.4);
        }

        .modal-content {
            border-radius: 30px;
            border: none;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            padding: 2rem 2.5rem 1rem;
            border: none;
        }

        .modal-body {
            padding: 1rem 2.5rem 2.5rem;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.6rem;
            color: #4a5568;
        }

        .form-control {
            border-radius: 15px;
            padding: 0.8rem 1.2rem;
            background: #f7fafc;
            border: 2px solid transparent;
            transition: var(--transition);
        }

        .form-control:focus {
            background: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(111, 190, 74, 0.1);
        }

        .btn-save {
            background: var(--primary);
            color: white;
            border-radius: 15px;
            padding: 12px;
            font-weight: 700;
            width: 100%;
            margin-top: 1rem;
            border: none;
        }

        /* DROPDOWN STYLES (Sync with Inicio.php) */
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
        #profileBtnDesktop,
        #menuBtnDesktop,
        #menuBtnMobile {
            text-decoration: none !important;
            cursor: pointer;
        }

        #profileBtnMobile:hover,
        #profileBtnDesktop:hover,
        #menuBtnDesktop:hover,
        #menuBtnMobile:hover {
            color: rgba(255, 255, 255, 0.75) !important;
        }
    </style>
</body>

</html>