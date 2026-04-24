/**
 * chatbot-eva.js - NutriVida
 * Lógica del chatbot Eva conectada a la IA y conocimiento local.
 */

const conocimientoEva = {
  "hola": "¡Hola! 👋 Soy Eva, la asistente experta de NutriVida. Estoy capacitada para darte asesoría basada en datos de la OMS, FAO y MinSalud. ¿En qué puedo ayudarte hoy?",
  "fao": "La FAO es la agencia de la ONU que lidera el esfuerzo internacional para vencer el hambre. Sus estándares aseguran que los planes nutricionales sean sostenibles y saludables. <br><br> Fuente oficial: [Portal FAO](https://www.fao.org/home/es)",
  "minsalud": "El Ministerio de Salud de Colombia regula la seguridad alimentaria a través de la Política Nacional de Seguridad Alimentaria y Nutricional. Nos basamos en sus guías para población colombiana. <br><br> Fuente: [MinSalud Colombia](https://www.minsalud.gov.co/)",
  "oms": "Según la OMS, las enfermedades no transmisibles (ENT) causadas por la mala alimentación matan a 41 millones de personas cada año (74% de muertes mundiales). Una dieta sana es la clave. <br><br> Fuente: [Datos OMS](https://www.who.int/es)",
  "estadistica": "En Colombia, la encuesta ENSIN revela datos preocupantes: <br>• El 56.4% de los adultos tienen exceso de peso.<br>• El 10.8% de los niños menores de 5 años tienen desnutrición crónica. <br><br> 📈 Gráfica Oficial: [Informe ENSIN Colombia]",
  "grafica": "Para ver tendencias de obesidad y malnutrición, consulta el tablero de indicadores oficiales: <br><br> 📊 Ver Gráficas: [Indicadores Salud Nutricional](https://www.asivamosensalud.org/indicadores/estado-de-salud/obesidad-y-sobrepeso)",
  "dieta": "Para una dieta personalizada, necesito saber tu objetivo (bajar peso, ganar músculo, o salud clínica). En general, un plato balanceado según la ciencia debe tener: <br>• 50% Vegetales.<br>• 25% Proteína magra.<br>• 25% Carbohidratos complejos.<br><br> Consulta fuentes oficiales en MinSalud.",
  "proteína": "La proteína es fundamental para reparar tejidos y fortalecer músculos. Encuéntrala en huevos, carnes magras, legumbres y lácteos. (OMS/FAO)",
  "carbohidrato": "Los carbohidratos son tu fuente principal de energía. Opta por complejos como avena, quinua y vegetales en lugar de azúcares refinados.",
  "grasa": "Las grasas saludables (aguacate, aceite de oliva, frutos secos) son esenciales para el cerebro y el corazón. Evita las grasas trans.",
  "vitamina": "Las vitaminas (A, C, D, B12) regulan tu metabolismo. Una dieta colorida asegura que obtengas todas las necesarias.",
  "calcio": "El calcio es vital para tus huesos y dientes. Lo encuentras en lácteos, brócoli, almendras y sardinas.",
  "hierro": "El hierro previene la anemia y transporta oxígeno en la sangre. Presente en carnes rojas, espinacas y lentejas.",
  "agua": "Mantenerse hidratado es clave (2-3 litros diarios). El agua ayuda a la digestión, la piel y el rendimiento físico.",
  "ejercicio": "La OMS recomienda al menos 150 minutos de actividad física moderada a la semana para mantener un corazón sano.",
  "ayuno": "El ayuno intermitente debe ser supervisado por un profesional. Puede ayudar a la sensibilidad a la insulina, pero no es para todos.",
  "peso": "Para un peso saludable, enfócate en el déficit calórico controlado y la densidad nutricional, más que en dietas restrictivas."
};

function toggleChatbot() {
  const container = document.getElementById('chatbotContainer');
  const toggleBtn = document.getElementById('chatbotToggle');
  if (!container || !toggleBtn) return;

  if (container.style.display === 'none' || container.style.display === '') {
    container.style.display = 'flex';
    toggleBtn.style.display = 'none';
  } else {
    cerrarChatbot();
  }
}

function cerrarChatbot() {
  const container = document.getElementById('chatbotContainer');
  const toggleBtn = document.getElementById('chatbotToggle');
  if (container) container.style.display = 'none';
  if (toggleBtn) toggleBtn.style.display = 'flex';
}

async function obtenerRespuestaIA(pregunta) {
  try {
    const response = await fetch('../app/controllers/chat_eva.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ pregunta: pregunta })
    });

    if (!response.ok) throw new Error('Error en la respuesta del servidor');
    const data = await response.json();
    return data.exito ? data.respuesta : (data.error || "No fue posible procesar tu pregunta. Por favor, intenta de nuevo.");
  } catch (error) {
    console.error('Error:', error);
    throw error;
  }
}

function agregarMensaje(texto, tipo) {
  const chat = document.getElementById('chatbotMessages');
  if (!chat) return;
  const div = document.createElement('div');
  div.className = `chatbot-message ${tipo === 'user' ? 'user-message' : 'bot-message'}`;

  // Convertir enlaces [texto](url) a HTML
  const textoConLinks = texto.replace(/\[(.*?)\]\((.*?)\)/g, '<a href="$2" target="_blank" style="color:#2ecc71; font-weight:bold; text-decoration: underline;">$1</a>');

  if (tipo === 'bot') {
    div.innerHTML = `<img src="../public/img/Eva.png" class="bot-avatar"><div>${textoConLinks}</div>`;
  } else {
    div.innerHTML = `<div>${texto}</div>`;
  }

  chat.appendChild(div);
  chat.scrollTop = chat.scrollHeight;
}

function mostrarEscribiendo() {
  const chat = document.getElementById('chatbotMessages');
  if (!chat) return null;
  const id = 'typing-' + Date.now();
  const div = document.createElement('div');
  div.id = id;
  div.className = 'chatbot-message bot-message';
  div.innerHTML = `<img src="../public/img/Eva.png" class="bot-avatar"><div><span>.</span><span>.</span><span>.</span></div>`;
  chat.appendChild(div);
  chat.scrollTop = chat.scrollHeight;
  return id;
}

async function enviarMensajeChatbot() {
  const input = document.getElementById('chatbotInput');
  if (!input) return;
  const mensaje = input.value.trim();
  if (!mensaje) return;

  agregarMensaje(mensaje, 'user');
  input.value = '';
  const typingId = mostrarEscribiendo();

  let msgMin = mensaje.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
  let respuestaFinal = "";

  // Búsqueda local
  for (let clave in conocimientoEva) {
    let claveNormalizada = clave.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
    if (msgMin.includes(claveNormalizada)) {
      respuestaFinal = conocimientoEva[clave];
      break;
    }
  }

  if (respuestaFinal) {
    setTimeout(() => {
      const typingEl = document.getElementById(typingId);
      if (typingEl) typingEl.remove();
      agregarMensaje(respuestaFinal, 'bot');
    }, 800);
  } else {
    try {
      const resp = await obtenerRespuestaIA(mensaje);
      const typingEl = document.getElementById(typingId);
      if (typingEl) typingEl.remove();
      agregarMensaje(resp, 'bot');
    } catch (error) {
      const typingEl = document.getElementById(typingId);
      if (typingEl) typingEl.remove();
      agregarMensaje("Error de conexión. Intenta nuevamente. Si el problema persiste, consulta a un nutricionista profesional.", 'bot');
    }
  }
}

// Inicialización
document.addEventListener('DOMContentLoaded', () => {
  const toggleBtn = document.getElementById('chatbotToggle');
  if (toggleBtn) toggleBtn.onclick = toggleChatbot;

  const chatInput = document.getElementById('chatbotInput');
  if (chatInput) {
    chatInput.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') enviarMensajeChatbot();
    });
  }
});
