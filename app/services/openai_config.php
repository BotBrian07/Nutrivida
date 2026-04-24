<?php
/**
 * Configuración de OpenAI API
 * Lee la clave API desde variables de entorno
 */

// Cargar el archivo .env
$env_path = realpath(__DIR__ . '/../../.env');

if (file_exists($env_path)) {
    $lines = file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            [$key, $value] = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

// Obtener la clave API
$OPENAI_API_KEY = $_ENV['OPENAI_API_KEY'] ?? getenv('OPENAI_API_KEY');

// Validar que la clave esté configurada
if (empty($OPENAI_API_KEY) || strpos($OPENAI_API_KEY, 'sk-proj-') === false || strpos($OPENAI_API_KEY, 'AQUI') !== false) {
    throw new Exception('OPENAI_API_KEY no está configurada correctamente. Por favor, actualiza el archivo .env con tu clave válida de OpenAI.');
}

// Configuración de la API
define('OPENAI_API_KEY', $OPENAI_API_KEY);
define('OPENAI_API_URL', 'https://api.openai.com/v1/chat/completions');
define('OPENAI_MODEL', 'gpt-3.5-turbo');

/**
 * Realiza una llamada a la API de OpenAI
 * 
 * @param string $pregunta La pregunta del usuario
 * @return string La respuesta de la IA
 */
function obtenerRespuestaOpenAI($pregunta) {
    $context = "Eres Eva, una asistente experta en nutrición de NutriVida. " .
               "Basas tus respuestas en datos de OMS, FAO y MinSalud (Ministerio de Salud de Colombia). " .
               "Debes ser amigable, usar emojis, y proporcionar información verídica sobre nutrición, dietas, ejercicio y salud. " .
               "Si no sabes algo, refiere al usuario a un nutricionista profesional.";

    $payload = json_encode([
        'model' => OPENAI_MODEL,
        'messages' => [
            [
                'role' => 'system',
                'content' => $context
            ],
            [
                'role' => 'user',
                'content' => $pregunta
            ]
        ],
        'temperature' => 0.7,
        'max_tokens' => 500
    ]);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => OPENAI_API_URL,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . OPENAI_API_KEY
        ],
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return "Error de conexión: " . $error;
    }

    if ($http_code !== 200) {
        $error_data = json_decode($response, true);
        return "Error en la API: " . ($error_data['error']['message'] ?? "Error desconocido");
    }

    $data = json_decode($response, true);
    return $data['choices'][0]['message']['content'] ?? "No fue posible obtener una respuesta.";
}
?>
