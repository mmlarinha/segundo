<!doctype html>
<html lang="en">
    
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Spotify</title>
    <link href="css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    <style>
        body{
     background-image: url('imagens/fundo.png');
    
     background-size: cover; /* Para a imagem cobrir todo o fundo */
        }
    /* 1. CONFIGURAÇÕES DE TAMANHO FIXO E AUMENTADO PARA O CARROSSEL */
    #carouselExampleFade {
        max-width: 1000px; /* Largura máxima AUMENTADA */
        width: 200%;
    }
    .carousel-inner {
        height: 650px; /* ALTURA FIXA AUMENTADA */
    }
    .carousel-item {
        height: 100%;
    }
    .carousel-item img {
        height: 100%;
        object-fit: cover;
    }
    /* 2. CSS PARA O FUNDO NEUTRO (Rodapé semitransparente do Carrossel) */
    .carousel-caption {
        /* Fundo preto semitransparente: 50% de opacidade */
        background-color: rgba(0, 0, 0, 0.5); 
        /* Garante que cubra toda a largura do rodapé */
        padding: 15px 20px; 
        bottom: 0;
        left: 0;
        right: 0;
    }
    /* Garante que o texto dentro da legenda tenha contraste */
    .carousel-caption h5, .carousel-caption p {
        color: white; 
    }
    /* Estilo para o botão com bordas arredondadas dentro do carrossel */
    .btn-rounded {
        border-radius: 50px; /* Bordas bem arredondadas */
    }
    /* Estilo para o Rodapé da Página */
    .page-footer {
        background-color: transparent; /* Cor de fundo escura, como um footer padrão */
        color: white;
        padding: 20px 0;
        margin-top: auto; /* Garante que fique no fundo */
        text-align: center;
    }
    .page-footer .btn-rounded {
        background-color: #1DB954; /* Cor verde do Spotify */
        border-color: #1DB954;
        color: white;
    }
</style>
</head>

<body class="d-flex flex-column vh-100">
    <nav class="navbar navbar-expand-lg ">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="btn btn-dark" href="ranking.php">Ranking</a>
                    </li>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 d-flex align-items-center justify-content-center">
    <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="imagens/mpb.png" class="d-block w-100" alt="Primeiro slide de carro">
                <div class="carousel-caption d-none d-md-block">
                    <h5></h5>
                    <p></p>
                    <a class="btn btn-success btn-rounded mb-2" href="mpb.php" type="button">Selecionar</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="imagens/pop.png" class="d-block w-100" alt="Segundo slide de carro">
                <div class="carousel-caption d-none d-md-block">
                    <h5></h5>
                    <p></p>
                    <a class="btn btn-light btn-rounded mb-2" href="pop.php" type="button">Selecionar</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="imagens/sertanejo.png" class="d-block w-100" alt="Terceiro slide de carro">
                <div class="carousel-caption d-none d-md-block">
                    <h5></h5>
                    <p></p>
                    <a class="btn btn-warning btn-rounded mb-2" href="sert.php" type="button">Selecionar</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="imagens/funk.png" class="d-block w-100" alt="Quarto slide de carro">
                <div class="carousel-caption d-none d-md-block">
                    <h5></h5>
                    <p></p>
                    <a class="btn btn-dark btn-rounded mb-2" href="funk.php" type="button">Selecionar</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    </main>
    <footer class="page-footer text-center">
        <div class="container">
            <div name="pagefooter"> 
                    <h5 class="text-white">Expotify: Da linha do código ao line-up de artistas</h5>
                    <small>© 2025 Expotify</small>
            </div>
        </div>
    </footer>
    <script src="js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>