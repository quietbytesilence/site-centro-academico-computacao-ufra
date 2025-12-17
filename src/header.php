<?php
require 'config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Licenciatura em Computação</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" href="assets/img/logo-curso.jpg" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Botão de alternar modo -->
    <button id="theme-toggle" class="theme-toggle">
        <i class="fas fa-moon"></i>
    </button>

    <!-- Cabeçalho e navegação -->
    <header>
        <div class="container">
            <div class="header-brand">
                <a href="index.php" class="logo-link">
                    <div class="logo-icon">
                        <img src="assets/img/logo-curso.jpg" alt="Logo do Curso" class="logo-image">
                    </div>
                    <h1>Licenciatura em Computação</h1>
                </a>
            </div>
            <nav>
                <ul class="nav-menu">
                    <li><a href="sobreocurso.php" class="nav-link">O Curso</a></li>
                    <li><a href="perguntas.php" class="nav-link">Perguntas Frequentes</a></li>
                    <li><a href="sobrenos.php" class="nav-link">Sobre Nós</a></li>
                    <li><a href="faleconosco.php" class="nav-link">Fale Conosco</a></li>
                    <li><a href="testevocacional.php" class="nav-link">Teste Vocacional</a></li>
                    <li><a href="documentacoes.php" class="nav-link">Documentações</a></li>
                    <li class="nav-login">
                        <a href="login.php" class="btn-login">
                            <i class="fas fa-user-circle"></i>
                        </a>
                    </li>
                </ul>
                <button class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
            </nav>
        </div>
    </header>