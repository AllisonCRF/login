<?php
// Endpoint para verificação de email
require_once 'config.php';
require_once 'Security.php';

$security = new Security($pdo);
$token = $_GET['token'] ?? '';

if (empty($token)) {
    die('Token inválido');
}

if ($security->verifyEmail($token)) {
    // Redirecionar para página de sucesso
    header('Location: ../verify_success.html');
} else {
    // Redirecionar para página de erro
    header('Location: ../verify_error.html');
}
?>