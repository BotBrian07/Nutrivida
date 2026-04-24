/**
 * planes.js - NutriVida
 * Catálogo de planes públicos (Planes.php).
 */

let planes = JSON.parse(localStorage.getItem("planes")) || [
  { id: 1, nombre: "Básico", precio: 15000, caracteristicas: ["Plan semanal", "1 consulta" ], imagen: '../public/img/Comida2.jpg' },
  { id: 2, nombre: "Estándar", precio: 30000, caracteristicas: ["Plan personalizado", "3 consultas", "Recetas"], imagen: '../public/img/Comida2.jpg' },
  { id: 3, nombre: "Premium", precio: 55000, caracteristicas: ["Plan personalizado", "Consultas ilimitadas", "Seguimiento"], imagen: '../public/img/Comida2.jpg' }
];
let planEditando = null;

function guardarEnLocalStorage() {
  localStorage.setItem("planes", JSON.stringify(planes));
}

function renderizarPlanes() {
  const cont = document.getElementById("planesContainer");
  if (!cont) return;
  cont.innerHTML = "";

  planes.forEach((pl, index) => {
    const div = document.createElement('div');
    div.className = 'col-12 col-md-6 col-lg-4';
    div.innerHTML = `
      <div class="card card-custom h-100 shadow-sm border-0 rounded-4 overflow-hidden" style="transition: all 0.3s ease; box-shadow: 0 8px 32px rgba(46, 204, 113, 0.12), 0 3px 12px rgba(0, 0, 0, 0.08) !important;">
        <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #6FBE4A 0%, #4b9e25 100%); border-bottom: none;">
          <h5 class="card-title mb-0 fw-bold d-flex align-items-center">
            <i class="fas fa-star me-2"></i> ${pl.nombre}
          </h5>
        </div>
        <div class="card-body d-flex flex-column p-4" style="background-color: #ffffff;">
          <div class="price-tag mb-4 p-3 rounded-4 bg-light d-inline-block align-self-start border border-success border-opacity-10 w-100 text-center">
            <span class="fs-3 fw-bold text-success">$${pl.precio.toLocaleString('es-CL')}</span>
            <span class="text-muted small"> / Plan Mensual</span>
          </div>

          <div class="features-list mb-4">
            <ul class="list-unstyled mb-0">
              ${pl.caracteristicas.map(f => `
                <li class="mb-2 d-flex align-items-center gap-2 text-secondary">
                  <i class="fas fa-check-circle text-success opacity-75"></i>
                  <span>${f}</span>
                </li>`).join('')}
            </ul>
          </div>

          <div class="mt-auto pt-3">
            <button class="btn btn-gradient w-100 py-2 rounded-3 fw-bold" onclick="verDetallesPlan(${index})">
              <i class="fas fa-info-circle me-2"></i> Saber más
            </button>
          </div>
        </div>
      </div>`;
    cont.appendChild(div);
  });
}

function verDetallesPlan(index) {
  const plan = planes[index];
  document.getElementById('detallePlanNombre').textContent = plan.nombre;
  document.getElementById('detallePlanPrecio').textContent = `$${plan.precio.toLocaleString('es-CL')}`;
  document.getElementById('detallePlanCaracteristicas').innerHTML = plan.caracteristicas.map(f => `<li style="font-family: texto, serif;">${f}</li>`).join('');

  let infoAdicional = '';
  if (plan.nombre === 'Básico') {
    infoAdicional = 'Ideal para quienes están comenzando su viaje hacia una alimentación saludable. Incluye un plan semanal básico y una consulta inicial con nuestro nutricionista.';
  } else if (plan.nombre === 'Estándar') {
    infoAdicional = 'Perfecto para quienes buscan un seguimiento más completo. Incluye un plan personalizado adaptado a tus necesidades, 3 consultas mensuales y acceso a recetas exclusivas.';
  } else if (plan.nombre === 'Premium') {
    infoAdicional = 'La opción más completa para resultados óptimos. Incluye plan totalmente personalizado, consultas ilimitadas con tu nutricionista y seguimiento continuo de tu progreso.';
  }
  document.getElementById('detallePlanInfo').textContent = infoAdicional;

  document.getElementById('modalDetallePlan').style.display = 'flex';
}

function cerrarModalDetalle() {
  document.getElementById('modalDetallePlan').style.display = 'none';
}

renderizarPlanes();
