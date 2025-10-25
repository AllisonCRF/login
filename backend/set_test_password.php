<?php
require_once 'config.php';

try {
    $hash = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = 1");
    $stmt->execute([$hash]);
    echo "OK: password updated\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>