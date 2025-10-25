document.addEventListener('DOMContentLoaded', () => {
    // On page load, check session via backend. If authenticated, redirect to welcome.php
    (async function checkSession() {
        try {
            const res = await fetch('backend/session.php', { credentials: 'same-origin' });
            const data = await res.json();
            if (data && data.status === 'success') {
                // Already authenticated
                window.location.href = 'welcome.php';
            }
        } catch (e) {
            // ignore
        }
    })();

    // Elementos do formulário de login
    const loginForm = document.getElementById('loginForm');
    const loginContainer = document.getElementById('loginContainer');
    const registerContainer = document.getElementById('registerContainer');
    const toggleLoginPassword = document.getElementById('toggleLoginPassword');
    const loginPasswordInput = document.getElementById('loginPassword');
    const loginEmailInput = document.getElementById('loginEmail');

    // Elementos do formulário de registro
    const registerForm = document.getElementById('registerForm');
    const toggleRegisterPassword = document.getElementById('toggleRegisterPassword');
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const registerPasswordInput = document.getElementById('registerPassword');
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const registerEmailInput = document.getElementById('registerEmail');

    // Botões de alternância entre formulários
    const showRegisterButton = document.getElementById('showRegister');
    const showLoginButton = document.getElementById('showLogin');

    const formGroups = document.querySelectorAll('.form-group');

    // Add floating label effect
    formGroups.forEach(group => {
        const input = group.querySelector('input');
        if (input) {
            input.addEventListener('focus', () => {
                group.classList.add('active');
            });
            input.addEventListener('blur', () => {
                if (!input.value) {
                    group.classList.remove('active');
                }
            });
            // Check if input has value on page load
            if (input.value) {
                group.classList.add('active');
            }
        }
    });

    // Alternar entre formulários de login e registro
    showRegisterButton.addEventListener('click', (e) => {
        e.preventDefault();
        loginContainer.style.display = 'none';
        registerContainer.style.display = 'block';
        registerForm.reset();
    });

    showLoginButton.addEventListener('click', (e) => {
        e.preventDefault();
        registerContainer.style.display = 'none';
        loginContainer.style.display = 'block';
        loginForm.reset();
    });

    // Função para alternar visibilidade da senha
    const togglePasswordVisibility = (inputElement, toggleButton) => {
        const type = inputElement.getAttribute('type') === 'password' ? 'text' : 'password';
        inputElement.setAttribute('type', type);
        toggleButton.classList.toggle('fa-eye');
        toggleButton.classList.toggle('fa-eye-slash');
        toggleButton.style.transform = 'rotate(180deg)';
        setTimeout(() => {
            toggleButton.style.transform = 'rotate(0deg)';
        }, 200);
    };

    // Event listeners para toggle de senha
    toggleLoginPassword.addEventListener('click', () => 
        togglePasswordVisibility(loginPasswordInput, toggleLoginPassword));
    
    toggleRegisterPassword.addEventListener('click', () => 
        togglePasswordVisibility(registerPasswordInput, toggleRegisterPassword));
    
    toggleConfirmPassword.addEventListener('click', () => 
        togglePasswordVisibility(confirmPasswordInput, toggleConfirmPassword));

    // Form submission
    // Função para mostrar mensagens de erro/sucesso com estilo
    const showMessage = (message, type = 'error') => {
        const existingMessage = document.querySelector('.message');
        if (existingMessage) {
            existingMessage.remove();
        }

        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}`;
        messageDiv.textContent = message;
        loginForm.insertBefore(messageDiv, loginForm.firstChild);

        setTimeout(() => {
            messageDiv.classList.add('show');
        }, 10);

        setTimeout(() => {
            messageDiv.classList.remove('show');
            setTimeout(() => messageDiv.remove(), 300);
        }, 3000);
    };

    // Adicionar validação em tempo real para os campos de email (login e registro)
    const addEmailValidation = (el) => {
        if (!el) return;
        el.addEventListener('input', () => {
            if (el.value && !isValidEmail(el.value)) {
                el.parentElement.classList.add('error');
            } else {
                el.parentElement.classList.remove('error');
            }
        });
    };

    addEmailValidation(loginEmailInput);
    addEmailValidation(registerEmailInput);

    // Função para fazer requisições à API
    const makeRequest = async (url, data) => {
        try {
            const response = await fetch(url, {
                method: 'POST',
                credentials: 'same-origin', // importante para aceitar/setar cookies de sessão/remember
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });
            return await response.json();
        } catch (error) {
            throw new Error('Erro na comunicação com o servidor');
        }
    };

    // Handler do formulário de login
    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const email = loginEmailInput.value;
        const password = loginPasswordInput.value;
        const remember = document.getElementById('remember').checked;

        if (!email || !password) {
            showMessage('Por favor, preencha todos os campos.');
            return;
        }

        if (!isValidEmail(email)) {
            showMessage('Por favor, insira um email válido.');
            return;
        }

        const button = loginForm.querySelector('button');
        const originalText = button.textContent;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Entrando...';

        try {
        const response = await makeRequest('backend/login.php', { email, password, remember });
            
            if (response.status === 'success') {
                    showMessage(response.message, 'success');
                    button.innerHTML = '<i class="fas fa-check"></i> Sucesso!';
                
                    if (remember) {
                        localStorage.setItem('userEmail', email);
                    }

                        // Redirecionar para welcome.php (portfolio protegido)
                        setTimeout(() => {
                            window.location.href = 'welcome.php';
                        }, 900);
                } else {
                showMessage(response.message, 'error');
                button.disabled = false;
                button.textContent = originalText;
            }
        } catch (error) {
            showMessage('Erro ao fazer login. Tente novamente.');
            button.disabled = false;
            button.textContent = originalText;
        }
    });

    // Handler do formulário de registro
    registerForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const name = document.getElementById('registerName').value;
        const email = registerEmailInput.value;
        const password = registerPasswordInput.value;
        const confirmPassword = confirmPasswordInput.value;

        if (!name || !email || !password || !confirmPassword) {
            showMessage('Por favor, preencha todos os campos.', 'error');
            return;
        }

        if (!isValidEmail(email)) {
            showMessage('Por favor, insira um email válido.', 'error');
            return;
        }

        if (password !== confirmPassword) {
            showMessage('As senhas não coincidem.', 'error');
            return;
        }

        if (password.length < 6) {
            showMessage('A senha deve ter pelo menos 6 caracteres.', 'error');
            return;
        }

        const button = registerForm.querySelector('button');
        const originalText = button.textContent;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Criando conta...';

        try {
            const remember = document.getElementById('registerRemember')?.checked || false;
            const response = await makeRequest('backend/register.php', {
                name,
                email,
                password,
                remember
            });

            if (response.status === 'success') {
                // On successful registration the backend starts a session for the user.
                // Redirect to server-protected welcome page (no localStorage required).
                showMessage(response.message, 'success');
                button.innerHTML = '<i class="fas fa-check"></i> Conta criada!';

                setTimeout(() => {
                    window.location.href = 'welcome.php';
                }, 900);
            } else {
                showMessage(response.message, 'error');
                button.disabled = false;
                button.textContent = originalText;
            }
        } catch (error) {
            showMessage('Erro ao criar conta. Tente novamente.', 'error');
            button.disabled = false;
            button.textContent = originalText;
        }
    });
});

// Email validation helper function
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}