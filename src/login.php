<?php
include 'header.php';

?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilos específicos para a página de login */
        .login-page {
            min-height: calc(100vh - 160px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1rem;
            background-color: var(--bg-alt);
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            background-color: var(--bg-color);
            border-radius: 12px;
            box-shadow: var(--shadow);
            padding: 2.5rem;
            transition: var(--transition);
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            border-radius: 50%;
            color: white;
            font-size: 2rem;
        }

        .login-header h1 {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: var(--text-light);
            font-size: 0.95rem;
        }

        .login-form .form-group {
            margin-bottom: 1.5rem;
        }

        .login-form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-color);
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
        }

        .login-form input {
            width: 100%;
            padding: 0.9rem 1rem 0.9rem 3rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: var(--bg-color);
            color: var(--text-color);
            font-size: 1rem;
            transition: var(--transition);
        }

        .login-form input:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-right: 0.5rem;
        }

        .forgot-password {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .forgot-password:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }

        .btn-login {
            display: block;
            width: 100%;
            background-color: var(--secondary-color);
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-bottom: 1.5rem;
        }

        .btn-login:hover {
            background-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
            color: var(--text-light);
            font-size: 0.95rem;
        }

        .register-link a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .register-link a:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }

        /* Modo escuro */
        body.dark-mode .login-form input {
            background-color: var(--bg-alt);
            border-color: var(--border-color);
        }

        body.dark-mode .login-form input:focus {
            border-color: var(--secondary-color);
        }

        /* Responsividade */
        @media (max-width: 576px) {
            .login-container {
                padding: 2rem 1.5rem;
            }
            
            .login-header h1 {
                font-size: 1.6rem;
            }
            
            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header já existe -->
    
    <main class="login-page">
        <div class="login-container">
            <div class="login-header">
                <div class="login-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h1>Fazer Login</h1>
                <p>Acesse sua conta para continuar sua jornada acadêmica</p>
            </div>
            
            <form class="login-form" id="loginForm">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="seu.email@exemplo.com" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Senha</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Sua senha" required>
                    </div>
                </div>
                
                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Lembrar-me</label>
                    </div>
                    <a href="#" class="forgot-password" id="forgotPassword">Esqueceu a senha?</a>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Entrar
                </button>
            </form>
            
            <div class="register-link">
                <p>Não tem uma conta? <a href="cadastro.php" id="registerLink">Cadastre-se aqui</a></p>
            </div>
        </div>
    </main>
    
    <!-- Footer já existe -->
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('loginForm');
            const forgotPasswordLink = document.getElementById('forgotPassword');
            const registerLink = document.getElementById('registerLink');
            
            // Formulário de login FAZER ESSA IMPLEMENTAÇÃO COM PHP
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const email = document.getElementById('email').value.trim();
                const password = document.getElementById('password').value;
                const remember = document.getElementById('remember').checked;
                
                // Validação simples
                if (!email || !password) {
                    alert('Por favor, preencha todos os campos.');
                    return;
                }
                
                // Verificar credenciais no localStorage
                const users = JSON.parse(localStorage.getItem('users')) || [];
                const user = users.find(u => u.email === email && u.password === password);
                
                // Botão de login
                const loginBtn = loginForm.querySelector('.btn-login');
                const originalText = loginBtn.innerHTML;
                
                if (user) {
                    // Login bem-sucedido
                    loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Autenticando...';
                    loginBtn.disabled = true;
                    
                    setTimeout(() => {
                        alert(`Bem-vindo, ${user.name}! Login realizado com sucesso.`);
                        loginBtn.innerHTML = originalText;
                        loginBtn.disabled = false;
                        
                        // Em um sistema real, redirecionaria para a página principal
                        // window.location.href = 'dashboard.html';
                    }, 1500);
                } else {
                    // Credenciais inválidas
                    alert('E-mail ou senha incorretos. Tente novamente.');
                }
            });
            
            // Recuperação de senha
            forgotPasswordLink.addEventListener('click', function(e) {
                e.preventDefault();
                
                const email = document.getElementById('email').value.trim();
                let userEmail = email;
                
                if (!userEmail) {
                    userEmail = prompt('Digite seu e-mail para recuperação de senha:');
                    if (!userEmail) return;
                }
                
                // Verificar se o e-mail existe no localStorage
                const users = JSON.parse(localStorage.getItem('users')) || [];
                const user = users.find(u => u.email === userEmail);
                
                if (user) {
                    alert(`Instruções de recuperação enviadas para: ${userEmail}\n\nEm um sistema real, isso enviaria um e-mail com um link para redefinir a senha.`);
                } else {
                    alert('Este e-mail não está cadastrado no sistema.');
                }
            });
            
            // Link para cadastro

            
            // Adicionar usuário de demonstração se não existir
            function setupDemoData() {
                const users = JSON.parse(localStorage.getItem('users')) || [];
                
                if (users.length === 0) {
                    const demoUser = {
                        id: 1,
                        name: 'Estudante Demo',
                        email: 'demo@estudante.com',
                        password: '123456',
                        createdAt: new Date().toISOString()
                    };
                    
                    users.push(demoUser);
                    localStorage.setItem('users', JSON.stringify(users));
                    
                    // Preencher automaticamente com dados de demonstração
                    document.getElementById('email').value = 'demo@estudante.com';
                    document.getElementById('password').value = '123456';
                    
                    console.log('Dados de demonstração carregados. Use: demo@estudante.com / 123456');
                }
            }
            
            setupDemoData();
        });
    </script>
<?php
include 'footer.php';

?>