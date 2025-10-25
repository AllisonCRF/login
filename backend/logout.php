<?php
// Logout: encerra a sessão e redireciona para a página de login
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// If there is a logged user in session, clear remember token in DB
if (!empty($_SESSION['user']['id'])) {
    require_once 'config.php';
    try {
        $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL, remember_expires = NULL WHERE id = ?");
        $stmt->execute([$_SESSION['user']['id']]);
    } catch (PDOException $e) {
        // ignore
    }
}

// Limpar todas as variáveis de sessão
$_SESSION = [];

// Destruir cookie de sessão (se existir)
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

// Clear remember cookie as well
setcookie('remember_me', '', time() - 3600, '/');

session_destroy();

// Redirecionar para a página de login
header('Location: ../index.html');
exit;

?>
