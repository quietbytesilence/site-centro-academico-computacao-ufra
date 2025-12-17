<?php
include 'header.php';

?>
<main>
    <!-- Cabeçalho da Página FAQ -->
    <section id="faq-hero" class="section">
        <div class="container">
            <div class="faq-hero-content">
                <h1><i class="fas fa-question-circle"></i> Perguntas Frequentes</h1>
                <p class="hero-subtitle">Tire suas dúvidas sobre o curso de Licenciatura em Computação da UFRA</p>
                <p class="hero-text">Encontre respostas para as perguntas mais comuns sobre ingresso, curso, estrutura, carreira e muito mais.</p>
            </div>
        </div>
    </section>

    <!-- Barra de Pesquisa de FAQs -->
    <section id="faq-search" class="section section-alt">
        <div class="container">
            <div class="search-container">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="faq-search-input" placeholder="Digite sua dúvida aqui...">
                    <button id="faq-search-btn">Buscar</button>
                </div>
                <p class="search-tip"><i class="fas fa-lightbulb"></i> Dica: Use palavras-chave como "ingresso", "estágio", "matrícula", "bolsa"</p>
            </div>
        </div>
    </section>

    <!-- Conteúdo Principal das FAQs -->
    <section id="faq-content" class="section">
        <div class="container">
            <!-- Categorias de FAQ -->
            <div class="faq-categories">
                <h2 class="section-title">Categorias</h2>
                <div class="categories-grid">
                    <button class="category-btn active" data-category="all">
                        <i class="fas fa-th-large"></i>
                        <span>Todas as Perguntas</span>
                    </button>
                    <button class="category-btn" data-category="ingresso">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Processo Seletivo</span>
                    </button>
                    <button class="category-btn" data-category="curso">
                        <i class="fas fa-graduation-cap"></i>
                        <span>Estrutura do Curso</span>
                    </button>
                    <button class="category-btn" data-category="carreira">
                        <i class="fas fa-briefcase"></i>
                        <span>Carreira e Mercado</span>
                    </button>
                    <button class="category-btn" data-category="infraestrutura">
                        <i class="fas fa-university"></i>
                        <span>Infraestrutura</span>
                    </button>
                    <button class="category-btn" data-category="estudantil">
                        <i class="fas fa-users"></i>
                        <span>Vida Estudantil</span>
                    </button>
                </div>
            </div>

            <!-- Lista de FAQs -->
            <div class="faq-list-container">
                <!-- Categoria: Processo Seletivo -->
                <div class="faq-category-section" id="categoria-ingresso">
                    <h3 class="faq-category-title">
                        <i class="fas fa-sign-in-alt"></i>
                        Processo Seletivo e Ingresso
                    </h3>
                    
                    <div class="faq-item" data-category="ingresso">
                        <div class="faq-question">
                            <h4>Como ingresso no curso de Licenciatura em Computação da UFRA?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>O ingresso principal ocorre via <strong>SISU (Sistema de Seleção Unificada)</strong>, utilizando a nota do ENEM. A UFRA também cumpre rigorosamente a Lei de Cotas, garantindo acesso democratizado a estudantes de escolas públicas, autodeclarados pretos, pardos, indígenas e pessoas com deficiência.</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="ingresso">
                        <div class="faq-question">
                            <h4>Qual a nota de corte para o curso?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>As notas de corte variam conforme o campus e turno. Historicamente, as notas para Licenciatura em Computação na UFRA (ampla concorrência) oscilam entre <strong>720 e 750 pontos</strong> no SISU. O campus de Belém tende a ser mais concorrido que o de Capitão Poço.</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="ingresso">
                        <div class="faq-question">
                            <h4>O curso é oferecido em quais campi?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>O curso é oferecido em dois campi: <strong>Belém (ICIBE)</strong> e <strong>Capitão Poço</strong>. A oferta em Capitão Poço reflete a política de interiorização da universidade, levando formação de alta complexidade para regiões historicamente desassistidas de ensino superior tecnológico.</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="ingresso">
                        <div class="faq-question">
                            <h4>Existe vestibular específico ou outras formas de ingresso?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Atualmente, o principal meio de ingresso é através do SISU/ENEM. A UFRA pode oferecer outras formas de ingresso em situações específicas, conforme edital. Recomenda-se acompanhar o site oficial da universidade para informações atualizadas.</p>
                        </div>
                    </div>
                </div>

                <!-- Categoria: Estrutura do Curso -->
                <div class="faq-category-section" id="categoria-curso">
                    <h3 class="faq-category-title">
                        <i class="fas fa-graduation-cap"></i>
                        Estrutura do Curso
                    </h3>

                    <div class="faq-item" data-category="curso">
                        <div class="faq-question">
                            <h4>Qual a duração do curso e carga horária total?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>O curso tem duração de <strong>4 anos (8 semestres)</strong> na modalidade presencial, com uma carga horária total de <strong>3.490 horas</strong>. Esta carga horária robusta é necessária para cobrir tanto a formação técnica em computação quanto a formação pedagógica exigida para a licenciatura.</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="curso">
                        <div class="faq-question">
                            <h4>Qual a diferença entre Licenciatura e Bacharelado em Computação?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>A <strong>Licenciatura</strong> forma professores para atuar na educação básica e profissional, com foco na docência. O curso da UFRA tem 70% do conteúdo em computação (equiparado tecnicamente a bacharelados) e 30% em formação pedagógica. O <strong>Bacharelado</strong> forma profissionais para o mercado de tecnologia sem o componente docente.</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="curso">
                        <div class="faq-question">
                            <h4>Como é a estrutura curricular? Quais as principais disciplinas?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>A estrutura curricular está dividida em três ciclos:</p>
                            <ol>
                                <li><strong>Ciclo Básico (1º-2º semestres):</strong> Fundamentação matemática, lógica e bases da educação</li>
                                <li><strong>Ciclo Profissional (3º-6º semestres):</strong> Disciplinas técnicas (programação, redes, banco de dados) + didática específica</li>
                                <li><strong>Ciclo de Sedimentação (7º-8º semestres):</strong> Estágios intensivos, TCC e tecnologias educacionais avançadas</li>
                            </ol>
                            <p>Principais disciplinas: Programação Orientada a Objetos, Estrutura de Dados, Redes de Computadores, Banco de Dados, Didática para Computação, LIBRAS, Tecnologias Educacionais.</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="curso">
                        <div class="faq-question">
                            <h4>O curso possui estágio obrigatório? Como funciona?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Sim, o curso possui <strong>400 horas de Estágio Supervisionado Obrigatório (ESO)</strong>, distribuídas do 5º ao 8º semestre. Nos primeiros estágios (ESO I e II), o foco é na observação e gestão de espaços tecnológicos. Nos estágios finais (ESO III e IV), o licenciando assume a regência de classe, planejando e executando aulas sob supervisão.</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="curso">
                        <div class="faq-question">
                            <h4>É necessário fazer TCC (Trabalho de Conclusão de Curso)?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Sim, o curso exige Trabalho de Conclusão de Curso (TCC), desenvolvido nos 7º e 8º semestres. O TCC pode ser uma pesquisa científica, desenvolvimento de uma solução tecnológica educacional ou outro projeto relacionado à interseção entre computação e educação.</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="curso">
                        <div class="faq-question">
                            <h4>O curso prepara para atuar com inclusão e acessibilidade?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Sim! O currículo inclui disciplinas como <strong>LIBRAS (4º semestre)</strong> e <strong>Educação Inclusiva (6º semestre)</strong>, demonstrando o compromisso ético e legal da UFRA com a acessibilidade. O docente é preparado para incluir alunos com deficiência através de tecnologias assistivas.</p>
                        </div>
                    </div>
                </div>

                <!-- Categoria: Carreira e Mercado -->
                <div class="faq-category-section" id="categoria-carreira">
                    <h3 class="faq-category-title">
                        <i class="fas fa-briefcase"></i>
                        Carreira e Mercado de Trabalho
                    </h3>

                    <div class="faq-item" data-category="carreira">
                        <div class="faq-question">
                            <h4>Onde posso trabalhar após me formar?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>O licenciado em Computação da UFRA possui versatilidade para atuar em:</p>
                            <ul>
                                <li><strong>Docência:</strong> Professor de computação/informática na educação básica (BNCC tornou obrigatório o pensamento computacional)</li>
                                <li><strong>Mercado de TI:</strong> Desenvolvedor, analista de sistemas, gestor de TI (a formação técnica sólida permite essa atuação)</li>
                                <li><strong>Empreendedorismo educacional:</strong> Escolas de robótica, consultoria em tecnologia educacional, startups EdTech</li>
                                <li><strong>Setor público:</strong> Concursos para professor da rede estadual e municipal</li>
                            </ul>
                        </div>
                    </div>

                    <div class="faq-item" data-category="carreira">
                        <div class="faq-question">
                            <h4>Existe demanda por professores de computação?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Sim, há <strong>demanda reprimida e em expansão</strong>. A Base Nacional Comum Curricular (BNCC) tornou obrigatória a inclusão de cultura digital e pensamento computacional na educação básica. Como a UFRA é uma das poucas instituições a ofertar esta licenciatura específica na região, seus egressos são disputados em concursos e processos seletivos.</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="carreira">
                        <div class="faq-question">
                            <h4>Posso trabalhar como desenvolvedor de software mesmo sendo licenciado?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Sim! A formação técnica do curso é robusta (70% do conteúdo é em computação), permitindo atuação como desenvolvedor (Front-end, Back-end, Full Stack), analista de sistemas, entre outras funções no mercado de TI. A formação pedagógica é vista como um diferencial de soft skill (comunicação, didática, empatia).</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="carreira">
                        <div class="faq-question">
                            <h4>Qual o salário de um professor de computação na rede pública?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Os salários para professores da rede estadual do Pará são atrativos. Tabelas de 2024/2025 indicam vencimentos iniciais competitivos, com valores superiores a R$ 5.000,00 para carga completa (somando gratificações). Há também a estabilidade do serviço público e plano de carreira.</p>
                        </div>
                    </div>
                </div>

                <!-- Categoria: Infraestrutura -->
                <div class="faq-category-section" id="categoria-infraestrutura">
                    <h3 class="faq-category-title">
                        <i class="fas fa-university"></i>
                        Infraestrutura e Recursos
                    </h3>

                    <div class="faq-item" data-category="infraestrutura">
                        <div class="faq-question">
                            <h4>Quais laboratórios estão disponíveis para os estudantes?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>A UFRA oferece diversos laboratórios especializados:</p>
                            <ul>
                                <li><strong>Campus Belém (ICIBE):</strong> Laboratórios de informática equipados para programação, redes e manutenção</li>
                                <li><strong>Campus Capitão Poço:</strong> Laboratório de Computação Criativa (LCC), focado em tecnologias educacionais e IA</li>
                                <li><strong>Outros:</strong> LabTeC (Tecnologias Computacionais) e NPCA (Pesquisas em Computação Aplicada)</li>
                            </ul>
                        </div>
                    </div>

                    <div class="faq-item" data-category="infraestrutura">
                        <div class="faq-question">
                            <h4>A universidade oferece acesso a ferramentas de tecnologia?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Sim. A UFRA utiliza o <strong>SIGAA (Sistema Integrado de Gestão de Atividades Acadêmicas)</strong> e tem parceria com o <strong>Google Workspace for Education</strong>, fornecendo acesso ilimitado a ferramentas de nuvem (Drive, Meet, Classroom), fundamentais para a formação de um profissional que atuará na educação do século XXI.</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="infraestrutura">
                        <div class="faq-question">
                            <h4>Como é a infraestrutura no campus de Capitão Poço?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>O campus de Capitão Poço possui infraestrutura adequada, incluindo laboratórios específicos como o LCC (Laboratório de Computação Criativa). Isso garante que o aluno do interior tenha acesso a equipamentos e softwares de qualidade, reduzindo a assimetria regional.</p>
                        </div>
                    </div>
                </div>

                <!-- Categoria: Vida Estudantil -->
                <div class="faq-category-section" id="categoria-estudantil">
                    <h3 class="faq-category-title">
                        <i class="fas fa-users"></i>
                        Vida Estudantil e Apoio
                    </h3>

                    <div class="faq-item" data-category="estudantil">
                        <div class="faq-question">
                            <h4>A UFRA oferece programas de bolsa?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Sim, a UFRA oferece diversos programas:</p>
                            <ul>
                                <li><strong>PIBID (Programa Institucional de Bolsas de Iniciação à Docência):</strong> Para alunos da primeira metade do curso, com inserção no cotidiano escolar</li>
                                <li><strong>Residência Pedagógica:</strong> Para alunos concluintes, com atuação mais autônoma em escolas</li>
                                <li><strong>Assistência Estudantil:</strong> Auxílios para alimentação, transporte e moradia para estudantes em vulnerabilidade socioeconômica</li>
                            </ul>
                        </div>
                    </div>

                    <div class="faq-item" data-category="estudantil">
                        <div class="faq-question">
                            <h4>Existe apoio para estudantes com dificuldades financeiras?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Sim. A UFRA possui políticas de auxílio (alimentação, transporte, moradia) para estudantes em vulnerabilidade socioeconômica, geridas pela Pró-Reitoria de Assuntos Estudantis. Há também restaurantes universitários com preços subsidiados.</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="estudantil">
                        <div class="faq-question">
                            <h4>Há representação estudantil no curso?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Sim. O curso possui <strong>Centros Acadêmicos ativos</strong> que organizam semanas de calouros, eventos de tecnologia e fazem a ponte entre os estudantes e a coordenação do curso.</p>
                        </div>
                    </div>

                    <div class="faq-item" data-category="estudantil">
                        <div class="faq-question">
                            <h4>O curso possui projetos de extensão ou pesquisa?</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Sim! A pesquisa na UFRA é integrada ao ensino. Os laboratórios funcionam como espaços de "mão na massa", com projetos em áreas como Inteligência Artificial, Tecnologias Educacionais, Computação Criativa e Bioinformática. Os alunos podem participar desde o início da graduação.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ Não Encontrada -->
                <div id="faq-not-found" class="faq-not-found">
                    <i class="fas fa-search"></i>
                    <h3>Nenhuma pergunta encontrada</h3>
                    <p>Tente buscar com outras palavras-chave ou entre em contato conosco para tirar sua dúvida.</p>
                    <a href="#contato" class="btn btn-secundario">
                        <i class="fas fa-envelope"></i> Entrar em Contato
                    </a>
                </div>
            </div>

            <!-- Ainda com dúvidas? -->
            <div class="faq-contact-cta">
                <div class="cta-content">
                    <h3><i class="fas fa-headset"></i> Ainda tem dúvidas?</h3>
                    <p>Entre em contato com a presidência do curso ou visite a secretaria acadêmica.</p>
                    <div class="cta-buttons">
                        <a href="#contato" class="btn btn-primario">
                            <i class="fas fa-envelope"></i> Fale Conosco
                        </a>
                        <a href="documentacoes.php" class="btn btn-secundario">
                            <i class="fas fa-file-alt"></i> Ver Documentações
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<script>
	// FAQ Filter and Search Script - Corrigido
document.addEventListener('DOMContentLoaded', function() {
    // Elementos DOM
    const faqItems = document.querySelectorAll('.faq-item');
    const searchInput = document.getElementById('faq-search-input');
    const searchBtn = document.getElementById('faq-search-btn');
    const categoryBtns = document.querySelectorAll('.category-btn');
    const faqNotFound = document.getElementById('faq-not-found');
    const faqCategorySections = document.querySelectorAll('.faq-category-section');
    
    // Estado atual
    let currentCategory = 'all';
    let currentSearchTerm = '';
    
    // Inicializar eventos de FAQ - Versão corrigida
    function initFAQEvents() {
        // Abrir/fechar FAQ ao clicar
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            
            // Remover event listeners anteriores (evitar duplicação)
            const newQuestion = question.cloneNode(true);
            question.parentNode.replaceChild(newQuestion, question);
            
            // Adicionar novo event listener
            newQuestion.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                toggleFAQ(item);
            });
        });
    }
    
    // Alternar estado de uma FAQ - Versão corrigida
    function toggleFAQ(faqItem) {
        const isActive = faqItem.classList.contains('active');
        
        // Alternar FAQ atual
        faqItem.classList.toggle('active');
        
        // Fechar outras FAQs apenas se configurado para single open
        // Se quiser que apenas uma fique aberta, descomente:
        /*
        if (!isActive) {
            faqItems.forEach(otherItem => {
                if (otherItem !== faqItem && otherItem.classList.contains('active')) {
                    otherItem.classList.remove('active');
                }
            });
        }
        */
        
        // Animação suave de rolagem apenas ao abrir
        if (!isActive && faqItem.classList.contains('active')) {
            setTimeout(() => {
                faqItem.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }, 100);
        }
    }
    
    // Filtrar FAQs por categoria
    function filterByCategory(category) {
        currentCategory = category;
        
        // Atualizar botões ativos
        categoryBtns.forEach(btn => {
            btn.classList.toggle('active', btn.dataset.category === category);
        });
        
        // Aplicar filtros
        applyFilters();
    }
    
    // Buscar FAQs por termo
    function searchFAQs(term) {
        currentSearchTerm = term.toLowerCase().trim();
        applyFilters();
    }
    
    // Aplicar todos os filtros (categoria + busca)
    function applyFilters() {
        let visibleCount = 0;
        
        // Resetar display de todas as FAQs
        faqItems.forEach(item => {
            item.style.display = 'none';
        });
        
        // Resetar display de categorias
        faqCategorySections.forEach(section => {
            section.style.display = 'none';
        });
        
        // Aplicar filtros
        faqItems.forEach(item => {
            const itemCategory = item.dataset.category;
            const question = item.querySelector('.faq-question h4').textContent.toLowerCase();
            const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
            
            // Verificar categoria
            const categoryMatch = currentCategory === 'all' || currentCategory === itemCategory;
            
            // Verificar busca
            const searchMatch = currentSearchTerm === '' || 
                               question.includes(currentSearchTerm) || 
                               answer.includes(currentSearchTerm);
            
            // Se passar em ambos os filtros
            if (categoryMatch && searchMatch) {
                item.style.display = '';
                visibleCount++;
                
                // Mostrar seção da categoria
                const parentSection = item.closest('.faq-category-section');
                if (parentSection) {
                    parentSection.style.display = 'block';
                }
            }
        });
        
        // Mostrar/ocultar mensagem "não encontrado"
        if (visibleCount === 0 && (currentSearchTerm !== '' || currentCategory !== 'all')) {
            faqNotFound.style.display = 'block';
        } else {
            faqNotFound.style.display = 'none';
        }
        
        // Atualizar contador de resultados
        updateResultsCounter(visibleCount);
    }
    
    // Atualizar contador de resultados
    function updateResultsCounter(count) {
        // Remover contador anterior se existir
        const existingCounter = document.querySelector('.results-counter');
        if (existingCounter) {
            existingCounter.remove();
        }
        
        // Adicionar contador se houver busca ou filtro ativo
        if (currentSearchTerm !== '' || currentCategory !== 'all') {
            const counter = document.createElement('div');
            counter.className = 'results-counter';
            counter.innerHTML = `
                <i class="fas fa-filter"></i>
                <span>${count} resultado${count !== 1 ? 's' : ''} encontrado${count !== 1 ? 's' : ''}</span>
                ${currentSearchTerm !== '' ? `<span class="search-term">para "${currentSearchTerm}"</span>` : ''}
                <button id="clear-filters" class="clear-btn">
                    <i class="fas fa-times"></i> Limpar filtros
                </button>
            `;
            
            // Inserir após a barra de busca
            const searchSection = document.querySelector('.search-container');
            if (searchSection) {
                searchSection.appendChild(counter);
                
                // Adicionar evento ao botão de limpar
                document.getElementById('clear-filters').addEventListener('click', clearAllFilters);
            }
        }
    }
    
    // Limpar todos os filtros
    function clearAllFilters() {
        // Limpar busca
        searchInput.value = '';
        currentSearchTerm = '';
        
        // Resetar categoria para "todas"
        filterByCategory('all');
        
        // Aplicar reset
        applyFilters();
    }
    
    // Inicializar eventos de filtro e busca
    function initEvents() {
        // Eventos dos botões de categoria
        categoryBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterByCategory(btn.dataset.category);
            });
        });
        
        // Eventos de busca
        searchInput.addEventListener('input', function() {
            searchFAQs(this.value);
        });
        
        searchBtn.addEventListener('click', () => {
            searchFAQs(searchInput.value);
        });
        
        // Permitir busca com Enter
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                searchFAQs(searchInput.value);
            }
        });
    }
    
    // Inicializar tudo
    function init() {
        initFAQEvents();
        initEvents();
        
        // Aplicar filtro inicial (mostrar tudo)
        applyFilters();
        
        // Abrir FAQ específica se houver hash na URL
        if (window.location.hash) {
            const hash = window.location.hash.substring(1);
            const targetFAQ = document.getElementById(hash);
            
            if (targetFAQ) {
                setTimeout(() => {
                    targetFAQ.scrollIntoView({ behavior: 'smooth' });
                    targetFAQ.classList.add('active');
                }, 500);
            }
        }
    }
    
    // Iniciar quando DOM estiver pronto
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
});

// CSS adicional para correção do FAQ
const faqFixCSS = `
/* Correção para abertura das FAQs */
.faq-question {
    cursor: pointer;
    user-select: none;
}

.faq-question h4 {
    pointer-events: none;
}

.faq-answer {
    display: none;
    opacity: 0;
    transform: translateY(-10px);
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.faq-item.active .faq-answer {
    display: block;
    opacity: 1;
    transform: translateY(0);
}

/* Estilos para o contador de resultados */
.results-counter {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 15px;
    padding: 10px 15px;
    background: var(--bg-color);
    border-radius: 8px;
    box-shadow: var(--shadow);
    flex-wrap: wrap;
}

.results-counter i {
    color: var(--secondary-color);
}

.results-counter .search-term {
    color: var(--secondary-color);
    font-style: italic;
}

.clear-btn {
    margin-left: auto;
    padding: 5px 10px;
    background: var(--accent-color);
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
}

.clear-btn:hover {
    background: #c0392b;
}

/* Melhorar visual dos botões de categoria ativos */
.category-btn.active {
    background: var(--secondary-color) !important;
    color: white !important;
    border-color: var(--secondary-color) !important;
}

/* Animações */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.faq-item {
    animation: fadeIn 0.3s ease;
}
`;

// Injeta o CSS de correção
function injectFAQFixCSS() {
    // Verificar se já existe
    if (!document.querySelector('#faq-fix-css')) {
        const style = document.createElement('style');
        style.id = 'faq-fix-css';
        style.textContent = faqFixCSS;
        document.head.appendChild(style);
    }
}

// Injetar CSS quando o DOM estiver carregado
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', injectFAQFixCSS);
} else {
    injectFAQFixCSS();
}
</script>
<style>
	/* ===== Página de Perguntas Frequentes ===== */

	/* Hero Section */
	#faq-hero {
	    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
	    color: white;
	    text-align: center;
	    padding: 4rem 0;
	}

	#faq-hero h1 {
	    font-size: 2.8rem;
	    margin-bottom: 1rem;
	    display: flex;
	    align-items: center;
	    justify-content: center;
	    gap: 1rem;
	}

	.hero-subtitle {
	    font-size: 1.4rem;
	    margin-bottom: 1rem;
	    opacity: 0.9;
	}

	.hero-text {
	    max-width: 700px;
	    margin: 0 auto;
	    font-size: 1.1rem;
	    opacity: 0.8;
	}

	/* Barra de Pesquisa */
	.search-container {
	    max-width: 800px;
	    margin: 0 auto;
	}

	.search-box {
	    display: flex;
	    background-color: var(--bg-color);
	    border-radius: 8px;
	    overflow: hidden;
	    box-shadow: var(--shadow);
	}

	.search-box i {
	    padding: 1rem 1.2rem;
	    color: var(--text-light);
	    background-color: var(--bg-alt);
	}

	.search-box input {
	    flex: 1;
	    padding: 1rem;
	    border: none;
	    background-color: var(--bg-color);
	    color: var(--text-color);
	    font-size: 1rem;
	}

	.search-box input:focus {
	    outline: none;
	}

	.search-box button {
	    background-color: var(--secondary-color);
	    color: white;
	    border: none;
	    padding: 0 2rem;
	    font-weight: 600;
	    cursor: pointer;
	    transition: var(--transition);
	}

	.search-box button:hover {
	    background-color: var(--primary-color);
	}

	.search-tip {
	    text-align: center;
	    margin-top: 1rem;
	    color: var(--text-light);
	    font-size: 0.9rem;
	    display: flex;
	    align-items: center;
	    justify-content: center;
	    gap: 0.5rem;
	}

	/* Categorias */
	.faq-categories {
	    margin-bottom: 3rem;
	}

	.categories-grid {
	    display: grid;
	    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
	    gap: 1rem;
	    margin-top: 1.5rem;
	}

	.category-btn {
	    display: flex;
	    flex-direction: column;
	    align-items: center;
	    justify-content: center;
	    padding: 1.5rem 1rem;
	    background-color: var(--bg-color);
	    border: 2px solid var(--border-color);
	    border-radius: 8px;
	    cursor: pointer;
	    transition: var(--transition);
	    color: var(--text-color);
	}

	.category-btn:hover {
	    background-color: rgba(52, 152, 219, 0.1);
	    border-color: var(--secondary-color);
	    transform: translateY(-3px);
	}

	.category-btn.active {
	    background-color: var(--secondary-color);
	    color: white;
	    border-color: var(--secondary-color);
	}

	.category-btn i {
	    font-size: 1.8rem;
	    margin-bottom: 0.8rem;
	}

	.category-btn span {
	    font-weight: 600;
	    font-size: 0.95rem;
	}

	/* Seções de Categoria */
	.faq-category-section {
	    margin-bottom: 3rem;
	}

	.faq-category-title {
	    display: flex;
	    align-items: center;
	    gap: 1rem;
	    margin-bottom: 2rem;
	    padding-bottom: 0.8rem;
	    border-bottom: 2px solid var(--border-color);
	    color: var(--primary-color);
	}

	.faq-category-title i {
	    color: var(--secondary-color);
	    font-size: 1.5rem;
	}

	/* Itens FAQ */
	.faq-list-container {
	    margin-bottom: 4rem;
	}

	.faq-item {
	    background-color: var(--bg-color);
	    border-radius: 8px;
	    margin-bottom: 1rem;
	    overflow: hidden;
	    box-shadow: var(--shadow);
	    border: 1px solid var(--border-color);
	}

	.faq-question {
	    padding: 1.5rem;
	    display: flex;
	    justify-content: space-between;
	    align-items: center;
	    cursor: pointer;
	    transition: var(--transition);
	}

	.faq-question:hover {
	    background-color: rgba(52, 152, 219, 0.05);
	}

	.faq-question h4 {
	    flex: 1;
	    margin: 0;
	    color: var(--primary-color);
	    font-size: 1.1rem;
	}

	.faq-question i {
	    color: var(--secondary-color);
	    transition: transform 0.3s ease;
	    font-size: 1.1rem;
	}

	.faq-item.active .faq-question i {
	    transform: rotate(180deg);
	}

	.faq-answer {
	    padding: 0 1.5rem;
	    max-height: 0;
	    overflow: hidden;
	    transition: max-height 0.3s ease, padding 0.3s ease;
	}

	.faq-item.active .faq-answer {
	    padding: 0 1.5rem 1.5rem;
	    max-height: 1000px;
	}

	.faq-answer p {
	    margin-bottom: 1rem;
	    line-height: 1.6;
	}

	.faq-answer ul, .faq-answer ol {
	    margin-left: 1.5rem;
	    margin-bottom: 1rem;
	}

	.faq-answer li {
	    margin-bottom: 0.5rem;
	}

	/* FAQ Não Encontrada */
	.faq-not-found {
	    text-align: center;
	    padding: 4rem 2rem;
	    display: none;
	}

	.faq-not-found i {
	    font-size: 4rem;
	    color: var(--text-light);
	    margin-bottom: 1.5rem;
	    opacity: 0.5;
	}

	.faq-not-found h3 {
	    margin-bottom: 1rem;
	    color: var(--primary-color);
	}

	.faq-not-found p {
	    max-width: 500px;
	    margin: 0 auto 2rem;
	    color: var(--text-light);
	}

	/* CTA de Contato */
	.faq-contact-cta {
	    background: linear-gradient(135deg, rgba(52, 152, 219, 0.1), rgba(155, 89, 182, 0.1));
	    padding: 3rem;
	    border-radius: 12px;
	    text-align: center;
	    margin-top: 3rem;
	}

	.cta-content h3 {
	    display: flex;
	    align-items: center;
	    justify-content: center;
	    gap: 1rem;
	    margin-bottom: 1rem;
	    color: var(--primary-color);
	}

	.cta-content p {
	    max-width: 600px;
	    margin: 0 auto 2rem;
	    color: var(--text-light);
	}

	.cta-buttons {
	    display: flex;
	    gap: 1rem;
	    justify-content: center;
	    flex-wrap: wrap;
	}

	/* Responsividade */
	@media (max-width: 992px) {
	    .categories-grid {
	        grid-template-columns: repeat(3, 1fr);
	    }
	    
	    .faq-contact-cta {
	        padding: 2rem;
	    }
	}

	@media (max-width: 768px) {
	    #faq-hero h1 {
	        font-size: 2.2rem;
	        flex-direction: column;
	        gap: 0.5rem;
	    }
	    
	    .categories-grid {
	        grid-template-columns: repeat(2, 1fr);
	    }
	    
	    .search-box {
	        flex-direction: column;
	    }
	    
	    .search-box i {
	        display: none;
	    }
	    
	    .search-box input, .search-box button {
	        padding: 1rem;
	        text-align: center;
	    }
	    
	    .cta-buttons {
	        flex-direction: column;
	    }
	    
	    .cta-buttons .btn {
	        width: 100%;
	        justify-content: center;
	    }
	}

	@media (max-width: 576px) {
	    .categories-grid {
	        grid-template-columns: 1fr;
	    }
	    
	    .category-btn {
	        flex-direction: row;
	        justify-content: flex-start;
	        text-align: left;
	        padding: 1.2rem;
	    }
	    
	    .category-btn i {
	        margin-bottom: 0;
	        margin-right: 1rem;
	    }
	    
	    .faq-question {
	        padding: 1.2rem;
	    }
	    
	    .faq-question h4 {
	        font-size: 1rem;
	    }
	}
</style>
<?php
include 'footer.php';

?>