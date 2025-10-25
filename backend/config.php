<?php
// Configuração do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'login_system');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configurações de Email (ajuste conforme seu servidor SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'seu@gmail.com');
define('SMTP_PASS', 'sua-senha-app');
define('SMTP_PORT', 587);

// Configurações de Segurança
define('CSRF_EXPIRY', 3600); // 1 hora
define('TOKEN_EXPIRY', 2592000); // 30 dias
define('EMAIL_VERIFY_EXPIRY', 86400); // 24 horas
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutos

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch(PDOException $e) {
    error_log("Erro de conexão: " . $e->getMessage());
    die("Erro de conexão com o banco de dados");
}

// Configurar headers de segurança
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Content-Security-Policy: default-src \'self\'; script-src \'self\' \'unsafe-inline\' \'unsafe-eval\' https://cdnjs.cloudflare.com; style-src \'self\' \'unsafe-inline\' https://cdnjs.cloudflare.com; font-src \'self\' https://cdnjs.cloudflare.com; img-src \'self\' data:;');

// Configurar sessão segura
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', !empty($_SERVER['HTTPS']));
ini_set('session.cookie_samesite', 'Strict');
?>