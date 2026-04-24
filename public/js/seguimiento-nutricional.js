/**
 * seguimiento-nutricional.js - NutriVida
 * Gestión del seguimiento (CRUD), renderizado de tabla y gráficas.
 */

let registros = window.NV_SEGUIMIENTOS || [];
let seguimientoEditando = null;
let seguimientoChart = null;

/**
 * Carga los usuarios en el select para asignar seguimientos (Admin/Nutricionista).
 */
async function cargarUsuariosSelect() {
  const select = document.getElementById('usuarioSeguimiento');
  if (!select) return;
  select.innerHTML = '<option value="">Cargando usuarios...</option>';
  try {
    const res = await fetch('../app/models/obtener_usuarios.php');
    const data = await res.json();
    if (data.success && Array.isArray(data.usuarios)) {
      const usuariosNormales = data.usuarios.filter(u => u.rol && u.rol.toLowerCase() === 'usuario');
      select.innerHTML = '<option value="">Selecciona un usuario</option>' +
        usuariosNormales.map(u => `<option value="${u.id}">${u.nombre} (${u.correo})</option>`).join('');
    } else {
      select.innerHTML = '<option value="">No hay usuarios</option>';
    }
  } catch (e) {
    select.innerHTML = '<option value="">Error al cargar</option>';
  }
}

/**
 * Recarga los seguimientos desde el servidor.
 */
async function cargarSeguimientos() {
  try {
    const response = await fetch('../app/models/obtener_seguimientos.php');
    const data = await response.json();
    if (data.success) {
      registros = data.seguimientos;
      renderizarRegistros();
    }
  } catch (error) {
    console.error('Error al cargar seguimientos:', error);
  }
}

function abrirModalAgregar() {
  seguimientoEditando = null;
  limpiarModal();
  document.getElementById("modalTitulo").textContent = "➕ Agregar Seguimiento";
  document.getElementById("modalSeguimiento").style.display = "flex";
  if (document.getElementById('usuarioSeguimiento')) cargarUsuariosSelect();
}

/**
 * Edita un registro de seguimiento.
 */
function editarSeguimiento(id) {
  const seguimiento = registros.find(r => r.id == id);
  if (!seguimiento) return;
  seguimientoEditando = seguimiento;
  document.getElementById("modalTitulo").textContent = "✏️ Editar Seguimiento";
  document.getElementById("fechaSeguimiento").value = seguimiento.fecha || '';
  document.getElementById("pesoSeguimiento").value = seguimiento.peso || '';
  document.getElementById("imcSeguimiento").value = seguimiento.imc || '';
  document.getElementById("grasaSeguimiento").value = seguimiento.grasa || '';
  document.getElementById("observacionesSeguimiento").value = seguimiento.observaciones || '';
  document.getElementById("modalSeguimiento").style.display = "flex";

  const usuarioSelect = document.getElementById('usuarioSeguimiento');
  if (usuarioSelect) {
    cargarUsuariosSelect().then(() => {
      if (seguimiento.usuario_id) usuarioSelect.value = seguimiento.usuario_id;
    });
  }
}

async function guardarSeguimiento() {
  const fecha = document.getElementById("fechaSeguimiento").value;
  const peso = document.getElementById("pesoSeguimiento").value.trim();
  const imc = document.getElementById("imcSeguimiento").value.trim();
  const grasa = document.getElementById("grasaSeguimiento").value.trim();
  const observaciones = document.getElementById("observacionesSeguimiento").value.trim();
  let usuarioId = null;
  const usuarioSelect = document.getElementById("usuarioSeguimiento");
  if (usuarioSelect) {
    usuarioId = usuarioSelect.value;
    if (!usuarioId) {
      return NV.warning('Por favor selecciona un usuario.');
    }
  }

  if (!fecha || !peso || !imc || !grasa) {
    return NV.warning('Por favor completa todos los campos obligatorios (fecha, peso, IMC y grasa).');
  }

  const formData = new FormData();
  if (seguimientoEditando) {
    formData.append('action', 'editar');
    formData.append('id', seguimientoEditando.id);
  } else {
    formData.append('action', 'agregar');
  }
  formData.append('fecha', fecha);
  formData.append('peso', peso);
  formData.append('imc', imc);
  formData.append('grasa', grasa);
  formData.append('observaciones', observaciones);
  if (usuarioId) formData.append('usuario_id', usuarioId);

  try {
    const response = await fetch('../app/controllers/gestionar_seguimiento.php', {
      method: 'POST',
      body: formData
    });
    const data = await response.json();

    if (data.success) {
      cerrarModal(); // Cerrar el modal primero
      await NV.success(data.message);
      await cargarSeguimientos();
    } else {
      NV.error(data.message || 'Error al guardar seguimiento');
    }
  } catch (error) {
    console.error('Error:', error);
    NV.error('Error al procesar la solicitud');
  }
}

async function eliminarSeguimiento(id) {
  const confirmado = await NV.confirm('Esta acción no se puede deshacer.', '¿Eliminar este seguimiento?', 'Sí, eliminar');
  if (!confirmado) return;
  const formData = new FormData();
  formData.append('action', 'eliminar');
  formData.append('id', id);
  try {
    const response = await fetch('../app/controllers/gestionar_seguimiento.php', {
      method: 'POST',
      body: formData
    });
    const data = await response.json();
    if (data.success) {
      await NV.success(data.message);
      await cargarSeguimientos();
    } else {
      NV.error(data.message || 'Error al eliminar seguimiento');
    }
  } catch (error) {
    console.error('Error:', error);
    NV.error('Error al procesar la solicitud');
  }
}

function limpiarModal() {
  document.getElementById("fechaSeguimiento").value = "";
  document.getElementById("pesoSeguimiento").value = "";
  document.getElementById("imcSeguimiento").value = "";
  document.getElementById("grasaSeguimiento").value = "";
  document.getElementById("observacionesSeguimiento").value = "";
}

function cerrarModal() {
  document.getElementById("modalSeguimiento").style.display = "none";
  seguimientoEditando = null;
}

function renderizarRegistros(datosFiltrados = registros) {
  const container = document.getElementById("seguimientosContainer");
  if (!container) return;
  container.innerHTML = "";

  if (datosFiltrados.length === 0) {
    container.innerHTML = `
      <div class="col-12 text-center py-5">
        <div class="p-4 bg-light rounded-4 shadow-sm border border-success border-opacity-10">
          <i class="fas fa-chart-line fa-3x text-muted mb-3 opacity-25"></i>
          <p class="text-secondary mb-0 fw-medium">No se encontraron seguimientos registrados.</p>
        </div>
      </div>
    `;
    return;
  }

  // Ordenar por fecha descendente (más recientes primero)
  const regsOrdenados = [...datosFiltrados].sort((a, b) => new Date(b.fecha) - new Date(a.fecha));

  regsOrdenados.forEach((r) => {
    const div = document.createElement("div");
    div.className = "col-12 col-md-6 col-lg-4 seguimiento-card-wrapper";

    // Configuración visual (usamos el verde de NutriVida)
    const gradVerde = "linear-gradient(135deg, #6FBE4A 0%, #4b9e25 100%)";
    const colorVerde = "#6FBE4A";

    // Acciones (Nutri/Admin)
    let accionesHtml = "";
    if (window.NV_SHOW_ACTIONS) {
      accionesHtml = `
      <div class="card-actions position-absolute top-0 end-0 p-2 d-flex gap-2">
        <button class="btn btn-warning btn-sm shadow-sm" onclick="editarSeguimiento(${r.id})" title="Editar"><i class="fas fa-edit"></i></button>
        <button class="btn btn-danger btn-sm shadow-sm" onclick="eliminarSeguimiento(${r.id})" title="Eliminar"><i class="fas fa-trash"></i></button>
      </div>`;
    }

    const nombreMostrar = (window.NV_SHOW_ACTIONS) ? r.nombre_usuario : 'NutriVida';
    const subTexto = (window.NV_SHOW_ACTIONS) ? `<div class="text-muted small mb-2">Paciente asignado</div>` : `<div class="text-primary small fw-semibold mb-2">Seguimiento NutriVida</div>`;

    div.innerHTML = `
      <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden position-relative bg-white p-4" style="transition: all 0.3s ease; border-left: 6px solid ${colorVerde} !important; box-shadow: 0 8px 32px rgba(46, 204, 113, 0.12), 0 3px 12px rgba(0, 0, 0, 0.08) !important;">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width:48px; height:48px; background: ${gradVerde}; color: white; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
               <i class="fas fa-heartbeat fa-lg"></i>
            </div>
            <span class="badge rounded-pill px-3 py-2" style="background: ${gradVerde}; color: white; font-size: 0.75rem;">
               <i class="fas fa-calendar-check me-1"></i> ${r.fecha}
            </span>
          </div>
        </div>

        <h5 class="fw-bold text-dark mb-1">${nombreMostrar}</h5>
        ${subTexto}

        <div class="row g-2 mt-2">
           <div class="col-4 p-1">
             <div class="rounded-3 p-2 text-center h-100 border border-info border-opacity-25" style="background-color: rgba(54, 162, 235, 0.08);">
               <div class="fw-bold" style="font-size:0.65rem; text-transform:uppercase; color: #1a73e8;">Peso</div>
               <div class="fw-bold text-dark" style="font-size:0.95rem;">${r.peso} kg</div>
             </div>
           </div>
           <div class="col-4 p-1">
             <div class="rounded-3 p-2 text-center h-100 border border-warning border-opacity-25" style="background-color: rgba(255, 159, 64, 0.08);">
               <div class="fw-bold" style="font-size:0.65rem; text-transform:uppercase; color: #e67c00;">IMC</div>
               <div class="fw-bold text-dark" style="font-size:0.95rem;">${r.imc}</div>
             </div>
           </div>
           <div class="col-4 p-1">
             <div class="rounded-3 p-2 text-center h-100 border border-warning border-opacity-25" style="background-color: rgba(255, 205, 86, 0.08);">
               <div class="fw-bold" style="font-size:0.65rem; text-transform:uppercase; color: #f29900;">Grasa</div>
               <div class="fw-bold text-dark" style="font-size:0.95rem;">${r.grasa}%</div>
             </div>
           </div>
        </div>

        <div class="mt-3">
          <p class="text-secondary mb-3 fst-italic" style="font-size:0.85rem; line-height: 1.4;">
             " ${r.observaciones || 'Sin observaciones registradas.'} "
          </p>
        </div>

        <button class="btn btn-gradient w-100 py-2 rounded-3 border-2 fw-bold mt-auto" style="font-size: 0.9rem;" onclick="verGrafica(${r.usuario_id}, '${r.nombre_usuario}')">
          📊 Ver Progreso Completo
        </button>

        ${accionesHtml}
      </div>
    `;

    // Efecto Hover (Igual que recordatorios.js)
    div.addEventListener('mouseenter', () => div.style.transform = 'translateY(-5px)');
    div.addEventListener('mouseleave', () => div.style.transform = 'translateY(0)');

    container.appendChild(div);
  });
}

function verGrafica(usuarioId, nombreUsuario) {
  const modalEl = document.getElementById('modalGrafica');
  const spanNombre = document.getElementById('nombreUsuarioGrafica');
  if (!modalEl || !spanNombre) return;

  spanNombre.textContent = nombreUsuario || 'Usuario';

  // Obtener o crear instancia del modal
  let modal = bootstrap.Modal.getInstance(modalEl);
  if (!modal) {
    modal = new bootstrap.Modal(modalEl);
  }
  modal.show();

  // Filtrar registros para este usuario
  const registrosUsuario = registros.filter(r => r.usuario_id == usuarioId);

  // Esperar a que el modal empiece a mostrarse para actualizar la gráfica
  modalEl.addEventListener('shown.bs.modal', function onShown() {
    actualizarGraficaConDatos(registrosUsuario);
    // Remover el listener para que no se acumule
    modalEl.removeEventListener('shown.bs.modal', onShown);
  }, { once: true });
}

function cerrarGrafica() {
  // Bootstrap maneja el cierre con data-bs-dismiss="modal"
}

function obtenerDatosParaGrafica(datos) {
  const regsOrdenados = [...datos].sort((a, b) => new Date(a.fecha) - new Date(b.fecha));
  const labels = regsOrdenados.map(r => r.fecha);
  const pesoData = regsOrdenados.map(r => r.peso);
  const imcData = regsOrdenados.map(r => r.imc);
  const grasaData = regsOrdenados.map(r => r.grasa);
  return { labels, pesoData, imcData, grasaData };
}

function actualizarGraficaConDatos(datos) {
  const canvas = document.getElementById('seguimientoChart');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');

  // 1. Preparar datos (ordenados cronológicamente)
  const { labels, pesoData, imcData, grasaData } = obtenerDatosParaGrafica(datos);
  const totalRegistros = datos.length;

  // 2. Calcular Métricas para los Stat Cards (Glass Version)
  if (totalRegistros > 0) {
    const ultimo = datos[datos.length - 1];
    const penultimo = totalRegistros > 1 ? datos[datos.length - 2] : null;

    // Actualizar Peso
    document.getElementById('currentWeight').textContent = `${ultimo.peso} kg`;
    if (penultimo) {
      const diffPeso = (ultimo.peso - penultimo.peso).toFixed(1);
      const colorPeso = diffPeso > 0 ? '#f43f5e' : '#10b981';
      const arrowPeso = diffPeso > 0 ? '↑' : '↓';
      document.getElementById('weightDiff').innerHTML = `<span style="color: ${colorPeso}; font-size: 0.8rem;">${arrowPeso} ${Math.abs(diffPeso)}kg</span>`;
    }

    // Actualizar IMC y Estatus (Glass Mode)
    document.getElementById('currentIMC').textContent = ultimo.imc;
    const imc = parseFloat(ultimo.imc);
    let statusText = 'Normal';
    let statusColor = 'rgba(16, 185, 129, 0.2)'; // Emerald glow

    if (imc < 18.5) { statusText = 'Bajo Peso'; statusColor = 'rgba(251, 191, 36, 0.2)'; }
    else if (imc >= 25 && imc < 30) { statusText = 'Sobrepeso'; statusColor = 'rgba(251, 191, 36, 0.2)'; }
    else if (imc >= 30) { statusText = 'Obesidad'; statusColor = 'rgba(244, 63, 94, 0.2)'; }

    const imcStatusEl = document.getElementById('imcStatus');
    imcStatusEl.textContent = statusText;
    imcStatusEl.style.background = statusColor;

    // Actualizar Grasa
    document.getElementById('currentFat').textContent = `${ultimo.grasa}%`;
    if (penultimo) {
      const diffGrasa = (ultimo.grasa - penultimo.grasa).toFixed(1);
      const colorGrasa = diffGrasa > 0 ? '#f43f5e' : '#10b981';
      document.getElementById('fatDiff').innerHTML = `<span style="color: ${colorGrasa}; font-size: 0.8rem;">${diffGrasa > 0 ? '+' : ''}${diffGrasa}%</span>`;
    }
  }

  // 3. Destruir chart previo si existe
  if (seguimientoChart) {
    seguimientoChart.destroy();
  }

  // 4. Crear Gradientes Neon (Emerald y Blue)
  const gradEmerald = ctx.createLinearGradient(0, 0, 0, 350);
  gradEmerald.addColorStop(0, 'rgba(16, 185, 129, 0.4)'); // Emerald
  gradEmerald.addColorStop(1, 'rgba(16, 185, 129, 0)');

  const gradBlue = ctx.createLinearGradient(0, 0, 0, 350);
  gradBlue.addColorStop(0, 'rgba(59, 130, 246, 0.4)'); // Blue
  gradBlue.addColorStop(1, 'rgba(59, 130, 246, 0)');

  // 5. Configuración del Chart (Dark / Glass Mode)
  Chart.defaults.color = '#94a3b8';

  seguimientoChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Peso (kg)',
          data: pesoData,
          borderColor: '#10b981',
          backgroundColor: gradEmerald,
          borderWidth: 4,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#10b981',
          pointBorderColor: 'rgba(255,255,255,0.5)',
          pointBorderWidth: 2,
          pointRadius: 5,
          pointHoverRadius: 8
        },
        {
          label: 'Grasa (%)',
          data: grasaData,
          borderColor: '#3b82f6',
          backgroundColor: gradBlue,
          borderWidth: 4,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#3b82f6',
          pointBorderColor: 'rgba(255,255,255,0.5)',
          pointBorderWidth: 2,
          pointRadius: 5,
          pointHoverRadius: 8
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top',
          align: 'end',
          labels: { color: '#fff', usePointStyle: true, padding: 25, font: { weight: 'bold' } }
        },
        tooltip: {
          backgroundColor: 'rgba(15, 23, 42, 0.9)',
          titleColor: '#fff',
          bodyColor: '#cbd5e1',
          borderColor: 'rgba(255, 255, 255, 0.1)',
          borderWidth: 1,
          padding: 15,
          caretSize: 8,
          cornerRadius: 12,
          displayColors: true,
          callbacks: {
            label: function (context) {
              return ` ${context.dataset.label}: ${context.parsed.y}${context.dataset.label.includes('%') ? '%' : ' kg'}`;
            }
          }
        }
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: { color: '#64748b' }
        },
        y: {
          beginAtZero: false,
          grid: { color: 'rgba(255, 255, 255, 0.05)' },
          ticks: {
            color: '#64748b',
            callback: (value) => value + (value > 40 ? ' kg' : ' %')
          }
        }
      }
    }
  });
}

// Búsqueda en el buscador principal
document.addEventListener('DOMContentLoaded', () => {
  const buscarInput = document.getElementById("buscarInput");
  if (buscarInput) {
    buscarInput.addEventListener("keyup", function () {
      const filtro = this.value.toLowerCase();
      document.querySelectorAll(".seguimiento-card-wrapper").forEach(card => {
        card.style.display = card.innerText.toLowerCase().includes(filtro) ? "" : "none";
      });
    });
  }

  // Render inicial
  renderizarRegistros();
});

// Lógica para Modales de Filtro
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

  const resultados = registros.filter(r => {
    let cumpleFecha = true;
    let cumpleUsu = true;
    let cumpleNutri = true;

    if (fecha) {
      cumpleFecha = r.fecha === fecha;
    }
    if (usuario) {
      cumpleUsu = (r.nombre_usuario || 'Desconocido') === usuario;
    }
    if (nutricionista) {
      cumpleNutri = (r.nutricionista || 'Sin Asignar') === nutricionista;
    }

    return cumpleFecha && cumpleUsu && cumpleNutri;
  });

  renderizarRegistros(resultados);
  cerrarModalBuscar();
}

function verTodosSeguimientos() {
  if (document.getElementById("buscarFechaFil")) document.getElementById("buscarFechaFil").value = "";
  if (document.getElementById("buscarUsuarioFil")) document.getElementById("buscarUsuarioFil").value = "";
  if (document.getElementById("buscarNutricionistaFil")) document.getElementById("buscarNutricionistaFil").value = "";

  renderizarRegistros();
  cerrarModalBuscar();
}

// Cerrar modal al hacer clic fuera
window.addEventListener("click", function (e) {
  const modal = document.getElementById("modalSeguimiento");
  const modalBuscar = document.getElementById("modalBuscar");
  if (e.target === modal) cerrarModal();
  if (e.target === modalBuscar) cerrarModalBuscar();
});

/**
 * Descarga el reporte PDF de seguimiento nutricional.
 * Si no se pasa un usuario_id, el controlador usa el de la sesión actual.
 */
function descargarReportePDF(usuarioId) {
  let url = '../app/controllers/generar_reporte_seguimiento.php';
  if (usuarioId) {
    url += '?usuario_id=' + usuarioId;
  }
  
  // Utilizar un enlace dinámico para activar la descarga de forma transparente 
  // (esto evita que se abra y se quede una pestaña en blanco en algunos navegadores)
  const a = document.createElement('a');
  a.href = url;
  a.style.display = 'none';
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  
  // Mostrar alerta usando el sistema existente de notificaciones
  NV.success('Tu reporte PDF se ha generado y se está descargando.', '¡Generando Reporte!');
}
