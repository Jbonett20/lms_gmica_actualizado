<?php
/**
 * Script de prueba para envío de correos
 * 
 * Este archivo permite probar la configuración de correo electrónico
 * y diagnosticar problemas de conexión SMTP
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Prueba de Envío de Correos - GMICA Intelligence</h2>";
echo "<hr>";

// Cargar clase Email
require_once __DIR__ . '/models/Email.php';
require_once __DIR__ . '/../config/DatosEmail.php';

echo "<h3>1. Verificando Configuración SMTP</h3>";
echo "<pre>";
echo "Host: " . DatosEmail::$info["Host"] . "\n";
echo "Port: " . DatosEmail::$info["Port"] . "\n";
echo "Username: " . DatosEmail::$info["Username"] . "\n";
echo "SMTPSecure: " . DatosEmail::$info["SMTPSecure"] . "\n";
echo "SetFrom: " . DatosEmail::$info["setFrom"] . "\n";
echo "SetFromName: " . DatosEmail::$info["setFromName"] . "\n";
echo "SMTPDebug: " . DatosEmail::$info["SMTPDebug"] . "\n";
echo "</pre>";

// Verificar que las variables no estén vacías
$errores = [];
if (empty(DatosEmail::$info["Host"])) $errores[] = "Host no configurado";
if (empty(DatosEmail::$info["Port"])) $errores[] = "Port no configurado";
if (empty(DatosEmail::$info["Username"])) $errores[] = "Username no configurado";
if (empty(DatosEmail::$info["Password"])) $errores[] = "Password no configurado";
if (empty(DatosEmail::$info["setFrom"])) $errores[] = "setFrom no configurado";

if (!empty($errores)) {
    echo "<h3 style='color: red;'>⚠️ Errores de Configuración:</h3>";
    echo "<ul>";
    foreach ($errores as $error) {
        echo "<li style='color: red;'>$error</li>";
    }
    echo "</ul>";
    echo "<p><strong>Por favor, verifica tu archivo .env en la raíz del proyecto</strong></p>";
    exit;
}

echo "<h3 style='color: green;'>✓ Configuración cargada correctamente</h3>";

// Prueba de envío de correo
echo "<hr>";
echo "<h3>2. Prueba de Envío de Correo</h3>";

// Correo de destino para prueba (cambiar por un correo real)
$emailDestino = DatosEmail::$info["setFrom"]; // Enviar a sí mismo como prueba

echo "<p>Enviando correo de prueba a: <strong>$emailDestino</strong></p>";

// Preparar variables para la plantilla de OTP (como ejemplo)
$variables = [
    ['nombre' => '%nombre%', 'valor' => 'Usuario de Prueba'],
    ['nombre' => '%otp%', 'valor' => '123456']
];

$template = __DIR__ . '/templates_email/Email_otp.php';

// Verificar que la plantilla existe
if (!file_exists($template)) {
    echo "<p style='color: red;'>❌ Error: La plantilla no existe en: $template</p>";
    exit;
}

echo "<p>Plantilla encontrada: ✓</p>";
echo "<p>Intentando enviar correo...</p>";
echo "<hr>";

try {
    $resultado = Email::enviar(
        $emailDestino,
        'Prueba de Envío - GMICA Intelligence',
        $variables,
        $template
    );
    
    if ($resultado === "Enviado!") {
        echo "<h3 style='color: green;'>✅ ¡Correo enviado exitosamente!</h3>";
        echo "<p>Revisa la bandeja de entrada de: <strong>$emailDestino</strong></p>";
    } else {
        echo "<h3 style='color: red;'>❌ Error al enviar:</h3>";
        echo "<pre>$resultado</pre>";
    }
} catch (Exception $e) {
    echo "<h3 style='color: red;'>❌ Excepción capturada:</h3>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}

echo "<hr>";
echo "<h3>3. Diagnóstico de Problemas Comunes</h3>";
echo "<ul>";
echo "<li><strong>SMTP Error: Could not authenticate</strong> → Verificar USERNAME y PASSWORD en .env</li>";
echo "<li><strong>Connection timeout</strong> → Verificar HOST y PORT, o que el servidor permita conexiones SMTP</li>";
echo "<li><strong>SMTP Secure failed</strong> → Cambiar SMTPSECURE de 'tls' a 'ssl' o viceversa</li>";
echo "<li><strong>Could not instantiate mail function</strong> → Verificar que PHP tenga habilitada la extensión openssl</li>";
echo "</ul>";

echo "<hr>";
echo "<h3>4. Comandos de Verificación</h3>";
echo "<p>Ejecuta estos comandos en terminal para verificar conectividad:</p>";
echo "<pre>";
echo "# Verificar conexión SMTP\n";
echo "telnet " . DatosEmail::$info["Host"] . " " . DatosEmail::$info["Port"] . "\n\n";
echo "# Verificar extensiones PHP\n";
echo "php -m | grep openssl\n";
echo "</pre>";

echo "<hr>";
echo "<h3>5. Configuración Recomendada para Gmail</h3>";
echo "<pre>";
echo "HOST=smtp.gmail.com\n";
echo "PORT=587\n";
echo "SMTPSECURE=tls\n";
echo "USERNAME=tu_correo@gmail.com\n";
echo "PASSWORD=tu_app_password (no tu contraseña normal)\n";
echo "</pre>";
echo "<p><small>Nota: Para Gmail, debes generar una \"App Password\" en la configuración de tu cuenta de Google</small></p>";

echo "<hr>";
echo "<p><a href='login.php'>← Volver al Login</a></p>";
