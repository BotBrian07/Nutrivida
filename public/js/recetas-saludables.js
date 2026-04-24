/**
 * recetas-saludables.js - NutriVida
 * CRUD de recetas saludables, modales y renderizado de tabla.
 * Requiere: window.NV_RECETAS (datos de recetas desde PHP)
 *           window.NV_SHOW_ACTIONS (booleano, si muestra acciones)
 *           window.NV_SHOW_USUARIO_SELECT (booleano, si muestra select de usuario)
 */

let recetas = window.NV_RECETAS || [];
let recetaEditando = null;
let filtroTipoActual = 'Todos';

function renderizarRecetas(datosFiltrados = recetas) {
  const container = document.getElementById("recetasContainer");
  if (!container) return;
  container.innerHTML = "";

  renderizarFiltrosCategorias(); // Renderizar botones de categorías

  if (datosFiltrados.length === 0) {
    container.innerHTML = `
      <div class="col-12 text-center py-5">
        <div class="p-4 bg-light rounded-4 shadow-sm">
          <i class="fas fa-utensils fa-3x text-muted mb-3 opacity-25"></i>
          <p class="text-secondary mb-0">No se encontraron recetas con estos criterios.</p>
        </div>
      </div>
    `;
    return;
  }

  datosFiltrados.forEach((r, index) => {
    const rId = r.id;
    const div = document.createElement("div");
    div.className = "col-12 col-md-6 col-lg-4 recipe-card-wrapper";

    // Icono dinámico según el tipo
    let icon = "fa-utensils";
    if (r.tipo.toLowerCase().includes('desayuno')) icon = "fa-coffee";
    if (r.tipo.toLowerCase().includes('almuerzo')) icon = "fa-hamburger";
    if (r.tipo.toLowerCase().includes('cena')) icon = "fa-pizza-slice";

    let accionesHtml = '';
    if (window.NV_SHOW_ACTIONS) {
      accionesHtml = `
        <div class="card-actions position-absolute top-0 end-0 p-2 d-flex gap-2">
          <button class="btn btn-warning btn-sm shadow-sm" onclick="editarReceta(${r.id})" title="Editar"><i class="fas fa-edit"></i></button>
          <button class="btn btn-danger btn-sm shadow-sm" onclick="eliminarReceta(${r.id})" title="Eliminar"><i class="fas fa-trash"></i></button>
      </div>`;
    }

    div.innerHTML = `
      <div class="card h-100 card-recipe shadow-sm border-0 rounded-4 overflow-hidden position-relative">
        <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #6FBE4A 0%, #4b9e25 100%); border-bottom: none;">
          <h5 class="card-title mb-0 fw-bold d-flex align-items-center">
            <i class="fas ${icon} me-2"></i> ${r.nombre}
          </h5>
        </div>
        <div class="card-body d-flex flex-column p-4 bg-white">
          <div class="mb-3 d-flex justify-content-between align-items-center">
            <span class="badge bg-light text-success px-3 py-2 rounded-pill border border-success border-opacity-25">
              <i class="fas fa-tag me-1 text-success"></i> ${r.tipo}
            </span>
            ${r.tiempo ? `<small class="text-muted"><i class="fas fa-clock me-1"></i> ${r.tiempo}</small>` : ''}
          </div>
          
          <div class="description-box mb-4 p-3 rounded-3" style="background-color: #f8f9fa; border-left: 4px solid #6FBE4A; min-height: 80px;">
            <p class="card-text text-secondary mb-0" style="font-size: 0.9rem; line-height: 1.5;">
              ${r.descripcion}
            </p>
          </div>

          <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center text-muted small">
            <span><i class="fas fa-calendar-alt me-1"></i> NutriVida</span>
            <span class="btn-view-details text-success fw-bold" onclick="verDetallesReceta(${rId})" style="cursor: pointer; font-size: 0.8rem;">
              Saber más <i class="fas fa-chevron-right ms-1" style="font-size: 0.6rem;"></i>
            </span>
          </div>
        </div>
        ${accionesHtml}
      </div>
    `;
    container.appendChild(div);
  });
}

function verDetallesReceta(id) {
  const r = recetas.find(item => item.id == id);
  if (!r) return;

  document.getElementById('detalleRecetaNombre').textContent = r.nombre;
  document.getElementById('detalleRecetaTipo').textContent = r.tipo;
  document.getElementById('detalleRecetaTiempo').textContent = r.tiempo || 'No especificado';
  document.getElementById('detalleRecetaIngredientes').textContent = r.ingredientes || 'No hay ingredientes listados';
  document.getElementById('detalleRecetaPreparacion').textContent = r.preparacion || 'No hay pasos de preparación listados';

  document.getElementById('modalDetalleReceta').style.display = 'flex';
}

function cerrarModalDetalle() {
  document.getElementById('modalDetalleReceta').style.display = 'none';
}

function renderizarFiltrosCategorias() {
  const filterContainer = document.getElementById("filtrosTipos");
  if (!filterContainer) return;

  filterContainer.innerHTML = "";
  const tipos = ['Todos', 'Desayuno', 'Almuerzo', 'Cena', 'Otro'];

  tipos.forEach(t => {
    const btn = document.createElement("button");
    const isActive = (t === filtroTipoActual);
    btn.className = "plan-btn " + (isActive ? "plan-btn-choose" : "plan-btn-edit");
    btn.textContent = t;
    btn.onclick = () => {
      filtroTipoActual = t;
      aplicarFiltrosDirectos();
    };
    filterContainer.appendChild(btn);
  });
}

function aplicarFiltrosDirectos() {
  let filtrados = recetas;
  if (filtroTipoActual !== 'Todos') {
    filtrados = recetas.filter(r => r.tipo === filtroTipoActual);
  }
  renderizarRecetas(filtrados);
}


// Actualizar búsqueda para tarjetas
const buscarInput = document.getElementById("buscarInput");
if (buscarInput) {
  buscarInput.addEventListener("keyup", function () {
    const filtro = this.value.toLowerCase();
    document.querySelectorAll(".recipe-card-wrapper").forEach(wrapper => {
      const texto = wrapper.innerText.toLowerCase();
      wrapper.style.display = texto.includes(filtro) ? "" : "none";
    });
  });
}

async function cargarRecetas() {
  try {
    const response = await fetch('../app/models/obtener_recetas_saludables.php');
    const data = await response.json();
    if (Array.isArray(data)) {
      recetas = data;
      renderizarRecetas();
    }
  } catch (error) {
    console.error('Error al cargar recetas:', error);
  }
}

async function cargarUsuariosSelect() {
  const select = document.getElementById('usuarioReceta');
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

function abrirModalAgregar() {
  recetaEditando = null;
  limpiarModal();
  document.getElementById("modalTitulo").textContent = "➕ Agregar Receta";
  document.getElementById("modalReceta").style.display = "flex";
  if (document.getElementById('usuarioReceta')) cargarUsuariosSelect();
}

async function editarReceta(id) {
  recetaEditando = recetas.find(r => r.id == id);
  if (!recetaEditando) return;

  document.getElementById("modalTitulo").textContent = "✏️ Editar Receta";
  document.getElementById("nombreReceta").value = recetaEditando.nombre;
  document.getElementById("tipoReceta").value = recetaEditando.tipo;
  document.getElementById("tiempoReceta").value = recetaEditando.tiempo || "";
  document.getElementById("descripcionReceta").value = recetaEditando.descripcion;
  document.getElementById("ingredientesReceta").value = recetaEditando.ingredientes || "";
  document.getElementById("preparacionReceta").value = recetaEditando.preparacion || "";

  if (document.getElementById('usuarioReceta')) {
    cargarUsuariosSelect().then(() => {
      document.getElementById('usuarioReceta').value = recetaEditando.usuario_id || "";
    });
  }
  document.getElementById("modalReceta").style.display = "flex";
}

async function guardarReceta() {
  const nombre = document.getElementById("nombreReceta").value.trim();
  const tipo = document.getElementById("tipoReceta").value;
  const tiempo = document.getElementById("tiempoReceta").value.trim();
  const descripcion = document.getElementById("descripcionReceta").value.trim();
  const ingredientes = document.getElementById("ingredientesReceta").value.trim();
  const preparacion = document.getElementById("preparacionReceta").value.trim();

  let usuario_id = null;
  const usuarioSelect = document.getElementById("usuarioReceta");
  if (usuarioSelect) {
    usuario_id = usuarioSelect.value;
    if (!usuario_id) return NV.warning('Por favor selecciona un usuario.');
  }

  if (!nombre || !tipo || !descripcion) {
    return NV.warning('Por favor completa los campos principales.');
  }

  const formData = new FormData();
  formData.append('action', recetaEditando ? 'editar' : 'agregar');
  if (recetaEditando) formData.append('id', recetaEditando.id);
  formData.append('nombre', nombre);
  formData.append('tipo', tipo);
  formData.append('tiempo', tiempo);
  formData.append('descripcion', descripcion);
  formData.append('ingredientes', ingredientes);
  formData.append('preparacion', preparacion);
  if (usuario_id) formData.append('usuario_id', usuario_id);

  try {
    const res = await fetch('../app/controllers/gestionar_receta_saludable.php', { method: 'POST', body: formData });
    const data = await res.json();
    if (data.success) {
      NV.success(data.message).then(() => location.reload());
    } else {
      NV.error(data.message);
    }
  } catch (e) { console.error(e); }
}

async function eliminarReceta(id) {
  const confirmado = await NV.confirm('Esta acción no se puede deshacer.', '¿Eliminar esta receta?', 'Sí, eliminar');
  if (!confirmado) return;
  const formData = new FormData();
  formData.append('action', 'eliminar');
  formData.append('id', id);
  try {
    const response = await fetch('../app/controllers/gestionar_receta_saludable.php', {
      method: 'POST',
      body: formData
    });
    const data = await response.json();
    if (data.success) {
      await NV.success(data.message);
      await cargarRecetas();
    } else {
      NV.error(data.message || 'Error al eliminar receta');
    }
  } catch (error) {
    console.error('Error:', error);
    NV.error('Error al procesar la solicitud');
  }
}

function limpiarModal() {
  document.getElementById("nombreReceta").value = "";
  document.getElementById("tipoReceta").value = "";
  document.getElementById("tiempoReceta").value = "";
  document.getElementById("descripcionReceta").value = "";
  document.getElementById("ingredientesReceta").value = "";
  document.getElementById("preparacionReceta").value = "";
  if (document.getElementById("usuarioReceta")) document.getElementById("usuarioReceta").value = "";
}

function cerrarModal() {
  document.getElementById("modalReceta").style.display = "none";
  recetaEditando = null;
}

window.addEventListener("click", function (e) {
  const modal = document.getElementById("modalReceta");
  const modalDetalle = document.getElementById("modalDetalleReceta");
  if (e.target === modal) cerrarModal();
  if (e.target === modalDetalle) cerrarModalDetalle();
});

// Render inicial
renderizarRecetas();

