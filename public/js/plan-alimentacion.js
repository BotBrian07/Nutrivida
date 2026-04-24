/**
 * plan-alimentacion.js - NutriVida
 * Gestión de planes de alimentación para usuarios logueados.
 * Renderizado de catálogo, modal de contratación y guardado en BD.
 */

(function () {
  let planes = [];

  /**
   * Carga los planes desde el servidor.
   */
  async function cargarPlanesServer() {
    try {
      const resp = await fetch('../app/controllers/obtener_planes.php');
      const data = await resp.json();
      if (data.success) {
        planes = data.planes;
        renderizarPlanes();
      }
    } catch (e) {
      console.error('Error al cargar planes:', e);
    }
  }

  /**
   * Renderiza el catálogo de planes en el contenedor.
   */
  function renderizarPlanes() {
    const cont = document.getElementById("planesContainer");
    if (!cont) return;
    cont.innerHTML = "";

    if (planes.length === 0) {
        cont.innerHTML = '<div class="col-12 text-center py-5"><p class="text-muted">No hay planes disponibles en este momento.</p></div>';
        return;
    }

    planes.forEach((pl, index) => {
      const div = document.createElement('div');
      div.className = 'col-12 col-md-6 col-lg-4 animate-fade-up';
      div.innerHTML = `
        <div class="card card-custom h-100 shadow-sm border-0 rounded-4 overflow-hidden" style="transition: all 0.3s ease; box-shadow: 0 8px 32px rgba(46, 204, 113, 0.12), 0 3px 12px rgba(0, 0, 0, 0.08) !important;">
          <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #6FBE4A 0%, #4b9e25 100%); border-bottom: none;">
            <h5 class="card-title mb-0 fw-bold d-flex align-items-center">
              <i class="fas fa-file-invoice me-2"></i> ${pl.nombre}
            </h5>
          </div>
          <div class="card-body d-flex flex-column p-4" style="background-color: #ffffff;">
            <div class="price-tag mb-4 p-3 rounded-4 bg-light d-inline-block align-self-start border border-success border-opacity-10 w-100 text-center">
              <span class="fs-4 fw-bold text-success">$${parseFloat(pl.precio).toLocaleString('es-CL')}</span>
              <span class="text-muted small"> / ${pl.duracion}</span>
            </div>

            <div class="features-list mb-4">
              <ul class="list-unstyled mb-0">
                ${pl.caracteristicas.map(f => `
                  <li class="mb-2 d-flex align-items-center gap-2 text-secondary">
                    <i class="fas fa-check-circle text-success opacity-75"></i>
                    <span style="font-size: 0.9rem;">${f}</span>
                  </li>`).join('')}
              </ul>
            </div>

            <div class="mt-auto pt-3">
              <button class="btn btn-gradient w-100 py-2 rounded-3 fw-bold" onclick="contratarPlan(${index})">
                <i class="fas fa-shopping-cart me-2"></i> Contratar Plan
              </button>
            </div>
          </div>
        </div>`;
      cont.appendChild(div);
    });
  }

  /**
   * Abre el modal para contratar un plan específico.
   * @param {number} index - Índice del plan en el arreglo local.
   */
  window.contratarPlan = async function (index) {
    const plan = planes[index];

    // Llenar campos del modal
    const tipoInp = document.getElementById('tipoPlanInput');
    const precioInp = document.getElementById('precioPlanInput');
    const durInp = document.getElementById('duracionPlanInput');
    const descInp = document.getElementById('descripcionPlanInput');
    const selectNutri = document.getElementById('nutricionistaSelect');

    if (tipoInp) tipoInp.value = plan.nombre;
    if (precioInp) precioInp.value = `$${plan.precio.toLocaleString('es-CL')}`;
    if (durInp) durInp.value = plan.duracion;
    if (descInp) descInp.value = plan.descripcion;

    // Limpiar y cargar nutricionistas
    if (selectNutri) {
      selectNutri.innerHTML = '<option value="">Selecciona un nutricionista</option>';
      try {
        const res = await fetch('../app/models/obtener_nutricionistas.php');
        const data = await res.json();
        if (data.success && data.nutricionistas.length > 0) {
          data.nutricionistas.forEach(n => {
            const opt = document.createElement('option');
            opt.value = n.id;
            opt.textContent = n.nombre;
            selectNutri.appendChild(opt);
          });
        }
      } catch (e) {
        console.error('Error al cargar nutricionistas:', e);
      }
    }

    // Mostrar modal
    const modal = document.getElementById('modalContratarPlan');
    if (modal) modal.style.display = 'block';
  };

  /**
   * Cierra el modal de contratación.
   */
  window.cerrarModalContratar = function () {
    const modal = document.getElementById('modalContratarPlan');
    if (modal) modal.style.display = 'none';
  };

  /**
   * Maneja el envío del formulario de contratación.
   */
  const formContratar = document.getElementById('formContratarPlan');
  if (formContratar) {
    formContratar.addEventListener('submit', async function (e) {
      e.preventDefault();

      const tipoPlan = document.getElementById('tipoPlanInput').value;
      const precioPlan = document.getElementById('precioPlanInput').value.replace(/[^\d]/g, '');
      const duracionPlan = document.getElementById('duracionPlanInput').value;
      const descripcionPlan = document.getElementById('descripcionPlanInput').value;
      const nutricionista_id = document.getElementById('nutricionistaSelect').value;

      // usuario_id debe estar disponible globalmente (inyectado por PHP)
      if (typeof window.APP_USER_ID === 'undefined' || window.APP_USER_ID === null) {
        NV.warning('Debes iniciar sesión para contratar un plan.');
        return;
      }

      if (!nutricionista_id) {
        NV.warning('Debes seleccionar un nutricionista.');
        return;
      }

      try {
        const res = await fetch('../app/controllers/gestionar_plan.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({
            action: 'agregar',
            tipo_de_plan: tipoPlan,
            precio: precioPlan,
            duracion: duracionPlan,
            descripcion: descripcionPlan,
            usuario_id: window.APP_USER_ID,
            nutricionista_id: nutricionista_id
          })
        });
        const data = await res.json();
        if (data.success) {
          NV.success('¡Plan contratado con éxito!').then(() => location.reload());
        } else {
          NV.error('Error: ' + (data.message || 'No se pudo guardar el plan.'));
        }
      } catch (err) {
        console.error('Error al contratar plan:', err);
        NV.error('Error de conexión al guardar el plan.');
      }
      cerrarModalContratar();
    });
  }

  // Inicialización
  document.addEventListener('DOMContentLoaded', () => {
    cargarPlanesServer();
  });

})();
