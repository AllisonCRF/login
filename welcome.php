<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
}
if (empty($_SESSION['user'])) {
        header('Location: index.html');
        exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bem-vindo | Allison CIO</title>
    <link rel="stylesheet" href="styles.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css" />
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <div class="logo-wrapper">
                <span class="logo-initial">A</span>
                <div class="logo-text">
                    <span class="logo-name">Allison</span>
                    <span class="logo-title">Chief Information Officer</span>
                </div>
            </div>
        </div>
        <ul class="nav-links">
            <li><a href="#about">Sobre</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#experience">Experiência</a></li>
            <li><a href="#projects">Projetos</a></li>
            <li><a href="#education">Formação</a></li>
            <li><a href="#contact">Contato</a></li>
            <li><button id="logoutBtn" class="nav-logout">Sair <i class="fas fa-sign-out-alt"></i></button></li>
        </ul>
        <button id="theme-toggle">🌙</button>
    </nav>

    <header class="fade-in">
        <div class="header-content">
            <div class="header-main">
                <div class="header-title">
                    <h1 id="welcomeName">Bem-vindo, <?php echo htmlspecialchars($user['name']); ?></h1>
                    <div class="title-accent"></div>
                </div>
                <div class="header-subtitle">
                    <span class="role">Chief Information Officer</span>
                    <span class="separator">|</span>
                    <span class="experience">+10 Anos de Liderança em TI</span>
                </div>
                <div class="header-tags">
                    <span class="tag">Transformação Digital</span>
                    <span class="tag">Inovação Tecnológica</span>
                    <span class="tag">Liderança Estratégica</span>
                </div>
            </div>
            <div class="header-background">
                <div class="geometric-shapes">
                    <div class="shape shape-1"></div>
                    <div class="shape shape-2"></div>
                    <div class="shape shape-3"></div>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section id="about" class="fade-in">
            <h2>Sobre Mim</h2>
            <div class="about-container">
                <div class="about-header">
                    <div class="profile-stats">
                        <div class="stat-item">
                            <span class="stat-number">10+</span>
                            <span class="stat-label">Anos de<br>Experiência</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">50+</span>
                            <span class="stat-label">Projetos<br>Entregues</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">30+</span>
                            <span class="stat-label">Equipes<br>Lideradas</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">15+</span>
                            <span class="stat-label">Países<br>Impactados</span>
                        </div>
                    </div>
                </div>

                <div class="about-content">
                    <div class="about-text">
                        <p class="highlight-text">Líder estratégico de tecnologia especializado em transformação digital e inovação.</p>
                        <p>Como CIO na Campo Alegre Tech Solutions, lidero iniciativas de modernização tecnológica e desenvolvimento de soluções inovadoras, combinando visão estratégica com profundo conhecimento técnico.</p>
                        <div class="key-points">
                            <div class="key-point">
                                <span class="icon">🎯</span>
                                <div class="point-content">
                                    <h4>Visão Estratégica</h4>
                                    <p>Alinhamento de tecnologia com objetivos de negócio</p>
                                </div>
                            </div>
                            <div class="key-point">
                                <span class="icon">💡</span>
                                <div class="point-content">
                                    <h4>Inovação Tecnológica</h4>
                                    <p>Implementação de soluções disruptivas e escaláveis</p>
                                </div>
                            </div>
                            <div class="key-point">
                                <span class="icon">👥</span>
                                <div class="point-content">
                                    <h4>Liderança</h4>
                                    <p>Desenvolvimento de equipes de alto desempenho</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="about-focus">
                        <h3>Áreas de Foco</h3>
                        <div class="focus-tags">
                            <span>Transformação Digital</span>
                            <span>Cloud Computing</span>
                            <span>Arquitetura de Software</span>
                            <span>DevSecOps</span>
                            <span>Gestão Ágil</span>
                            <span>Inovação</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Continua com as seções originais do portfólio... -->
    
    </main>

    <footer class="fade-in">
        <p>© 2025 Allison CIO</p>
    </footer>

    <script>
        // Verifica autenticação
        // Não é necessário, pois já está validado pelo PHP
        // Logout
        document.getElementById('logoutBtn').addEventListener('click', async () => {
                try {
                        await fetch('backend/logout.php', {
                                method: 'POST',
                                credentials: 'same-origin'
                        });
                        window.location.href = 'index.html';
                } catch (e) {
                        console.error('Erro ao fazer logout:', e);
                }
        });

        // Gerencia o tema escuro
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;

        // Verifica se há preferência salva
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') {
                body.classList.add('dark-mode');
                themeToggle.textContent = '☀️';
        }

        themeToggle.addEventListener('click', () => {
                body.classList.toggle('dark-mode');
                const isDark = body.classList.contains('dark-mode');
                themeToggle.textContent = isDark ? '☀️' : '🌙';
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });

        // Scroll suave
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                        e.preventDefault();
                        document.querySelector(this.getAttribute('href')).scrollIntoView({
                                behavior: 'smooth'
                        });
                });
        });

        // Animações
        const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                        if (entry.isIntersecting) {
                                entry.target.classList.add('visible');
                        }
                });
        }, {
                threshold: 0.1
        });

        document.querySelectorAll('.fade-in').forEach(element => {
                observer.observe(element);
        });
    </script>
</body>
</html>
