<?php
session_start();
include_once('models/usuarios.php');

$token = $_GET['token'] ?? '';

if (empty($token)) {
    header('Location: login.php?error=token_invalido');
    exit;
}

$usuario_Class = new Usuarios();
$result = $usuario_Class->verifyEmailByToken($token);

if (!$result['success']) {
    header('Location: login.php?error=' . $result['error']);
    exit;
}

// Redirigir al login con mensaje de éxito
header('Location: login.php?email_verificado=1');
exit;
