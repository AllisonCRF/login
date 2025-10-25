<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    $remember = !empty($data['remember']);
    
    if (empty($email) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'Email e senha são obrigatórios']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Iniciar sessão e guardar dados do usuário
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }
            // Não armazene a senha na sessão
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ];

            // If remember requested, create a persistent token, store its hash and set cookie
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $tokenHash = hash('sha256', $token);
                $expiresAt = date('Y-m-d H:i:s', time() + 30 * 24 * 60 * 60); // 30 days

                $stmt = $pdo->prepare("UPDATE users SET remember_token = ?, remember_expires = ? WHERE id = ?");
                $stmt->execute([$tokenHash, $expiresAt, $user['id']]);

                // Set cookie (HTTPOnly). Secure flag when using HTTPS (detect)
                $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
                setcookie('remember_me', $token, time() + 30 * 24 * 60 * 60, '/', '', $secure, true);
            }

            echo json_encode([
                'status' => 'success',
                'message' => 'Login realizado com sucesso',
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email']
                ]
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Email ou senha inválidos']);
        }
    } catch(PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Erro ao fazer login']);
    }
}
?>