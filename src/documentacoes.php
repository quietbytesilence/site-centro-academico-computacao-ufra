<?php
require 'header.php';
?>

<main>
    <!-- Banner de Documentações -->
    <section id="docs-hero">
        <div class="container">
            <div class="docs-hero-content">
                <h2><i class="fas fa-folder-open"></i> Documentações do Curso</h2>
                <p>Todos os documentos oficiais, formulários e materiais de apoio para alunos, professores e interessados no curso de Licenciatura em Computação.</p>
                <div class="docs-search">
                    <input type="text" id="search-docs" placeholder="Pesquisar documentos...">
                    <button><i class="fas fa-search"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- Seção de categorias -->
    <section id="docs-categories" class="section">
        <div class="container">
            <h2 class="section-title">Categorias de Documentos</h2>
            <div class="categories-grid">
                <a href="#academicos" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Documentos Acadêmicos</h3>
                    <p>Projeto pedagógico, grade curricular, regimentos</p>
                    <span class="category-count">8 documentos</span>
                </a>
                <a href="#administrativos" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <h3>Documentos Administrativos</h3>
                    <p>Formulários, requerimentos, regulamentos</p>
                    <span class="category-count">12 documentos</span>
                </a>
                <a href="#estagio" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3>Estágio e Práticas</h3>
                    <p>Manuais, relatórios, convênios</p>
                    <span class="category-count">6 documentos</span>
                </a>
                <a href="#pesquisa" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-flask"></i>
                    </div>
                    <h3>Pesquisa e Extensão</h3>
                    <p>Editais, formulários, normas</p>
                    <span class="category-count">5 documentos</span>
                </a>
                <a href="#calendarios" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>Calendários e Prazos</h3>
                    <p>Calendários acadêmicos, cronogramas</p>
                    <span class="category-count">4 documentos</span>
                </a>
                <a href="#outros" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-archive"></i>
                    </div>
                    <h3>Outros Documentos</h3>
                    <p>Normas complementares, resoluções</p>
                    <span class="category-count">7 documentos</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Seção de todos os documentos -->
    <section id="all-docs" class="section section-alt">
        <div class="container">
            <div class="docs-header">
                <h2 class="section-title">Todos os Documentos</h2>
                <div class="docs-filter">
                    <select id="filter-category">
                        <option value="all">Todas as categorias</option>
                        <option value="academicos">Documentos Acadêmicos</option>
                        <option value="administrativos">Documentos Administrativos</option>
                        <option value="estagio">Estágio e Práticas</option>
                        <option value="pesquisa">Pesquisa e Extensão</option>
                        <option value="calendarios">Calendários e Prazos</option>
                        <option value="outros">Outros Documentos</option>
                    </select>
                    <select id="filter-type">
                        <option value="all">Todos os tipos</option>
                        <option value="pdf">PDF</option>
                        <option value="doc">DOC</option>
                        <option value="xls">XLS</option>
                        <option value="zip">ZIP</option>
                    </select>
                </div>
            </div>
            
            <div class="docs-table-container">
                <table class="docs-table">
                    <thead>
                        <tr>
                            <th>Documento</th>
                            <th>Categoria</th>
                            <th>Tipo</th>
                            <th>Tamanho</th>
                            <th>Data</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Documentos Acadêmicos -->
                        <tr data-category="academicos" data-type="pdf">
                            <td>
                                <i class="fas fa-file-pdf"></i>
                                <div class="doc-info">
                                    <strong>Projeto Pedagógico do Curso (PPC)</strong>
                                    <p>Documento completo com estrutura curricular, objetivos e metodologias do curso</p>
                                </div>
                            </td>
                            <td><span class="doc-category academicos">Acadêmico</span></td>
                            <td>PDF</td>
                            <td>2.4 MB</td>
                            <td>15/03/2024</td>
                            <td>
                                <button class="btn-download" data-file="ppc_licenciatura_2024.pdf">
                                    <i class="fas fa-download"></i> Baixar
                                </button>
                                <button class="btn-preview" data-file="ppc_licenciatura_2024.pdf">
                                    <i class="fas fa-eye"></i> Visualizar
                                </button>
                            </td>
                        </tr>
                        <tr data-category="academicos" data-type="pdf">
                            <td>
                                <i class="fas fa-file-pdf"></i>
                                <div class="doc-info">
                                    <strong>Grade Curricular 2024</strong>
                                    <p>Matriz curricular atualizada com todas as disciplinas obrigatórias e optativas</p>
                                </div>
                            </td>
                            <td><span class="doc-category academicos">Acadêmico</span></td>
                            <td>PDF</td>
                            <td>1.1 MB</td>
                            <td>10/02/2024</td>
                            <td>
                                <button class="btn-download" data-file="grade_curricular_2024.pdf">
                                    <i class="fas fa-download"></i> Baixar
                                </button>
                                <button class="btn-preview" data-file="grade_curricular_2024.pdf">
                                    <i class="fas fa-eye"></i> Visualizar
                                </button>
                            </td>
                        </tr>
                        <tr data-category="academicos" data-type="pdf">
                            <td>
                                <i class="fas fa-file-pdf"></i>
                                <div class="doc-info">
                                    <strong>Regimento do Colegiado do Curso</strong>
                                    <p>Normas e regras de funcionamento do colegiado do curso de Licenciatura em Computação</p>
                                </div>
                            </td>
                            <td><span class="doc-category academicos">Acadêmico</span></td>
                            <td>PDF</td>
                            <td>850 KB</td>
                            <td>05/01/2024</td>
                            <td>
                                <button class="btn-download" data-file="regimento_colegiado.pdf">
                                    <i class="fas fa-download"></i> Baixar
                                </button>
                                <button class="btn-preview" data-file="regimento_colegiado.pdf">
                                    <i class="fas fa-eye"></i> Visualizar
                                </button>
                            </td>
                        </tr>
                        <tr data-category="academicos" data-type="doc">
                            <td>
                                <i class="fas fa-file-word"></i>
                                <div class="doc-info">
                                    <strong>Modelo de Plano de Ensino</strong>
                                    <p>Modelo editável para elaboração de planos de ensino das disciplinas</p>
                                </div>
                            </td>
                            <td><span class="doc-category academicos">Acadêmico</span></td>
                            <td>DOC</td>
                            <td>120 KB</td>
                            <td>20/02/2024</td>
                            <td>
                                <button class="btn-download" data-file="modelo_plano_ensino.docx">
                                    <i class="fas fa-download"></i> Baixar
                                </button>
                            </td>
                        </tr>
                        
                        <!-- Documentos Administrativos -->
                        <tr data-category="administrativos" data-type="pdf">
                            <td>
                                <i class="fas fa-file-pdf"></i>
                                <div class="doc-info">
                                    <strong>Formulário de Matrícula</strong>
                                    <p>Formulário oficial para matrícula em disciplinas do curso</p>
                                </div>
                            </td>
                            <td><span class="doc-category administrativos">Administrativo</span></td>
                            <td>PDF</td>
                            <td>350 KB</td>
                            <td>12/01/2024</td>
                            <td>
                                <button class="btn-download" data-file="formulario_matricula.pdf">
                                    <i class="fas fa-download"></i> Baixar
                                </button>
                                <button class="btn-preview" data-file="formulario_matricula.pdf">
                                    <i class="fas fa-eye"></i> Visualizar
                                </button>
                            </td>
                        </tr>
                        <tr data-category="administrativos" data-type="pdf">
                            <td>
                                <i class="fas fa-file-pdf"></i>
                                <div class="doc-info">
                                    <strong>Requerimento de Trancamento</strong>
                                    <p>Formulário para solicitação de trancamento de matrícula</p>
                                </div>
                            </td>
                            <td><span class="doc-category administrativos">Administrativo</span></td>
                            <td>PDF</td>
                            <td>280 KB</td>
                            <td>12/01/2024</td>
                            <td>
                                <button class="btn-download" data-file="requerimento_trancamento.pdf">
                                    <i class="fas fa-download"></i> Baixar
                                </button>
                            </td>
                        </tr>
                        <tr data-category="administrativos" data-type="xls">
                            <td>
                                <i class="fas fa-file-excel"></i>
                                <div class="doc-info">
                                    <strong>Planilha de Controle de Frequência</strong>
                                    <p>Modelo para controle de frequência dos alunos (editável)</p>
                                </div>
                            </td>
                            <td><span class="doc-category administrativos">Administrativo</span></td>
                            <td>XLS</td>
                            <td>95 KB</td>
                            <td>08/03/2024</td>
                            <td>
                                <button class="btn-download" data-file="controle_frequencia.xlsx">
                                    <i class="fas fa-download"></i> Baixar
                                </button>
                            </td>
                        </tr>
                        
                        <!-- Estágio e Práticas -->
                        <tr data-category="estagio" data-type="pdf">
                            <td>
                                <i class="fas fa-file-pdf"></i>
                                <div class="doc-info">
                                    <strong>Manual do Estagiário 2024</strong>
                                    <p>Orientações completas para realização de estágios supervisionados</p>
                                </div>
                            </td>
                            <td><span class="doc-category estagio">Estágio</span></td>
                            <td>PDF</td>
                            <td>3.2 MB</td>
                            <td>18/02/2024</td>
                            <td>
                                <button class="btn-download" data-file="manual_estagiario_2024.pdf">
                                    <i class="fas fa-download"></i> Baixar
                                </button>
                                <button class="btn-preview" data-file="manual_estagiario_2024.pdf">
                                    <i class="fas fa-eye"></i> Visualizar
                                </button>
                            </td>
                        </tr>
                        <tr data-category="estagio" data-type="pdf">
                            <td>
                                <i class="fas fa-file-pdf"></i>
                                <div class="doc-info">
                                    <strong>Modelo de Relatório de Estágio</strong>
                                    <p>Estrutura padrão para elaboração de relatórios de estágio</p>
                                </div>
                            </td>
                            <td><span class="doc-category estagio">Estágio</span></td>
                            <td>PDF</td>
                            <td>780 KB</td>
                            <td>18/02/2024</td>
                            <td>
                                <button class="btn-download" data-file="modelo_relatorio_estagio.pdf">
                                    <i class="fas fa-download"></i> Baixar
                                </button>
                            </td>
                        </tr>
                        
                        <!-- Calendários e Prazos -->
                        <tr data-category="calendarios" data-type="pdf">
                            <td>
                                <i class="fas fa-file-pdf"></i>
                                <div class="doc-info">
                                    <strong>Calendário Acadêmico 2024</strong>
                                    <p>Cronograma completo do ano letivo de 2024</p>
                                </div>
                            </td>
                            <td><span class="doc-category calendarios">Calendário</span></td>
                            <td>PDF</td>
                            <td>1.5 MB</td>
                            <td>05/12/2023</td>
                            <td>
                                <button class="btn-download" data-file="calendario_academico_2024.pdf">
                                    <i class="fas fa-download"></i> Baixar
                                </button>
                                <button class="btn-preview" data-file="calendario_academico_2024.pdf">
                                    <i class="fas fa-eye"></i> Visualizar
                                </button>
                            </td>
                        </tr>
                        
                        <!-- Outros Documentos -->
                        <tr data-category="outros" data-type="zip">
                            <td>
                                <i class="fas fa-file-archive"></i>
                                <div class="doc-info">
                                    <strong>Biblioteca de Materiais Didáticos</strong>
                                    <p>Coleção de materiais e recursos para apoio às aulas (compactado)</p>
                                </div>
                            </td>
                            <td><span class="doc-category outros">Outros</span></td>
                            <td>ZIP</td>
                            <td>45.2 MB</td>
                            <td>22/03/2024</td>
                            <td>
                                <button class="btn-download" data-file="materiais_didaticos.zip">
                                    <i class="fas fa-download"></i> Baixar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="docs-footer">
                <p class="docs-total"><strong>42 documentos</strong> disponíveis para download</p>
                <div class="docs-pagination">
                    <button class="pagination-btn disabled"><i class="fas fa-chevron-left"></i> Anterior</button>
                    <span class="pagination-page">Página 1 de 3</span>
                    <button class="pagination-btn">Próxima <i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- Seção de instruções -->
    <section id="docs-instructions" class="section">
        <div class="container">
            <h2 class="section-title">Instruções para Download</h2>
            <div class="instructions-grid">
                <div class="instruction-card">
                    <div class="instruction-icon">
                        <i class="fas fa-download"></i>
                    </div>
                    <h3>Como Baixar</h3>
                    <p>Clique no botão "Baixar" ao lado do documento desejado. Arquivos PDF podem ser visualizados antes do download.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <h3>Formulários Editáveis</h3>
                    <p>Documentos em formatos DOC e XLS podem ser editados antes do preenchimento. Salve uma cópia em seu computador.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon">
                        <i class="fas fa-print"></i>
                    </div>
                    <h3>Impressão</h3>
                    <p>Para imprimir documentos, utilize a opção de impressão do seu navegador ou visualize o PDF primeiro.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <h3>Precisa de Ajuda?</h3>
                    <p>Em caso de problemas com downloads, entre em contato com a secretaria do curso pelo e-mail <? $email ?></p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
include 'footer.php';

?>