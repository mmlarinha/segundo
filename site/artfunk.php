<?php
require_once 'conexao/conexao.php';
require_once 'service/jogador.service.php';
require_once 'service/respostas.service.php';

// Determinar o tipo de música baseado no nome do arquivo
$filename = $_SERVER['SCRIPT_NAME'];
$tipoMus = "Artista/Música"; // Valor Padrão

$filename_lower = strtolower($filename);

if (strpos($filename_lower, 'art') !== false) {
    $tipoMus = "Artista";
} elseif (strpos($filename_lower, 'mus') !== false) {
    $tipoMus = "Música";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');

    // Verifica se o nome foi preenchido
    if ($nome === '') {
        echo "<script>alert('Por favor, insira seu nome.');</script>";
        return;
    }

    // Gabarito das respostas
    $gabarito = [
        'pergunta1' => '2fa',
        'pergunta2' => '6fa',
        'pergunta3' => '7fa',
        'pergunta4' => '11fa',
        'pergunta5' => '13fa'
    ];

    // Coleta respostas do usuá
    $respostas = [];
    $acertos = 0;

    foreach ($gabarito as $pergunta => $resposta_correta) {
        $resposta_usuario = $_POST[$pergunta] ?? '';
        $respostas[$pergunta] = $resposta_usuario;

        if ($resposta_usuario === $resposta_correta) {
            $acertos++;
        }
    }
        // Cria jogador
        $jogadorService = new JogadorService();
        $id_jogador = $jogadorService->cadastrarJogador($nome);

        // Salva respostas se o jogador foi cadastrado
        if ($id_jogador) {
            $respostasService = new RespostasService();
            $respostasService->registrarResposta(
                id_jogador: $id_jogador,
                acertos: $acertos,
                total_questoes: count($gabarito),
                tipoMus: $tipoMus
            );
        }

        header('Location: ranking.php');
        exit();
}
?>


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
            background-image: url('imagens/pergunta.png');
            background-size: cover; 
            min-height: 100vh;
        }
        main {
            padding: 20px;
            flex-grow: 1; 
            display: flex;             
            justify-content: center;   
            align-items: center;       
            width: 100%;
        }

        /* Container Principal do Formulário: Ocupa 100% da largura, sem margem lateral fixa */
        .form-container {
            background-color: transparent; /* Fundo branco */
            padding: 40px;
            border-radius: 12px; /* Bordas retas */
            box-shadow: none; /* Remove sombra */
            max-width: 600px; /* Ocupa toda a largura disponível */
            width: 90%;
            margin: 0; /* Remove margens automáticas */
            border-top: none; /* Remove barra superior colorida */
            color: #FFFFFF;
        }

        /* Estilo para a Seção de Título/Cabeçalho */
        .form-header h1 {
            color: #FFFFFF;
            font-size: 36px;
            margin: 0 0 10px 0;
            font-family: 'Baskerville Old Face', sans-serif;
            font-weight:700;
        }
        .form-header p {
            color: #E0E0E0;
            font-size: 16px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ccc; /* Borda divisória simples */
        }

        /* Estilo para as Perguntas: Sem cores, sem sombras, apenas borda fina */
        .question-card {
            background-color: #FFFFFF;
            padding: 24px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc; /* Borda cinza clara */
            box-shadow: none;
        }
        .question-card label {
            display: block;
            font-size: 18px;
            color: #000000;
            margin-bottom: 15px;
            font-weight: 400;
        }
        .required-star {
            color: #d93025; /* Manter a cor do asterisco para indicar obrigatoriedade */
            margin-left: 5px;
        }

        /* Estilo para Campos de Entrada de Texto */
        input[type="text"], input[type="email"], textarea {
            width: 100%;
            padding: 10px 0;
            border: none;
            border-bottom: 1px solid #ccc;
            font-size: 16px;
            transition: border-bottom-color 0.3s;
            outline: none;
            background-color: transparent;
            color: #202124;
        }
        input[type="text"]:focus, input[type="email"]:focus, textarea:focus {
            border-bottom-color: #000; /* Foco em preto */
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Estilo para Opções de Múltipla Escolha e Checkbox */
        .option {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            cursor: pointer;
            padding: 8px 0;
            transition: background-color 0.2s;
            border-radius: 0;
            color: #000000;
        }
        .option:hover {
            background-color: rgba(0, 0, 0, 0.05); /* Hover cinza claro */
        }
        .option input[type="radio"], .option input[type="checkbox"] {
            margin-right: 12px;
            transform: scale(1.2); 
            accent-color: #000; /* Cor de destaque dos botões em preto */
        }

        .navbar {
            background-color: rgba(255, 255, 255, 0.9) !important; 
            /* Arredonda os cantos inferiores da navbar, se desejar */
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
        }
        .navbar .nav-link, .navbar-brand {
            color: #000000 !important; 
        }
        .navbar .nav-link:hover {
            color: #000 !important; 
        }

        /* Estilo do Botão Enviar: Preto e Branco */
        .submit-button {
            padding: 10px 24px;
            background-color: #FFFFFF; 
            color: #000;
            border: 1px solid #000;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: background-color 0.3s, color 0.3s;
            margin-top: 20px;
        }
        .submit-button:hover {
            background-color: #000;
            color: #FFFFFF;
        }
        
        /* Estilo do Rodapé: Preto e Branco */
        .page-footer {
            background-color: rgba(255, 255, 255, 0.9); 
            color: #000000; /* Texto preto */
            padding: 15px 0;
            margin-top: auto; 
            border-top: 1px solid #ccc;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }
    </style>
</head>

<body class="d-flex flex-column vh-100">
    <nav class="navbar navbar-expand-lg bg-light">
        <div class="container-fluid">
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php">Página Inicial</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ranking.php">Ranking</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <main class="flex-grow-1">
        <div class="form-container">
            
            <div class="form-header">
                <h1>Quiz de artistas de Funk</h1>
            </div>

            <form action="#" method="POST">
                
                <div class="question-card">
                    <label for="nome">Seu nome:</label>
                    <input type="text" id="nome" name="nome">
                </div>

                <div class="question-card">
                    <label>1. Qual cantor de funk ficou conhecido nacionalmente com o hit “Baile de Favela”?<span class="required-star"></label>
                    
                    <div class="option">
                        <input type="radio" id="1fa" name="pergunta1" value="1fa" required>
                        <label for="1fa">MC Kevinho</label>
                    </div>
                    
                    <div class="option">
                        <input type="radio" id="2fa" name="pergunta1" value="2fa">
                        <label for="2fa">MC João</label>
                    </div>
                    
                    <div class="option">
                        <input type="radio" id="3fa" name="pergunta1" value="3fa">
                        <label for="3fa">MC Livinho</label>
                    </div>
                </div>


                <div class="question-card">
                    <label>2. Quem é o artista por trás do sucesso “Olha a Explosão”, que viralizou nas redes sociais e foi remixado com participação do cantor Nacho?<span class="required-star"></label>
                    
                    <div class="option">
                        <input type="radio" id="4fa" name="pergunta2" value="4fa" required>
                        <label for="4fa">MC Don Juan</label>
                    </div>
                    
                    <div class="option">
                        <input type="radio" id="5fa" name="pergunta2" value="5fa">
                        <label for="5fa">MC Lan</label>
                    </div>
                    
                    <div class="option">
                        <input type="radio" id="6fa" name="pergunta2" value="6fa">
                        <label for="6fa">MC Kevinho</label>
                    </div>
                </div>


                <div class="question-card">
                    <label>3. Qual funkeiro teve uma parceria de destaque com Anitta na música “Vai Malandra”?<span class="required-star"></label>
                    
                    <div class="option">
                        <input type="radio" id="7fa" name="pergunta3" value="7fa" required>
                        <label for="7fa">MC Zaac</label>
                    </div>
                    
                    <div class="option">
                        <input type="radio" id="8fa" name="pergunta3" value="8fa">
                        <label for="8fa">MC Fioti</label>
                    </div>
                    
                    <div class="option">
                        <input type="radio" id="9fa" name="pergunta3" value="9fa">
                        <label for="9fa">MC Livinho</label>
                    </div>
                </div>
                    <div class="question-card">
                        <label>4. Qual desses artistas lançou o hit “Agora é Tudo Meu” em parceria com o DJ Pedro Sampaio?<span class="required-star"></label>
                        
                        <div class="option">
                            <input type="radio" id="10fa" name="pergunta4" value="10fa" required>
                            <label for="10fa">MC Kekel</label>
                        </div>
                        
                        <div class="option">
                            <input type="radio" id="11fa" name="pergunta4" value="11fa">
                            <label for="11fa">MC Don Juan</label>
                        </div>
                        
                        <div class="option">
                            <input type="radio" id="12fa" name="pergunta4" value="12fa">
                            <label for="12fa">MC Livinho</label>
                        </div>
                    </div>

                    <div class="question-card">
                        <label>5. Qual funkeiro é conhecido pelo estilo sensual e pelas músicas “Fazer Falta” e “Tudo de Bom”?<span class="required-star"></label>
                        
                        <div class="option">
                            <input type="radio" id="13fa" name="pergunta5" value="13fa" required>
                            <label for="13fa">MC Livinho</label>
                        </div>
                        
                        <div class="option">
                            <input type="radio" id="14fa" name="pergunta5" value="14fa">
                            <label for="14fa">MC Gui</label>
                        </div>
                        
                        <div class="option">
                            <input type="radio" id="15fa" name="pergunta5" value="15fa">
                            <label for="15fa">MC Davi</label>
                        </div>
                    </div>
                <button type="submit" class="submit-button">Enviar</button>
            </form>
        </div>
    </main>
    
    <footer class="page-footer text-center">
        <div class="container">
            <small>© 2025 Expotify</small>
        </div>
    </footer>

    <script src="js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>