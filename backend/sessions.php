<?php
// Endpoint para gerenciar sessões ativas
header('Content-Type: application/json');
require_once 'config.php';
require_once 'Security.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Não autorizado']);
    exit;
}

$security = new Security($pdo);
$userId = $_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Listar sessões ativas
    $sessions = $security->getUserSessions($userId);
    echo json_encode(['status' => 'success', 'sessions' => $sessions]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';
    $sessionId = $data['session_id'] ?? null;

    if ($action === 'revoke' && $sessionId) {
        // Revogar sessão específica
        if ($security->revokeSession($sessionId, $userId)) {
            echo json_encode(['status' => 'success', 'message' => 'Sessão revogada']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Erro ao revogar sessão']);
        }
    } else if ($action === 'revoke_all') {
        // Revogar todas as outras sessões
        $currentToken = $_COOKIE['remember_me'] ?? null;
        $currentHash = $currentToken ? hash('sha256', $currentToken) : null;
        
        if ($security->revokeOtherSessions($userId, $currentHash)) {
            echo json_encode(['status' => 'success', 'message' => 'Todas as outras sessões foram revogadas']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Erro ao revogar sessões']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Ação inválida']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'error', 'message' => 'Método não permitido']);
?>