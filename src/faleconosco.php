<?php
include 'header.php';

?>
<main>
    <!-- Cabeçalho da Página -->
    <section id="contato-hero" class="section">
        <div class="container">
            <div class="contato-hero-content">
                <h1><i class="fas fa-envelope-open-text"></i> Fale Conosco</h1>
                <p class="hero-subtitle">Entre em contato com a Presidência do Curso de Licenciatura em Computação</p>
                <p class="hero-text">Tem dúvidas, sugestões ou precisa de informações sobre o curso? Estamos aqui para ajudar!</p>
            </div>
        </div>
    </section>

    <!-- Formulário de Contato e Informações -->
    <section id="contato-content" class="section">
        <div class="container">
            <div class="contato-grid">
                <!-- Formulário de Contato -->
                <div class="contato-form-container">
                    <h2 class="form-title"><i class="fas fa-paper-plane"></i> Envie sua Mensagem</h2>
                    <p class="form-subtitle">Responderemos em até 48 horas úteis</p>
                    
                    <form id="form-contato" class="contact-form">
                        <div class="form-group">
                            <label for="nome">
                                <i class="fas fa-user"></i> Nome Completo *
                            </label>
                            <input type="text" id="nome" name="nome" required 
                                   placeholder="Digite seu nome completo">
                            <div class="form-error" id="error-nome"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope"></i> E-mail *
                            </label>
                            <input type="email" id="email" name="email" required 
                                   placeholder="seu.email@exemplo.com">
                            <div class="form-error" id="error-email"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="telefone">
                                <i class="fas fa-phone"></i> Telefone (opcional)
                            </label>
                            <input type="tel" id="telefone" name="telefone" 
                                   placeholder="(99) 99999-9999">
                            <div class="form-error" id="error-telefone"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="assunto">
                                <i class="fas fa-tag"></i> Assunto *
                            </label>
                            <select id="assunto" name="assunto" required>
                                <option value="">Selecione um assunto</option>
                                <option value="duvidas-curso">Dúvidas sobre o curso</option>
                                <option value="informacoes-ingresso">Informações sobre ingresso</option>
                                <option value="sugestoes">Sugestões para o curso</option>
                                <option value="problemas-academicos">Problemas acadêmicos</option>
                                <option value="participacao-presidencia">Participar da Presidência</option>
                                <option value="parcerias">Proposta de parcerias</option>
                                <option value="outros">Outros assuntos</option>
                            </select>
                            <div class="form-error" id="error-assunto"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="mensagem">
                                <i class="fas fa-comment-dots"></i> Mensagem *
                            </label>
                            <textarea id="mensagem" name="mensagem" rows="6" required 
                                      placeholder="Descreva sua dúvida, sugestão ou solicitação..."></textarea>
                            <div class="form-counter">
                                <span id="contador-caracteres">0</span> / 1000 caracteres
                            </div>
                            <div class="form-error" id="error-mensagem"></div>
                        </div>
                        
                        <div class="form-group checkbox-group">
                            <input type="checkbox" id="newsletter" name="newsletter">
                            <label for="newsletter">
                                Desejo receber informações sobre eventos e novidades do curso
                            </label>
                        </div>
                        
                        <div class="form-group checkbox-group">
                            <input type="checkbox" id="termos" name="termos" required>
                            <label for="termos">
                                Concordo com a <a href="#politica-privacidade">Política de Privacidade</a> *
                            </label>
                            <div class="form-error" id="error-termos"></div>
                        </div>
                        
                        <div class="form-buttons">
                            <button type="reset" class="btn btn-secundario">
                                <i class="fas fa-redo"></i> Limpar Formulário
                            </button>
                            <button type="submit" class="btn btn-primario" id="btn-enviar">
                                <i class="fas fa-paper-plane"></i> Enviar Mensagem
                            </button>
                        </div>
                        
                        <div class="form-loading" id="form-loading">
                            <i class="fas fa-spinner fa-spin"></i> Enviando sua mensagem...
                        </div>
                    </form>
                </div>
                
                <!-- Informações de Contato e Redes Sociais -->
                <div class="contato-info-container">
                    <!-- Informações da Presidência -->
                    <div class="info-card">
                        <h3><i class="fas fa-university"></i> Presidência do CALC</h3>
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Localização</strong>
                                <p>Sala da Presidência - ICIBE/UFRA<br>Belém - Pará</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Horário de Atendimento</strong>
                                <p>Segunda a sexta: 14h às 18h<br>(Durante o período letivo)</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>E-mail Institucional</strong>
                                <p>presidencia.calc@ufra.edu.br</p>
                            </div>
                        </div>
                    </div>
                    <div class="info-card">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d644.6805123198462!2d-48.44624597830304!3d-1.4546563065771894!3m2!1i1024!2i768!4f13.1!5e1!3m2!1spt-PT!2sbr!4v1765901190611!5m2!1spt-PT!2sbr" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                    <!-- Redes Sociais -->
                    <div class="redes-card">
                        <h3><i class="fas fa-hashtag"></i> Siga-nos nas Redes</h3>
                        <p>Fique por dentro das novidades do curso</p>
                        
                        <div class="redes-grid">
                            <a href="#" class="rede-social instagram">
                                <div class="rede-icon">
                                    <i class="fab fa-instagram"></i>
                                </div>
                                <div class="rede-info">
                                    <strong>Instagram</strong>
                                    <span>@calc_ufra</span>
                                </div>
                            </a>
                            
                            <a href="#" class="rede-social whatsapp">
                                <div class="rede-icon">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                                <div class="rede-info">
                                    <strong>WhatsApp</strong>
                                    <span>Grupo de Estudantes</span>
                                </div>
                            </a>
                            
                            <a href="#" class="rede-social telegram">
                                <div class="rede-icon">
                                    <i class="fab fa-telegram"></i>
                                </div>
                                <div class="rede-info">
                                    <strong>Telegram</strong>
                                    <span>Canal de Notícias</span>
                                </div>
                            </a>
                            
                            <a href="#" class="rede-social linkedin">
                                <div class="rede-icon">
                                    <i class="fab fa-linkedin"></i>
                                </div>
                                <div class="rede-info">
                                    <strong>LinkedIn</strong>
                                    <span>Rede Profissional</span>
                                </div>
                            </a>
                            
                            <a href="#" class="rede-social youtube">
                                <div class="rede-icon">
                                    <i class="fab fa-youtube"></i>
                                </div>
                                <div class="rede-info">
                                    <strong>YouTube</strong>
                                    <span>Palestras e Eventos</span>
                                </div>
                            </a>
                            
                            <a href="#" class="rede-social email">
                                <div class="rede-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="rede-info">
                                    <strong>E-mail</strong>
                                    <span>presidencia.calc@ufra.edu.br</span>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Dicas de Contato -->
                    <div class="dicas-card">
                        <h3><i class="fas fa-lightbulb"></i> Dicas para um melhor atendimento</h3>
                        <ul>
                            <li>Para dúvidas urgentes, utilize o WhatsApp</li>
                            <li>Inclua seu número de matrícula se for aluno</li>
                            <li>Para assuntos acadêmicos formais, use o e-mail institucional</li>
                            <li>Siga-nos no Instagram para eventos em tempo real</li>
                            <li>Reuniões abertas: todas as quartas às 16h</li>
                        </ul>
                    </div>
                    
                    <!-- FAQ Rápida -->
                    <div class="faq-rapida">
                        <h3><i class="fas fa-question-circle"></i> Perguntas Frequentes</h3>
                        <div class="faq-item">
                            <div class="faq-pergunta">
                                <strong>Quanto tempo leva para receber resposta?</strong>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-resposta">
                                <p>Respondemos em até 48 horas úteis. Para urgências, utilize o WhatsApp.</p>
                            </div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-pergunta">
                                <strong>Posso agendar uma reunião presencial?</strong>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-resposta">
                                <p>Sim, entre em contato pelo WhatsApp para agendar horários.</p>
                            </div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-pergunta">
                                <strong>Como participar da Presidência do curso?</strong>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-resposta">
                                <p>Participe das reuniões abertas ou entre em contato expressando seu interesse.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Mapa de Localização -->
    <section id="mapa-localizacao" class="section section-alt">
        <div class="container">
            <h2 class="section-title"><i class="fas fa-map-marked-alt"></i> Onde nos encontrar</h2>
            <p class="section-subtitle">Localização do Instituto Ciberespacial (ICIBE) - UFRA</p>
            
            <div class="mapa-container">
                <!-- Mapa do Google Maps - Versão estática -->
                <div class="mapa-imagem">
                    <img src="https://images.unsplash.com/photo-1542744095-fcf48d80b0fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" 
                         alt="Vista aérea do campus da UFRA">
                    <div class="mapa-overlay">
                        <div class="mapa-info">
                            <h4><i class="fas fa-university"></i> Instituto Ciberespacial (ICIBE)</h4>
                            <p><i class="fas fa-map-marker-alt"></i> Av. Presidente Tancredo Neves, 2501</p>
                            <p><i class="fas fa-city"></i> Belém - PA, 66077-830</p>
                            <a href="https://maps.google.com/?q=UFRA+Belém+Pará" target="_blank" class="btn btn-primario btn-small">
                                <i class="fas fa-directions"></i> Como chegar
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="mapa-detalhes">
                    <div class="detalhe-item">
                        <i class="fas fa-bus"></i>
                        <h4>Transporte Público</h4>
                        <p>Linhas de ônibus: 637, 638, 785, 786</p>
                    </div>
                    <div class="detalhe-item">
                        <i class="fas fa-car"></i>
                        <h4>Estacionamento</h4>
                        <p>Estacionamento gratuito para visitantes</p>
                    </div>
                    <div class="detalhe-item">
                        <i class="fas fa-wheelchair"></i>
                        <h4>Acessibilidade</h4>
                        <p>Totalmente acessível para PCD</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<style>
    /* ===== Página Fale Conosco ===== */

/* Hero Section */
#contato-hero {
    background: linear-gradient(135deg, var(--primary-color), #2980b9);
    color: white;
    text-align: center;
    padding: 4rem 0;
}

#contato-hero h1 {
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
    opacity: 0.9;
}

/* Grid Principal */
.contato-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    margin-top: 2rem;
}

/* Formulário de Contato */
.contato-form-container {
    background-color: var(--bg-color);
    padding: 2.5rem;
    border-radius: 12px;
    box-shadow: var(--shadow);
}

.form-title {
    font-size: 1.8rem;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.8rem;
}

.form-subtitle {
    color: var(--text-light);
    margin-bottom: 2rem;
}

/* Estilos do Formulário */
.contact-form .form-group {
    margin-bottom: 1.8rem;
}

.contact-form label {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    margin-bottom: 0.8rem;
    font-weight: 600;
    color: var(--primary-color);
}

.contact-form label i {
    color: var(--secondary-color);
    width: 20px;
}

.contact-form input,
.contact-form select,
.contact-form textarea {
    width: 100%;
    padding: 1rem;
    border: 2px solid var(--border-color);
    border-radius: 8px;
    background-color: var(--bg-color);
    color: var(--text-color);
    font-size: 1rem;
    transition: var(--transition);
}

.contact-form input:focus,
.contact-form select:focus,
.contact-form textarea:focus {
    outline: none;
    border-color: var(--secondary-color);
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.contact-form textarea {
    resize: vertical;
    min-height: 150px;
    font-family: inherit;
}

/* Contador de caracteres */
.form-counter {
    text-align: right;
    margin-top: 0.5rem;
    font-size: 0.85rem;
    color: var(--text-light);
}

/* Checkboxes */
.checkbox-group {
    display: flex;
    align-items: flex-start;
    gap: 0.8rem;
}

.checkbox-group input[type="checkbox"] {
    width: 20px;
    height: 20px;
    margin-top: 0.2rem;
}

.checkbox-group label {
    margin-bottom: 0;
    font-weight: normal;
    color: var(--text-color);
}

.checkbox-group a {
    color: var(--secondary-color);
    text-decoration: none;
}

.checkbox-group a:hover {
    text-decoration: underline;
}

/* Botões do Formulário */
.form-buttons {
    display: flex;
    gap: 1rem;
    margin-top: 2.5rem;
}

.btn-small {
    padding: 0.6rem 1.5rem;
    font-size: 0.9rem;
}

/* Loading */
.form-loading {
    display: none;
    text-align: center;
    padding: 1rem;
    background-color: rgba(52, 152, 219, 0.1);
    border-radius: 8px;
    margin-top: 1rem;
    color: var(--secondary-color);
}

.form-loading i {
    margin-right: 0.5rem;
}

/* Erros do Formulário */
.form-error {
    color: var(--accent-color);
    font-size: 0.85rem;
    margin-top: 0.5rem;
    display: none;
}

/* Container de Informações */
.contato-info-container {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

/* Cards de Informação */
.info-card,
.redes-card,
.dicas-card,
.faq-rapida {
    background-color: var(--bg-color);
    padding: 2rem;
    border-radius: 12px;
    box-shadow: var(--shadow);
}

.info-card h3,
.redes-card h3,
.dicas-card h3,
.faq-rapida h3 {
    font-size: 1.4rem;
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.8rem;
}

/* Itens de Informação */
.info-item {
    display: flex;
    gap: 1.2rem;
    margin-bottom: 1.5rem;
    align-items: flex-start;
}

.info-item i {
    color: var(--secondary-color);
    font-size: 1.2rem;
    margin-top: 0.2rem;
    width: 24px;
}

.info-item strong {
    display: block;
    margin-bottom: 0.3rem;
    color: var(--primary-color);
}

.info-item p {
    color: var(--text-color);
    line-height: 1.5;
    margin: 0;
}

/* Redes Sociais */
.redes-card p {
    color: var(--text-light);
    margin-bottom: 1.5rem;
}

.redes-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}

.rede-social {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border-radius: 8px;
    text-decoration: none;
    color: var(--text-color);
    transition: var(--transition);
    border: 2px solid transparent;
}

.rede-social:hover {
    transform: translateY(-3px);
    background-color: var(--bg-alt);
}

.rede-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: white;
}

.rede-info {
    flex: 1;
}

.rede-info strong {
    display: block;
    font-size: 0.9rem;
    margin-bottom: 0.2rem;
}

.rede-info span {
    font-size: 0.85rem;
    color: var(--text-light);
}

/* Cores das redes sociais */
.instagram .rede-icon { background-color: #E4405F; }
.whatsapp .rede-icon { background-color: #25D366; }
.telegram .rede-icon { background-color: #0088cc; }
.linkedin .rede-icon { background-color: #0A66C2; }
.youtube .rede-icon { background-color: #FF0000; }
.email .rede-icon { background-color: var(--secondary-color); }

/* Dicas */
.dicas-card ul {
    margin-left: 1.2rem;
}

.dicas-card li {
    margin-bottom: 0.8rem;
    line-height: 1.5;
    color: var(--text-color);
}

/* FAQ Rápida */
.faq-item {
    border-bottom: 1px solid var(--border-color);
    padding-bottom: 1rem;
    margin-bottom: 1rem;
}

.faq-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.faq-pergunta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    padding: 0.5rem 0;
}

.faq-pergunta strong {
    color: var(--primary-color);
    font-size: 0.95rem;
}

.faq-pergunta i {
    color: var(--secondary-color);
    transition: transform 0.3s ease;
}

.faq-item.active .faq-pergunta i {
    transform: rotate(180deg);
}

.faq-resposta {
    padding: 0;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
}

.faq-item.active .faq-resposta {
    padding: 1rem 0 0;
    max-height: 200px;
}

.faq-resposta p {
    color: var(--text-light);
    font-size: 0.9rem;
    line-height: 1.5;
    margin: 0;
}

/* Mapa de Localização */
#mapa-localizacao {
    padding-top: 0;
}

.mapa-container {
    margin-top: 2rem;
}

.mapa-imagem {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--shadow);
    height: 400px;
}

.mapa-imagem img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.mapa-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    padding: 2rem;
    color: white;
}

.mapa-info h4 {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    margin-bottom: 1rem;
    color: white;
}

.mapa-info p {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    margin-bottom: 0.5rem;
    opacity: 0.9;
}

.mapa-info a {
    margin-top: 1rem;
}

.mapa-detalhes {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
}

.detalhe-item {
    text-align: center;
    padding: 1.5rem;
    background-color: var(--bg-color);
    border-radius: 8px;
    box-shadow: var(--shadow);
}

.detalhe-item i {
    font-size: 2rem;
    color: var(--secondary-color);
    margin-bottom: 1rem;
}

.detalhe-item h4 {
    margin-bottom: 0.5rem;
    color: var(--primary-color);
}

.detalhe-item p {
    color: var(--text-light);
    font-size: 0.9rem;
    margin: 0;
}

/* Responsividade */
@media (max-width: 992px) {
    .contato-grid {
        grid-template-columns: 1fr;
        gap: 3rem;
    }
    
    .redes-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    #contato-hero h1 {
        font-size: 2.2rem;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .contato-form-container {
        padding: 1.5rem;
    }
    
    .form-buttons {
        flex-direction: column;
    }
    
    .form-buttons .btn {
        width: 100%;
        justify-content: center;
    }
    
    .redes-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .mapa-imagem {
        height: 300px;
    }
}

@media (max-width: 576px) {
    .redes-grid {
        grid-template-columns: 1fr;
    }
    
    .mapa-detalhes {
        grid-template-columns: 1fr;
    }
    
    .info-card,
    .redes-card,
    .dicas-card,
    .faq-rapida {
        padding: 1.5rem;
    }
}
</style>
<script>
    // Validação e envio do formulário de contato
document.addEventListener('DOMContentLoaded', function() {
    const formContato = document.getElementById('form-contato');
    const btnEnviar = document.getElementById('btn-enviar');
    const formLoading = document.getElementById('form-loading');
    const contadorCaracteres = document.getElementById('contador-caracteres');
    const textareaMensagem = document.getElementById('mensagem');
    
    // Elementos de erro
    const errorElements = {
        nome: document.getElementById('error-nome'),
        email: document.getElementById('error-email'),
        telefone: document.getElementById('error-telefone'),
        assunto: document.getElementById('error-assunto'),
        mensagem: document.getElementById('error-mensagem'),
        termos: document.getElementById('error-termos')
    };
    
    // Máscara para telefone
    const telefoneInput = document.getElementById('telefone');
    if (telefoneInput) {
        telefoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.substring(0, 11);
            
            if (value.length > 10) {
                value = value.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3');
            } else if (value.length > 6) {
                value = value.replace(/^(\d{2})(\d{4})(\d{0,4})$/, '($1) $2-$3');
            } else if (value.length > 2) {
                value = value.replace(/^(\d{2})(\d{0,5})$/, '($1) $2');
            } else if (value.length > 0) {
                value = value.replace(/^(\d{0,2})/, '($1');
            }
            
            e.target.value = value;
        });
    }
    
    // Contador de caracteres
    if (textareaMensagem && contadorCaracteres) {
        textareaMensagem.addEventListener('input', function() {
            const caracteres = this.value.length;
            contadorCaracteres.textContent = caracteres;
            
            if (caracteres > 1000) {
                this.value = this.value.substring(0, 1000);
                contadorCaracteres.textContent = 1000;
                contadorCaracteres.style.color = 'var(--accent-color)';
            } else if (caracteres > 800) {
                contadorCaracteres.style.color = '#f39c12';
            } else {
                contadorCaracteres.style.color = '';
            }
        });
    }
    
    // Validação em tempo real
    function validarCampo(campo, tipo) {
        const valor = campo.value.trim();
        let valido = true;
        let mensagem = '';
        
        // Esconder erro anterior
        errorElements[campo.name].style.display = 'none';
        
        // Validações específicas
        if (campo.required && !valor) {
            valido = false;
            mensagem = 'Este campo é obrigatório';
        } else if (tipo === 'email' && valor) {
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!regex.test(valor)) {
                valido = false;
                mensagem = 'E-mail inválido';
            }
        } else if (tipo === 'telefone' && valor) {
            const apenasNumeros = valor.replace(/\D/g, '');
            if (apenasNumeros.length < 10) {
                valido = false;
                mensagem = 'Telefone inválido';
            }
        }
        
        // Aplicar estilo
        if (!valido && campo.required) {
            campo.style.borderColor = 'var(--accent-color)';
            errorElements[campo.name].textContent = mensagem;
            errorElements[campo.name].style.display = 'block';
        } else {
            campo.style.borderColor = valido ? 'var(--border-color)' : 'var(--accent-color)';
        }
        
        return valido;
    }
    
    // Eventos de validação em tempo real
    const camposValidacao = [
        { elemento: document.getElementById('nome'), tipo: 'text' },
        { elemento: document.getElementById('email'), tipo: 'email' },
        { elemento: document.getElementById('telefone'), tipo: 'telefone' },
        { elemento: document.getElementById('assunto'), tipo: 'select' },
        { elemento: document.getElementById('mensagem'), tipo: 'textarea' }
    ];
    
    camposValidacao.forEach(campo => {
        if (campo.elemento) {
            campo.elemento.addEventListener('blur', () => {
                validarCampo(campo.elemento, campo.tipo);
            });
        }
    });
    
    // Validação do checkbox de termos
    const termosCheckbox = document.getElementById('termos');
    if (termosCheckbox) {
        termosCheckbox.addEventListener('change', function() {
            errorElements.termos.style.display = this.checked ? 'none' : 'block';
        });
    }
    
    // Validação do formulário completo
    function validarFormulario() {
        let valido = true;
        
        // Validar campos individuais
        camposValidacao.forEach(campo => {
            if (campo.elemento && !validarCampo(campo.elemento, campo.tipo)) {
                valido = false;
            }
        });
        
        // Validar checkbox de termos
        if (termosCheckbox && !termosCheckbox.checked) {
            errorElements.termos.textContent = 'Você deve aceitar os termos';
            errorElements.termos.style.display = 'block';
            valido = false;
        }
        
        return valido;
    }
    
    // Envio do formulário
    formContato.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!validarFormulario()) {
            // Rolagem para o primeiro erro
            const primeiroErro = document.querySelector('.form-error[style*="display: block"]');
            if (primeiroErro) {
                primeiroErro.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }
        
        // Mostrar loading
        btnEnviar.disabled = true;
        formLoading.style.display = 'block';
        
        // Coletar dados do formulário
        const formData = {
            nome: document.getElementById('nome').value,
            email: document.getElementById('email').value,
            telefone: document.getElementById('telefone').value,
            assunto: document.getElementById('assunto').value,
            mensagem: document.getElementById('mensagem').value,
            newsletter: document.getElementById('newsletter').checked,
            dataEnvio: new Date().toISOString()
        };
        
        // Simular envio (substituir por fetch/axios em produção)
        setTimeout(() => {
            // Aqui você faria uma requisição para seu backend
            // Exemplo com fetch:
            /*
            fetch('/api/contato', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                mostrarMensagemSucesso();
            })
            .catch(error => {
                mostrarMensagemErro();
            });
            */
            
            // Simulação de sucesso
            mostrarMensagemSucesso();
            
        }, 1500);
    });
    
    // Mensagem de sucesso
    function mostrarMensagemSucesso() {
        formLoading.style.display = 'none';
        btnEnviar.disabled = false;
        
        // Criar mensagem de sucesso
        const mensagemSucesso = document.createElement('div');
        mensagemSucesso.className = 'mensagem-sucesso';
        mensagemSucesso.innerHTML = `
            <div style="
                background: linear-gradient(135deg, #2ecc71, #27ae60);
                color: white;
                padding: 2rem;
                border-radius: 8px;
                text-align: center;
                margin-top: 1rem;
            ">
                <i class="fas fa-check-circle" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <h3 style="margin-bottom: 0.5rem;">Mensagem Enviada com Sucesso!</h3>
                <p>Entraremos em contato em até 48 horas úteis.</p>
            </div>
        `;
        
        // Inserir após o formulário
        formContato.parentNode.insertBefore(mensagemSucesso, formContato.nextSibling);
        
        // Resetar formulário
        formContato.reset();
        contadorCaracteres.textContent = '0';
        contadorCaracteres.style.color = '';
        
        // Remover mensagem após 5 segundos
        setTimeout(() => {
            mensagemSucesso.remove();
        }, 5000);
    }
    
    // FAQ rápida interativa
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const pergunta = item.querySelector('.faq-pergunta');
        pergunta.addEventListener('click', () => {
            item.classList.toggle('active');
        });
    });
});
</script>
<?php
include 'footer.php';

?>