<?php
/**
 * Endpoint para el chatbot Eva
 * Recibe preguntas y devuelve respuestas usando OpenAI API
 */

header('Content-Type: application/json; charset=utf-8');

try {
    // Obtener la pregunta del cliente
    $data = json_decode(file_get_contents('php://input'), true);
    $pregunta = $data['pregunta'] ?? '';

    if (empty($pregunta)) {
        http_response_code(400);
        echo json_encode(['error' => 'Pregunta vacía']);
        exit;
    }

    // Cargar la configuración de OpenAI
    require_once __DIR__ . '/../services/openai_config.php';

    // Respuestas locales predefinidas (búsqueda rápida)
    $respuestasLocales = [
        "hola" => "¡Hola! 👋 Soy Eva, la asistente experta de NutriVida. Estoy capacitada para darte asesoría basada en datos de la OMS, FAO y MinSalud. ¿En qué puedo ayudarte hoy?",
        "qué puedes hacer" => "<b>Puedo ayudarte con:</b><br><br>📖 <b>INFORMACIÓN NUTRICIONAL</b><br>• Proteína, carbohidratos, grasas, vitaminas<br>• Calcio, hierro, agua<br>• Consejos de peso y ejercicio<br><br>🍳 <b>SERVICIOS</b><br>• Recetas saludables<br>• Planes personalizados<br>• Agendar consultas nutricionales<br><br>📊 <b>DATOS Y ESTADÍSTICAS</b><br>• Información de OMS, FAO, MinSalud<br>• Estadísticas de salud en Colombia<br><br>💡 <b>TEMAS ESPECIALES</b><br>• Ayuno intermitente<br>• Grasas saludables<br>• Y más...<br><br>¿En qué puedo asistirte?",
        "ayuda" => "<b>Puedo ayudarte con:</b><br><br>📖 <b>INFORMACIÓN NUTRICIONAL</b><br>• Proteína, carbohidratos, grasas, vitaminas<br>• Calcio, hierro, agua<br>• Consejos de peso y ejercicio<br><br>🍳 <b>SERVICIOS</b><br>• Recetas saludables<br>• Planes personalizados<br>• Agendar consultas nutricionales<br><br>📊 <b>DATOS Y ESTADÍSTICAS</b><br>• Información de OMS, FAO, MinSalud<br>• Estadísticas de salud en Colombia<br><br>💡 <b>TEMAS ESPECIALES</b><br>• Ayuno intermitente<br>• Grasas saludables<br>• Y más...<br><br>¿En qué puedo asistirte?",
        "receta" => "¿Qué tipo de receta buscas? Tenemos opciones saludables en nuestra sección de Recetas Saludables. 🍳",
        "plan" => "Nuestros planes personalizados se adaptan a tus objetivos. Consulta la sección Planes para más información.",
        "consulta" => "Puedes agendar una consulta nutricional directamente en nuestra plataforma. Los nutricionistas expertos te asesorarán.",
        "bienvenida" => "Bienvenido a NutriVida. Somos tu aliado en nutrición y salud. ¿Qué te gustaría saber hoy? 🥗",
        "proteína" => "La proteína es fundamental para reparar tejidos y fortalecer músculos. Encuéntrala en huevos, carnes magras, legumbres y lácteos. (OMS/FAO)",
        "carbohidrato" => "Los carbohidratos son tu fuente principal de energía. Opta por complejos como avena, quinua y vegetales en lugar de azúcares refinados.",
        "grasa" => "Las grasas saludables (aguacate, aceite de oliva, frutos secos) son esenciales para el cerebro y el corazón. Evita las grasas trans.",
        "vitamina" => "Las vitaminas (A, C, D, B12) regulan tu metabolismo. Una dieta colorida asegura que obtengas todas las necesarias.",
        "calcio" => "El calcio es vital para tus huesos y dientes. Lo encuentras en lácteos, brócoli, almendras y sardinas.",
        "hierro" => "El hierro previene la anemia y transporta oxígeno en la sangre. Presente en carnes rojas, espinacas y lentejas.",
        "agua" => "Mantenerse hidratado es clave (2-3 litros diarios). El agua ayuda a la digestión, la piel y el rendimiento físico.",
        "ejercicio" => "La OMS recomienda al menos 150 minutos de actividad física moderada a la semana para mantener un corazón sano.",
        "ayuno" => "El ayuno intermitente debe ser supervisado por un profesional. Puede ayudar a la sensibilidad a la insulina, pero no es para todos.",
        "peso" => "Para un peso saludable, enfócate en el déficit calórico controlado y la densidad nutricional, más que en dietas restrictivas."
    ];

    /**
     * Normaliza una cadena quitando acentos y convirtiéndola a minúsculas
     */
    function normalizar($cadena) {
        $cadena = mb_strtolower($cadena, 'UTF-8');
        $originales = ['á', 'é', 'í', 'ó', 'ú', 'ñ', 'Á', 'É', 'Í', 'Ó', 'Ú', 'Ñ'];
        $modificadas = ['a', 'e', 'i', 'o', 'u', 'n', 'a', 'e', 'i', 'o', 'u', 'n'];
        return str_replace($originales, $modificadas, $cadena);
    }

    // Buscar respuesta local primero
    $preguntaNormalizada = normalizar($pregunta);
    $respuesta = null;

    foreach ($respuestasLocales as $clave => $respuestaLocal) {
        $claveNormalizada = normalizar($clave);
        if (strpos($preguntaNormalizada, $claveNormalizada) !== false) {
            $respuesta = $respuestaLocal;
            break;
        }
    }

    // Si no encontramos respuesta local, intentamos con OpenAI
    if (!$respuesta) {
        try {
            $respuesta = obtenerRespuestaOpenAI($pregunta);
        } catch (Exception $e_ia) {
            $respuesta = "Esa pregunta está fuera de mis respuestas rápidas 😊. Temas que puedo ayudarte: <b>hola, qué puedes hacer, receta, plan, consulta, ayuda</b>. ¿Pregúntame algo sobre estos temas?";
        }
    }

    echo json_encode([
        'exito' => true,
        'respuesta' => $respuesta
    ]);

}
catch (Exception $e) {
    http_response_code(500);
    $mensaje_error = $e->getMessage();

    // Si es error de quota de OpenAI
    if (strpos($mensaje_error, 'quota') !== false || strpos($mensaje_error, 'exceeded') !== false) {
        $respuesta_error = 'Servicio de IA temporalmente no disponible. Utiliza nuestras respuestas rápidas o contacta a un nutricionista.';
    }
    else {
        $respuesta_error = 'Error procesando tu pregunta. Intenta nuevamente.';
    }

    echo json_encode([
        'exito' => false,
        'error' => $respuesta_error
    ]);
}
?>
