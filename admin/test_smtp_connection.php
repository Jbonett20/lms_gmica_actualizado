<?php
/**
 * Script de prueba básico de conexión SMTP
 * 
 * Este script hace una prueba mínima de conexión SMTP
 * sin usar plantillas, solo para verificar autenticación
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Prueba Básica de Conexión SMTP</h2>";
echo "<hr>";

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/DatosEmail.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

echo "<h3>Configuración Cargada:</h3>";
echo "<pre>";
print_r(DatosEmail::$info);
echo "</pre>";
echo "<hr>";

try {
    $mail = new PHPMailer(true);
    
    // Habilitar debug verbose
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    $mail->Debugoutput = function($str, $level) {
        echo "<p style='margin: 2px 0; font-family: monospace; font-size: 12px;'>$str</p>";
    };
    
    echo "<h3>Intentando conectar al servidor SMTP...</h3>";
    echo "<div style='background: #f5f5f5; padding: 10px; border: 1px solid #ddd; margin: 10px 0;'>";
    
    // Configuración del servidor
    $mail->isSMTP();
    $mail->Host       = DatosEmail::$info["Host"];
    $mail->SMTPAuth   = true;
    $mail->Username   = DatosEmail::$info["Username"];
    $mail->Password   = DatosEmail::$info["Password"];
    $mail->SMTPSecure = DatosEmail::$info["SMTPSecure"];
    $mail->Port       = DatosEmail::$info["Port"];
    $mail->CharSet    = 'UTF-8';
    
    // Remitente y destinatario
    $mail->setFrom(DatosEmail::$info["setFrom"], DatosEmail::$info["setFromName"]);
    $mail->addAddress(DatosEmail::$info["setFrom"], 'Prueba');
    
    // Contenido del correo
    $mail->isHTML(true);
    $mail->Subject = 'Prueba de Conexión SMTP - ' . date('Y-m-d H:i:s');
    $mail->Body    = '<h1>¡Prueba Exitosa!</h1><p>Este es un correo de prueba enviado desde el sistema GMICA Intelligence.</p><p><strong>Fecha:</strong> ' . date('Y-m-d H:i:s') . '</p>';
    $mail->AltBody = 'Prueba exitosa - ' . date('Y-m-d H:i:s');
    
    // Intentar enviar
    $mail->send();
    
    echo "</div>";
    echo "<hr>";
    echo "<h3 style='color: green;'>✅ ¡ÉXITO! El correo fue enviado correctamente</h3>";
    echo "<p>Revisa la bandeja de: <strong>" . DatosEmail::$info["setFrom"] . "</strong></p>";
    
} catch (Exception $e) {
    echo "</div>";
    echo "<hr>";
    echo "<h3 style='color: red;'>❌ Error al enviar el correo</h3>";
    echo "<p><strong>Mensaje de error:</strong></p>";
    echo "<pre style='background: #fee; padding: 10px; border: 1px solid #fcc;'>{$mail->ErrorInfo}</pre>";
    echo "<p><strong>Excepción:</strong></p>";
    echo "<pre style='background: #fee; padding: 10px; border: 1px solid #fcc;'>{$e->getMessage()}</pre>";
}

echo "<hr>";
echo "<h3>Soluciones Comunes:</h3>";
echo "<ol>";
echo "<li><strong>Could not authenticate:</strong>
    <ul>
        <li>Verifica que USERNAME y PASSWORD sean correctos en .env</li>
        <li>Si usas Gmail, necesitas una 'App Password' (no tu contraseña normal)</li>
        <li>Genera App Password en: <a href='https://myaccount.google.com/apppasswords' target='_blank'>https://myaccount.google.com/apppasswords</a></li>
    </ul>
</li>";
echo "<li><strong>Connection timeout:</strong>
    <ul>
        <li>Verifica que HOST y PORT sean correctos</li>
        <li>Verifica que tu servidor permita conexiones salientes al puerto SMTP</li>
        <li>Intenta cambiar el puerto: Gmail usa 587 (TLS) o 465 (SSL)</li>
    </ul>
</li>";
echo "<li><strong>SMTP secure failed:</strong>
    <ul>
        <li>Si usas PORT=587, usa SMTPSECURE=tls</li>
        <li>Si usas PORT=465, usa SMTPSECURE=ssl</li>
    </ul>
</li>";
echo "</ol>";

echo "<hr>";
echo "<h3>Valores actuales del .env:</h3>";
echo "<pre>";
echo "HOST=" . DatosEmail::$info["Host"] . "\n";
echo "PORT=" . DatosEmail::$info["Port"] . "\n";
echo "SMTPSECURE=" . DatosEmail::$info["SMTPSecure"] . "\n";
echo "USERNAME=" . DatosEmail::$info["Username"] . "\n";
echo "PASSWORD=" . (empty(DatosEmail::$info["Password"]) ? '(vacío)' : '********') . "\n";
echo "SETFROM=" . DatosEmail::$info["setFrom"] . "\n";
echo "</pre>";

echo "<hr>";
echo "<p><a href='test_email.php'>← Volver a test completo</a> | <a href='login.php'>← Ir al Login</a></p>";
