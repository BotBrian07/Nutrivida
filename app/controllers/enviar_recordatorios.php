<?php

date_default_timezone_set('America/Bogota');

$conexion = obtenerConexion();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../../PHPMailer/src/Exception.php';
require __DIR__ . '/../../PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../../PHPMailer/src/SMTP.php';

$ahora = date("Y-m-d H:i:s");

$sql = "SELECT r.ID, r.Fecha, r.Hora, r.Descripcion, u.Correo
        FROM recordatorios r
        JOIN usuarios u ON r.Usuario_ID = u.ID
        WHERE TIMESTAMP(r.Fecha, r.Hora) <= DATE_ADD('$ahora', INTERVAL 10 MINUTE)
        AND r.Estado = 'Programado'";

$result = $conexion->query($sql);

while($row = $result->fetch_assoc()){

    $correo = $row['Correo'];
    $descripcion = $row['Descripcion'];

    $protocolo = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $link_logo = "$protocolo://$host/Nutrivida/public/img/NutriVida.png";

    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';

    try{

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'companynutrivida@gmail.com';
        $mail->Password = 'pcwkzjrqefdvbgwp';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('companynutrivida@gmail.com', 'NutriVida');
        $mail->addAddress($correo);

        $mail->isHTML(true);
        $mail->Subject = "Recordatorio NutriVida";

        $mail->Body = "
        <div style='background:#f4f6f8; padding:40px 0; font-family:Arial, sans-serif;'>

        <div style='max-width:600px; margin:auto; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.08);'>

            <div style='background:#4CAF50; padding:30px 20px; color:white;'>
                <table cellpadding='0' cellspacing='0' border='0' style='margin: 0 auto;'>
                    <tr>
                        <td valign='middle' style='padding-right: 20px;'>
                            <img src='https://i.pinimg.com/736x/ff/81/0d/ff810d46fcdb2cfe7157671b1fcc003b.jpg' alt='NutriVida Logo' style='width: 75px; height: auto; display: block; border-radius: 50%; border: 3px solid white;'>
                        </td>
                        <td valign='middle' style='text-align: left;'>
                            <h1 style='margin:0; font-size: 32px; font-weight: bold; letter-spacing: 1px;'>NutriVida</h1>
                            <p style='margin:5px 0 0; font-size: 16px; opacity: 0.9;'>Plataforma de nutrición y bienestar</p>
                        </td>
                    </tr>
                </table>
            </div>

            <div style='padding:40px 30px; color: #444444;'>

            <h2 style='color:#4CAF50; font-size:24px; margin-top:0; text-align:center;'>Recordatorio Nutricional</h2>

            <p style='font-size:18px; line-height:1.6;'>Hola,</p>

            <p style='font-size:18px; line-height:1.6;'>Este es un recordatorio de tu plan nutricional programado:</p>
            
            <div style='background-color:#f9f9f9; border-left:4px solid #4CAF50; padding:15px 20px; margin: 25px 0;'>
                <h3 style='margin:0 0 10px; color:#333; font-size:20px;'>$descripcion</h3>
                <p style='margin:5px 0; font-size:16px; color:#666;'><strong>Fecha:</strong> ".$row['Fecha']."</p>
                <p style='margin:5px 0 0; font-size:16px; color:#666;'><strong>Hora:</strong> ".$row['Hora']."</p>
            </div>

            <p style='font-size:18px; line-height:1.6; text-align:center; margin-top:30px;'>
                ¡Mantén tus hábitos saludables con NutriVida! 🍎
            </p>

            <hr style='border:0; border-top:1px solid #eeeeee; margin:40px 0;'>

            <p style='font-size:14px; color:#888888; text-align:center; line-height:1.5;'>
                Este correo fue enviado automáticamente por el sistema de NutriVida.<br>
                © 2025 NutriVida - Plataforma de nutrición y bienestar.
            </p>

            </div>

        </div>

        </div>
        ";

        $mail->send();

        $id = $row['ID'];

        $conexion->query("UPDATE recordatorios 
                          SET Estado='Completado' 
                          WHERE ID='$id'");

    }catch(Exception $e){
        echo "Error al enviar correo: ".$mail->ErrorInfo;
    }
}

?>