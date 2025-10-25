<?php
class Security {
    private $pdo;
    private static $CSRF_EXPIRY = 3600; // 1 hour
    private static $TOKEN_EXPIRY = 2592000; // 30 days
    private static $EMAIL_VERIFY_EXPIRY = 86400; // 24 hours

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // Password strength validation
    public function validatePassword($password) {
        $errors = [];
        if (strlen($password) < 8) {
            $errors[] = "A senha deve ter pelo menos 8 caracteres";
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = "A senha deve conter pelo menos uma letra maiúscula";
        }
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = "A senha deve conter pelo menos uma letra minúscula";
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = "A senha deve conter pelo menos um número";
        }
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = "A senha deve conter pelo menos um caractere especial";
        }
        return empty($errors) ? true : $errors;
    }

    // Generate and store CSRF token
    public function generateCsrfToken($userId = null) {
        $token = bin2hex(random_bytes(32));
        $hash = hash('sha256', $token);
        $expires = date('Y-m-d H:i:s', time() + self::$CSRF_EXPIRY);

        $stmt = $this->pdo->prepare("INSERT INTO csrf_tokens (token_hash, user_id, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$hash, $userId, $expires]);

        return $token;
    }

    // Validate CSRF token
    public function validateCsrfToken($token) {
        if (empty($token)) return false;

        $hash = hash('sha256', $token);
        $stmt = $this->pdo->prepare("SELECT id FROM csrf_tokens WHERE token_hash = ? AND expires_at > NOW()");
        $stmt->execute([$hash]);
        
        if ($stmt->fetch()) {
            // Delete used token
            $stmt = $this->pdo->prepare("DELETE FROM csrf_tokens WHERE token_hash = ?");
            $stmt->execute([$hash]);
            return true;
        }
        return false;
    }

    // Generate remember token for device
    public function createRememberToken($userId, $deviceInfo = null) {
        $token = bin2hex(random_bytes(32));
        $hash = hash('sha256', $token);
        $expires = date('Y-m-d H:i:s', time() + self::$TOKEN_EXPIRY);

        $stmt = $this->pdo->prepare("INSERT INTO user_tokens (user_id, token_hash, device_info, expires_at) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $hash, $deviceInfo, $expires]);

        return $token;
    }

    // Validate and rotate remember token
    public function validateAndRotateToken($token, $deviceInfo = null) {
        if (empty($token)) return false;

        $hash = hash('sha256', $token);
        $stmt = $this->pdo->prepare("
            SELECT ut.user_id, u.name, u.email 
            FROM user_tokens ut 
            JOIN users u ON ut.user_id = u.id 
            WHERE ut.token_hash = ? AND ut.expires_at > NOW()
        ");
        $stmt->execute([$hash]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            // Update last used
            $stmt = $this->pdo->prepare("UPDATE user_tokens SET last_used_at = NOW() WHERE token_hash = ?");
            $stmt->execute([$hash]);

            // Rotate token
            $newToken = $this->createRememberToken($result['user_id'], $deviceInfo);
            
            // Delete old token
            $stmt = $this->pdo->prepare("DELETE FROM user_tokens WHERE token_hash = ?");
            $stmt->execute([$hash]);

            return [
                'token' => $newToken,
                'user' => $result
            ];
        }
        return false;
    }

    // Generate email verification token
    public function generateEmailVerifyToken($userId) {
        $token = bin2hex(random_bytes(16));
        $expires = date('Y-m-d H:i:s', time() + self::$EMAIL_VERIFY_EXPIRY);

        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET email_verify_token = ?, email_verify_expires = ? 
            WHERE id = ?
        ");
        $stmt->execute([$token, $expires, $userId]);

        return $token;
    }

    // Send verification email
    public function sendVerificationEmail($email, $name, $token) {
        $to = $email;
        $subject = "Confirme seu email";
        $verifyUrl = "http://{$_SERVER['HTTP_HOST']}/login/verify_email.php?token=" . urlencode($token);
        
        $message = "
        <html>
        <head>
            <title>Confirme seu email</title>
        </head>
        <body>
            <h2>Olá {$name},</h2>
            <p>Obrigado por se cadastrar! Por favor, confirme seu email clicando no link abaixo:</p>
            <p><a href='{$verifyUrl}'>{$verifyUrl}</a></p>
            <p>Este link expira em 24 horas.</p>
            <p>Se você não se cadastrou em nosso site, por favor ignore este email.</p>
        </body>
        </html>
        ";

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=utf-8\r\n";
        $headers .= "From: noreply@seusite.com\r\n";

        return mail($to, $subject, $message, $headers);
    }

    // Verify email token
    public function verifyEmail($token) {
        $stmt = $this->pdo->prepare("
            SELECT id 
            FROM users 
            WHERE email_verify_token = ? 
            AND email_verify_expires > NOW() 
            AND email_verified = FALSE
        ");
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if ($user) {
            $stmt = $this->pdo->prepare("
                UPDATE users 
                SET email_verified = TRUE, 
                    email_verify_token = NULL, 
                    email_verify_expires = NULL 
                WHERE id = ?
            ");
            return $stmt->execute([$user['id']]);
        }
        return false;
    }

    // Clean up expired tokens
    public function cleanupExpiredTokens() {
        $this->pdo->exec("DELETE FROM user_tokens WHERE expires_at <= NOW()");
        $this->pdo->exec("DELETE FROM csrf_tokens WHERE expires_at <= NOW()");
    }

    // Get active sessions for user
    public function getUserSessions($userId) {
        $stmt = $this->pdo->prepare("
            SELECT id, device_info, last_used_at, created_at 
            FROM user_tokens 
            WHERE user_id = ? AND expires_at > NOW() 
            ORDER BY last_used_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Revoke specific session
    public function revokeSession($tokenId, $userId) {
        $stmt = $this->pdo->prepare("DELETE FROM user_tokens WHERE id = ? AND user_id = ?");
        return $stmt->execute([$tokenId, $userId]);
    }

    // Revoke all sessions except current
    public function revokeOtherSessions($userId, $currentTokenHash) {
        $stmt = $this->pdo->prepare("
            DELETE FROM user_tokens 
            WHERE user_id = ? AND token_hash != ?
        ");
        return $stmt->execute([$userId, $currentTokenHash]);
    }
}
?>