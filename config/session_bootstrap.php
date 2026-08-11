<?php
/**
 * Bootstrap de seguridad para sesiones
 * Configura cookies de sesión con flags de seguridad
 * 
 * HttpOnly:    Evita acceso a la cookie via JavaScript (XSS)
 * SameSite=Lax: Protege contra CSRF, pero permite navegación entre sitios (SCORM)
 */
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);

// Cargar helpers de seguridad
require_once __DIR__ . '/helpers_security.php';
