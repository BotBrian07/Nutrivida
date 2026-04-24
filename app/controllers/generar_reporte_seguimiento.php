<?php
/**
 * Generador de Reportes PDF - Seguimiento Nutricional
 * Utiliza DomPDF para generar reportes profesionales.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../../vendor/autoload.php';
require_once '../../config/conexion.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$conn = obtenerConexion();

// Determinar el usuario para el reporte
$rol = isset($_SESSION['rol']) ? strtolower($_SESSION['rol']) : null;
$session_user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;

// Si viene un usuario_id por GET (nutricionista viendo un paciente)
$usuario_id = isset($_GET['usuario_id']) ? intval($_GET['usuario_id']) : $session_user_id;

// Obtener datos del paciente
$paciente = null;
$stmtUser = $conn->prepare("SELECT ID, Nombre, Correo FROM usuarios WHERE ID = ?");
$stmtUser->bind_param("i", $usuario_id);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
if ($resultUser->num_rows > 0) {
    $paciente = $resultUser->fetch_assoc();
}
$stmtUser->close();

if (!$paciente) {
    die('Usuario no encontrado');
}

// Obtener datos del perfil (peso, altura, objetivo, etc.)
$perfil = null;
$stmtPerfil = $conn->prepare("SELECT peso, altura, objetivo, genero, Estado FROM perfil_usuario WHERE usuario_id = ?");
$stmtPerfil->bind_param("i", $usuario_id);
$stmtPerfil->execute();
$resultPerfil = $stmtPerfil->get_result();
if ($resultPerfil->num_rows > 0) {
    $perfil = $resultPerfil->fetch_assoc();
}
$stmtPerfil->close();

// Obtener nutricionista asignado
$nutricionista = 'Sin asignar';
$stmtNutri = $conn->prepare("SELECT Nutricionista FROM consulta_nutricionales WHERE Usuario_ID = ? LIMIT 1");
$stmtNutri->bind_param("i", $usuario_id);
$stmtNutri->execute();
$stmtNutri->bind_result($nutriNombre);
if ($stmtNutri->fetch() && !empty($nutriNombre)) {
    $nutricionista = $nutriNombre;
}
$stmtNutri->close();

// Obtener todos los seguimientos del usuario
$seguimientos = [];
$stmtSeg = $conn->prepare("SELECT Fecha, Peso, IMC, Grasa_Corporal, Observaciones FROM seguimiento_nutricional WHERE Usuario_ID = ? ORDER BY Fecha ASC");
$stmtSeg->bind_param("i", $usuario_id);
$stmtSeg->execute();
$resultSeg = $stmtSeg->get_result();
while ($row = $resultSeg->fetch_assoc()) {
    $seguimientos[] = $row;
}
$stmtSeg->close();

// Calcular estadísticas
$totalRegistros = count($seguimientos);
$pesoInicial = $totalRegistros > 0 ? $seguimientos[0]['Peso'] : 0;
$pesoActual  = $totalRegistros > 0 ? $seguimientos[$totalRegistros - 1]['Peso'] : 0;
$imcActual   = $totalRegistros > 0 ? $seguimientos[$totalRegistros - 1]['IMC'] : 0;
$grasaActual = $totalRegistros > 0 ? $seguimientos[$totalRegistros - 1]['Grasa_Corporal'] : 0;
$cambioPeso  = $pesoActual - $pesoInicial;

// Estado nutricional basado en IMC
function obtenerEstadoIMC($imc) {
    if ($imc < 18.5) return ['texto' => 'Bajo peso', 'color' => '#f59e0b'];
    if ($imc < 25) return ['texto' => 'Normal', 'color' => '#10b981'];
    if ($imc < 30) return ['texto' => 'Sobrepeso', 'color' => '#f59e0b'];
    return ['texto' => 'Obesidad', 'color' => '#ef4444'];
}

$estadoIMC = obtenerEstadoIMC($imcActual);
$fechaGeneracion = date('d/m/Y H:i');
$nombrePaciente = htmlspecialchars($paciente['Nombre']);
$correoPaciente = htmlspecialchars($paciente['Correo']);

// Construir las filas de la tabla
$filasTabla = '';
foreach ($seguimientos as $i => $seg) {
    $estadoFila = obtenerEstadoIMC($seg['IMC']);
    $bgRow = ($i % 2 === 0) ? '#ffffff' : '#f8faf8';
    $obs = !empty($seg['Observaciones']) ? htmlspecialchars($seg['Observaciones']) : '—';
    $filasTabla .= "
    <tr style='background-color: {$bgRow};'>
        <td style='padding: 10px 12px; border-bottom: 1px solid #e8f0e8; font-size: 11px;'>{$seg['Fecha']}</td>
        <td style='padding: 10px 12px; border-bottom: 1px solid #e8f0e8; font-size: 11px; font-weight: 600;'>{$seg['Peso']} kg</td>
        <td style='padding: 10px 12px; border-bottom: 1px solid #e8f0e8; font-size: 11px;'>{$seg['IMC']}</td>
        <td style='padding: 10px 12px; border-bottom: 1px solid #e8f0e8; font-size: 11px;'>{$seg['Grasa_Corporal']}%</td>
        <td style='padding: 10px 12px; border-bottom: 1px solid #e8f0e8; font-size: 11px;'>
            <span style='display:inline-block; padding: 2px 8px; border-radius: 10px; background-color: {$estadoFila['color']}22; color: {$estadoFila['color']}; font-size: 10px; font-weight: 600;'>{$estadoFila['texto']}</span>
        </td>
        <td style='padding: 10px 12px; border-bottom: 1px solid #e8f0e8; font-size: 10px; color: #64748b; max-width: 140px;'>{$obs}</td>
    </tr>";
}

// Calcular tendencia
$tendencia = 'Estable';
$tendenciaColor = '#3b82f6';
if ($cambioPeso < -1) { $tendencia = 'Pérdida de peso'; $tendenciaColor = '#10b981'; }
elseif ($cambioPeso > 1) { $tendencia = 'Ganancia de peso'; $tendenciaColor = '#f59e0b'; }
$cambioTexto = ($cambioPeso >= 0 ? '+' : '') . number_format($cambioPeso, 1) . ' kg';

// Mini barras de progreso para grasa (visual simple)
$grasaPercent = min(100, max(0, ($grasaActual / 40) * 100));

// ============================================================
// TEMPLATE HTML DEL REPORTE
// ============================================================
$html = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1e293b;
            font-size: 12px;
            line-height: 1.5;
            background: #ffffff;
        }

        /* HEADER */
        .header {
            background-color: #059669;
            color: white;
            padding: 28px 35px;
        }
        .header-title {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }
        .header-subtitle {
            font-size: 13px;
            opacity: 0.85;
            font-weight: 400;
        }
        .header-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            margin-top: 8px;
            letter-spacing: 0.5px;
        }

        /* INFO SECTION */
        .info-section {
            padding: 20px 35px;
            background: #f0fdf4;
            border-bottom: 2px solid #d1fae5;
        }
        .info-grid {
            width: 100%;
        }
        .info-grid td {
            padding: 4px 0;
            vertical-align: top;
        }
        .info-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #059669;
            font-weight: 700;
        }
        .info-value {
            font-size: 12px;
            color: #1e293b;
            font-weight: 500;
        }

        /* METRICS CARDS */
        .metrics-section {
            padding: 20px 35px;
        }
        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #065f46;
            margin-bottom: 14px;
            padding-bottom: 6px;
            border-bottom: 2px solid #d1fae5;
        }
        .metrics-grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
        }
        .metric-card {
            background: #f8faf8;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px 16px;
            text-align: center;
            width: 25%;
        }
        .metric-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .metric-value {
            font-size: 22px;
            font-weight: 800;
            color: #065f46;
        }
        .metric-sub {
            font-size: 9px;
            color: #94a3b8;
            margin-top: 2px;
        }

        /* TABLE */
        .table-section {
            padding: 10px 35px 20px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .data-table th {
            background-color: #059669;
            color: white;
            padding: 10px 12px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
            text-align: left;
        }

        /* EVALUATION */
        .eval-section {
            padding: 10px 35px 20px;
        }
        .eval-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 16px 20px;
        }
        .eval-row {
            width: 100%;
        }
        .eval-row td {
            padding: 5px 0;
            vertical-align: middle;
        }
        .eval-label-td {
            width: 160px;
            font-size: 11px;
            font-weight: 600;
            color: #065f46;
        }
        .eval-value-td {
            font-size: 11px;
            color: #1e293b;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 700;
        }

        /* FOOTER */
        .footer {
            margin-top: 10px;
            padding: 16px 35px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
        }
        .footer-brand {
            font-weight: 700;
            color: #059669;
            font-size: 10px;
        }

        .watermark {
            position: fixed;
            bottom: 60px;
            right: 35px;
            font-size: 8px;
            color: #cbd5e1;
            text-align: right;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <div class="header-title">NutriVida</div>
        <div class="header-subtitle">Reporte de Seguimiento Nutricional</div>
        <div class="header-badge">INFORME CLINICO - {$fechaGeneracion}</div>
    </div>

    <!-- INFO PACIENTE -->
    <div class="info-section">
        <table class="info-grid">
            <tr>
                <td style="width:50%;">
                    <div class="info-label">Paciente</div>
                    <div class="info-value">{$nombrePaciente}</div>
                </td>
                <td style="width:50%;">
                    <div class="info-label">Nutricionista</div>
                    <div class="info-value">{$nutricionista}</div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="info-label">Correo</div>
                    <div class="info-value">{$correoPaciente}</div>
                </td>
                <td>
                    <div class="info-label">Total de Registros</div>
                    <div class="info-value">{$totalRegistros} seguimientos</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- MÉTRICAS RESUMEN -->
    <div class="metrics-section">
        <div class="section-title">Resumen de Metricas Actuales</div>
        <table class="metrics-grid">
            <tr>
                <td class="metric-card">
                    <div class="metric-label">Peso Actual</div>
                    <div class="metric-value">{$pesoActual}</div>
                    <div class="metric-sub">kg</div>
                </td>
                <td class="metric-card">
                    <div class="metric-label">IMC</div>
                    <div class="metric-value">{$imcActual}</div>
                    <div class="metric-sub"><span class="status-badge" style="background: {$estadoIMC['color']}22; color: {$estadoIMC['color']};">{$estadoIMC['texto']}</span></div>
                </td>
                <td class="metric-card">
                    <div class="metric-label">Grasa Corporal</div>
                    <div class="metric-value">{$grasaActual}</div>
                    <div class="metric-sub">%</div>
                </td>
                <td class="metric-card">
                    <div class="metric-label">Cambio de Peso</div>
                    <div class="metric-value" style="color: {$tendenciaColor}; font-size: 18px;">{$cambioTexto}</div>
                    <div class="metric-sub">{$tendencia}</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- TABLA DE HISTORIAL -->
    <div class="table-section">
        <div class="section-title">Historial de Seguimientos</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Peso</th>
                    <th>IMC</th>
                    <th>Grasa</th>
                    <th>Estado</th>
                    <th>Observaciones</th>
                </tr>
            </thead>
            <tbody>
                {$filasTabla}
            </tbody>
        </table>
    </div>

    <!-- EVALUACIÓN NUTRICIONAL -->
    <div class="eval-section">
        <div class="section-title">Evaluacion Nutricional</div>
        <div class="eval-box">
            <table class="eval-row">
                <tr>
                    <td class="eval-label-td">Estado Nutricional:</td>
                    <td class="eval-value-td">
                        <span class="status-badge" style="background: {$estadoIMC['color']}22; color: {$estadoIMC['color']};">{$estadoIMC['texto']} (IMC: {$imcActual})</span>
                    </td>
                </tr>
                <tr>
                    <td class="eval-label-td">Tendencia:</td>
                    <td class="eval-value-td">
                        <span style="color: {$tendenciaColor}; font-weight: 600;">{$tendencia} ({$cambioTexto} desde el inicio)</span>
                    </td>
                </tr>
                <tr>
                    <td class="eval-label-td">Grasa Corporal:</td>
                    <td class="eval-value-td">{$grasaActual}% — Rango recomendado: 10-25%</td>
                </tr>
                <tr>
                    <td class="eval-label-td">Peso Inicial → Actual:</td>
                    <td class="eval-value-td">{$pesoInicial} kg → {$pesoActual} kg</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <div class="footer-brand">NutriVida — Sistema de Gestión Nutricional</div>
        <div style="margin-top: 4px;">Este documento fue generado automáticamente el {$fechaGeneracion}. Los datos reflejan el estado registrado en el sistema.</div>
        <div style="margin-top: 2px;">© 2025 NutriVida. Todos los derechos reservados. • Companynutrivida@gmail.com</div>
    </div>

    <div class="watermark">
        Generado por NutriVida<br>
        DomPDF v3.x
    </div>

</body>
</html>
HTML;

// ============================================================
// GENERAR PDF
// ============================================================
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Helvetica');
$options->setChroot(realpath('../../'));

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Nombre del archivo
$nombreArchivo = 'Reporte_Seguimiento.pdf';

// Descargar
$dompdf->stream($nombreArchivo, ['Attachment' => true]);

$conn->close();
?>
