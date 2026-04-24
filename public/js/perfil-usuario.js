/**
 * perfil-usuario.js - NutriVida
 * Gestión del perfil de usuario, edición de datos y cálculos (IMC, edad).
 */

document.addEventListener('DOMContentLoaded', function() {
  // Manejo de selección de enfermedades
  const selectEnfermedades = document.getElementById('editEnfermedades');
  const inputOtra = document.getElementById('editOtraEnfermedad');
  
  if (selectEnfermedades && inputOtra) {
    selectEnfermedades.addEventListener('change', function() {
      if (selectEnfermedades.value === 'Otra') {
        inputOtra.style.display = 'block';
        inputOtra.focus();
      } else {
        inputOtra.style.display = 'none';
        inputOtra.value = '';
      }
    });

    // Estado inicial
    if (selectEnfermedades.value !== 'Otra') {
      inputOtra.style.display = 'none';
    }
  }

  // Cargar datos del perfil al inicio (si usuarioActual está disponible)
  if (typeof usuarioActual !== 'undefined') {
    cargarPerfil();
  }
});

/**
 * Muestra/oculta el input de objetivo personalizado
 */
function verificarOtroObjetivo() {
  const select = document.getElementById("editObjetivo");
  const otroInput = document.getElementById("editOtroObjetivo");
  if (select.value === "Otro") {
    otroInput.style.display = "block";
  } else {
    otroInput.style.display = "none";
    otroInput.value = "";
  }
}

/**
 * Carga y renderiza los datos del usuario en la interfaz
 */
function cargarPerfil() {
  if (typeof usuarioActual === 'undefined') return;

  if (document.getElementById("nombreUsuario")) document.getElementById("nombreUsuario").textContent = usuarioActual.nombre;
  
  // Calcular edad automáticamente
  if (usuarioActual.fechaNacimiento && usuarioActual.fechaNacimiento.trim() !== "") {
    const hoy = new Date();
    const nacimiento = new Date(usuarioActual.fechaNacimiento);
    if (!isNaN(nacimiento.getTime())) {
      let edad = hoy.getFullYear() - nacimiento.getFullYear();
      const m = hoy.getMonth() - nacimiento.getMonth();
      if (m < 0 || (m === 0 && hoy.getDate() < nacimiento.getDate())) {
        edad--;
      }
      if (document.getElementById("edadUsuario")) document.getElementById("edadUsuario").textContent = edad;
    } else {
      if (document.getElementById("edadUsuario")) document.getElementById("edadUsuario").textContent = "-";
    }
  } else {
    if (document.getElementById("edadUsuario")) document.getElementById("edadUsuario").textContent = "-";
  }

  if (document.getElementById("fechaNacimientoUsuario")) {
    document.getElementById("fechaNacimientoUsuario").textContent = usuarioActual.fechaNacimiento || "-";
  }
  
  if (document.getElementById("rolUsuario")) {
    document.getElementById("rolUsuario").innerHTML = `<i class="fas fa-briefcase me-1"></i><span class="badge bg-success">${usuarioActual.rol}</span>`;
  }
  
  if (document.getElementById("correoUsuario")) document.getElementById("correoUsuario").textContent = usuarioActual.correo;
  if (document.getElementById("telefonoUsuario")) document.getElementById("telefonoUsuario").textContent = usuarioActual.telefono || "No registrado";
  if (document.getElementById("direccionUsuario")) document.getElementById("direccionUsuario").textContent = usuarioActual.direccion || "No registrada";
  if (document.getElementById("generoUsuario")) document.getElementById("generoUsuario").textContent = usuarioActual.genero || "-";
  if (document.getElementById("pesoUsuario")) document.getElementById("pesoUsuario").textContent = usuarioActual.peso ? usuarioActual.peso + " kg" : "-";
  if (document.getElementById("tallaUsuario")) document.getElementById("tallaUsuario").textContent = usuarioActual.talla ? usuarioActual.talla + " cm" : "-";
  
  // Calcular IMC
  if (usuarioActual.peso && usuarioActual.talla) {
    const alturaM = usuarioActual.talla / 100;
    const imc = (usuarioActual.peso / (alturaM * alturaM)).toFixed(1);
    usuarioActual.imc = imc;
    if (document.getElementById("imcUsuario")) document.getElementById("imcUsuario").textContent = imc;
    
    let estadoNutricional = "";
    if (imc < 18.5) estadoNutricional = "Bajo peso";
    else if (imc < 25) estadoNutricional = "Normal";
    else if (imc < 30) estadoNutricional = "Sobrepeso";
    else estadoNutricional = "Obesidad";
    if (document.getElementById("estadoUsuario")) document.getElementById("estadoUsuario").textContent = estadoNutricional;
  }

  if (document.getElementById("objetivoUsuario")) {
    const valor = (usuarioActual.rol === 'Nutricionista') ? usuarioActual.especialidad : usuarioActual.objetivo;
    const fallback = (usuarioActual.rol === 'Nutricionista') ? "No definida" : "No registrado";
    document.getElementById("objetivoUsuario").textContent = (valor && valor !== "Mantener peso saludable") ? valor : fallback;
  }
  
  if (document.getElementById("fechaRegistro")) document.getElementById("fechaRegistro").textContent = usuarioActual.fechaRegistro || "No disponible";
  if (document.getElementById("enfermedadesUsuario")) document.getElementById("enfermedadesUsuario").textContent = usuarioActual.enfermedades || "-";
  if (document.getElementById("estadoDisponibilidad")) document.getElementById("estadoDisponibilidad").textContent = usuarioActual.estadoNutricionista || "Libre";
}

/**
 * Abre el modal de edición con los datos actuales
 */
function editarPerfil() {
  if (typeof usuarioActual === 'undefined') return;

  document.getElementById("editNombre").value = usuarioActual.nombre;
  if (document.getElementById("editFechaNacimiento")) {
    document.getElementById("editFechaNacimiento").value = usuarioActual.fechaNacimiento || "";
  }
  document.getElementById("editCorreo").value = usuarioActual.correo;
  if (document.getElementById("editTelefono")) document.getElementById("editTelefono").value = (usuarioActual.telefono && usuarioActual.telefono !== "No registrado") ? usuarioActual.telefono : "";
  if (document.getElementById("editDireccion")) document.getElementById("editDireccion").value = (usuarioActual.direccion && usuarioActual.direccion !== "No registrada") ? usuarioActual.direccion : "";
  
  if (document.getElementById("editGenero")) {
    document.getElementById("editGenero").value = (usuarioActual.genero && usuarioActual.genero !== "-") ? usuarioActual.genero : "";
  }
  
  if (usuarioActual.rol === 'Nutricionista') {
    if (document.getElementById("editEstado")) document.getElementById("editEstado").value = usuarioActual.estadoNutricionista || "Libre";
  } else {
    if (document.getElementById("editPeso")) document.getElementById("editPeso").value = usuarioActual.peso || "";
    if (document.getElementById("editTalla")) document.getElementById("editTalla").value = usuarioActual.talla || "";
    if (document.getElementById("editEnfermedades")) {
      const enfermedadesActual = (usuarioActual.enfermedades && usuarioActual.enfermedades !== "No registradas") ? usuarioActual.enfermedades : "";
      const opcionesValidas = ["Diabetes", "Hipertensión", "Obesidad", "Dislipidemia", "Ninguna"];
      
      if (opcionesValidas.includes(enfermedadesActual)) {
        document.getElementById("editEnfermedades").value = enfermedadesActual;
        document.getElementById("editOtraEnfermedad").style.display = "none";
        document.getElementById("editOtraEnfermedad").value = "";
      } else if (enfermedadesActual) {
        document.getElementById("editEnfermedades").value = "Otra";
        document.getElementById("editOtraEnfermedad").style.display = "block";
        document.getElementById("editOtraEnfermedad").value = enfermedadesActual;
      } else {
        document.getElementById("editEnfermedades").value = "";
        document.getElementById("editOtraEnfermedad").style.display = "none";
        document.getElementById("editOtraEnfermedad").value = "";
      }
    }
  }

  if (document.getElementById("editObjetivo")) {
    const opcionesValidasObjetivo = [
      "", "No definida", "Pérdida de peso", "Nutrición deportiva", "Nutrición infantil", "Nutrición clínica", "Nutrición vegana",
      "Mantener peso saludable", "Bajar de peso", "Aumentar masa muscular", "Mejorar alimentación"
    ];
    
    const valorActual = (usuarioActual.rol === 'Nutricionista') ? usuarioActual.especialidad : usuarioActual.objetivo;
    let actual = valorActual || "";
    if (actual === "0") actual = ""; // Corregir bug legado donde el objetivo se guardaba como 0
    
    if (opcionesValidasObjetivo.includes(actual) || actual === "") {
      document.getElementById("editObjetivo").value = actual || ((usuarioActual.rol === 'Nutricionista') ? "" : "Mantener peso saludable");
      document.getElementById("editOtroObjetivo").style.display = "none";
      document.getElementById("editOtroObjetivo").value = "";
    } else {
      document.getElementById("editObjetivo").value = "Otro";
      document.getElementById("editOtroObjetivo").style.display = "block";
      document.getElementById("editOtroObjetivo").value = actual;
    }
  }
  
  document.getElementById("modalEditarPerfil").style.display = "flex";
}

/**
 * Cierra el modal de edición
 */
function cerrarModalEditar() {
  document.getElementById("modalEditarPerfil").style.display = "none";
}

/**
 * Envía los cambios al servidor y actualiza la UI
 */
function guardarCambios() {
  if (typeof usuarioActual === 'undefined') return;

  const nombre = document.getElementById("editNombre") ? document.getElementById("editNombre").value.trim() : "";
  const correo = document.getElementById("editCorreo") ? document.getElementById("editCorreo").value.trim() : "";
  const telefono = document.getElementById("editTelefono") ? document.getElementById("editTelefono").value.trim() : "";
  const direccion = document.getElementById("editDireccion") ? document.getElementById("editDireccion").value.trim() : "";
  const selectObjetivo = document.getElementById("editObjetivo") ? document.getElementById("editObjetivo").value.trim() : "";
  const inputOtroObjetivo = document.getElementById("editOtroObjetivo");
  const valorObjetivo = (selectObjetivo === "Otro" && inputOtroObjetivo) ? inputOtroObjetivo.value.trim() : selectObjetivo;
  
  const objetivo = (usuarioActual.rol === 'Nutricionista') ? "" : valorObjetivo;
  const especialidad = (usuarioActual.rol === 'Nutricionista') ? valorObjetivo : "";
  
  const fechaNacimiento = document.getElementById("editFechaNacimiento") ? document.getElementById("editFechaNacimiento").value.trim() : "";
  const genero = document.getElementById("editGenero") ? document.getElementById("editGenero").value.trim() : "";
  
  let estado = "";
  let peso = "";
  let talla = "";
  let enfermedades = "";
  
  if (usuarioActual.rol === 'Nutricionista') {
    estado = document.getElementById("editEstado") ? document.getElementById("editEstado").value.trim() : "Libre";
  } else if (usuarioActual.rol === 'Usuario') {
    peso = document.getElementById("editPeso") ? document.getElementById("editPeso").value.trim() : "";
    talla = document.getElementById("editTalla") ? document.getElementById("editTalla").value.trim() : "";
    const selectEnfermedades = document.getElementById("editEnfermedades") ? document.getElementById("editEnfermedades").value.trim() : "";
    const inputOtraEnf = document.getElementById("editOtraEnfermedad");
    enfermedades = (selectEnfermedades === "Otra" && inputOtraEnf) ? inputOtraEnf.value.trim() : selectEnfermedades;
  }

  // Validación
  const esNutri = usuarioActual.rol === 'Nutricionista';
  const esAdmin = usuarioActual.rol === 'Admin';
  
  if (!nombre || !correo || !telefono) {
    NV.warning('Por favor complete todos los campos obligatorios del perfil (Nombre, Correo y Teléfono).');
    return;
  }

  if (!esAdmin && (!direccion || !fechaNacimiento || !genero || 
      (!esNutri && !objetivo) || (!esNutri && (!peso || !talla || !enfermedades)) ||
      (esNutri && !especialidad))) {
    NV.warning('Por favor complete todos los campos del perfil');
    return;
  }

  if (!correo.includes('@')) {
    NV.warning('El correo debe contener el símbolo @');
    return;
  }

  if (telefono) {
    const telefonoLimpio = telefono.replace(/\s+/g, '');
    if (!/^\+?[0-9]{7,15}$/.test(telefonoLimpio)) {
      NV.warning('El teléfono debe contener solo números y puede iniciar con +');
      return;
    }
  }

  const formData = new FormData();
  formData.append('nombre', nombre);
  formData.append('correo', correo);
  formData.append('telefono', telefono);
  formData.append('direccion', direccion);
  formData.append('objetivo', objetivo);
  formData.append('especialidad', especialidad);
  formData.append('fechaNacimiento', fechaNacimiento);
  formData.append('genero', genero);
  
  if (esNutri) {
    formData.append('estado', estado);
  } else {
    formData.append('peso', peso);
    formData.append('talla', talla);
    formData.append('enfermedades', enfermedades);
  }

  fetch('../app/controllers/actualizar_perfil.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      usuarioActual.nombre = nombre;
      usuarioActual.correo = correo;
      usuarioActual.telefono = telefono;
      usuarioActual.direccion = direccion;
      usuarioActual.objetivo = objetivo;
      usuarioActual.especialidad = especialidad;
      usuarioActual.fechaNacimiento = fechaNacimiento;
      usuarioActual.genero = genero;
      
      if (esNutri) {
        usuarioActual.estadoNutricionista = estado;
      } else {
        usuarioActual.peso = peso;
        usuarioActual.talla = talla;
        usuarioActual.enfermedades = enfermedades;
      }

      // Guardar en localStorage para persistencia rápida
      const datosExtras = {
        telefono, direccion, objetivo, especialidad, fechaNacimiento, genero,
        ...(esNutri ? { estadoNutricionista: estado } : { peso, talla, enfermedades })
      };
      localStorage.setItem("usuarioPerfil_" + usuarioActual.id, JSON.stringify(datosExtras));
      
      cargarPerfil();
      cerrarModalEditar();
      NV.success(data.message);
    } else {
      NV.error(data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    NV.error('Error al actualizar el perfil');
  });
}

// Cerrar modal al hacer clic fuera
window.onclick = function(event) {
  const modal = document.getElementById("modalEditarPerfil");
  if (event.target === modal) {
    cerrarModalEditar();
  }
}
