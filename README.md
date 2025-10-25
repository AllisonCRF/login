# Sistema de Login Seguro

## Novas Funcionalidades Implementadas

### 1. Segurança Aprimorada
- Rotação de tokens: tokens são renovados a cada uso
- Multi-device: suporte para múltiplos dispositivos logados
- CSRF Protection: tokens CSRF para todas as requisições
- Validação de força de senha
- Verificação de email
- Sessões gerenciáveis

### 2. Banco de Dados
Três tabelas principais:
```sql
users
- id, name, email, password
- email_verified, email_verify_token, email_verify_expires
- created_at, updated_at

user_tokens
- id, user_id, token_hash
- device_info, last_used_at
- expires_at, created_at

csrf_tokens
- id, token_hash, user_id
- expires_at, created_at
```

### 3. Endpoints da API

#### Login (`/backend/login.php`)
```javascript
POST /backend/login.php
Headers: {
    'Content-Type': 'application/json',
    'X-CSRF-Token': 'token'
}
Body: {
    "email": "user@email.com",
    "password": "senha123",
    "remember": true
}
```

#### Registro (`/backend/register.php`)
```javascript
POST /backend/register.php
Headers: {
    'Content-Type': 'application/json',
    'X-CSRF-Token': 'token'
}
Body: {
    "name": "Nome Completo",
    "email": "user@email.com",
    "password": "Senha@123",
    "remember": true
}
```

#### Verificar Sessão (`/backend/session.php`)
```javascript
GET /backend/session.php
Response: {
    "status": "success",
    "user": {
        "id": 1,
        "name": "Nome",
        "email": "email@example.com",
        "email_verified": true
    }
}
```

#### Gerenciar Sessões (`/backend/sessions.php`)
```javascript
GET /backend/sessions.php
Response: {
    "status": "success",
    "sessions": [
        {
            "id": 1,
            "device_info": "Chrome Windows",
            "last_used_at": "2025-10-24 15:30:00"
        }
    ]
}

POST /backend/sessions.php
Body: {
    "action": "revoke",
    "session_id": 1
}
// ou
Body: {
    "action": "revoke_all"
}
```

### 4. Requisitos de Senha
- Mínimo 8 caracteres
- Pelo menos uma letra maiúscula
- Pelo menos uma letra minúscula
- Pelo menos um número
- Pelo menos um caractere especial

### 5. Cookies e Tokens
- remember_me: cookie HTTPOnly para login persistente
- CSRF tokens: incluídos em todas as requisições POST
- Tokens são rotacionados a cada uso
- Expiração configurável (padrão: 30 dias para remember_me, 1 hora para CSRF)

### 6. Como Executar

1. Configure o servidor web (Apache/XAMPP)
2. Import o schema:
```bash
mysql -u root -p < backend/database.sql
```

3. Configure o email em `backend/config.php`:
```php
// Configurações de Email
define('SMTP_HOST', 'seu.smtp.com');
define('SMTP_USER', 'seu@email.com');
define('SMTP_PASS', 'senha');
define('SMTP_PORT', 587);
```

4. Acesse via navegador:
```
http://localhost/login/
```

### 7. Segurança
- Todas as senhas são hasheadas com `password_hash()`
- Tokens são gerados com `random_bytes()`
- Cookies são HTTPOnly e Secure (em HTTPS)
- Proteção CSRF em todas as requisições POST
- Rotação de tokens após cada uso
- Verificação de email obrigatória
- Rate limiting em tentativas de login
- XSS Protection via Content Security Policy
- SQL Injection Protection via PDO