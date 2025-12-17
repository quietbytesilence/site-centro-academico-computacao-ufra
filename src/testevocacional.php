<?php
include 'header.php';

?>
<style>
	/* ===== Página de Teste Vocacional ===== */

	/* Cabeçalho do Teste */
	.teste-header {
	    text-align: center;
	    margin-bottom: 3rem;
	}

	.teste-subtitle {
	    font-size: 1.2rem;
	    color: var(--text-light);
	    max-width: 800px;
	    margin: 1rem auto 0;
	}

	/* Instruções do Teste */
	.instrucoes-teste {
	    display: grid;
	    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
	    gap: 1.5rem;
	    margin-bottom: 3rem;
	}

	.instrucao-card {
	    background-color: var(--bg-color);
	    padding: 1.5rem;
	    border-radius: 8px;
	    text-align: center;
	    box-shadow: var(--shadow);
	    transition: var(--transition);
	}

	.instrucao-card:hover {
	    transform: translateY(-5px);
	}

	.instrucao-card i {
	    font-size: 2rem;
	    color: var(--secondary-color);
	    margin-bottom: 1rem;
	}

	.instrucao-card h3 {
	    font-size: 1.1rem;
	    margin-bottom: 0.5rem;
	    color: var(--primary-color);
	}

	/* Introdução do Teste */
	.teste-intro {
	    background-color: var(--bg-color);
	    padding: 2rem;
	    border-radius: 8px;
	    margin-bottom: 2rem;
	    box-shadow: var(--shadow);
	}

	.teste-intro h3 {
	    margin-bottom: 1rem;
	    color: var(--primary-color);
	}

	.escala-respostas {
	    display: grid;
	    grid-template-columns: repeat(5, 1fr);
	    gap: 1rem;
	    margin: 1.5rem 0;
	}

	.opcao-escala {
	    text-align: center;
	    padding: 0.8rem;
	    background-color: var(--bg-alt);
	    border-radius: 6px;
	    transition: var(--transition);
	}

	.opcao-escala:hover {
	    background-color: rgba(52, 152, 219, 0.1);
	}

	.numero-escala {
	    display: block;
	    font-size: 1.5rem;
	    font-weight: bold;
	    color: var(--secondary-color);
	    margin-bottom: 0.3rem;
	}

	.texto-escala {
	    font-size: 0.85rem;
	    color: var(--text-light);
	}

	.teste-alerta {
	    display: flex;
	    align-items: flex-start;
	    background-color: rgba(241, 196, 15, 0.1);
	    border-left: 4px solid #f1c40f;
	    padding: 1rem;
	    border-radius: 4px;
	    margin-top: 1.5rem;
	}

	.teste-alerta i {
	    color: #f1c40f;
	    font-size: 1.2rem;
	    margin-right: 0.8rem;
	    margin-top: 0.2rem;
	}

	/* Barra de Progresso */
	.progresso-teste {
	    margin-bottom: 2rem;
	}

	.progresso-info {
	    display: flex;
	    justify-content: space-between;
	    margin-bottom: 0.5rem;
	    font-size: 0.9rem;
	    color: var(--text-light);
	}

	.progresso-bar {
	    height: 10px;
	    background-color: var(--bg-alt);
	    border-radius: 5px;
	    overflow: hidden;
	}

	.progresso-fill {
	    height: 100%;
	    background: linear-gradient(90deg, var(--secondary-color), #9b59b6);
	    width: 0%;
	    transition: width 0.5s ease;
	    border-radius: 5px;
	}

	/* Categorias de Perguntas */
	.categoria-perguntas {
	    background-color: var(--bg-color);
	    padding: 2rem;
	    border-radius: 8px;
	    margin-bottom: 2rem;
	    box-shadow: var(--shadow);
	}

	.categoria-titulo {
	    display: flex;
	    align-items: center;
	    margin-bottom: 0.5rem;
	    color: var(--primary-color);
	}

	.categoria-titulo i {
	    margin-right: 0.8rem;
	    color: var(--secondary-color);
	}

	.categoria-descricao {
	    color: var(--text-light);
	    margin-bottom: 1.5rem;
	    font-size: 0.95rem;
	}

	/* Itens de Pergunta */
	.pergunta-item {
	    padding: 1.5rem 0;
	    border-bottom: 1px solid var(--border-color);
	}

	.pergunta-item:last-child {
	    border-bottom: none;
	}

	.pergunta-texto {
	    display: flex;
	    margin-bottom: 1.2rem;
	}

	.pergunta-numero {
	    font-weight: bold;
	    color: var(--secondary-color);
	    margin-right: 0.8rem;
	    min-width: 25px;
	}

	.pergunta-texto p {
	    flex: 1;
	    line-height: 1.5;
	}

	.pergunta-opcoes {
	    display: flex;
	    justify-content: space-between;
	    max-width: 500px;
	    margin-left: 25px;
	}

	.opcao-label {
	    display: flex;
	    flex-direction: column;
	    align-items: center;
	    cursor: pointer;
	}

	.opcao-label input[type="radio"] {
	    display: none;
	}

	.opcao-texto {
	    display: flex;
	    align-items: center;
	    justify-content: center;
	    width: 40px;
	    height: 40px;
	    border-radius: 50%;
	    background-color: var(--bg-alt);
	    color: var(--text-color);
	    font-weight: 600;
	    transition: var(--transition);
	    border: 2px solid transparent;
	}

	.opcao-label input[type="radio"]:checked + .opcao-texto {
	    background-color: var(--secondary-color);
	    color: white;
	    border-color: var(--secondary-color);
	    transform: scale(1.1);
	}

	.opcao-label:hover .opcao-texto {
	    background-color: rgba(52, 152, 219, 0.2);
	    border-color: var(--secondary-color);
	}

	/* Botões do Teste */
	.teste-botoes {
	    display: flex;
	    justify-content: center;
	    gap: 1rem;
	    margin-top: 3rem;
	    padding-top: 2rem;
	    border-top: 1px solid var(--border-color);
	}

	.btn-primario {
	    background-color: var(--secondary-color);
	    color: white;
	}

	.btn-secundario {
	    background-color: transparent;
	    color: var(--text-color);
	    border: 2px solid var(--border-color);
	}

	.btn-primario:hover {
	    background-color: var(--primary-color);
	}

	.btn-secundario:hover {
	    background-color: var(--bg-alt);
	}

	/* Resultado do Teste */
	.resultado-container {
	    background-color: var(--bg-color);
	    border-radius: 8px;
	    box-shadow: var(--shadow);
	    margin-top: 3rem;
	    display: none;
	}

	.resultado-header {
	    display: flex;
	    justify-content: space-between;
	    align-items: center;
	    padding: 1.5rem 2rem;
	    border-bottom: 1px solid var(--border-color);
	}

	.resultado-header h3 {
	    display: flex;
	    align-items: center;
	    color: var(--primary-color);
	}

	.resultado-header i {
	    margin-right: 0.8rem;
	    color: var(--secondary-color);
	}

	.btn-fechar {
	    background: none;
	    border: none;
	    color: var(--text-light);
	    font-size: 1.2rem;
	    cursor: pointer;
	    transition: var(--transition);
	}

	.btn-fechar:hover {
	    color: var(--accent-color);
	}

	.resultado-content {
	    padding: 2rem;
	}

	.resultado-score {
	    display: flex;
	    align-items: center;
	    gap: 3rem;
	    margin-bottom: 2rem;
	    flex-wrap: wrap;
	}

	.score-circle {
	    position: relative;
	    width: 150px;
	    height: 150px;
	}

	.score-progress {
	    width: 100%;
	    height: 100%;
	    transform: rotate(-90deg);
	}

	.score-bg {
	    fill: none;
	    stroke: var(--bg-alt);
	    stroke-width: 8;
	}

	.score-fill {
	    fill: none;
	    stroke: var(--secondary-color);
	    stroke-width: 8;
	    stroke-linecap: round;
	    stroke-dasharray: 283;
	    stroke-dashoffset: 283;
	    transition: stroke-dashoffset 1s ease;
	}

	.score-value {
	    position: absolute;
	    top: 50%;
	    left: 50%;
	    transform: translate(-50%, -50%);
	    text-align: center;
	}

	.score-value span {
	    font-size: 2.5rem;
	    font-weight: bold;
	    color: var(--primary-color);
	    display: block;
	}

	.score-value small {
	    color: var(--text-light);
	    font-size: 0.9rem;
	}

	.score-text h4 {
	    font-size: 1.8rem;
	    color: var(--primary-color);
	    margin-bottom: 0.5rem;
	}

	/* Detalhes por Categoria */
	.resultado-detalhes {
	    margin-bottom: 2rem;
	}

	.resultado-detalhes h4 {
	    margin-bottom: 1.5rem;
	    color: var(--primary-color);
	}

	.categorias-detalhes {
	    display: grid;
	    gap: 1.2rem;
	}

	.categoria-detalhe {
	    display: flex;
	    flex-direction: column;
	}

	.categoria-info {
	    display: flex;
	    justify-content: space-between;
	    margin-bottom: 0.5rem;
	}

	.categoria-nome {
	    font-weight: 500;
	}

	.categoria-valor {
	    font-weight: 600;
	    color: var(--secondary-color);
	}

	.categoria-bar {
	    height: 10px;
	    background-color: var(--bg-alt);
	    border-radius: 5px;
	    overflow: hidden;
	}

	.categoria-fill {
	    height: 100%;
	    background-color: var(--secondary-color);
	    width: 0%;
	    border-radius: 5px;
	    transition: width 1s ease;
	}

	/* Recomendações */
	.resultado-recomendacoes {
	    margin-bottom: 2rem;
	}

	.resultado-recomendacoes h4 {
	    margin-bottom: 1rem;
	    color: var(--primary-color);
	}

	.recomendacoes-content {
	    background-color: var(--bg-alt);
	    padding: 1.5rem;
	    border-radius: 8px;
	    line-height: 1.6;
	}

	/* Ações do Resultado */
	.resultado-acoes {
	    display: flex;
	    justify-content: center;
	    gap: 1rem;
	    flex-wrap: wrap;
	}

	/* Informações Pós-Teste */
	.pos-teste-info {
	    display: grid;
	    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
	    gap: 2rem;
	    margin-top: 2rem;
	}

	.pos-teste-card {
	    background-color: var(--bg-color);
	    padding: 2rem;
	    border-radius: 8px;
	    box-shadow: var(--shadow);
	    transition: var(--transition);
	}

	.pos-teste-card:hover {
	    transform: translateY(-5px);
	}

	.pos-teste-card i {
	    font-size: 2.5rem;
	    color: var(--secondary-color);
	    margin-bottom: 1rem;
	}

	.pos-teste-card h4 {
	    margin-bottom: 1rem;
	    color: var(--primary-color);
	}

	.btn-link {
	    display: inline-flex;
	    align-items: center;
	    color: var(--secondary-color);
	    text-decoration: none;
	    font-weight: 600;
	    margin-top: 1rem;
	    transition: var(--transition);
	}

	.btn-link i {
	    font-size: 0.9rem;
	    margin-left: 0.5rem;
	    margin-bottom: 0;
	}

	.btn-link:hover {
	    color: var(--primary-color);
	}

	/* Responsividade */
	@media (max-width: 992px) {
	    .escala-respostas {
	        grid-template-columns: repeat(3, 1fr);
	        gap: 0.8rem;
	    }
	    
	    .pergunta-opcoes {
	        max-width: 100%;
	    }
	    
	    .resultado-score {
	        flex-direction: column;
	        text-align: center;
	        gap: 1.5rem;
	    }
	}

	@media (max-width: 768px) {
	    .instrucoes-teste {
	        grid-template-columns: repeat(2, 1fr);
	    }
	    
	    .escala-respostas {
	        grid-template-columns: 1fr;
	        gap: 0.5rem;
	    }
	    
	    .opcao-escala {
	        display: flex;
	        align-items: center;
	        justify-content: space-between;
	        padding: 0.8rem 1.2rem;
	    }
	    
	    .numero-escala {
	        margin-bottom: 0;
	        margin-right: 1rem;
	    }
	    
	    .pergunta-texto {
	        flex-direction: column;
	    }
	    
	    .pergunta-numero {
	        margin-bottom: 0.5rem;
	    }
	    
	    .pergunta-opcoes {
	        margin-left: 0;
	    }
	    
	    .opcao-texto {
	        width: 35px;
	        height: 35px;
	        font-size: 0.9rem;
	    }
	    
	    .pos-teste-info {
	        grid-template-columns: 1fr;
	    }
	}

	@media (max-width: 576px) {
	    .instrucoes-teste {
	        grid-template-columns: 1fr;
	    }
	    
	    .teste-botoes {
	        flex-direction: column;
	    }
	    
	    .btn {
	        width: 100%;
	        justify-content: center;
	    }
	    
	    .resultado-acoes {
	        flex-direction: column;
	    }
	    
	    .resultado-acoes .btn {
	        width: 100%;
	    }
	}


</style>
<main>
    <!-- Seção de Introdução do Teste -->
    <section id="teste-vocacional" class="section">
        <div class="container">
            <div class="teste-header">
                <h2 class="section-title">Teste Vocacional - Licenciatura em Computação</h2>
                <p class="teste-subtitle">Descubra se seu perfil se encaixa no curso de Licenciatura em Computação através deste teste com 30 perguntas</p>
            </div>

            <!-- Instruções do Teste -->
            <div class="instrucoes-teste">
                <div class="instrucao-card">
                    <i class="fas fa-clock"></i>
                    <h3>Tempo Estimado</h3>
                    <p>10-15 minutos</p>
                </div>
                <div class="instrucao-card">
                    <i class="fas fa-question-circle"></i>
                    <h3>30 Perguntas</h3>
                    <p>Divididas em 4 categorias</p>
                </div>
                <div class="instrucao-card">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Resultado Detalhado</h3>
                    <p>Com análise do seu perfil</p>
                </div>
                <div class="instrucao-card">
                    <i class="fas fa-user-graduate"></i>
                    <h3>Recomendações</h3>
                    <p>Personalizadas para você</p>
                </div>
            </div>

            <div class="teste-intro">
                <h3>Como Funciona:</h3>
                <p>Para cada afirmação abaixo, selecione a opção que melhor representa sua opinião, usando a seguinte escala:</p>
                
                <div class="escala-respostas">
                    <div class="opcao-escala">
                        <span class="numero-escala">1</span>
                        <span class="texto-escala">Discordo Totalmente</span>
                    </div>
                    <div class="opcao-escala">
                        <span class="numero-escala">2</span>
                        <span class="texto-escala">Discordo Parcialmente</span>
                    </div>
                    <div class="opcao-escala">
                        <span class="numero-escala">3</span>
                        <span class="texto-escala">Neutro / Indeciso</span>
                    </div>
                    <div class="opcao-escala">
                        <span class="numero-escala">4</span>
                        <span class="texto-escala">Concordo Parcialmente</span>
                    </div>
                    <div class="opcao-escala">
                        <span class="numero-escala">5</span>
                        <span class="texto-escala">Concordo Totalmente</span>
                    </div>
                </div>

                <div class="teste-alerta">
                    <i class="fas fa-lightbulb"></i>
                    <p><strong>Dica:</strong> Responda de forma espontânea e honesta. Não há respostas certas ou erradas, apenas seu perfil verdadeiro.</p>
                </div>
            </div>

            <!-- Barra de Progresso -->
            <div class="progresso-teste">
                <div class="progresso-info">
                    <span>Progresso: <span id="progresso-atual">0</span> de 30 perguntas</span>
                    <span id="progresso-porcentagem">0%</span>
                </div>
                <div class="progresso-bar">
                    <div class="progresso-fill" id="progresso-fill"></div>
                </div>
            </div>

            <!-- Formulário do Teste -->
            <form id="form-teste-vocacional">
                <!-- Seção 1: Interesse por Tecnologia e Computação -->
                <div class="categoria-perguntas">
                    <h3 class="categoria-titulo">
                        <i class="fas fa-laptop-code"></i>
                        Seção 1: Interesse por Tecnologia e Computação
                    </h3>
                    <p class="categoria-descricao">Avalie seu interesse e familiaridade com tecnologia</p>
                    
                    <!-- Pergunta 1 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">1.</span>
                            <p>Gosto de entender como as tecnologias digitais funcionam por trás dos aplicativos e programas que uso no dia a dia.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta1" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta1" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta1" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta1" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta1" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 2 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">2.</span>
                            <p>Sempre que posso, aprendo a usar novas ferramentas tecnológicas, mesmo que não seja obrigatório.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta2" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta2" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta2" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta2" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta2" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 3 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">3.</span>
                            <p>Acompanho as tendências e novidades do mundo da tecnologia com regularidade.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta3" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta3" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta3" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta3" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta3" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 4 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">4.</span>
                            <p>Quando um dispositivo ou programa não funciona, tento descobrir a causa e como resolver antes de pedir ajuda.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta4" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta4" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta4" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta4" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta4" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 5 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">5.</span>
                            <p>Gosto da ideia de trabalhar com desenvolvimento de softwares, aplicativos ou sistemas.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta5" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta5" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta5" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta5" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta5" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 6 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">6.</span>
                            <p>Me interesso por inteligência artificial, realidade aumentada, internet das coisas e outras tecnologias emergentes.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta6" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta6" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta6" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta6" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta6" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 7 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">7.</span>
                            <p>Consigo imaginar minha carreira profissional ligada à área de tecnologia da informação.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta7" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta7" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta7" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta7" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta7" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Seção 2: Aptidão para Ensino e Transmissão de Conhecimento -->
                <div class="categoria-perguntas">
                    <h3 class="categoria-titulo">
                        <i class="fas fa-chalkboard-teacher"></i>
                        Seção 2: Aptidão para Ensino e Transmissão de Conhecimento
                    </h3>
                    <p class="categoria-descricao">Avalie sua relação com atividades de ensino e comunicação</p>
                    
                    <!-- Pergunta 8 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">8.</span>
                            <p>Gosto de explicar assuntos complexos de forma simples para que outras pessoas possam entender.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta8" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta8" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta8" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta8" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta8" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 9 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">9.</span>
                            <p>Tenho paciência para trabalhar com pessoas que têm dificuldades de aprendizagem.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta9" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta9" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta9" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta9" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta9" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 10 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">10.</span>
                            <p>Me sinto satisfeito quando consigo ajudar alguém a aprender algo novo ou superar uma dificuldade.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta10" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta10" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta10" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta10" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta10" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 11 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">11.</span>
                            <p>Gosto de criar ou adaptar materiais didáticos para facilitar o aprendizado.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta11" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta11" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta11" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta11" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta11" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 12 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">12.</span>
                            <p>Me vejo atuando como professor ou instrutor em algum momento da minha carreira.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta12" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta12" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta12" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta12" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta12" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 13 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">13.</span>
                            <p>Acredito que tenho habilidades de comunicação adequadas para transmitir conhecimento de forma clara.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta13" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta13" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta13" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta13" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta13" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 14 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">14.</span>
                            <p>Gosto de trabalhar em equipe e colaborar com outras pessoas em projetos educacionais.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta14" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta14" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta14" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta14" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta14" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Seção 3: Habilidades e Competências Pessoais -->
                <div class="categoria-perguntas">
                    <h3 class="categoria-titulo">
                        <i class="fas fa-brain"></i>
                        Seção 3: Habilidades e Competências Pessoais
                    </h3>
                    <p class="categoria-descricao">Avalie suas habilidades cognitivas e características pessoais</p>
                    
                    <!-- Pergunta 15 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">15.</span>
                            <p>Tenho facilidade para aprender coisas novas, especialmente assuntos técnicos e abstratos.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta15" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta15" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta15" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta15" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta15" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 16 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">16.</span>
                            <p>Gosto de resolver problemas complexos que exigem raciocínio lógico e análise detalhada.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta16" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta16" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta16" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta16" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta16" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 17 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">17.</span>
                            <p>Sou organizado e consigo gerenciar bem meu tempo quando tenho múltiplas tarefas para realizar.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta17" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta17" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta17" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta17" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta17" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 18 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">18.</span>
                            <p>Consigo me concentrar por longos períodos em atividades que exigem atenção aos detalhes.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta18" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta18" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta18" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta18" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta18" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 19 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">19.</span>
                            <p>Sou criativo e gosto de desenvolver novas soluções para desafios existentes.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta19" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta19" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta19" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta19" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta19" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 20 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">20.</span>
                            <p>Sou resiliente e não desisto facilmente quando encontro obstáculos ou dificuldades.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta20" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta20" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta20" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta20" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta20" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 21 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">21.</span>
                            <p>Tenho capacidade de trabalhar de forma independente, com automotivação e disciplina.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta21" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta21" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta21" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta21" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta21" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Seção 4: Valores e Expectativas Profissionais -->
                <div class="categoria-perguntas">
                    <h3 class="categoria-titulo">
                        <i class="fas fa-bullseye"></i>
                        Seção 4: Valores e Expectativas Profissionais
                    </h3>
                    <p class="categoria-descricao">Avalie seus valores profissionais e expectativas de carreira</p>
                    
                    <!-- Pergunta 22 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">22.</span>
                            <p>Valorizo uma carreira que tenha impacto social e contribua para o desenvolvimento de outras pessoas.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta22" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta22" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta22" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta22" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta22" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 23 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">23.</span>
                            <p>Me vejo trabalhando em ambientes educacionais como escolas, faculdades ou centros de treinamento.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta23" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta23" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta23" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta23" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta23" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 24 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">24.</span>
                            <p>Acredito que a educação é um pilar fundamental para a transformação da sociedade.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta24" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta24" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta24" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta24" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta24" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 25 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">25.</span>
                            <p>Me interesso pela possibilidade de atuar na criação de materiais educativos digitais e tecnologias educacionais.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta25" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta25" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta25" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta25" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta25" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 26 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">26.</span>
                            <p>Estou disposto a estudar continuamente para me manter atualizado na área de tecnologia e educação.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta26" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta26" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta26" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta26" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta26" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 27 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">27.</span>
                            <p>Acredito que a combinação de tecnologia e educação pode melhorar significativamente o processo de aprendizagem.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta27" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta27" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta27" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta27" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta27" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 28 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">28.</span>
                            <p>Me sinto motivado pela possibilidade de formar futuras gerações de profissionais em tecnologia.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta28" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta28" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta28" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta28" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta28" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 29 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">29.</span>
                            <p>Me interesso por pesquisas científicas na área de educação tecnológica ou informática na educação.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta29" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta29" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta29" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta29" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta29" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pergunta 30 -->
                    <div class="pergunta-item">
                        <div class="pergunta-texto">
                            <span class="pergunta-numero">30.</span>
                            <p>Considero que tenho perfil adequado para seguir uma carreira que combine conhecimentos técnicos com habilidades pedagógicas.</p>
                        </div>
                        <div class="pergunta-opcoes">
                            <label class="opcao-label">
                                <input type="radio" name="pergunta30" value="1" required>
                                <span class="opcao-texto">1</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta30" value="2">
                                <span class="opcao-texto">2</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta30" value="3">
                                <span class="opcao-texto">3</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta30" value="4">
                                <span class="opcao-texto">4</span>
                            </label>
                            <label class="opcao-label">
                                <input type="radio" name="pergunta30" value="5">
                                <span class="opcao-texto">5</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Botões de Ação -->
                <div class="teste-botoes">
                    <button type="button" id="btn-limpar" class="btn btn-secundario">
                        <i class="fas fa-redo"></i> Limpar Respostas
                    </button>
                    <button type="submit" id="btn-calcular" class="btn btn-primario">
                        <i class="fas fa-calculator"></i> Calcular Resultado
                    </button>
                </div>
            </form>

            <!-- Resultado do Teste (inicialmente oculto) -->
            <div id="resultado-teste" class="resultado-container">
                <div class="resultado-header">
                    <h3><i class="fas fa-chart-pie"></i> Resultado do Teste Vocacional</h3>
                    <button id="btn-fechar-resultado" class="btn-fechar">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="resultado-content">
                    <div class="resultado-score">
                        <div class="score-circle">
                            <svg class="score-progress" viewBox="0 0 100 100">
                                <circle class="score-bg" cx="50" cy="50" r="45"></circle>
                                <circle class="score-fill" cx="50" cy="50" r="45"></circle>
                            </svg>
                            <div class="score-value">
                                <span id="score-percent">0%</span>
                                <small>Compatibilidade</small>
                            </div>
                        </div>
                        <div class="score-text">
                            <h4 id="resultado-categoria">Perfil em Análise</h4>
                            <p id="resultado-descricao">Complete o teste para ver seu resultado.</p>
                        </div>
                    </div>
                    
                    <div class="resultado-detalhes">
                        <h4>Análise por Categoria</h4>
                        <div class="categorias-detalhes">
                            <div class="categoria-detalhe">
                                <div class="categoria-info">
                                    <span class="categoria-nome">Interesse por Tecnologia</span>
                                    <span class="categoria-valor" id="categoria1">0%</span>
                                </div>
                                <div class="categoria-bar">
                                    <div class="categoria-fill" id="categoria1-fill"></div>
                                </div>
                            </div>
                            <div class="categoria-detalhe">
                                <div class="categoria-info">
                                    <span class="categoria-nome">Aptidão para Ensino</span>
                                    <span class="categoria-valor" id="categoria2">0%</span>
                                </div>
                                <div class="categoria-bar">
                                    <div class="categoria-fill" id="categoria2-fill"></div>
                                </div>
                            </div>
                            <div class="categoria-detalhe">
                                <div class="categoria-info">
                                    <span class="categoria-nome">Habilidades Pessoais</span>
                                    <span class="categoria-valor" id="categoria3">0%</span>
                                </div>
                                <div class="categoria-bar">
                                    <div class="categoria-fill" id="categoria3-fill"></div>
                                </div>
                            </div>
                            <div class="categoria-detalhe">
                                <div class="categoria-info">
                                    <span class="categoria-nome">Valores Profissionais</span>
                                    <span class="categoria-valor" id="categoria4">0%</span>
                                </div>
                                <div class="categoria-bar">
                                    <div class="categoria-fill" id="categoria4-fill"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="resultado-recomendacoes">
                        <h4>Recomendações</h4>
                        <div class="recomendacoes-content" id="recomendacoes-texto">
                            <p>Após completar o teste, você verá recomendações personalizadas aqui.</p>
                        </div>
                    </div>
                    
                    <div class="resultado-acoes">
                        <button id="btn-salvar-resultado" class="btn btn-secundario">
                            <i class="fas fa-save"></i> Salvar Resultado
                        </button>
                        <button id="btn-imprimir-resultado" class="btn btn-secundario">
                            <i class="fas fa-print"></i> Imprimir
                        </button>
                        <button id="btn-compartilhar" class="btn btn-primario">
                            <i class="fas fa-share-alt"></i> Compartilhar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Seção de Informações Adicionais -->
    <section class="section section-alt">
        <div class="container">
            <h3 class="section-title">O que fazer depois do teste?</h3>
            <div class="pos-teste-info">
                <div class="pos-teste-card">
                    <i class="fas fa-book-open"></i>
                    <h4>Conheça o Curso</h4>
                    <p>Visite a seção "O Curso" para conhecer a grade curricular, disciplinas e estrutura do curso de Licenciatura em Computação.</p>
                    <a href="sobreocurso.php" class="btn-link">Saiba mais <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="pos-teste-card">
                    <i class="fas fa-comments"></i>
                    <h4>Fale Conosco</h4>
                    <p>Tem dúvidas específicas sobre o curso? Entre em contato com nossa equipe para esclarecimentos.</p>
                    <a href="faleconosco.php" class="btn-link">Entrar em contato <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="pos-teste-card">
                    <i class="fas fa-calendar-check"></i>
                    <h4>Agende uma Visita</h4>
                    <p>Venha conhecer nossa infraestrutura, laboratórios e conversar com professores e alunos.</p>
                    <a href="faleconosco.php" class="btn-link">Agendar visita <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
		// Teste Vocacional - Lógica Completa
	document.addEventListener('DOMContentLoaded', function() {
	    const formTeste = document.getElementById('form-teste-vocacional');
	    const btnCalcular = document.getElementById('btn-calcular');
	    const btnLimpar = document.getElementById('btn-limpar');
	    const resultadoContainer = document.getElementById('resultado-teste');
	    const btnFecharResultado = document.getElementById('btn-fechar-resultado');
	    const btnSalvarResultado = document.getElementById('btn-salvar-resultado');
	    const btnImprimirResultado = document.getElementById('btn-imprimir-resultado');
	    const btnCompartilhar = document.getElementById('btn-compartilhar');
	    
	    // Elementos de progresso
	    const progressoAtual = document.getElementById('progresso-atual');
	    const progressoPorcentagem = document.getElementById('progresso-porcentagem');
	    const progressoFill = document.getElementById('progresso-fill');
	    
	    // Elementos de resultado
	    const scorePercent = document.getElementById('score-percent');
	    const resultadoCategoria = document.getElementById('resultado-categoria');
	    const resultadoDescricao = document.getElementById('resultado-descricao');
	    const recomendacoesTexto = document.getElementById('recomendacoes-texto');
	    
	    // Elementos de categorias
	    const categoria1 = document.getElementById('categoria1');
	    const categoria1Fill = document.getElementById('categoria1-fill');
	    const categoria2 = document.getElementById('categoria2');
	    const categoria2Fill = document.getElementById('categoria2-fill');
	    const categoria3 = document.getElementById('categoria3');
	    const categoria3Fill = document.getElementById('categoria3-fill');
	    const categoria4 = document.getElementById('categoria4');
	    const categoria4Fill = document.getElementById('categoria4-fill');
	    
	    // Score do círculo
	    const scoreFill = document.querySelector('.score-fill');
	    
	    // Atualizar progresso
	    function atualizarProgresso() {
	        const perguntas = document.querySelectorAll('.pergunta-item');
	        let respondidas = 0;
	        
	        perguntas.forEach(pergunta => {
	            const opcoes = pergunta.querySelectorAll('input[type="radio"]');
	            const respondida = Array.from(opcoes).some(opcao => opcao.checked);
	            if (respondida) respondidas++;
	        });
	        
	        const total = perguntas.length;
	        const porcentagem = Math.round((respondidas / total) * 100);
	        
	        progressoAtual.textContent = respondidas;
	        progressoPorcentagem.textContent = `${porcentagem}%`;
	        progressoFill.style.width = `${porcentagem}%`;
	        
	        // Mudar cor da barra conforme progresso
	        if (porcentagem < 30) {
	            progressoFill.style.background = "linear-gradient(90deg, #e74c3c, #c0392b)";
	        } else if (porcentagem < 70) {
	            progressoFill.style.background = "linear-gradient(90deg, #f1c40f, #f39c12)";
	        } else {
	            progressoFill.style.background = "linear-gradient(90deg, var(--secondary-color), #9b59b6)";
	        }
	    }
	    
	    // Adicionar evento de mudança em todas as opções
	    document.querySelectorAll('input[type="radio"]').forEach(opcao => {
	        opcao.addEventListener('change', atualizarProgresso);
	    });
	    
	    // Limpar todas as respostas
	    btnLimpar.addEventListener('click', function() {
	        if (confirm('Tem certeza que deseja limpar todas as respostas?')) {
	            document.querySelectorAll('input[type="radio"]').forEach(opcao => {
	                opcao.checked = false;
	            });
	            atualizarProgresso();
	            
	            // Fechar resultado se estiver aberto
	            resultadoContainer.style.display = 'none';
	        }
	    });
	    
	    // Calcular resultado
	    formTeste.addEventListener('submit', function(e) {
	        e.preventDefault();
	        
	        // Verificar se todas as perguntas foram respondidas
	        const perguntas = document.querySelectorAll('.pergunta-item');
	        let todasRespondidas = true;
	        
	        perguntas.forEach(pergunta => {
	            const opcoes = pergunta.querySelectorAll('input[type="radio"]');
	            const respondida = Array.from(opcoes).some(opcao => opcao.checked);
	            if (!respondida) todasRespondidas = false;
	        });
	        
	        if (!todasRespondidas) {
	            alert('Por favor, responda todas as perguntas antes de calcular o resultado.');
	            return;
	        }
	        
	        // Calcular pontuações por categoria
	        let pontuacaoCat1 = 0; // Interesse por Tecnologia (perguntas 1-7)
	        let pontuacaoCat2 = 0; // Aptidão para Ensino (perguntas 8-14)
	        let pontuacaoCat3 = 0; // Habilidades Pessoais (perguntas 15-21)
	        let pontuacaoCat4 = 0; // Valores Profissionais (perguntas 22-30)
	        
	        // Calcular pontuações
	        for (let i = 1; i <= 30; i++) {
	            const pergunta = document.querySelector(`input[name="pergunta${i}"]:checked`);
	            if (pergunta) {
	                const valor = parseInt(pergunta.value);
	                
	                if (i <= 7) {
	                    pontuacaoCat1 += valor;
	                } else if (i <= 14) {
	                    pontuacaoCat2 += valor;
	                } else if (i <= 21) {
	                    pontuacaoCat3 += valor;
	                } else {
	                    pontuacaoCat4 += valor;
	                }
	            }
	        }
	        
	        // Calcular porcentagens (cada categoria tem 7 perguntas, máximo 5 cada = 35)
	        const porcentagemCat1 = Math.round((pontuacaoCat1 / 35) * 100);
	        const porcentagemCat2 = Math.round((pontuacaoCat2 / 35) * 100);
	        const porcentagemCat3 = Math.round((pontuacaoCat3 / 35) * 100);
	        const porcentagemCat4 = Math.round((pontuacaoCat4 / 35) * 100);
	        
	        // Pontuação geral (média das categorias)
	        const pontuacaoGeral = Math.round((pontuacaoCat1 + pontuacaoCat2 + pontuacaoCat3 + pontuacaoCat4) / 120 * 100);
	        
	        // Atualizar visualização das categorias
	        categoria1.textContent = `${porcentagemCat1}%`;
	        categoria1Fill.style.width = `${porcentagemCat1}%`;
	        
	        categoria2.textContent = `${porcentagemCat2}%`;
	        categoria2Fill.style.width = `${porcentagemCat2}%`;
	        
	        categoria3.textContent = `${porcentagemCat3}%`;
	        categoria3Fill.style.width = `${porcentagemCat3}%`;
	        
	        categoria4.textContent = `${porcentagemCat4}%`;
	        categoria4Fill.style.width = `${porcentagemCat4}%`;
	        
	        // Atualizar círculo de score
	        scorePercent.textContent = `${pontuacaoGeral}%`;
	        const dashoffset = 283 - (283 * pontuacaoGeral / 100);
	        scoreFill.style.strokeDashoffset = dashoffset;
	        
	        // Determinar categoria do resultado
	        let categoria, descricao, recomendacoes;
	        
	        if (pontuacaoGeral >= 80) {
	            categoria = "Perfil Altamente Compatível";
	            descricao = "Seu perfil mostra alta afinidade com a Licenciatura em Computação. Você demonstra forte interesse por tecnologia, aptidão para ensino, habilidades pessoais adequadas e valores profissionais alinhados com a profissão.";
	            recomendacoes = `
	                <p><strong>Próximos passos recomendados:</strong></p>
	                <ul>
	                    <li>Agende uma visita à instituição para conhecer a estrutura do curso</li>
	                    <li>Converse com alunos e professores da Licenciatura em Computação</li>
	                    <li>Participe de eventos relacionados à tecnologia educacional</li>
	                    <li>Comece a explorar recursos de programação básica para se familiarizar</li>
	                    <li>Considere a possibilidade de iniciar o processo seletivo para o curso</li>
	                </ul>
	            `;
	        } else if (pontuacaoGeral >= 60) {
	            categoria = "Perfil Compatível";
	            descricao = "Seu perfil mostra boa afinidade com a Licenciatura em Computação. Você tem interesse em tecnologia e ensino, mas pode ter algumas áreas que precisam de desenvolvimento ou maior reflexão.";
	            recomendacoes = `
	                <p><strong>Próximos passos recomendados:</strong></p>
	                <ul>
	                    <li>Explore mais sobre as áreas de atuação do licenciado em computação</li>
	                    <li>Participe de uma aula experimental ou palestra sobre o tema</li>
	                    <li>Desenvolva suas habilidades em áreas com pontuação mais baixa</li>
	                    <li>Converse com profissionais da área para entender melhor o mercado</li>
	                    <li>Considere fazer um curso introdutório de programação</li>
	                </ul>
	            `;
	        } else if (pontuacaoGeral >= 40) {
	            categoria = "Perfil Moderadamente Compatível";
	            descricao = "Seu perfil mostra afinidade moderada com a Licenciatura em Computação. Você pode ter interesse em algumas áreas, mas outras podem não estar tão alinhadas com suas preferências ou habilidades.";
	            recomendacoes = `
	                <p><strong>Próximos passos recomendados:</strong></p>
	                <ul>
	                    <li>Reflita sobre quais aspectos do curso mais lhe atraem</li>
	                    <li>Explore outras áreas da computação ou da educação</li>
	                    <li>Considere fazer testes vocacionais para outras carreiras</li>
	                    <li>Busque experiências práticas em tecnologia ou ensino</li>
	                    <li>Agende uma conversa com orientador vocacional</li>
	                </ul>
	            `;
	        } else {
	            categoria = "Perfil Pouco Compatível";
	            descricao = "Seu perfil mostra baixa afinidade com a Licenciatura em Computação. As áreas de interesse, habilidades e valores avaliados não estão fortemente alinhados com as demandas desta carreira.";
	            recomendacoes = `
	                <p><strong>Recomendações:</strong></p>
	                <ul>
	                    <li>Explore outras áreas profissionais que combinem mais com seu perfil</li>
	                    <li>Considere cursos de tecnologia com foco mais técnico (bacharelado)</li>
	                    <li>Ou considere cursos de educação em outras áreas do conhecimento</li>
	                    <li>Realize outros testes vocacionais para descobrir suas verdadeiras aptidões</li>
	                    <li>Busque orientação profissional especializada</li>
	                </ul>
	            `;
	        }
	        
	        // Atualizar textos do resultado
	        resultadoCategoria.textContent = categoria;
	        resultadoDescricao.textContent = descricao;
	        recomendacoesTexto.innerHTML = recomendacoes;
	        
	        // Mostrar resultado
	        resultadoContainer.style.display = 'block';
	        
	        // Scroll para o resultado
	        resultadoContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
	    });
	    
	    // Fechar resultado
	    btnFecharResultado.addEventListener('click', function() {
	        resultadoContainer.style.display = 'none';
	    });
	    
	    // Salvar resultado (simulação)
	    btnSalvarResultado.addEventListener('click', function() {
	        const resultado = {
	            data: new Date().toLocaleDateString('pt-BR'),
	            pontuacao: scorePercent.textContent,
	            categoria: resultadoCategoria.textContent
	        };
	        
	        // Simular salvamento (em um caso real, enviaria para servidor)
	        localStorage.setItem('testeVocacionalResultado', JSON.stringify(resultado));
	        alert('Resultado salvo com sucesso! Você pode acessá-lo novamente mais tarde.');
	    });
	    
	    // Imprimir resultado
	    btnImprimirResultado.addEventListener('click', function() {
	        window.print();
	    });
	    
	    // Compartilhar resultado
	    btnCompartilhar.addEventListener('click', function() {
	        const texto = `Meu resultado no Teste Vocacional de Licenciatura em Computação: ${scorePercent.textContent} de compatibilidade - ${resultadoCategoria.textContent}`;
	        
	        if (navigator.share) {
	            navigator.share({
	                title: 'Resultado do Teste Vocacional',
	                text: texto,
	                url: window.location.href
	            });
	        } else {
	            // Fallback para copiar para área de transferência
	            navigator.clipboard.writeText(texto)
	                .then(() => alert('Resultado copiado para a área de transferência!'))
	                .catch(() => alert('Texto copiado manualmente: ' + texto));
	        }
	    });
	    
	    // Verificar se há resultado salvo
	    const resultadoSalvo = localStorage.getItem('testeVocacionalResultado');
	    if (resultadoSalvo) {
	        console.log('Resultado anterior salvo:', JSON.parse(resultadoSalvo));
	    }
	    
	    // Inicializar progresso
	    atualizarProgresso();
	});
</script>
<?php
include 'footer.php';

?>