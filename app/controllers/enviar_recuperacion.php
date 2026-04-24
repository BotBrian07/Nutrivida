<?php

include "../../config/conexion.php";
$conexion = obtenerConexion();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../PHPMailer/src/Exception.php';
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';

$correo = $_POST["correo"];


// verificar si el correo existe
$sql = "SELECT * FROM usuarios WHERE Correo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if($resultado->num_rows > 0){
    
    // Obtener los datos del usuario
    $fila = $resultado->fetch_assoc();
    $nombreUsuario = $fila['Nombre'];

    // generar token
    $token = bin2hex(random_bytes(32));

    // guardar token en la base de datos
    $sql = "UPDATE usuarios SET token=? WHERE Correo=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $token, $correo);
    $stmt->execute();

    // crear enlace
    $protocolo = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $link = "$protocolo://$host/Nutrivida/views/nueva_password.php?token=".$token;
    $link_logo = "https://i.pinimg.com/736x/4e/d2/14/4ed214e53828ed175bbd4ba30ca2ff41.jpg";

    // enviar correo
    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';

    try{

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'companynutrivida@gmail.com';
        $mail->Password   = 'pcwk zjrq efdv bgwp';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('companynutrivida@gmail.com', 'NutriVida');

        $mail->addAddress($correo);

        $mail->isHTML(true);
        $mail->Subject = "Restablecimiento de contraseña";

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

            <h2 style='color:#4CAF50; font-size:24px; margin-top:0; text-align:center;'>Restablecer Contraseña</h2>

            <p style='font-size:18px; line-height:1.6;'>Hola <b>$nombreUsuario</b>,</p>

            <p style='font-size:18px; line-height:1.6;'>Recibimos una solicitud para restablecer la contraseña de tu cuenta en <b>NutriVida</b>.</p>

            <p style='font-size:18px; line-height:1.6;'>Para continuar, haz clic en el siguiente botón:</p>

            <div style='text-align:center; margin:40px 0;'>
                <a href='$link' 
                style='background:#4CAF50; color:white; padding:16px 32px; 
                text-decoration:none; border-radius:8px; font-size:18px; font-weight:bold; display:inline-block; box-shadow:0 4px 10px rgba(76, 175, 80, 0.3);'>
                Restablecer contraseña
                </a>
            </div>

            <p style='font-size:16px; line-height:1.6; color:#666;'>Este enlace es seguro y solo funcionará por un tiempo limitado.</p>

            <p style='font-size:16px; line-height:1.6; color:#666;'>Si tú no solicitaste este cambio, puedes ignorar este mensaje.</p>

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

        header("Location: ../../views/Restaurar.php?mensaje=enviado");exit();

    }catch(Exception $e){
        echo "Error al enviar el correo: {$mail->ErrorInfo}";
    }
}else{
    header("Location: ../../views/Restaurar.php?mensaje=noexiste");exit();
}
?>