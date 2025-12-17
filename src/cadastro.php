<?php
include 'header.php';

?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilos específicos para a página de cadastro */
        .register-page {
            min-height: calc(100vh - 160px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1rem;
            background-color: var(--bg-alt);
        }

        .register-container {
            width: 100%;
            max-width: 500px;
            background-color: var(--bg-color);
            border-radius: 12px;
            box-shadow: var(--shadow);
            padding: 2.5rem;
            transition: var(--transition);
        }

        .register-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .register-icon {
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

        .register-header h1 {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .register-header p {
            color: var(--text-light);
            font-size: 0.95rem;
        }

        .register-form .form-group {
            margin-bottom: 1.2rem;
        }

        .register-form label {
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

        .register-form input,
        .register-form select {
            width: 100%;
            padding: 0.9rem 1rem 0.9rem 3rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: var(--bg-color);
            color: var(--text-color);
            font-size: 1rem;
            transition: var(--transition);
        }

        .register-form input:focus,
        .register-form select:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        /* Layout de duas colunas para nome e sobrenome */
        .name-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        /* Estilo para o select personalizado */
        .custom-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23777' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 12px;
            padding-right: 40px;
        }

        /* Estilo para checkbox de termos */
        .terms-container {
            display: flex;
            align-items: flex-start;
            margin: 1.5rem 0;
            padding: 1rem;
            background-color: rgba(52, 152, 219, 0.05);
            border-radius: 6px;
        }

        .terms-container input {
            margin-top: 3px;
            margin-right: 10px;
        }

        .terms-container label {
            font-size: 0.9rem;
            color: var(--text-color);
        }

        .terms-link {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .terms-link:hover {
            text-decoration: underline;
        }

        /* Botões */
        .btn-register {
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
            margin-bottom: 1rem;
        }

        .btn-register:hover {
            background-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn-back {
            display: block;
            width: 100%;
            background-color: transparent;
            color: var(--secondary-color);
            padding: 0.9rem;
            border: 2px solid var(--secondary-color);
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            text-align: center;
        }

        .btn-back:hover {
            background-color: rgba(52, 152, 219, 0.1);
        }

        /* Mensagens */
        .message {
            padding: 0.8rem 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 0.9rem;
            display: none;
        }

        .message.success {
            background-color: rgba(46, 204, 113, 0.1);
            color: #27ae60;
            border: 1px solid rgba(46, 204, 113, 0.2);
        }

        .message.error {
            background-color: rgba(231, 76, 60, 0.1);
            color: #c0392b;
            border: 1px solid rgba(231, 76, 60, 0.2);
        }

        /* Progresso do cadastro */
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: var(--border-color);
            z-index: 1;
        }

        .step {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }

        .step-number {
            width: 32px;
            height: 32px;
            background-color: var(--bg-color);
            border: 2px solid var(--border-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-weight: 600;
            color: var(--text-light);
            transition: var(--transition);
        }

        .step.active .step-number {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: white;
        }

        .step.completed .step-number {
            background-color: #2ecc71;
            border-color: #2ecc71;
            color: white;
        }

        .step-label {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        .step.active .step-label {
            color: var(--primary-color);
            font-weight: 500;
        }

        /* Modo escuro */
        body.dark-mode .register-form input,
        body.dark-mode .register-form select {
            background-color: var(--bg-alt);
            border-color: var(--border-color);
        }

        body.dark-mode .terms-container {
            background-color: rgba(52, 152, 219, 0.1);
        }

        /* Responsividade */
        @media (max-width: 576px) {
            .register-container {
                padding: 2rem 1.5rem;
            }
            
            .register-header h1 {
                font-size: 1.6rem;
            }
            
            .name-fields {
                grid-template-columns: 1fr;
                gap: 1.2rem;
            }
            
            .progress-steps {
                flex-direction: column;
                gap: 1.5rem;
                align-items: flex-start;
            }
            
            .progress-steps::before {
                display: none;
            }
            
            .step {
                display: flex;
                align-items: center;
                gap: 1rem;
            }
            
            .step-label {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header já existe -->
    
    <main class="register-page">
        <div class="register-container">
            <div class="register-header">
                <div class="register-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h1>Criar Nova Conta</h1>
                <p>Preencha os dados abaixo para criar sua conta gratuita</p>
            </div>

            <!-- Indicador de progresso (opcional) -->
            <div class="progress-steps">
                <div class="step active">
                    <div class="step-number">1</div>
                    <div class="step-label">Dados Pessoais</div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-label">Segurança</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-label">Confirmação</div>
                </div>
            </div>

            <!-- Mensagem de feedback -->
            <div id="registerMessage" class="message"></div>

            <form class="register-form" id="registerForm">
                <div class="name-fields">
                    <div class="form-group">
                        <label for="firstName">Nome</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="firstName" name="firstName" placeholder="Seu nome" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="lastName">Sobrenome</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="lastName" name="lastName" placeholder="Seu sobrenome" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="seu.email@exemplo.com" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="userType">Tipo de Usuário</label>
                    <div class="input-with-icon">
                        <i class="fas fa-graduation-cap"></i>
                        <select id="userType" name="userType" class="custom-select" required>
                            <option value="" disabled selected>Selecione seu perfil</option>
                            <option value="student">Estudante</option>
                            <option value="teacher">Professor</option>
                            <option value="researcher">Pesquisador</option>
                            <option value="other">Outro</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Senha</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Mínimo 6 caracteres" minlength="6" required>
                    </div>
                    <small style="color: var(--text-light); font-size: 0.85rem; margin-top: 0.3rem; display: block;">
                        A senha deve ter pelo menos 6 caracteres
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="confirmPassword">Confirmar Senha</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Digite a senha novamente" minlength="6" required>
                    </div>
                </div>
                
                <div class="terms-container">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">
                        Eu concordo com os <a href="#" class="terms-link">Termos de Uso</a> e 
                        <a href="#" class="terms-link">Política de Privacidade</a> do sistema. 
                        Confirmo que li e aceito todas as condições.
                    </label>
                </div>
                
                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus"></i> Criar Conta
                </button>
                
                <a href="login.php" class="btn-back" id="backToLogin">
                    <i class="fas fa-arrow-left"></i> Voltar para Login
                </a>
            </form>
        </div>
    </main>
    
    <!-- Footer já existe -->
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const registerForm = document.getElementById('registerForm');
            const registerMessage = document.getElementById('registerMessage');
            const backToLoginBtn = document.getElementById('backToLogin');
            const progressSteps = document.querySelectorAll('.step');
            const termsLink = document.querySelector('.terms-link');
            
            // Formulário de cadastro
            registerForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Obter valores dos campos
                const firstName = document.getElementById('firstName').value.trim();
                const lastName = document.getElementById('lastName').value.trim();
                const email = document.getElementById('email').value.trim();
                const userType = document.getElementById('userType').value;
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('confirmPassword').value;
                const terms = document.getElementById('terms').checked;
                
                // Validações
                if (!firstName || !lastName || !email || !userType || !password || !confirmPassword) {
                    showMessage('Por favor, preencha todos os campos.', 'error');
                    return;
                }
                
                if (!terms) {
                    showMessage('Você deve aceitar os Termos de Uso e Política de Privacidade.', 'error');
                    return;
                }
                
                if (password.length < 6) {
                    showMessage('A senha deve ter pelo menos 6 caracteres.', 'error');
                    return;
                }
                
                if (password !== confirmPassword) {
                    showMessage('As senhas não coincidem. Tente novamente.', 'error');
                    return;
                }
                
                // Validar formato do email
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    showMessage('Por favor, insira um endereço de e-mail válido.', 'error');
                    return;
                }
                
                // Verificar se o email já está cadastrado
                const users = JSON.parse(localStorage.getItem('users')) || [];
                const existingUser = users.find(u => u.email === email);
                
                if (existingUser) {
                    showMessage('Este e-mail já está cadastrado. Tente fazer login.', 'error');
                    return;
                }
                
                // Criar novo usuário
                const newUser = {
                    id: Date.now(),
                    firstName: firstName,
                    lastName: lastName,
                    fullName: `${firstName} ${lastName}`,
                    email: email,
                    userType: userType,
                    password: password,
                    createdAt: new Date().toISOString(),
                    status: 'active'
                };
                
                // Botão de registro
                const registerBtn = registerForm.querySelector('.btn-register');
                const originalText = registerBtn.innerHTML;
                
                // Simular processamento
                registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Criando conta...';
                registerBtn.disabled = true;
                
                // Simular atraso de processamento
                setTimeout(() => {
                    // Salvar usuário no localStorage
                    users.push(newUser);
                    localStorage.setItem('users', JSON.stringify(users));
                    
                    // Atualizar indicador de progresso
                    progressSteps.forEach(step => {
                        step.classList.remove('active');
                        step.classList.add('completed');
                    });
                    
                    // Sucesso
                    showMessage(`Conta criada com sucesso! Bem-vindo(a), ${firstName}!`, 'success');
                    
                    // Resetar botão
                    registerBtn.innerHTML = originalText;
                    registerBtn.disabled = false;
                    
                    // Redirecionar após 3 segundos
                    setTimeout(() => {
                        alert('Conta criada com sucesso! Redirecionando para a página de login...');
                        window.location.href = 'login.php';
                        //window.history.back(); // Volta para página anterior (login)
                    }, 2000);
                    
                }, 1500);
            });
            
            // Função para mostrar mensagens
            function showMessage(text, type) {
                registerMessage.textContent = text;
                registerMessage.className = `message ${type}`;
                registerMessage.style.display = 'block';
                
                // Rolagem suave para a mensagem
                registerMessage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                
                // Auto-esconder mensagens de sucesso após 5 segundos
                if (type === 'success') {
                    setTimeout(() => {
                        registerMessage.style.display = 'none';
                    }, 5000);
                }
            }
            
            // Botão voltar para login
            backToLoginBtn.addEventListener('click', function(e) {
                e.preventDefault();
                // Em um sistema real: window.location.href = 'login.html';
                window.history.back();
            });
            
            // Link para termos (simulação)
            termsLink.addEventListener('click', function(e) {
                e.preventDefault();
                alert('Abrindo Termos de Uso...\n\nEm um sistema real, isso abriria uma página ou modal com os termos.');
            });
            
            // Validação em tempo real da senha
            document.getElementById('confirmPassword').addEventListener('input', function() {
                const password = document.getElementById('password').value;
                const confirmPassword = this.value;
                
                if (confirmPassword && password !== confirmPassword) {
                    this.style.borderColor = 'var(--accent-color)';
                } else if (confirmPassword) {
                    this.style.borderColor = 'var(--secondary-color)';
                } else {
                    this.style.borderColor = 'var(--border-color)';
                }
            });
            
            // Atualizar indicador de progresso ao preencher campos
            const formInputs = registerForm.querySelectorAll('input, select');
            formInputs.forEach(input => {
                input.addEventListener('input', updateProgress);
                input.addEventListener('change', updateProgress);
            });
            
            function updateProgress() {
                const totalFields = formInputs.length;
                let filledFields = 0;
                
                formInputs.forEach(input => {
                    if (input.type === 'checkbox') {
                        if (input.checked) filledFields++;
                    } else if (input.value.trim() !== '') {
                        filledFields++;
                    }
                });
                
                // Atualizar visual do progresso
                const progress = Math.min(Math.floor((filledFields / totalFields) * 3), 3);
                
                progressSteps.forEach((step, index) => {
                    step.classList.remove('active', 'completed');
                    if (index < progress) {
                        step.classList.add('completed');
                    }
                    if (index === progress) {
                        step.classList.add('active');
                    }
                });
            }
            
            // Inicializar progresso
            updateProgress();
        });
    </script>
<?php
include 'footer.php';

?>