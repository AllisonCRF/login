<?php
header('Content-Type: application/json');
require_once 'config.php';

// Start session if not started
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// If user is in session, return it
if (!empty($_SESSION['user'])) {
    echo json_encode(['status' => 'success', 'user' => $_SESSION['user']]);
    exit;
}

// Otherwise, check remember_me cookie
if (!empty($_COOKIE['remember_me'])) {
    try {
        $token = $_COOKIE['remember_me'];
        $tokenHash = hash('sha256', $token);

        $stmt = $pdo->prepare("SELECT id, name, email, remember_expires FROM users WHERE remember_token = ?");
        $stmt->execute([$tokenHash]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $expires = strtotime($user['remember_expires']);
            if ($expires && $expires > time()) {
                // Rehydrate session
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email']
                ];
                echo json_encode(['status' => 'success', 'user' => $_SESSION['user']]);
                exit;
            } else {
                // Token expired: clear stored token
                $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL, remember_expires = NULL WHERE id = ?");
                $stmt->execute([$user['id']]);
                setcookie('remember_me', '', time() - 3600, '/');
            }
        } else {
            // Token not found: clear cookie
            setcookie('remember_me', '', time() - 3600, '/');
        }
    } catch (PDOException $e) {
        // ignore and return not authenticated
    }
}

echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
exit;
?>