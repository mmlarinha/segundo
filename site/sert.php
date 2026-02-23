<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Spotify</title>
    <link href="css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    <style>
        /* Estilos Mínimos para Limpeza e Fundo Branco */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #fff !important;
            padding: 0;
            /* Sua imagem de fundo principal */
            background-image: url('imagens/musica.png');
            background-size: cover;
        }

        /* ------------------------------------------------------------- */
        /* --- INÍCIO: AJUSTES PARA NAVBAR E BOTÕES PRETO/CINZA CLARO --- */
        /* ------------------------------------------------------------- */

        /* Definindo as cores base: Preto (Padrão) e Cinza Claro (Hover) */
        :root {
            --cor-padrao: #000000;
            /* Preto */
            --cor-hover: rgba(169, 169, 169, 0.7);
            /* Cinza claro/transparente */
            --cor-texto-navbar: white;
        }

        /* A classe navbar-dark torna os links brancos por padrão */
        .navbar-dark .nav-link {
            color: var(--cor-texto-navbar) !important;
            transition: color 0.3s ease, background-color 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            /* Fundo PRETO para o link "Ranking" por padrão */
            background-color: var(--cor-padrao);
            margin-left: 0.5rem;
            /* Espaçamento entre os links */
        }

        /* Ajuste do botão 'Página Inicial' */
        .navbar-dark .btn-info {
            color: var(--cor-texto-navbar) !important;
            /* Fundo PRETO para o botão "Página Inicial" por padrão */
            background-color: var(--cor-padrao) !important;
            border-color: var(--cor-padrao) !important;
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }

        /* EFEITO HOVER PARA OS BOTÕES DA NAVBAR (Página Inicial e Ranking) - FICAM CINZA CLARO */

        /* 1. Botão "Página Inicial" (classe .btn-info) */
        .navbar-dark .btn-info:hover {
            background-color: var(--cor-hover) !important;
            /* Fundo CINZA CLARO no hover */
            border-color: var(--cor-hover) !important;
            color: white !important;
        }

        /* 2. Link "Ranking" (classe .nav-link) */
        .navbar-dark .nav-link:hover {
            background-color: var(--cor-hover);
            /* Fundo CINZA CLARO no hover */
            color: white !important;
        }
        /* ------------------------------------------------------------- */
        /* --- FIM: AJUSTES PARA NAVBAR E BOTÕES PRETO/CINZA CLARO --- */
        /* ------------------------------------------------------------- */


        /* Estilo base para o card */
        .card {
            margin-bottom: 2rem;
            /* Adiciona espaçamento entre os cards */
            border: none;
            /* Remove a borda padrão do card */
            background-color: transparent;
            /* Garante que o fundo do card seja transparente */
            overflow: hidden;
            /* Importante para o border-radius e a imagem de fundo */
            border-radius: 0.375rem;
            /* Padrão do Bootstrap */
        }

        /* Estilo para o card com imagem de fundo e conteúdo sobreposto */
        .card-with-image {
            position: relative;
            /* Altura fixa para o card (ajuste se precisar de outro valor) */
            height: 400px;
            background-size: cover;
            /* Faz a imagem de fundo cobrir o card */
            background-position: center;
            /* Centraliza a imagem de fundo */
            display: flex;
            /* Para centralizar o conteúdo */
            align-items: center;
            /* Centraliza verticalmente */
            justify-content: center;
            /* Centraliza horizontalmente */
            color: white;
            /* Cor do texto padrão para o conteúdo */
        }

        /* Camada escura sobre a imagem de fundo para melhorar a legibilidade do texto */
        .card-with-image::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            /* Camada preta com 40% de opacidade */
            z-index: 1;
            /* Fica abaixo do texto (z-index: 2) mas acima da imagem de fundo */
        }

        /* Estilo do conteúdo do card (texto e botão) */
        .card-content {
            position: relative;
            z-index: 2;
            /* Garante que o conteúdo fique acima do overlay (::before) */
        }

        .card-with-image .card-title {
            color: white;
            /* Cor do título */
            font-weight: bold;
            margin-bottom: 1rem;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.9);
            /* Sombra para o texto se destacar */
        }

        /* Estilo do botão "Selecionar" (ajustado para ser PRETO com hover CINZA CLARO, para consistência) */
        .card-with-image .btn-primary {
            background-color: var(--cor-padrao);
            /* PRETO por padrão */
            border-color: var(--cor-padrao);
            color: white;
            padding: 0.5rem 1.5rem;
            transition: background-color 0.3s ease, border-color 0.3s ease;
            text-shadow: none;
        }

        /* Hover para o botão Selecionar (CINZA CLARO) */
        .card-with-image .btn-primary:hover {
            background-color: var(--cor-hover);
            /* Cinza Claro no hover */
            border-color: var(--cor-hover);
        }
    </style>

</head>

<body class="d-flex flex-column vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="btn btn-info" href="index.php" type="submit">Página Inicial</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ranking.php">Ranking</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container d-flex flex-column flex-grow-1 align-items-center justify-content-center">

        <div class="row justify-content-center w-100">
            <div class="col-12 col-sm-8 col-md-6 col-lg-5">
                <div class="card card-with-image" style="background-image: url('imagens/artsert.png');">
                    <div class="card-content text-center">
                        <h5 class="card-title">ARTISTA</h5>
                        <a href="artsert.php" class="btn btn-primary">Selecionar</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center w-100">
            <div class="col-12 col-sm-8 col-md-6 col-lg-5">
                <div class="card card-with-image" style="background-image: url('imagens/mussert.png');">
                    <div class="card-content text-center">
                        <h5 class="card-title">MÚSICA</h5>
                        <a href="mussert.php" class="btn btn-primary">Selecionar</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script src="js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>