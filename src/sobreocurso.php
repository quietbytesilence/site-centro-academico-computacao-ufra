<?php
include 'header.php';

?>
<style>
		/* Estilos específicos para a página "Sobre o Curso" */

	.page-title {
	    font-size: 2.8rem;
	    color: var(--primary-color);
	    text-align: center;
	    margin-bottom: 1rem;
	}

	.page-subtitle {
	    font-size: 1.3rem;
	    color: var(--text-light);
	    text-align: center;
	    margin-bottom: 3rem;
	    font-weight: 400;
	}

	.content-section {
	    margin-bottom: 3.5rem;
	    padding-bottom: 2.5rem;
	    border-bottom: 1px solid var(--border-color);
	}

	.content-section:last-of-type {
	    border-bottom: none;
	}

	.content-section h2 {
	    font-size: 2rem;
	    color: var(--primary-color);
	    margin-bottom: 1.5rem;
	    padding-bottom: 0.5rem;
	    border-bottom: 3px solid var(--secondary-color);
	}

	.content-section h3 {
	    font-size: 1.4rem;
	    color: var(--primary-color);
	    margin: 1.8rem 0 1rem;
	}

	.content-section p {
	    margin-bottom: 1.2rem;
	    line-height: 1.7;
	}

	.content-section ul {
	    margin-left: 1.5rem;
	    margin-bottom: 1.5rem;
	}

	.content-section li {
	    margin-bottom: 0.7rem;
	    line-height: 1.5;
	}

	/* Ciclos do currículo */
	.curriculum-cycle {
	    background-color: var(--bg-alt);
	    padding: 1.5rem;
	    border-radius: 8px;
	    margin-bottom: 1.5rem;
	    border-left: 4px solid var(--secondary-color);
	}

	.curriculum-cycle h3 {
	    color: var(--secondary-color);
	    margin-top: 0;
	}

	/* Áreas de atuação */
	.career-area {
	    margin-bottom: 2rem;
	}

	.career-area h3 {
	    color: var(--secondary-color);
	    display: flex;
	    align-items: center;
	}

	.career-area h3:before {
	    content: "•";
	    color: var(--accent-color);
	    font-size: 2rem;
	    margin-right: 0.5rem;
	}

	/* Infraestrutura */
	.infrastructure-item {
	    margin-bottom: 2rem;
	}

	/* Grid de motivos */
	.reasons-grid {
	    display: grid;
	    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
	    gap: 1.5rem;
	    margin: 2rem 0;
	}

	.reason-card {
	    background-color: var(--bg-color);
	    padding: 1.8rem;
	    border-radius: 8px;
	    box-shadow: var(--shadow);
	    border-top: 4px solid var(--secondary-color);
	    transition: var(--transition);
	}

	.reason-card:hover {
	    transform: translateY(-5px);
	    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
	}

	.reason-card h3 {
	    color: var(--primary-color);
	    margin-top: 0;
	    font-size: 1.3rem;
	}

	/* Informações de admissão */
	.admission-info {
	    background-color: rgba(52, 152, 219, 0.05);
	    padding: 1.8rem;
	    border-radius: 8px;
	    margin-top: 2rem;
	    border: 1px solid rgba(52, 152, 219, 0.2);
	}

	.admission-info h3 {
	    color: var(--secondary-color);
	    margin-top: 0;
	}

	/* Seção de destaque */
	.highlight-section {
	    background: linear-gradient(135deg, rgba(52, 152, 219, 0.05), rgba(155, 89, 182, 0.05));
	    padding: 2.5rem;
	    border-radius: 12px;
	    margin-top: 3rem;
	    border: none;
	}

	.highlight-section h2 {
	    color: var(--primary-color);
	    text-align: center;
	}

	/* Responsividade */
	@media (max-width: 768px) {
	    .page-title {
	        font-size: 2.2rem;
	    }
	    
	    .page-subtitle {
	        font-size: 1.1rem;
	    }
	    
	    .content-section h2 {
	        font-size: 1.7rem;
	    }
	    
	    .reasons-grid {
	        grid-template-columns: 1fr;
	    }
	    
	    .highlight-section {
	        padding: 1.5rem;
	    }
	}

	@media (max-width: 576px) {
	    .page-title {
	        font-size: 1.9rem;
	    }
	    
	    .content-section {
	        padding: 1rem;
	    }
	    
	    .curriculum-cycle {
	        padding: 1.2rem;
	    }
	}
</style>
<main>
    <section id="sobre-curso" class="section">
        <div class="container">
            <h1 class="page-title">Sobre o Curso: Licenciatura em Computação</h1>
            <p class="page-subtitle">Formando educadores tecnológicos para a Amazônia e para o Brasil</p>

            <!-- Introdução / Apresentação do Curso -->
            <section class="content-section">
                <h2>Introdução ao Curso</h2>
                <p>O Curso de Licenciatura em Computação da Universidade Federal Rural da Amazônia (UFRA) representa um projeto estratégico de desenvolvimento tecnológico e social para a região amazônica. Criado em 2009 sob a égide do Instituto Ciberespacial (ICIBE), o curso foi concebido para responder a uma lacuna crítica no sistema educacional brasileiro: a ausência de professores qualificados para o ensino de computação na educação básica.</p>
                <p>Com campi em Belém e Capitão Poço, a UFRA leva formação de alta complexidade tecnológica para regiões historicamente desassistidas, promovendo a interiorização do ensino superior de qualidade e contribuindo para a soberania digital da Amazônia.</p>
            </section>

            <!-- O que é a Licenciatura em Computação -->
            <section class="content-section">
                <h2>O que é a Licenciatura em Computação?</h2>
                <p>A Licenciatura em Computação é um curso de graduação que forma profissionais com dupla competência:</p>
                <ul>
                    <li><strong>Domínio técnico</strong> em Ciência da Computação (programação, redes, hardware, desenvolvimento de software)</li>
                    <li><strong>Competências pedagógicas</strong> para atuar como professor na educação básica</li>
                </ul>
                <p>Na UFRA, o curso combina a robustez técnica de um bacharelado em computação com a formação didático-pedagógica necessária para a docência, criando um profissional "anfíbio" capaz de transitar entre a sala de aula e o setor de tecnologia.</p>
            </section>

            <!-- Objetivos do Curso -->
            <section class="content-section">
                <h2>Objetivos do Curso</h2>
                <p>O curso tem como missão principal profissionalizar o ensino de computação nas escolas, formando educadores que:</p>
                <ul>
                    <li>Dominem profundamente os fundamentos da Ciência da Computação</li>
                    <li>Possuam competências didático-pedagógicas para ensinar computação a crianças, jovens e adultos</li>
                    <li>Sejam capazes de adaptar metodologias de ensino à realidade amazônica, inclusive em condições de limitação tecnológica</li>
                    <li>Promovam a inclusão digital e o pensamento computacional nas escolas da região</li>
                    <li>Atuem como agentes de transformação social através da tecnologia educacional</li>
                </ul>
            </section>

            <!-- Perfil do Egresso -->
            <section class="content-section">
                <h2>Perfil do Profissional Formado</h2>
                <p>O egresso da Licenciatura em Computação da UFRA é um profissional completo, com as seguintes características:</p>
                <ul>
                    <li><strong>Competência técnica sólida:</strong> Domina programação, redes, banco de dados, engenharia de software e outras áreas fundamentais da computação</li>
                    <li><strong>Formação pedagógica robusta:</strong> Compreende os processos de ensino-aprendizagem e sabe adaptar conteúdos técnicos para diferentes públicos</li>
                    <li><strong>Visão inclusiva:</strong> Preparado para atuar com tecnologias assistivas e promover a acessibilidade digital</li>
                    <li><strong>Capacidade de inovação:</strong> Desenvolve soluções criativas para desafios educacionais, mesmo em contextos com recursos limitados</li>
                    <li><strong>Consciência regional:</strong> Compreende as particularidades da Amazônia e atua como agente de desenvolvimento local</li>
                </ul>
            </section>

            <!-- Estrutura Curricular -->
            <section class="content-section">
                <h2>Estrutura Curricular</h2>
                <p>O curso tem duração de 4 anos (8 semestres), com carga horária total de 3.490 horas, organizada em três ciclos progressivos:</p>

                <div class="curriculum-cycle">
                    <h3>Ciclo Básico (1º e 2º Semestres - 680 horas)</h3>
                    <p>Fundamentação em lógica matemática e bases sociofilosóficas da educação:</p>
                    <ul>
                        <li>Cálculo Diferencial e Integral</li>
                        <li>Matemática Discreta</li>
                        <li>Introdução à Computação e Algoritmos</li>
                        <li>Psicologia da Educação</li>
                    </ul>
                </div>

                <div class="curriculum-cycle">
                    <h3>Ciclo Profissional (3º ao 6º Semestres - 1.660 horas)</h3>
                    <p>Núcleo denso do curso, integrando disciplinas técnicas e pedagógicas:</p>
                    <ul>
                        <li>Programação Orientada a Objetos</li>
                        <li>Estrutura de Dados</li>
                        <li>Arquitetura de Computadores e Sistemas Operacionais</li>
                        <li>Redes de Computadores</li>
                        <li>Didática para o Ensino da Computação</li>
                        <li>LIBRAS e Educação Inclusiva</li>
                        <li>Estágios Supervisionados I e II</li>
                    </ul>
                </div>

                <div class="curriculum-cycle">
                    <h3>Ciclo de Sedimentação (7º e 8º Semestres - 950 horas)</h3>
                    <p>Síntese do conhecimento e preparação para atuação profissional:</p>
                    <ul>
                        <li>Sistemas Multimídia e Acessibilidade Digital</li>
                        <li>Fundamentos da Educação a Distância</li>
                        <li>Estágios Supervisionados III e IV (400 horas totais)</li>
                        <li>Trabalho de Conclusão de Curso (TCC)</li>
                    </ul>
                </div>

                <p><strong>Destaque:</strong> O Estágio Supervisionado ocorre de forma progressiva do 5º ao 8º semestre, permitindo ao aluno vivenciar desde a observação participante até a regência de classe completa.</p>
            </section>

            <!-- Áreas de Atuação Profissional -->
            <section class="content-section">
                <h2>Áreas de Atuação Profissional</h2>
                <p>O licenciado em Computação da UFRA possui versatilidade para atuar em múltiplos setores:</p>

                <div class="career-area">
                    <h3>1. Docência na Educação Básica</h3>
                    <p><strong>Mercado em expansão:</strong> Com a BNCC tornando obrigatório o pensamento computacional nas escolas, há demanda reprimida por professores qualificados.</p>
                    <ul>
                        <li>Professor de computação/informática em escolas públicas e privadas</li>
                        <li>Coordenador de laboratórios de informática escolar</li>
                        <li>Professor em cursos técnicos e profissionalizantes</li>
                    </ul>
                    <p><strong>Remuneração atrativa:</strong> A rede estadual do Pará oferece vencimentos iniciais competitivos, com estabilidade e plano de carreira.</p>
                </div>

                <div class="career-area">
                    <h3>2. Mercado de Tecnologia da Informação</h3>
                    <p><strong>Formação técnica sólida:</strong> 70% do conteúdo do curso é em computação, permitindo atuação no setor corporativo:</p>
                    <ul>
                        <li>Desenvolvedor de software (Front-end, Back-end, Full Stack)</li>
                        <li>Analista de suporte e redes</li>
                        <li>Gestor de TI em empresas e órgãos públicos</li>
                    </ul>
                    <p><strong>Diferencial competitivo:</strong> A formação pedagógica desenvolve soft skills valiosas como comunicação, didática e empatia.</p>
                </div>

                <div class="career-area">
                    <h3>3. Empreendedorismo Educacional</h3>
                    <p><strong>Nicho em crescimento:</strong> Oportunidades para o licenciado empreendedor:</p>
                    <ul>
                        <li>Criação de escolas de robótica e programação</li>
                        <li>Consultoria em tecnologia educacional</li>
                        <li>Desenvolvimento de startups de EdTech</li>
                        <li>Produção de conteúdo digital didático</li>
                    </ul>
                </div>
            </section>

            <!-- Infraestrutura e Recursos -->
            <section class="content-section">
                <h2>Infraestrutura e Recursos</h2>
                <p>A UFRA oferece estrutura adequada às exigências de um curso de tecnologia:</p>

                <div class="infrastructure-item">
                    <h3>Campi e Laboratórios</h3>
                    <ul>
                        <li><strong>Campus Belém (ICIBE):</strong> Laboratórios de informática equipados para programação, redes e manutenção</li>
                        <li><strong>Campus Capitão Poço:</strong> Inclui o Laboratório de Computação Criativa (LCC), focado em tecnologias educacionais e inteligência artificial</li>
                        <li><strong>Outros laboratórios:</strong> LabTeC (Tecnologias Computacionais) e NPCA (Pesquisas em Computação Aplicada)</li>
                    </ul>
                </div>

                <div class="infrastructure-item">
                    <h3>Tecnologia e Ambiente Virtual</h3>
                    <ul>
                        <li><strong>SIGAA:</strong> Sistema Integrado de Gestão de Atividades Acadêmicas para gerenciamento da vida acadêmica</li>
                        <li><strong>Google Workspace for Education:</strong> Acesso a ferramentas de nuvem (Drive, Meet, Classroom) para ensino híbrido</li>
                    </ul>
                </div>

                <div class="infrastructure-item">
                    <h3>Apoio ao Estudante</h3>
                    <ul>
                        <li><strong>Assistência Estudantil:</strong> Auxílios para alimentação, transporte e moradia</li>
                        <li><strong>Centros Acadêmicos:</strong> Representação estudantil ativa e organização de eventos</li>
                        <li><strong>Programas de bolsa:</strong> PIBID e Residência Pedagógica com remuneração durante a formação</li>
                    </ul>
                </div>
            </section>

            <!-- Diferenciais do Curso -->
            <section class="content-section">
                <h2>Diferenciais do Curso na UFRA</h2>
                <ul>
                    <li><strong>Corpo docente qualificado:</strong> Professores doutores e mestres com atuação em pesquisa e extensão</li>
                    <li><strong>Formação técnica robusta:</strong> Currículo que não dilui o conteúdo de computação, equiparando-se a bacharelados</li>
                    <li><strong>Foco na realidade amazônica:</strong> Metodologias adaptadas para contextos com limitação tecnológica, como a "Computação Desplugada"</li>
                    <li><strong>Interiorização:</strong> Oferta no campus de Capitão Poço, levando formação de qualidade para o interior do estado</li>
                    <li><strong>Integração ensino-pesquisa-extensão:</strong> Participação em projetos reais desde o início da graduação</li>
                    <li><strong>Dupla empregabilidade:</strong> Preparo para atuar tanto na educação quanto no mercado de TI</li>
                </ul>
            </section>

            <!-- Por que estudar Licenciatura em Computação na UFRA -->
            <section class="content-section">
                <h2>Por que estudar Licenciatura em Computação na UFRA?</h2>
                <div class="reasons-grid">
                    <div class="reason-card">
                        <h3>Oportunidade Única na Região</h3>
                        <p>A UFRA é uma das poucas instituições a ofertar esta licenciatura específica no norte do Brasil, com egressos disputados no mercado.</p>
                    </div>
                    
                    <div class="reason-card">
                        <h3>Impacto Social</h3>
                        <p>Formar-se como professor de computação é contribuir para a inclusão digital de milhares de estudantes na Amazônia.</p>
                    </div>
                    
                    <div class="reason-card">
                        <h3>Futuro Profissional Garantido</h3>
                        <p>Com a obrigatoriedade do pensamento computacional nas escolas e o crescimento do mercado de TI, a empregabilidade é alta em ambas as áreas.</p>
                    </div>
                    
                    <div class="reason-card">
                        <h3>Formação de Excelência</h3>
                        <p>Currículo denso e atualizado, infraestrutura adequada e professores qualificados garantem uma formação de alto nível.</p>
                    </div>
                </div>

                <div class="admission-info">
                    <h3>Processo Seletivo</h3>
                    <p>O ingresso ocorre via SISU (Sistema de Seleção Unificada), utilizando a nota do ENEM.</p>
                    <ul>
                        <li><strong>Notas de corte:</strong> Oscilam entre 720 e 750 pontos (ampla concorrência)</li>
                        <li><strong>Campus Belém:</strong> Geralmente mais concorrido</li>
                        <li><strong>Cotas:</strong> A UFRA cumpre rigorosamente a Lei de Cotas para escolas públicas, pretos, pardos, indígenas e pessoas com deficiência</li>
                    </ul>
                </div>
            </section>

            <!-- Conclusão -->
            <section class="content-section highlight-section">
                <h2>Conclusão</h2>
                <p>O Curso de Licenciatura em Computação da UFRA é mais do que uma graduação - é um projeto de soberania digital para a Amazônia. Ao integrar a robustez técnica da Ciência da Computação com a sensibilidade transformadora da Educação, a UFRA forma profissionais completos, capazes de atuar como docentes de excelência ou como talentos no mercado de tecnologia.</p>
                <p>Escolher a Licenciatura em Computação na UFRA é escolher fazer parte da transformação digital da educação na região mais biodiversa do planeta, com formação de qualidade, impacto social garantido e futuro profissional promissor.</p>
            </section>
        </div>
    </section>
</main>

<?php
include 'footer.php';

?>