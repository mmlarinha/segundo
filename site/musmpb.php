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
        'pergunta1' => '1mm', // Rita Lee
        'pergunta2' => '4mm', // "Você é Linda" - Caetano
        'pergunta3' => '9mm', // Roberto Carlos
        'pergunta4' => '11mm', // "A Banda" - Chico Buarque
        'pergunta5' => '14mm'  // "Dengo" - Anavitória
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
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quiz MPB - Expotify</title>
    <link href="css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f0f0; 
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
        
        .form-container {
            background-color: transparent; 
            padding: 40px;
            border-radius: 12px; 
            box-shadow: none;
            max-width: 600px; 
            width: 90%; 
            margin: 0;
            border-top: none;
            color: #FFFFFF; 
        }

        .form-header h1 {
            color: #FFFFFF;
            font-size: 36px;
            margin: 0 0 10px 0;
            font-family: 'Baskerville Old Face', sans-serif; 
            font-weight: 700;
            text-align: center;
        }

        .question-card {
            background-color: #FFFFFF;
            padding: 24px;
            margin-bottom: 20px;
            border-radius: 8px; 
            border: 1px solid #ccc;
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
            color: #d93025; 
            margin-left: 5px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px 0;
            border: none;
            border-bottom: 1px solid #ccc; 
            font-size: 16px;
            outline: none;
            background-color: transparent; 
            color: #000000;
        }

        .option {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            cursor: pointer;
            padding: 8px 0;
            transition: background-color 0.2s;
            color: #000000;
        }
        .option:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }
        .option input[type="radio"] {
            margin-right: 12px;
            transform: scale(1.2); 
            accent-color: #000;
        }

        .navbar {
            background-color: rgba(255, 255, 255, 0.9) !important; 
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
        }
        .navbar .nav-link, .navbar-brand {
            color: #000000 !important; 
        }
        .navbar .nav-link:hover {
            color: #000 !important; 
        }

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

        .page-footer {
            background-color: rgba(255, 255, 255, 0.9); 
            color: #000000; 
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
                        <a class="nav-link active" href="index.php">Página Inicial</a>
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
                <h1>QUIZ DE MÚSICAS MPB</h1>
            </div>

            <form action="#" method="POST">
                
                <div class="question-card">
                    <label for="nome">Seu nome:</label>
                    <input type="text" id="nome" name="nome" required>
                </div>

                <div class="question-card">
                    <label>1. A música “Minha Vida” é de qual cantora brasileira, conhecida como a “Rainha do Rock”?<span class="required-star">*</span></label>
                    <div class="option">
                        <input type="radio" id="1mm" name="pergunta1" value="1mm" required>
                        <label for="1mm">Rita Lee</label>
                    </div>
                    <div class="option">
                        <input type="radio" id="2mm" name="pergunta1" value="2mm">
                        <label for="2mm">Gal Costa</label>
                    </div>
                    <div class="option">
                        <input type="radio" id="3mm" name="pergunta1" value="3mm">
                        <label for="3mm">Marisa Monte</label>
                    </div>
                </div>

                <div class="question-card">
                    <label>2. Qual dessas músicas é um dos maiores sucessos de Caetano Veloso?<span class="required-star">*</span></label>
                    <div class="option">
                        <input type="radio" id="4mm" name="pergunta2" value="4mm" required>
                        <label for="4mm">Você é Linda</label>
                    </div>
                    <div class="option">
                        <input type="radio" id="5mm" name="pergunta2" value="5mm">
                        <label for="5mm">Romaria</label>
                    </div>
                    <div class="option">
                        <input type="radio" id="6mm" name="pergunta2" value="6mm">
                        <label for="6mm">Paula e Bebeto</label>
                    </div>
                </div>

                <div class="question-card">
                    <label>3. Quem é o compositor da música “Detalhes”, um clássico da MPB?<span class="required-star">*</span></label>
                    <div class="option">
                        <input type="radio" id="7mm" name="pergunta3" value="7mm" required>
                        <label for="7mm">Chico Buarque</label>
                    </div>
                    <div class="option">
                        <input type="radio" id="8mm" name="pergunta3" value="8mm">
                        <label for="8mm">Caetano Veloso</label>
                    </div>
                    <div class="option">
                        <input type="radio" id="9mm" name="pergunta3" value="9mm">
                        <label for="9mm">Roberto Carlos</label>
                    </div>
                </div>

                <div class="question-card">
                    <label>4. Qual música de Chico Buarque, lançada em 1966, ficou famosa por sua melodia alegre e letra simples?<span class="required-star">*</span></label>
                    <div class="option">
                        <input type="radio" id="10mm" name="pergunta4" value="10mm" required>
                        <label for="10mm">Construção</label>
                    </div>
                    <div class="option">
                        <input type="radio" id="11mm" name="pergunta4" value="11mm">
                        <label for="11mm">A Banda</label>
                    </div>
                    <div class="option">
                        <input type="radio" id="12mm" name="pergunta4" value="12mm">
                        <label for="12mm">Apesar de Você</label>
                    </div>
                </div>

                <div class="question-card">
                    <label>5. Qual música da Anavitória ficou conhecida por sua melodia suave e versos sobre vulnerabilidade?<span class="required-star">*</span></label>
                    <div class="option">
                        <input type="radio" id="13mm" name="pergunta5" value="13mm" required>
                        <label for="13mm">Dengo</label>
                    </div>
                    <div class="option">
                        <input type="radio" id="14mm" name="pergunta5" value="14mm">
                        <label for="14mm">No Escuro</label>
                    </div>
                    <div class="option">
                        <input type="radio" id="15mm" name="pergunta5" value="15mm">
                        <label for="15mm">Agora Eu Quero Ir</label>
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
