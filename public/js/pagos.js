/**
 * pagos.js - NutriVida
 * CRUD de pagos, modales y renderizado de tabla.
 * Requiere: window.NV_PAGOS (datos de pagos desde PHP)
 *           window.NV_SHOW_ACTIONS (booleano, si muestra acciones)
 */

let pagos = window.NV_PAGOS || [];
let pagoEditando = null;

function renderizarPagos(datosFiltrados = pagos) {
  const container = document.getElementById("pagosContainer");
  if (!container) return;
  container.innerHTML = "";

  if (datosFiltrados.length === 0) {
    container.innerHTML = `
      <div class="col-12 text-center py-5">
        <div class="p-4 bg-light rounded-4 shadow-sm border border-success border-opacity-10">
          <i class="fas fa-file-invoice-dollar fa-3x text-muted mb-3 opacity-25"></i>
          <p class="text-secondary mb-0 fw-medium">No se encontraron registros de pagos.</p>
        </div>
      </div>
    `;
    return;
  }

  datosFiltrados.forEach((p) => {
    const pId = p.id;
    const div = document.createElement("div");
    div.className = "col-12 col-md-6 col-lg-4 payment-card-wrapper";

    // Configuración de estado
    let estadoConfig = {
      Pagado: { color: "#4caf50", icon: "fa-check-circle", grad: "linear-gradient(135deg, #4caf50, #66bb6a)" },
      Pendiente: { color: "#ff9800", icon: "fa-clock", grad: "linear-gradient(135deg, #ff9800, #ffa726)" },
      Vencido: { color: "#f44336", icon: "fa-exclamation-circle", grad: "linear-gradient(135deg, #f44336, #ef5350)" },
      Cancelado: { color: "#9e9e9e", icon: "fa-times-circle", grad: "linear-gradient(135deg, #9e9e9e, #bdbdbd)" }
    };
    const config = estadoConfig[p.estado] || { color: "#6c757d", icon: "fa-info-circle", grad: "linear-gradient(135deg, #6c757d, #adb5bd)" };

    // Acciones si corresponde
    let accionesHtml = '';
    if (window.NV_SHOW_ACTIONS) {
      accionesHtml = `
      <div class="card-actions position-absolute top-0 end-0 p-2 d-flex gap-2">
        <button class="btn btn-warning btn-sm shadow-sm" onclick="editarPago(${pId})" title="Editar"><i class="fas fa-edit"></i></button>
        <button class="btn btn-danger btn-sm shadow-sm" onclick="eliminarPago(${pId})" title="Eliminar"><i class="fas fa-trash"></i></button>
      </div>`;
    }

    div.innerHTML = `
      <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden position-relative" style="transition: all 0.3s ease; border-top: 5px solid ${config.color} !important; background: white; box-shadow: 0 8px 32px rgba(46, 204, 113, 0.12), 0 3px 12px rgba(0, 0, 0, 0.08) !important;">
        <div class="card-body p-4">
          <div class="d-flex align-items-center gap-3 mb-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px; background: ${config.grad}; color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                 <i class="fas fa-wallet"></i>
              </div>
              <span class="badge rounded-pill px-3 py-2" style="background: ${config.grad}; color: white; font-size: 0.75rem;">${p.estado}</span>
            </div>
            <div class="mb-3">
              <div class="fw-bold text-dark small"><i class="fas fa-calendar-alt me-1"></i> ${p.fecha}</div>
            </div>

          <div class="mb-3">
            <h4 class="fw-bold text-dark mb-1">$${parseFloat(p.monto).toLocaleString("es-CL")}</h4>
            <p class="text-primary fw-medium mb-0" style="font-size: 0.9rem;">${p.concepto}</p>
          </div>

          ${window.NV_SHOW_ACTIONS ? `
          <div class="mt-4 pt-3 border-top">
            <div class="d-flex align-items-center gap-2">
              <div class="avatar-mini rounded-circle bg-light d-flex align-items-center justify-content-center" style="width:32px; height:32px; border: 1px solid #eee;">
                <i class="fas fa-user text-secondary" style="font-size: 0.8rem;"></i>
              </div>
              <div class="small">
                <div class="text-muted" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">Asignado a:</div>
                <div class="fw-bold text-dark">${p.nombre_usuario || p.nutricionista || 'Sin asignar'}</div>
              </div>
            </div>
          </div>` : ''}
        </div>
        ${accionesHtml}
      </div>
    `;

    // Efecto Hover
    div.addEventListener('mouseenter', () => {
      div.querySelector('.card').style.transform = 'translateY(-5px)';
      div.querySelector('.card').style.boxShadow = '0 12px 40px rgba(46, 204, 113, 0.2), 0 5px 15px rgba(0,0,0,0.1) !important';
    });
    div.addEventListener('mouseleave', () => {
      div.querySelector('.card').style.transform = 'translateY(0)';
      div.querySelector('.card').style.boxShadow = '0 8px 32px rgba(46, 204, 113, 0.12), 0 3px 12px rgba(0, 0, 0, 0.08) !important';
    });

    container.appendChild(div);
  });
}

// Búsqueda en la tabla (ahora tarjetas)
document.addEventListener('DOMContentLoaded', () => {
  const buscarInput = document.getElementById("buscarPagoInput");
  if (buscarInput) {
    buscarInput.addEventListener("keyup", function () {
      const filtro = this.value.toLowerCase();
      document.querySelectorAll(".payment-card-wrapper").forEach(div => {
        div.style.display = div.innerText.toLowerCase().includes(filtro) ? "" : "none";
      });
    });
  }
});

async function abrirModalPago(editar = false, id = null) {
  if (editar) {
    pagoEditando = pagos.find(p => p.id == id);
    if (!pagoEditando) return;
    document.getElementById("modalTituloPago").textContent = "✏️ Editar Pago";
    document.getElementById("conceptoPago").value = pagoEditando.concepto || '';
    document.getElementById("fechaPago").value = pagoEditando.fecha || '';
    document.getElementById("montoPago").value = pagoEditando.monto || '';
    document.getElementById("estadoPago").value = pagoEditando.estado || '';
    if (document.getElementById('usuarioPago') && document.getElementById('usuarioPago').tagName === 'SELECT') {
      await cargarUsuariosSelectPago(pagoEditando.usuario_id);
    }
  } else {
    pagoEditando = null;
    document.getElementById("modalTituloPago").textContent = "➕ Agregar Pago";
    document.getElementById("conceptoPago").value = '';
    document.getElementById("fechaPago").value = '';
    document.getElementById("montoPago").value = '';
    document.getElementById("estadoPago").value = '';
    if (document.getElementById('usuarioPago') && document.getElementById('usuarioPago').tagName === 'SELECT') {
      await cargarUsuariosSelectPago();
    }
  }
  document.getElementById("modalPago").style.display = "flex";
}

function abrirModalAgregarPago() {
  pagoEditando = null;
  document.getElementById("formPago").reset();
  document.getElementById("modalTituloPago").textContent = "➕ Agregar Pago";
  document.getElementById("modalPago").style.display = "flex";
  if (document.getElementById('usuarioPago') && document.getElementById('usuarioPago').tagName === 'SELECT') {
    cargarUsuariosSelectPago();
  }
}

function cerrarModalPago() {
  document.getElementById("modalPago").style.display = "none";
  pagoEditando = null;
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

  const resultados = pagos.filter(p => {
    let cumpleFecha = true;
    let cumpleUsu = true;
    let cumpleNutri = true;
    let cumpleEstado = true;

    if (fecha) {
      cumpleFecha = p.fecha === fecha;
    }
    if (usuario) {
      cumpleUsu = (p.nombre_usuario || 'Sin asignar') === usuario;
    }
    if (nutricionista) {
      cumpleNutri = (p.nutricionista || 'Sin asignar') === nutricionista;
    }
    if (estado) {
      cumpleEstado = (p.estado || 'Pendiente') === estado;
    }

    return cumpleFecha && cumpleUsu && cumpleNutri && cumpleEstado;
  });

  renderizarPagos(resultados);
  cerrarModalBuscar();
}

function verTodosPagos() {
  if (document.getElementById("buscarFechaFil")) document.getElementById("buscarFechaFil").value = "";
  if (document.getElementById("buscarUsuarioFil")) document.getElementById("buscarUsuarioFil").value = "";
  if (document.getElementById("buscarNutricionistaFil")) document.getElementById("buscarNutricionistaFil").value = "";
  if (document.getElementById("buscarEstadoFil")) document.getElementById("buscarEstadoFil").value = "";

  renderizarPagos();
  cerrarModalBuscar();
}

function editarPago(id) {
  abrirModalPago(true, id);
}

async function eliminarPago(id) {
  const confirmado = await NV.confirm('Esta acción no se puede deshacer.', '¿Eliminar este pago?', 'Sí, eliminar');
  if (!confirmado) return;
  const formData = new FormData();
  formData.append('action', 'eliminar');
  formData.append('id', id);
  fetch('../app/controllers/gestionar_pago.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        NV.success(data.message).then(() => location.reload());
      } else {
        NV.error(data.message || 'Error al eliminar pago');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      NV.error('Error al procesar la solicitud');
    });
}

const formPago = document.getElementById("formPago");
if (formPago) {
  formPago.addEventListener("submit", function (event) {
    event.preventDefault();
    const formData = new FormData(this);
    const usuarioPago = document.getElementById('usuarioPago');
    if (usuarioPago) {
      formData.set('usuario_id', usuarioPago.value || '');
    }
    formData.append('action', pagoEditando ? 'editar' : 'agregar');
    if (pagoEditando) {
      formData.append('id', pagoEditando.id);
    }
    fetch('../app/controllers/gestionar_pago.php', {
      method: 'POST',
      body: formData
    })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          cerrarModalPago(); // Cerrar primero
          NV.success(data.message).then(() => location.reload());
        } else {
          NV.error(data.message || 'Error al guardar pago');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        NV.error('Error al procesar la solicitud');
      });
  });
}

async function cargarUsuariosSelectPago(usuarioSeleccionado = null) {
  const select = document.getElementById('usuarioPago');
  if (!select || select.tagName !== 'SELECT') return;
  select.innerHTML = '<option value="">Cargando usuarios...</option>';
  try {
    const res = await fetch('../app/models/obtener_usuarios.php');
    const data = await res.json();
    if (data.success && Array.isArray(data.usuarios)) {
      const usuariosNormales = data.usuarios.filter(u => u.rol && u.rol.toLowerCase() === 'usuario');
      select.innerHTML = '<option value="">Selecciona un usuario</option>' +
        usuariosNormales.map(u => `<option value="${u.id}">${u.nombre} (${u.correo})</option>`).join('');
      if (usuarioSeleccionado) {
        select.value = usuarioSeleccionado;
      }
    } else {
      select.innerHTML = '<option value="">No hay usuarios</option>';
    }
  } catch (e) {
    select.innerHTML = '<option value="">Error al cargar</option>';
  }
}

// Cerrar modal al clic fuera
document.addEventListener('click', function (e) {
  const modalPago = document.getElementById("modalPago");
  const modalBus = document.getElementById("modalBuscar");
  if (e.target === modalPago) {
    cerrarModalPago();
  }
  if (e.target === modalBus) {
    cerrarModalBuscar();
  }
});

// Render inicial
renderizarPagos();
