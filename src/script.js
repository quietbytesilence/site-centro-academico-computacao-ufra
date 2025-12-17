// Alternar modo claro/escuro
const themeToggle = document.getElementById('theme-toggle');
const body = document.body;
const themeIcon = themeToggle.querySelector('i');

// Verificar se há preferência salva
const savedTheme = localStorage.getItem('theme') || 'light';
if (savedTheme === 'dark') {
    body.classList.add('dark-mode');
    themeIcon.classList.remove('fa-moon');
    themeIcon.classList.add('fa-sun');
}

// Alternar tema
themeToggle.addEventListener('click', () => {
    body.classList.toggle('dark-mode');
    
    if (body.classList.contains('dark-mode')) {
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
        localStorage.setItem('theme', 'dark');
    } else {
        themeIcon.classList.remove('fa-sun');
        themeIcon.classList.add('fa-moon');
        localStorage.setItem('theme', 'light');
    }
});

// Menu responsivo
const menuToggle = document.querySelector('.menu-toggle');
const navMenu = document.querySelector('.nav-menu');

menuToggle.addEventListener('click', () => {
    navMenu.classList.toggle('active');
    menuToggle.querySelector('i').classList.toggle('fa-bars');
    menuToggle.querySelector('i').classList.toggle('fa-times');
});

// Fechar menu ao clicar em um link
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
        navMenu.classList.remove('active');
        menuToggle.querySelector('i').classList.remove('fa-times');
        menuToggle.querySelector('i').classList.add('fa-bars');
    });
});

// FAQ - Abrir/fechar respostas
document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
        const faqItem = question.parentElement;
        faqItem.classList.toggle('active');
        
        // Fechar outras FAQs
        document.querySelectorAll('.faq-item').forEach(item => {
            if (item !== faqItem && item.classList.contains('active')) {
                item.classList.remove('active');
            }
        });
    });
});

// Formulário de contato
const formContato = document.getElementById('form-contato');
formContato.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Simular envio
    const nome = document.getElementById('nome').value;
    alert(`Obrigado, ${nome}! Sua mensagem foi enviada com sucesso. Entraremos em contato em breve.`);
    formContato.reset();
});

// Teste vocacional
const calcularTesteBtn = document.getElementById('calcular-teste');
const resultadoTeste = document.getElementById('resultado-teste');

calcularTesteBtn.addEventListener('click', () => {
    const perguntas = document.querySelectorAll('.teste-question');
    let pontuacao = 0;
    let respostasCompletas = true;
    
    perguntas.forEach((pergunta, index) => {
        const opcoes = pergunta.querySelectorAll('input[type="radio"]');
        let perguntaRespondida = false;
        
        opcoes.forEach(opcao => {
            if (opcao.checked) {
                perguntaRespondida = true;
                pontuacao += parseInt(opcao.value);
            }
        });
        
        if (!perguntaRespondida) {
            respostasCompletas = false;
            alert(`Por favor, responda a pergunta ${index + 1}.`);
        }
    });
    
    if (respostasCompletas) {
        resultadoTeste.style.display = 'block';
        
        if (pontuacao >= 8) {
            resultadoTeste.innerHTML = `
                <h3>Resultado: Perfil Compatível!</h3>
                <p>Sua pontuação: ${pontuacao}/9</p>
                <p>Parabéns! Seu perfil mostra uma boa combinação com a Licenciatura em Computação. Você demonstra interesse por tecnologia e educação, características essenciais para este curso.</p>
            `;
        } else if (pontuacao >= 5) {
            resultadoTeste.innerHTML = `
                <h3>Resultado: Perfil Moderadamente Compatível</h3>
                <p>Sua pontuação: ${pontuacao}/9</p>
                <p>Seu perfil apresenta algumas características compatíveis com o curso. Recomendamos que pesquise mais sobre a área e converse com profissionais para ter certeza da sua escolha.</p>
            `;
        } else {
            resultadoTeste.innerHTML = `
                <h3>Resultado: Perfil Pouco Compatível</h3>
                <p>Sua pontuação: ${pontuacao}/9</p>
                <p>Com base nas suas respostas, seu perfil parece ter mais afinidade com outras áreas. Sugerimos explorar outros cursos antes de tomar uma decisão.</p>
            `;
        }
        
        // Scroll suave para o resultado
        resultadoTeste.scrollIntoView({ behavior: 'smooth' });
    }
});

// Newsletter
const newsletterForm = document.getElementById('newsletter-form');
newsletterForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const emailInput = this.querySelector('input[type="email"]');
    alert(`Obrigado por se inscrever! Você receberá nossas novidades no e-mail: ${emailInput.value}`);
    emailInput.value = '';
});

// Scroll suave para links internos
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            window.scrollTo({
                top: targetElement.offsetTop - 80,
                behavior: 'smooth'
            });
        }
    });
});

// Ativar link ativo na navegação
window.addEventListener('scroll', () => {
    const sections = document.querySelectorAll('section[id]');
    const scrollPosition = window.scrollY + 100;
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.offsetHeight;
        const sectionId = section.getAttribute('id');
        
        if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${sectionId}`) {
                    link.classList.add('active');
                }
            });
        }
    });
});

// Funcionalidades específicas para a página de documentações

// Verificar se estamos na página de documentações
if (document.getElementById('search-docs')) {
    // Pesquisa de documentos
    const searchInput = document.getElementById('search-docs');
    const searchButton = document.querySelector('.docs-search button');
    const docsRows = document.querySelectorAll('.docs-table tbody tr');
    
    function searchDocuments() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        
        docsRows.forEach(row => {
            const docName = row.querySelector('.doc-info strong').textContent.toLowerCase();
            const docDescription = row.querySelector('.doc-info p').textContent.toLowerCase();
            
            if (searchTerm === '' || docName.includes(searchTerm) || docDescription.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    searchInput.addEventListener('input', searchDocuments);
    searchButton.addEventListener('click', searchDocuments);
    
    // Filtros de categoria e tipo
    const filterCategory = document.getElementById('filter-category');
    const filterType = document.getElementById('filter-type');
    
    function filterDocuments() {
        const category = filterCategory.value;
        const type = filterType.value;
        
        docsRows.forEach(row => {
            const rowCategory = row.getAttribute('data-category');
            const rowType = row.getAttribute('data-type');
            
            const categoryMatch = category === 'all' || rowCategory === category;
            const typeMatch = type === 'all' || rowType === type;
            
            if (categoryMatch && typeMatch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    filterCategory.addEventListener('change', filterDocuments);
    filterType.addEventListener('change', filterDocuments);
    
    // Simulação de download
    document.querySelectorAll('.btn-download').forEach(button => {
        button.addEventListener('click', function() {
            const fileName = this.getAttribute('data-file');
            const docName = this.closest('tr').querySelector('.doc-info strong').textContent;
            
            // Simular download
            alert(`Iniciando download do arquivo: ${fileName}\n\n"${docName}"`);
            
            // Em um ambiente real, aqui seria feita uma requisição para o servidor
            // ou um link direto para o arquivo
        });
    });
    
    // Simulação de visualização
    document.querySelectorAll('.btn-preview').forEach(button => {
        button.addEventListener('click', function() {
            const fileName = this.getAttribute('data-file');
            const docName = this.closest('tr').querySelector('.doc-info strong').textContent;
            
            // Simular visualização
            alert(`Abrindo visualização do documento: ${fileName}\n\n"${docName}"\n\n(Em um ambiente real, isso abriria o PDF em uma nova janela ou visualizador embutido)`);
        });
    });
    
    // Navegação por categorias
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            const category = href.substring(1); // Remove o #
            
            if (category) {
                // Filtrar por categoria
                filterCategory.value = category;
                filterDocuments();
                
                // Scroll para a tabela
                document.getElementById('all-docs').scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
}