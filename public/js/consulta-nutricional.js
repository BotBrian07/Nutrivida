/**
 * consulta-nutricional.js - NutriVida
 * Gestión de consultas, citas y filtrado.
 */

let consultasOriginales = window.NV_CONSULTAS || [];
let consultas = [...consultasOriginales];
let rolUsuario = window.NV_ROL || 'Usuario';
let consultaEditando = null;

/**
 * Renderiza la tabla de consultas.
 */
function renderizarConsultas() {
  const container = document.getElementById("consultasContainer");
  const noDataMsg = document.getElementById("noDataResult");
  if (!container) return;

  container.innerHTML = "";

  if (consultas.length === 0) {
    container.innerHTML = `
      <div class="col-12 text-center py-5">
        <div class="p-4 bg-light rounded-4 shadow-sm border border-success border-opacity-10">
          <i class="fas fa-calendar-times fa-3x text-muted mb-3 opacity-25"></i>
          <p class="text-secondary mb-0 fw-medium">No se encontraron consultas agendadas.</p>
        </div>
      </div>
    `;
    return;
  }

  consultas.forEach(c => {
    const div = document.createElement("div");
    div.className = "col-12 col-md-6 col-lg-4 consulta-card-wrapper";

    // Configuración de estado
    let estadoConfig = {
      Pendiente: { color: "#ff9800", icon: "fa-clock", grad: "linear-gradient(135deg, #ff9800, #ffa726)" },
      Completado: { color: "#6FBE4A", icon: "fa-check-circle", grad: "linear-gradient(135deg, #6FBE4A, #4b9e25)" },
      Cancelado: { color: "#f44336", icon: "fa-times-circle", grad: "linear-gradient(135deg, #f44336, #ef5350)" }
    };
    const config = estadoConfig[c.estado] || { color: "#6c757d", icon: "fa-info-circle", grad: "linear-gradient(135deg, #6c757d, #adb5bd)" };

    // Botón de Sesión
    let btnSesion = '';
    if (c.link_sesion && c.link_sesion.trim() !== '') {
      btnSesion = `
      <a href="${c.link_sesion}" target="_blank" class="btn w-100 d-flex align-items-center justify-content-center gap-2 mt-3" 
        style="background: #ffffff; color: #1e8e3e; border: 1.5px solid #1e8e3e; border-radius: 12px; font-weight: 700; padding: 10px; transition: all 0.2s ease; box-shadow: 0 4px 12px rgba(30, 142, 62, 0.1);">
        <img src="https://www.gstatic.com/images/branding/product/2x/meet_32dp.png" alt="Meet" style="width: 20px; height: 20px;">
        <span>Unirme a la sesión</span>
      </a>`;
    }

    // Acciones (Nutri/Admin)
    let accionesHtml = '';
    if (rolUsuario === 'Nutricionista' || rolUsuario === 'admin') {
      accionesHtml = `
      <div class="card-actions position-absolute top-0 end-0 p-2 d-flex gap-2">
        <button class="btn btn-warning btn-sm shadow-sm" onclick="editarConsulta(${c.id})" title="Editar"><i class="fas fa-edit"></i></button>
        <button class="btn btn-danger btn-sm shadow-sm" onclick="eliminarConsulta(${c.id})" title="Eliminar"><i class="fas fa-trash"></i></button>
      </div>`;
    }

    const nombreMostrar = (rolUsuario === 'Nutricionista') ? c.nombre_usuario : c.nutricionista;
    const subTexto = (rolUsuario !== 'Nutricionista') ? `<div class="text-primary small fw-bold mb-2">${c.especialidad}</div>` : `<div class="text-muted small mb-2">Paciente asignado</div>`;

    div.innerHTML = `
      <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden position-relative bg-white p-4" style="transition: all 0.3s ease; border-left: 6px solid ${config.color} !important; box-shadow: 0 8px 32px rgba(46, 204, 113, 0.12), 0 3px 12px rgba(0, 0, 0, 0.08) !important;">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width:48px; height:48px; background: ${config.grad}; color: white; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
              <i class="fas ${config.icon} fa-lg"></i>
            </div>
            <span class="badge rounded-pill px-3 py-2" style="background: ${config.grad}; color: white; font-size: 0.75rem;">
              <i class="fas ${config.icon} me-1"></i> ${c.estado}
            </span>
          </div>
        </div>

        <h5 class="fw-bold text-dark mb-1">${nombreMostrar}</h5>
        ${subTexto}

        <div class="bg-light rounded-3 p-3 mt-3">
          <div class="d-flex align-items-center gap-3 mb-2">
            <i class="fas fa-calendar-alt text-success"></i>
            <span class="text-dark fw-medium">${c.fecha}</span>
          </div>
          <div class="d-flex align-items-center gap-3">
            <i class="fas fa-clock text-success"></i>
            <span class="text-dark fw-medium">${c.horario ? c.horario.substring(0, 5) : '--:--'}</span>
          </div>
        </div>

        ${btnSesion}
        ${accionesHtml}
      </div>
    `;

    // Efecto Hover
    div.addEventListener('mouseenter', () => div.style.transform = 'translateY(-8px)');
    div.addEventListener('mouseleave', () => div.style.transform = 'translateY(0)');

    container.appendChild(div);
  });
}

function abrirModalBuscar() {
  document.getElementById("modalBuscar").style.display = "flex";
}

function cerrarModalBuscar() {
  document.getElementById("modalBuscar").style.display = "none";
}

function abrirModalAgregar() {
  consultaEditando = null;
  limpiarModalAgregar();
  document.getElementById("modalTitulo").textContent = "➕ Agendar Consulta";
  document.getElementById("modalAgregar").style.display = "flex";
}

function cerrarModalAgregar() {
  document.getElementById("modalAgregar").style.display = "none";
  consultaEditando = null;
}

function limpiarModalAgregar() {
  document.getElementById("nombreNutricionista").value = window.NV_NOMBRE_ACTUAL || '';
  document.getElementById("especialidad").value = window.NV_ESPECIALIDAD_ACTUAL || '';
  document.getElementById("fechaDisponible").value = "";
  document.getElementById("horario").value = "";
  document.getElementById("linkSesion").value = "";
  document.getElementById("estado").value = "Pendiente";
  if (document.getElementById("usuarioAsignado")) document.getElementById("usuarioAsignado").value = "";
}

function editarConsulta(id) {
  consultaEditando = consultas.find(c => c.id == id);
  if (!consultaEditando) return;

  document.getElementById("modalTitulo").textContent = "✏️ Editar Consulta";
  document.getElementById("nombreNutricionista").value = consultaEditando.nutricionista || '';
  document.getElementById("especialidad").value = consultaEditando.especialidad || '';
  if (document.getElementById("usuarioAsignado")) {
    document.getElementById("usuarioAsignado").value = consultaEditando.usuario_id || '';
  }
  document.getElementById("fechaDisponible").value = consultaEditando.fecha || '';
  document.getElementById("horario").value = consultaEditando.horario || '';
  document.getElementById("linkSesion").value = consultaEditando.link_sesion || '';
  document.getElementById("estado").value = consultaEditando.estado || '';
  document.getElementById("modalAgregar").style.display = "flex";
}

async function buscarConsultas() {
  const nutricionista = document.getElementById("buscarNutricionista") ? document.getElementById("buscarNutricionista").value : "";
  const usuario_id = document.getElementById("buscarUsuario") ? document.getElementById("buscarUsuario").value : "";
  const especialidad = document.getElementById("buscarEspecialidad") ? document.getElementById("buscarEspecialidad").value : "";
  const fecha = document.getElementById("buscarFecha").value;

  const formData = new FormData();
  formData.append('nutricionista', nutricionista);
  formData.append('usuario_id', usuario_id);
  formData.append('especialidad', especialidad);
  formData.append('fecha', fecha);

  try {
    const res = await fetch('../app/models/buscar_consultas.php', {
      method: 'POST',
      body: formData
    });
    const data = await res.json();
    if (data.success) {
      consultas = data.consultas;
      renderizarConsultas();
      cerrarModalBuscar();
    } else {
      NV.warning(data.message || 'No se encontraron consultas.');
    }
  } catch (err) {
    console.error(err);
    NV.error('Error al buscar consultas.');
  }
}

async function guardarConsulta() {
  const nombre = document.getElementById("nombreNutricionista").value.trim();
  const especialidad = document.getElementById("especialidad").value;
  const usuario_id = document.getElementById("usuarioAsignado").value;
  const fecha = document.getElementById("fechaDisponible").value;
  const horario = document.getElementById("horario").value;
  const link_sesion = document.getElementById("linkSesion").value.trim();
  const estado = document.getElementById("estado").value;

  if (!nombre || !especialidad || !fecha || !horario || !estado || !usuario_id) {
    return NV.warning('Por favor completa todos los campos, incluyendo el usuario asignado.');
  }

  const formData = new FormData();
  if (consultaEditando && consultaEditando.id) {
    formData.append('action', 'editar');
    formData.append('id', consultaEditando.id);
  } else {
    formData.append('action', 'agregar');
  }
  formData.append('usuario_id', usuario_id);
  formData.append('nutricionista', nombre);
  formData.append('especialidad', especialidad);
  formData.append('fecha', fecha);
  formData.append('horario', horario);
  formData.append('link_sesion', link_sesion);
  formData.append('estado', estado);

  try {
    const response = await fetch('../app/controllers/gestionar_consulta.php', {
      method: 'POST',
      body: formData
    });
    const data = await response.json();

    if (data.success) {
      cerrarModalAgregar(); // Cerrar primero
      await NV.success(data.message);
      await cargarConsultas();
    } else {
      NV.error(data.message || 'Error al guardar consulta');
    }
  } catch (error) {
    console.error('Error:', error);
    NV.error('Error al procesar la solicitud');
  }
}

async function cargarConsultas() {
  try {
    const response = await fetch('../app/models/obtener_consultas.php');
    const data = await response.json();
    if (data.success) {
      consultasOriginales = data.consultas;
      consultas = [...consultasOriginales];
      renderizarConsultas();
    }
  } catch (error) {
    console.error('Error al cargar consultas:', error);
  }
}

function verTodasConsultas() {
  consultas = [...consultasOriginales];
  renderizarConsultas();
  cerrarModalBuscar();
}

async function eliminarConsulta(id) {
  const confirmado = await NV.confirm('Esta acción no se puede deshacer.', '¿Eliminar esta consulta?', 'Sí, eliminar');
  if (!confirmado) return;
  const formData = new FormData();
  formData.append('action', 'eliminar');
  formData.append('id', id);

  fetch('../app/controllers/gestionar_consulta.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        NV.success(data.message).then(() => cargarConsultas());
      } else {
        NV.error(data.message || 'Error al eliminar consulta');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      NV.error('Error al procesar la solicitud');
    });
}

// Variables para la vista
let calendarInstance = null;

function switchView(view) {
  const listBtn = document.getElementById("btnListView");
  const calBtn = document.getElementById("btnCalendarView");
  const listContainer = document.getElementById("consultasContainer");
  const calContainer = document.getElementById("calendarContainer");

  if (view === 'calendar') {
    listBtn.classList.remove('active');
    calBtn.classList.add('active');
    listContainer.classList.add('d-none');
    calContainer.classList.remove('d-none');

    if (!calendarInstance) {
      initCalendar();
    } else {
      setTimeout(() => calendarInstance.render(), 10);
    }
  } else {
    calBtn.classList.remove('active');
    listBtn.classList.add('active');
    calContainer.classList.add('d-none');
    listContainer.classList.remove('d-none');
  }
}

function initCalendar() {
  const calendarEl = document.getElementById('calendar');
  if (!calendarEl) return;

  const events = (window.NV_CONSULTAS || []).map(c => ({
    title: (window.NV_ROL === 'Nutricionista' ? 'Cita: ' + c.nombre_usuario : 'Consulta: ' + c.nutricionista),
    start: `${c.fecha}T${c.horario}`,
    color: c.estado === 'Completado' ? '#10b981' : (c.estado === 'Cancelado' ? '#ef4444' : '#3b82f6'),
    extendedProps: { ...c }
  }));

  // Demo data if empty
  if (events.length === 0) {
    events.push({ title: 'Cita Prueba: Ana G.', start: '2026-03-29T10:00:00', color: '#10b981' });
  }

  calendarInstance = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    locale: 'es',
    headerToolbar: {
      left: 'prev,next today', center: 'title', right: 'dayGridMonth'
    },
    buttonText: { today: 'Hoy', month: 'Mes' },
    eventTimeFormat: { // Forzar formato HH:mm
      hour: '2-digit',
      minute: '2-digit',
      meridiem: false,
      hour12: false
    },
    displayEventEnd: false, // Solo la hora de inicio
    events: events,
    eventClick: function (info) {
      const c = info.event.extendedProps;
      Swal.fire({
        title: info.event.title,
        text: `Fecha: ${c.fecha || info.event.start.toLocaleDateString()} - Horario: ${c.horario || ''}`,
        icon: 'info',
        confirmButtonColor: '#10b981'
      });
    }
  });
  calendarInstance.render();
}

// Inicialización
document.addEventListener('DOMContentLoaded', () => {
  const buscarInput = document.getElementById("buscarInput");
  if (buscarInput) {
    buscarInput.addEventListener("keyup", function () {
      const filtro = this.value.toLowerCase();
      document.querySelectorAll(".consulta-card-wrapper").forEach(div => {
        div.style.display = div.innerText.toLowerCase().includes(filtro) ? "" : "none";
      });
    });
  }

  renderizarConsultas();
});

// Cerrar modales al hacer clic fuera
window.addEventListener("click", function (e) {
  const modalBuscar = document.getElementById("modalBuscar");
  const modalAgregar = document.getElementById("modalAgregar");
  if (e.target === modalBuscar) cerrarModalBuscar();
  if (e.target === modalAgregar) cerrarModalAgregar();
});