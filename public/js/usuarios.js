/**
 * usuarios.js - NutriVida
 * Gestión de la lista de usuarios y búsqueda.
 */

let usuarios = window.NV_USUARIOS || [];
let usuarioSeleccionadoParaPerfil = null;

/**
 * Carga los usuarios desde el servidor y renderiza la tabla.
 */
async function cargarUsuarios() {
  try {
    const response = await fetch('../app/models/obtener_usuarios.php');
    const data = await response.json();
    if (data.success && Array.isArray(data.usuarios)) {
      usuarios = data.usuarios;
      // Normalizar campos si es necesario (ej: avatar)
      usuarios = usuarios.map(u => {
        if (!u.avatar) {
          u.avatar = 'https://api.dicebear.com/7.x/avataaars/svg?seed=' + encodeURIComponent(u.nombre) + '&backgroundColor=e0e0e0';
        } else if (!u.avatar.startsWith('http')) {
          u.avatar = u.avatar.startsWith('../') ? u.avatar : '../public/' + u.avatar;
        }
        return u;
      });
      renderizarUsuarios();
    }
  } catch (error) {
    console.error('Error al cargar usuarios:', error);
  }
}

/**
 * Renderiza la tabla de usuarios basándose en el array `usuarios`.
 */
function renderizarUsuarios() {
  const container = document.getElementById("usuariosContainer");
  if (!container) return;
  
  container.innerHTML = "";
  if (!usuarios || usuarios.length === 0) {
    container.innerHTML = `
      <div class="col-12 text-center py-5">
        <div class="p-4 bg-light rounded-4 shadow-sm border border-success border-opacity-10">
          <i class="fas fa-users-slash fa-3x text-muted mb-3 opacity-25"></i>
          <p class="text-secondary mb-0 fw-medium">No se encontraron usuarios para mostrar.</p>
        </div>
      </div>
    `;
    return;
  }

  usuarios.forEach((u, index) => {
    const div = document.createElement("div");
    div.className = "col-12 col-md-6 col-lg-4 user-card-wrapper";
    
    const rolClass = u.rol === 'Nutricionista' ? 'role-nutricionista' : 
                     u.rol === 'Usuario' ? 'role-usuario' : 'role-admin';
    const rolEmoji = u.rol === 'Nutricionista' ? '🥗' : (u.rol === 'Usuario' ? '👤' : '⚙️');
    
    div.innerHTML = `
      <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden position-relative text-center p-4 bg-white" style="transition: transform 0.3s ease; box-shadow: 0 8px 32px rgba(46, 204, 113, 0.12), 0 3px 12px rgba(0, 0, 0, 0.08) !important;">
        <div class="mb-3 d-flex justify-content-center">
          <div class="position-relative">
            <img src="${u.avatar}" alt="Avatar" class="rounded-pill border-4 border-success border-opacity-25" style="width:100px; height:100px; object-fit:cover; border: 4px solid #f0f7f0;">
            <div class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-2 border-white" style="width:18px; height:18px;"></div>
          </div>
        </div>
        
        <h5 class="fw-bold text-dark mb-1">${u.nombre}</h5>
        <p class="text-muted mb-3" style="font-size: 0.85rem;"><i class="fas fa-envelope me-1"></i> ${u.correo}</p>
        
        <div class="mb-4">
          <span class="role-badge ${rolClass}" style="display:inline-flex; align-items:center; gap:6px;">
            ${rolEmoji} ${u.rol}
          </span>
        </div>

        <div class="mt-auto">
          <a class="btn-ver-perfil w-100 justify-content-center py-2" href="perfil_publico.php?id=${u.id}">
            🔍 Ver Perfil Completo
          </a>
        </div>
      </div>
    `;

    // Efecto Hover
    div.addEventListener('mouseenter', () => div.style.transform = 'translateY(-5px)');
    div.addEventListener('mouseleave', () => div.style.transform = 'translateY(0)');

    container.appendChild(div);
  });
}

/**
 * Abre el modal para agregar un nuevo usuario.
 */
function abrirModalAgregar() {
  const titulo = document.getElementById("modalTitulo");
  if (titulo) titulo.textContent = "➕ Agregar Usuario";
  limpiarModalUsuario();
  const modal = document.getElementById("modalUsuario");
  if (modal) modal.style.display = "flex";
}

/**
 * Envía los datos para agregar un nuevo usuario.
 */
async function guardarUsuario() {
  const nombre = document.getElementById("nombreInput").value.trim();
  const correo = document.getElementById("correoInput").value.trim();
  const rol = document.getElementById("rolSelect").value;

  if (!nombre || !correo || !rol) {
    return NV.warning('Por favor completa todos los campos.');
  }

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(correo)) {
    return NV.warning('Ingrese un correo válido.');
  }

  const formData = new FormData();
  formData.append('action', 'agregar');
  formData.append('nombre', nombre);
  formData.append('correo', correo);
  formData.append('rol', rol);

  try {
    const response = await fetch('gestionar_usuario.php', {
      method: 'POST',
      body: formData
    });
    const data = await response.json();
    
    if (data.success) {
      NV.success(data.message).then(() => location.reload());
      await cargarUsuarios();
      cerrarModal();
    } else {
      NV.error(data.message || 'Error al guardar usuario');
    }
  } catch (error) {
    console.error('Error:', error);
    NV.error('Error al procesar la solicitud');
  }
}

/**
 * Limpia los campos del modal de usuario.
 */
function limpiarModalUsuario() {
  if (document.getElementById("nombreInput")) document.getElementById("nombreInput").value = "";
  if (document.getElementById("correoInput")) document.getElementById("correoInput").value = "";
  if (document.getElementById("rolSelect")) document.getElementById("rolSelect").value = "";
}

/**
 * Cierra el modal de usuario.
 */
function cerrarModal() {
  const modal = document.getElementById("modalUsuario");
  if (modal) modal.style.display = "none";
}

/**
 * Cierra el overlay del perfil.
 */
function cerrarPerfil() {
  const overlay = document.getElementById('perfilOverlay');
  if (overlay) overlay.style.display = 'none';
  usuarioSeleccionadoParaPerfil = null;
}

/**
 * Calcula el estado nutricional basado en el IMC.
 */
function obtenerEstadoNutricional(imc) {
  if (imc < 18.5) return { texto: 'Bajo peso', clase: 'bajo-peso' };
  if (imc < 25) return { texto: 'Normal', clase: 'peso-normal' };
  if (imc < 30) return { texto: 'Sobrepeso', clase: 'sobrepeso' };
  return { texto: 'Obesidad', clase: 'obesidad' };
}

// Búsqueda real-time en la tabla
document.addEventListener('DOMContentLoaded', () => {
  const buscarInput = document.getElementById("buscarInput");
  if (buscarInput) {
    buscarInput.addEventListener("keyup", function() {
      const filtro = this.value.toLowerCase();
      document.querySelectorAll(".user-card-wrapper").forEach(div => {
        div.style.display = div.innerText.toLowerCase().includes(filtro) ? "" : "none";
      });
    });
  }
  
  // Renderizado inicial
  renderizarUsuarios();
});
