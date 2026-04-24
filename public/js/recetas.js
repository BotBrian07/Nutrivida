/**
 * recetas.js - NutriVida
 * Repositorio público de recetas (Recetas.php y Recetas Logueado.php).
 * CRUD, tarjetas, filtros, modales de detalle.
 */

let recetas = [];
let recetaEditandoIndex = null;

// Cargar recetas desde la base de datos
async function cargarRecetas() {
  try {
    const response = await fetch('../app/models/obtener_recetas.php');
    const data = await response.json();
    if (Array.isArray(data)) {
      recetas = data;
    } else {
      recetas = [];
    }
    renderizarTarjetas(filtroTipoActual || 'Todos');
  } catch (error) {
    console.error('Error al cargar recetas:', error);
    recetas = [];
  }
}

function renderizarRecetas() {
  renderizarTarjetas(filtroTipoActual || 'Todos');
}

// Renderizar tarjetas
function renderizarTarjetas(filterTipo = 'Todos') {
  const cont = document.getElementById('tarjetasRecetas');
  if (!cont) return;
  cont.innerHTML = '';
  recetas.forEach((r, index) => {
    if (filterTipo !== 'Todos' && r.tipo !== filterTipo) return;
    const div = document.createElement('div');
    div.className = 'col-12 col-md-6 col-lg-4';
    const imagenSrc = r.imagen && r.imagen.trim() ? r.imagen : '../public/img/recetas.jpg';

    div.innerHTML = `
      <div class="card card-custom h-100">
        <img src="${imagenSrc}" class="card-img-top" alt="${r.nombre}" style="height:160px;object-fit:cover;"
             onerror="this.onerror=null;this.src='../public/img/recetas.jpg'">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title fw-bold">${r.nombre}</h5>
          <h6 class="card-subtitle mb-2 text-muted">${r.tipo} • ${r.tiempo}</h6>
          <p class="card-text" style="flex:1; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">${r.descripcion || 'Deliciosa receta saludable'}</p>
          <div class="mt-auto d-flex justify-content-center">
            <button class="plan-btn plan-btn-choose" onclick="verDetallesReceta(${index})">🍽️ Saber más</button>
          </div>
        </div>
      </div>`;
    cont.appendChild(div);
  });
}

// Renderizar filtros de tipo
function renderizarFiltros() {
  const cont = document.getElementById('filtrosTipos');
  if (!cont) return;
  cont.innerHTML = '';
  const tipos = ['Todos', 'Desayuno', 'Almuerzo', 'Cena', 'Otro'];
  tipos.forEach(t => {
    const b = document.createElement('button');
    const isActive = (t === filtroTipoActual);
    b.className = 'plan-btn ' + (isActive ? 'plan-btn-choose' : 'plan-btn-edit');
    b.style.whiteSpace = 'nowrap';
    b.style.fontSize = '0.85rem';
    b.textContent = t;
    b.onclick = () => { setFiltroTipo(t); };
    cont.appendChild(b);
  });
}

let filtroTipoActual = 'Todos';
function setFiltroTipo(t) {
  filtroTipoActual = t;
  renderizarFiltros();
  renderizarTarjetas(filtroTipoActual);
}

function verDetallesReceta(index) {
  const receta = recetas[index];
  if (!receta) return;

  document.getElementById('detalleRecetaNombre').textContent = receta.nombre;
  document.getElementById('detalleRecetaTipo').textContent = receta.tipo;
  document.getElementById('detalleRecetaTiempo').textContent = receta.tiempo;
  document.getElementById('detalleRecetaIngredientes').textContent = receta.ingredientes || 'No especificado';
  document.getElementById('detalleRecetaPreparacion').textContent = receta.preparacion || 'No especificado';
  document.getElementById('detalleRecetaImagen').src = receta.imagen || '../public/img/recetas.jpg';

  document.getElementById('modalDetalleReceta').style.display = 'flex';
}

function cerrarModalDetalle() {
  document.getElementById('modalDetalleReceta').style.display = 'none';
}

function abrirModalAgregar() {
  recetaEditandoIndex = null;
  limpiarModal();
  document.getElementById("modalTitulo").textContent = "➕ Agregar Receta";
  document.getElementById("modalReceta").style.display = "flex";
}

function editarReceta(index) {
  recetaEditandoIndex = index;
  const r = recetas[index];
  if (!r) return;
  document.getElementById("modalTitulo").textContent = "✏ Editar Receta";
  document.getElementById("nombreReceta").value = r.nombre;
  if (["Desayuno", "Almuerzo", "Cena"].includes(r.tipo)) {
    document.getElementById("tipoSelect").value = r.tipo;
    document.getElementById("tipoPersonalizado").style.display = "none";
    document.getElementById("tipoPersonalizado").value = "";
  } else {
    document.getElementById("tipoSelect").value = "Otro";
    document.getElementById("tipoPersonalizado").style.display = "block";
    document.getElementById("tipoPersonalizado").value = r.tipo;
  }
  document.getElementById("tiempo").value = r.tiempo;
  document.getElementById("descripcion").value = r.descripcion || '';
  document.getElementById("ingredientes").value = r.ingredientes || '';
  document.getElementById("preparacion").value = r.preparacion || '';
  document.getElementById("modalReceta").style.display = "flex";
}

async function guardarReceta() {
  const nombre = document.getElementById("nombreReceta").value.trim();
  const tipoSelect = document.getElementById("tipoSelect").value;
  const tipoPersonalizado = document.getElementById("tipoPersonalizado").value.trim();
  const tipo = tipoSelect === "Otro" ? tipoPersonalizado : tipoSelect;
  const tiempo = document.getElementById("tiempo").value.trim();
  const descripcion = document.getElementById("descripcion").value.trim();
  const ingredientes = document.getElementById("ingredientes").value.trim();
  const preparacion = document.getElementById("preparacion").value.trim();

  if (!nombre || !tipo || !tiempo || !descripcion) {
    NV.warning('Por favor completa todos los campos obligatorios (nombre, tipo, tiempo y descripción).');
    return;
  }

  const formData = new FormData();
  formData.append('nombre', nombre);
  formData.append('tipo', tipo);
  formData.append('tiempo', tiempo);
  formData.append('descripcion', descripcion);
  formData.append('ingredientes', ingredientes);
  formData.append('preparacion', preparacion);

  if (recetaEditandoIndex !== null) {
    const receta = recetas[recetaEditandoIndex];
    formData.append('action', 'editar');
    formData.append('id', receta.id);
    formData.append('imagen', receta.imagen || '../public/img/receta_default.jpg');
  } else {
    formData.append('action', 'agregar');
    formData.append('imagen', '../public/img/receta_default.jpg');
  }

  try {
    const response = await fetch('gestionar_receta.php', {
      method: 'POST',
      body: formData
    });
    const data = await response.json();

    if (data.success) {
      NV.success('Receta guardada exitosamente');
      await cargarRecetas();
      cerrarModal();
    } else {
      NV.error(data.message || 'Error al guardar receta');
    }
  } catch (error) {
    console.error('Error:', error);
    NV.error('Error al guardar receta');
  }
}

async function eliminarReceta(index) {
  const confirmado = await NV.confirm('Esta acción no se puede deshacer.', '¿Eliminar esta receta?', 'Sí, eliminar');
  if (!confirmado) return;

  const receta = recetas[index];
  const formData = new FormData();
  formData.append('action', 'eliminar');
  formData.append('id', receta.id);

  try {
    const response = await fetch('gestionar_receta.php', {
      method: 'POST',
      body: formData
    });
    const data = await response.json();
    if (data.success) {
      NV.success('Receta eliminada correctamente');
      await cargarRecetas();
    } else {
      NV.error(data.message || 'Error al eliminar receta');
    }
  } catch (error) {
    console.error('Error:', error);
    NV.error('Error al eliminar receta');
  }
}

function limpiarModal() {
  document.getElementById("nombreReceta").value = "";
  document.getElementById("tipoSelect").value = "";
  document.getElementById("tipoPersonalizado").value = "";
  document.getElementById("tipoPersonalizado").style.display = "none";
  document.getElementById("tiempo").value = "";
  document.getElementById("descripcion").value = "";
  document.getElementById("ingredientes").value = "";
  document.getElementById("preparacion").value = "";
  recetaEditandoIndex = null;
}

function mostrarTipoPersonalizado() {
  const select = document.getElementById("tipoSelect");
  const input = document.getElementById("tipoPersonalizado");
  input.style.display = select.value === "Otro" ? "block" : "none";
  if (select.value === "Otro") input.focus();
}

function cerrarModal() {
  document.getElementById("modalReceta").style.display = "none";
  recetaEditandoIndex = null;
}

// Cerrar modal al clic fuera
window.addEventListener("click", function(e) {
  const modal = document.getElementById("modalReceta");
  if (e.target === modal) cerrarModal();
});

// Búsqueda en tarjetas
const buscarInput = document.getElementById("buscarInput");
if (buscarInput) {
  buscarInput.addEventListener("keyup", function() {
    const filtro = this.value.toLowerCase();
    document.querySelectorAll('#tarjetasRecetas .col-12').forEach(col => {
      const txt = col.innerText.toLowerCase();
      col.style.display = txt.includes(filtro) ? '' : 'none';
    });
  });
}

// Manejar carga de imagen
const recetaFileInput = document.getElementById('recetaFileInput');
if (recetaFileInput) {
  recetaFileInput.addEventListener('change', function(e) {
    const file = this.files && this.files[0];
    const recetaId = this.dataset.recetaId;
    if (!file || typeof recetaId === 'undefined') { this.value = ''; delete this.dataset.recetaId; return; }
    const reader = new FileReader();
    reader.onload = function(ev) {
      try {
        const idx = recetas.findIndex(r => r.id == recetaId);
        if (idx === -1) throw new Error('Receta no encontrada');
        recetas[idx].imagen = ev.target.result;
        renderizarRecetas();
      } catch(err) { console.error('Error guardando imagen:', err); }
    };
    reader.readAsDataURL(file);
    this.value = '';
    delete this.dataset.recetaId;
  });
}

// Render inicial
renderizarFiltros();
cargarRecetas();
