/**
 * recordatorios.js - NutriVida
 * Gestión de recordatorios (CRUD, renderizado y filtros).
 */

let usuariosCache = null;

// Cargar usuarios en el select si existe (solo para Nutricionista/Admin)
async function cargarUsuariosSelectRecordatorio() {
  const select = document.getElementById('usuarioRecordatorio');
  if (!select) return;

  // Si ya tenemos los usuarios en cache, no volvemos a consultar
  if (usuariosCache) {
    llenarSelectUsuarios(select, usuariosCache);
    return;
  }

  select.innerHTML = '<option value="">Cargando usuarios...</option>';
  try {
    const res = await fetch('../app/models/obtener_usuarios.php');
    const data = await res.json();
    if (data.success && Array.isArray(data.usuarios)) {
      usuariosCache = data.usuarios.filter(u => u.rol && u.rol.toLowerCase() === 'usuario');
      llenarSelectUsuarios(select, usuariosCache);
    } else {
      select.innerHTML = '<option value="">No hay usuarios</option>';
    }
  } catch (e) {
    select.innerHTML = '<option value="">Error al cargar</option>';
  }
}

function llenarSelectUsuarios(select, usuarios) {
  select.innerHTML = '<option value="">Selecciona un usuario</option>' +
    usuarios.map(u => `<option value="${u.id}">${u.nombre} (${u.correo})</option>`).join('');
}

let recordatorios = window.NV_RECORDATORIOS || [];
let recordatorioEditandoIndex = null;

// Cargar recordatorios desde el servidor
async function cargarRecordatorios() {
  try {
    const response = await fetch('../app/models/obtener_recordatorios.php');
    const data = await response.json();
    if (data.success) {
      recordatorios = data.recordatorios;
      renderizarRecordatorios();
    }
  } catch (error) {
    console.error('Error al cargar recordatorios:', error);
  }
}

function renderizarRecordatorios(datosFiltrados = recordatorios) {
  const container = document.getElementById("recordatoriosContainer");
  if (!container) return;
  container.innerHTML = "";

  if (datosFiltrados.length === 0) {
    container.innerHTML = `
      <div class="col-12 text-center py-5">
        <div class="p-4 bg-light rounded-4 shadow-sm border border-success border-opacity-10">
          <i class="fas fa-calendar-check fa-3x text-muted mb-3 opacity-25"></i>
          <p class="text-secondary mb-0 fw-medium">No se encontraron recordatorios.</p>
        </div>
      </div>
    `;
    return;
  }

  datosFiltrados.forEach((r) => {
    const rId = r.id;
    const div = document.createElement("div");
    div.className = "col-12 col-md-6 col-lg-4 reminder-card-wrapper";

    // Badge de estado según configuración
    let estadoConfig = {
      Pendiente: { color: "#ff9800", icon: "fa-clock", grad: "linear-gradient(135deg, #ff9800, #ffa726)" },
      Programado: { color: "#2196f3", icon: "fa-calendar-alt", grad: "linear-gradient(135deg, #2196f3, #42a5f5)" },
      Completado: { color: "#4caf50", icon: "fa-check-circle", grad: "linear-gradient(135deg, #4caf50, #66bb6a)" },
      Cancelado: { color: "#f44336", icon: "fa-times-circle", grad: "linear-gradient(135deg, #f44336, #ef5350)" }
    };
    const config = estadoConfig[r.estado] || { color: "#6c757d", icon: "fa-info-circle", grad: "linear-gradient(135deg, #6c757d, #adb5bd)" };

    // Acciones si corresponde
    let accionesHtml = '';
    if (window.NV_SHOW_ACTIONS) {
      accionesHtml = `
      <div class="card-actions position-absolute top-0 end-0 p-2 d-flex gap-2">
        <button class="btn btn-warning btn-sm shadow-sm" onclick="editarRecordatorio(${rId})" title="Editar"><i class="fas fa-edit"></i></button>
        <button class="btn btn-danger btn-sm shadow-sm" onclick="eliminarRecordatorio(${rId})" title="Eliminar"><i class="fas fa-trash"></i></button>
      </div>`;
    }

    div.innerHTML = `
      <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden position-relative" style="transition: transform 0.3s ease; border-left: 5px solid ${config.color} !important; background: white; box-shadow: 0 8px 32px rgba(46, 204, 113, 0.12), 0 3px 12px rgba(0, 0, 0, 0.08) !important;">
        <div class="card-body p-4">
          <div class="d-flex align-items-center gap-2 mb-3">
               <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px; background: ${config.grad}; color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                  <i class="fas ${config.icon}"></i>
               </div>
               <span class="badge rounded-pill px-3 py-2" style="background: ${config.grad}; color: white; font-size: 0.75rem;">${r.estado}</span>
            </div>
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="fw-bold text-dark small" style="letter-spacing: 0.5px;"><i class="fas fa-calendar-day me-1"></i> ${r.fecha}</div>
              <div class="text-muted small"><i class="fas fa-clock me-1"></i> ${r.hora ? r.hora.substring(0, 5) : 'Sin hora'}</div>
            </div>
          
          ${window.NV_SHOW_ACTIONS ? `
          <h6 class="text-primary fw-bold mb-2">
            <i class="fas fa-user-circle me-1"></i> ${r.nombre_usuario || r.nutricionista || 'Sin asignar'}
          </h6>` : ''}

          <div class="px-3 py-2 rounded-3 mb-2" style="background: #f8f9fa; border-left: 3px solid #6FBE4A;">
            <p class="mb-0 text-secondary" style="font-size: 0.95rem; line-height: 1.4;">${r.descripcion}</p>
          </div>
        </div>
        ${accionesHtml}
      </div>
    `;

    // Efecto Hover
    div.addEventListener('mouseenter', () => div.style.transform = 'translateY(-5px)');
    div.addEventListener('mouseleave', () => div.style.transform = 'translateY(0)');
    
    container.appendChild(div);
  });
}

function abrirModalAgregar() {
  recordatorioEditandoIndex = null;
  limpiarModal();
  document.getElementById("modalTitulo").textContent = "➕ Agregar Recordatorio";
  document.getElementById("modalRecordatorio").style.display = "flex";
  if (document.getElementById('usuarioRecordatorio')) cargarUsuariosSelectRecordatorio();
}

async function editarRecordatorio(id) {
  recordatorioEditandoIndex = recordatorios.findIndex(r => r.id == id);
  const r = recordatorios[recordatorioEditandoIndex];
  if (!r) return;

  document.getElementById("modalTitulo").textContent = "✏️ Editar Recordatorio";
  document.getElementById("fecha").value = r.fecha || "";

  const selectHora = document.getElementById("horaSelect");
  const opcionesHora = Array.from(selectHora.options).map(o => o.value);
  
  // Normalizar la hora del recordatorio (HH:mm) para comparar con las opciones
  const horaNormalizada = r.hora ? r.hora.substring(0, 5) : "";

  if (opcionesHora.includes(horaNormalizada)) {
    selectHora.value = horaNormalizada;
    document.getElementById("horaPersonalizada").style.display = "none";
    document.getElementById("horaPersonalizada").value = "";
  } else {
    selectHora.value = "Otro";
    document.getElementById("horaPersonalizada").style.display = "block";
    document.getElementById("horaPersonalizada").value = r.hora || "";
  }

  document.getElementById("descripcion").value = r.descripcion || "";
  document.getElementById("estado").value = r.estado || "Pendiente";

  if (document.getElementById('usuarioRecordatorio')) {
    await cargarUsuariosSelectRecordatorio();
    document.getElementById('usuarioRecordatorio').value = r.usuario_id ? r.usuario_id : '';
  }
  
  document.getElementById("modalRecordatorio").style.display = "flex";
}

async function guardarRecordatorio() {
  const fecha = document.getElementById("fecha").value;
  const horaSelect = document.getElementById("horaSelect").value;
  const horaPersonalizadaInput = document.getElementById("horaPersonalizada").value;
  const hora = horaSelect === "Otro" ? horaPersonalizadaInput : horaSelect;
  const descripcion = document.getElementById("descripcion").value.trim();
  const estado = document.getElementById("estado").value;

  let usuarioId = null;
  const usuarioSelect = document.getElementById("usuarioRecordatorio");
  if (usuarioSelect) {
    usuarioId = usuarioSelect.value;
    if (!usuarioId) {
      return NV.warning('Por favor selecciona un usuario.');
    }
  }

  if (!fecha || !hora || !descripcion || !estado) {
    return NV.warning('Por favor completa todos los campos.');
  }

  const formData = new FormData();
  if (recordatorioEditandoIndex !== null) {
    const recordatorioId = recordatorios[recordatorioEditandoIndex].id;
    formData.append('action', 'editar');
    formData.append('id', recordatorioId);
  } else {
    formData.append('action', 'agregar');
  }
  formData.append('fecha', fecha);
  formData.append('hora', hora);
  formData.append('descripcion', descripcion);
  formData.append('estado', estado);
  if (usuarioId) formData.append('usuario_id', usuarioId);

  try {
    const response = await fetch('../app/controllers/gestionar_recordatorio.php', {
      method: 'POST',
      body: formData
    });
    const data = await response.json();

    if (data.success) {
      cerrarModal(); // Cerrar primero
      await NV.success(data.message);
      await cargarRecordatorios();
    } else {
      NV.error(data.message || 'Error al guardar recordatorio');
    }
  } catch (error) {
    console.error('Error:', error);
    NV.error('Error al procesar la solicitud');
  }
}

async function eliminarRecordatorio(id) {
  const confirmado = await NV.confirm('Esta acción no se puede deshacer.', '¿Eliminar este recordatorio?', 'Sí, eliminar');
  if (!confirmado) return;

  const recordatorioId = id;
  const formData = new FormData();
  formData.append('action', 'eliminar');
  formData.append('id', recordatorioId);

  try {
    const response = await fetch('../app/controllers/gestionar_recordatorio.php', {
      method: 'POST',
      body: formData
    });
    const data = await response.json();

    if (data.success) {
      await NV.success(data.message);
      await cargarRecordatorios();
    } else {
      NV.error(data.message || 'Error al eliminar recordatorio');
    }
  } catch (error) {
    console.error('Error:', error);
    NV.error('Error al procesar la solicitud');
  }
}

function limpiarModal() {
  document.getElementById("fecha").value = "";
  document.getElementById("horaSelect").value = "";
  document.getElementById("horaPersonalizada").value = "";
  document.getElementById("horaPersonalizada").style.display = "none";
  document.getElementById("descripcion").value = "";
  document.getElementById("estado").value = "Pendiente";
  if (document.getElementById("usuarioRecordatorio")) {
    document.getElementById("usuarioRecordatorio").value = "";
  }
  recordatorioEditandoIndex = null;
}

function mostrarHoraPersonalizada(select) {
  const input = document.getElementById("horaPersonalizada");
  input.style.display = (select.value === "Otro") ? "block" : "none";
  if (select.value === "Otro") input.focus();
}

function cerrarModal() {
  document.getElementById("modalRecordatorio").style.display = "none";
  recordatorioEditandoIndex = null;
}

/**
 * FUNCIONES PARA EL MODAL DE BÚSQUEDA AVANZADA (FILTROS CLIENTE)
 */
function abrirModalBuscar() {
  document.getElementById("modalBuscar").style.display = "flex";
}

function cerrarModalBuscar() {
  document.getElementById("modalBuscar").style.display = "none";
}

function aplicarFiltros() {
  const fecha = document.getElementById("buscarFechaFil") ? document.getElementById("buscarFechaFil").value : "";
  const usuario = document.getElementById("buscarUsuarioFil") ? document.getElementById("buscarUsuarioFil").value : "";
  const nutricionista = document.getElementById("buscarNutricionistaFil") ? document.getElementById("buscarNutricionistaFil").value : "";
  const estado = document.getElementById("buscarEstadoFil") ? document.getElementById("buscarEstadoFil").value : "";

  const resultados = recordatorios.filter(r => {
    let cumpleFecha = true;
    let cumpleUsu = true;
    let cumpleNutri = true;
    let cumpleEstado = true;

    if (fecha) {
      cumpleFecha = r.fecha === fecha;
    }
    if (usuario) {
      cumpleUsu = (r.nombre_usuario || 'Sin asignar') === usuario;
    }
    if (nutricionista) {
      cumpleNutri = (r.nutricionista || 'Sin asignar') === nutricionista;
    }
    if (estado) {
      cumpleEstado = (r.estado || 'Pendiente') === estado;
    }

    return cumpleFecha && cumpleUsu && cumpleNutri && cumpleEstado;
  });

  renderizarRecordatorios(resultados);
  cerrarModalBuscar();
}

function verTodosRecordatorios() {
  if (document.getElementById("buscarFechaFil")) document.getElementById("buscarFechaFil").value = "";
  if (document.getElementById("buscarUsuarioFil")) document.getElementById("buscarUsuarioFil").value = "";
  if (document.getElementById("buscarNutricionistaFil")) document.getElementById("buscarNutricionistaFil").value = "";
  if (document.getElementById("buscarEstadoFil")) document.getElementById("buscarEstadoFil").value = "";
  
  renderizarRecordatorios();
  cerrarModalBuscar();
}

// Búsqueda en el buscador principal
document.addEventListener('DOMContentLoaded', () => {
  const buscarInput = document.getElementById("buscarInput");
  if (buscarInput) {
    buscarInput.addEventListener("keyup", function () {
      const filtro = this.value.toLowerCase();
      document.querySelectorAll(".reminder-card-wrapper").forEach(card => {
        card.style.display = card.innerText.toLowerCase().includes(filtro) ? "" : "none";
      });
    });
  }

  // Render inicial
  renderizarRecordatorios();
});

// Cerrar modal al hacer clic fuera
window.addEventListener("click", function (e) {
  const modalRec = document.getElementById("modalRecordatorio");
  const modalBus = document.getElementById("modalBuscar");
  if (e.target === modalRec) cerrarModal();
  if (e.target === modalBus) cerrarModalBuscar();
});

