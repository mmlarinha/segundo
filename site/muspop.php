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
        'pergunta1' => '3pm',
        'pergunta2' => '5pm',
        'pergunta3' => '9pm',
        'pergunta4' => '12pm',
        'pergunta5' => '15pm'
    ];

    // Coleta respostas do usuário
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
            background-color: #f0f0f0; 
            padding: 0; 
            background-image: url('imagens/pergunta.png');
            background-size: cover; 
            min-height: 100vh;
        }

        /* CONFIGURAÇÃO PARA CENTRALIZAR O FORMULÁRIO (HORIZONTAL E VERTICAL) */
        main {
            padding: 20px;
            flex-grow: 1; 
            display: flex;             
            justify-content: center;   
            align-items: center;       
            width: 100%;               
        }
        
        /* Container Principal do Formulário: AGORA COM BORDAS ARREDONDADAS */
        .form-container {
            background-color: transparent; 
            padding: 40px;
            /* CORREÇÃO: Removido 'border-radius: 0;' para permitir arredondamento */
            border-radius: 12px; /* Adiciona um arredondamento suave ao contêiner */
            box-shadow: none;
            max-width: 600px; 
            width: 90%; 
            margin: 0;
            border-top: none;
            color: #FFFFFF; /* LETRA BRANCA para texto fora dos cards */
        }

        /* Estilo para a Seção de Título/Cabeçalho */
        .form-header h1 {
            color: #FFFFFF; /* LETRA BRANCA */
            font-size: 36px;
            margin: 0 0 10px 0;
            font-family: 'Baskerville Old Face', sans-serif; 
            font-weight: 700;
        }
        .form-header p {
            color: #E0E0E0; /* Cinza claro para descrição */
            font-size: 16px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ccc;
        }

        /* Estilo para as Perguntas: AGORA COM BORDAS ARREDONDADAS */
        .question-card {
            background-color: #FFFFFF; /* FUNDO TOTALMENTE BRANCO */
            padding: 24px;
            margin-bottom: 20px;
            /* CORREÇÃO: Valor de border-radius alterado para arredondar */
            border-radius: 8px; /* Cantos arredondados para os cards */
            border: 1px solid #ccc;
            box-shadow: none;
        }
        .question-card label {
            display: block;
            font-size: 18px;
            color: #000000; /* LETRA PRETA (para alto contraste dentro do card branco) */
            margin-bottom: 15px;
            font-weight: 400;
        }
        .required-star {
            color: #d93025; 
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
            color: #000000; /* LETRA PRETA */
        }
        input[type="text"]:focus, input[type="email"]:focus, textarea:focus {
            border-bottom-color: #000; 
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
            color: #000000; /* Letra preta para as opções */
        }
        .option:hover {
            background-color: rgba(0, 0, 0, 0.05); /* Hover cinza claro */
        }
        .option input[type="radio"], .option input[type="checkbox"] {
            margin-right: 12px;
            transform: scale(1.2); 
            accent-color: #000; /* Cor de destaque dos botões em preto */
        }
        
        /* Navbar */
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

        /* Estilo do Botão Enviar: COM BORDAS MAIS ARREDONDADAS */
        .submit-button {
            padding: 10px 24px;
            background-color: #FFFFFF; /* Fundo Branco */
            color: #000; /* Letra Preta */
            border: 1px solid #000; /* Borda Preta para destacar */
            /* CORREÇÃO: Aumento do valor para arredondamento mais visível */
            border-radius: 10px; 
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: background-color 0.3s, color 0.3s;
            margin-top: 20px;
        }
        .submit-button:hover {
            background-color: #000; /* No hover, volta a ser Preto */
            color: #FFFFFF; /* No hover, volta a ser Branco */
        }
        
        /* Estilo do Rodapé */
        .page-footer {
            background-color: rgba(255, 255, 255, 0.9); 
            color: #000000; 
            padding: 15px 0;
            margin-top: auto; 
            border-top: 1px solid #ccc;
            /* Arredonda os cantos superiores do rodapé, se desejar */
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
                <h1>Quiz de músicas de POP</h1>
            </div>

            <form action="#" method="POST">
                
                <div class="question-card">
                    <label for="nome">Seu nome:</label>
                    <input type="text" id="nome" name="nome">
                </div>

                <div class="question-card">
                    <label>1. Qual música da cantora Rihanna, lançada em 2007, fala sobre ter um guarda-chuva e se tornou um de seus maiores sucessos globais?<span class="required-star"></label>
                    <div class="option">
                        <input type="radio" id="1pm" name="pergunta1" value="1pm" required>
                        <label for="1pm">Diamonds</label>
                    </div>
                    
                    <div class="option">
                        <input type="radio" id="2pm" name="pergunta1" value="2pm">
                        <label for="2pm">Work</label>
                    </div>
                    
                    <div class="option">
                        <input type="radio" id="3pm" name="pergunta1" value="3pm">
                        <label for="3pm">Umbrella</label>
                    </div>
                </div>

                <div class="question-card">
                    <label>2. Qual é o nome da canção do cantor Pharrell Williams que se tornou um fenômeno mundial em 2013, 
                        sendo o tema do filme Meu Malvado Favorito 2 e celebrando a alegria?
                    <span class="required-star"></label>
                    
                    <div class="option">
                        <input type="radio" id="4pm" name="pergunta2" value="4pm" required>
                        <label for="4pm"> Get Lucky</label>
                    </div>
                    
                    <div class="option">
                        <input type="radio" id="5pm" name="pergunta2" value="5pm">
                        <label for="5pm">Happy</label>
                    </div>
                    
                    <div class="option">
                        <input type="radio" id="6pm" name="pergunta2" value="6pm">
                        <label for="6pm">Freedom</label>
                    </div>
                </div>

                <div class="question-card">
                    <label>3. Qual sucesso de 2017 do cantor e compositor Ed Sheeran é uma balada romântica que começa com a frase 
                        "I found a love for me, darling, just dive right in..."?
                    <span class="required-star"></label>

                    <div class="option">
                        <input type="radio" id="7pm" name="pergunta3" value="7pm" required>
                        <label for="7pm">Thinking Out Loud
                        </label>
                    </div>
                    
                    <div class="option">
                        <input type="radio" id="8pm" name="pergunta3" value="8pm">
                        <label for="8pm">Shape of You</label>
                    </div>
                    
                    <div class="option">
                        <input type="radio" id="9pm" name="pergunta3" value="9pm">
                        <label for="9pm">Perfect</label>
                    </div>
                </div>

                    <div class="question-card">
                        <label>4. Qual música do cantor Bruno Mars de 2014 é uma homenagem ao estilo Funk e Soul dos anos 80, 
                            com uma linha de baixo marcante e que se tornou um hino dançante?<span class="required-star"></label>
                        
                        <div class="option">
                            <input type="radio" id="10pm" name="pergunta4" value="10pm" required>
                            <label for="10pm">Just the Way You Are</label>
                        </div>
                        
                        <div class="option">
                            <input type="radio" id="11pm" name="pergunta4" value="11pm">
                            <label for="11pm">When I Was Your Man</label>
                        </div>
                        
                        <div class="option">
                            <input type="radio" id="12pm" name="pergunta4" value="12pm">
                            <label for="12pm">Uptown Funk</label>
                        </div>
                    </div>

                    <div class="question-card">
                        <label>Qual canção da cantora Lady Gaga de 2008 é famosa por seu refrão repetitivo e pelo uso de uma 
                            batida eletrônica intensa, sendo um de seus primeiros grandes sucessos mundiais?<span class="required-star"></label>
                        
                        <div class="option">
                            <input type="radio" id="13pm" name="pergunta5" value="13pm" required>
                            <label for="13pm">Poker Face</label>
                        </div>
                        
                        <div class="option">
                            <input type="radio" id="14pm" name="pergunta5" value="14pm">
                            <label for="14pm">Shallow</label>
                        </div>
                        
                        <div class="option">
                            <input type="radio" id="15pm" name="pergunta5" value="15pm">
                            <label for="15pm">Just Dance</label>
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