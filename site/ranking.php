<?php
require_once 'conexao/conexao.php';

// 1. Determina o tipo de ranking
$tipo_ranking = isset($_GET['tipo']) ? $_GET['tipo'] : null;

if (!$tipo_ranking) {
    $filename = $_SERVER['SCRIPT_NAME'];
    $filename_lower = strtolower($filename);

    if (strpos($filename_lower, 'art') !== false) {
        $tipo_ranking = "Artista";
    } elseif (strpos($filename_lower, 'mus') !== false) {
        $tipo_ranking = "Música";
    } else {
        $tipo_ranking = "Geral"; // Valor padrão
    }
}

// 2. Busca os dados do ranking
try {
    $conexao = (new Conexao())->conectar();

    if ($tipo_ranking === "Geral") {
        // Ranking geral mostra todos os tipos
        $stmt = $conexao->prepare("
            SELECT j.nome_jogador, r.tipoMus, SUM(r.acertos) AS total_acertos
            FROM jogador j
            JOIN respostas r ON j.id_jogador = r.id_jogador
            GROUP BY j.id_jogador, r.tipoMus
            ORDER BY total_acertos DESC
        ");
    } else {
        // Ranking filtrado por tipo específico
        $stmt = $conexao->prepare("
            SELECT j.nome_jogador, r.tipoMus, SUM(r.acertos) AS total_acertos
            FROM jogador j
            JOIN respostas r ON j.id_jogador = r.id_jogador
            WHERE r.tipoMus = :tipo_ranking
            GROUP BY j.id_jogador, r.tipoMus
            ORDER BY total_acertos DESC
        ");
        $stmt->bindParam(':tipo_ranking', $tipo_ranking, PDO::PARAM_STR);
    }

    $stmt->execute();
    $ranking = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao buscar ranking: " . $e->getMessage());
}
?>


<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ranking</title>
    <link href="css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #fff !important;
            padding: 0;
            background-image: url('imagens/ranking.png');
            background-size: cover;
        }

        h1 {
            text-shadow: 2px 2px 4px #000;
        }
    </style>
</head>

<body class="d-flex flex-column vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                Ranking <?= htmlspecialchars($tipo_ranking) ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="index.php">Página Inicial</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container-fluid flex-grow-1 py-4">
        <div class="container">
            <h1 class="text-white mb-4">
                Classificação<?= $tipo_ranking !== "Geral" ? " - " . htmlspecialchars($tipo_ranking) : " (Geral)" ?>
            </h1>

            <div class="table-responsive">
                <table class="table table-dark table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center">#</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Tipo</th>
                            <th scope="col" class="text-end">Pontuação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($ranking)): ?>
                            <?php foreach ($ranking as $index => $jogador): ?>
                                <tr>
                                    <th scope="row" class="text-center"><?= $index + 1 ?></th>
                                    <td><?= htmlspecialchars($jogador['nome_jogador']) ?></td>
                                    <td><?= htmlspecialchars($jogador['tipoMus'] ?? $tipo_ranking) ?></td>
                                    <td class="text-end"><?= htmlspecialchars($jogador['total_acertos']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Nenhum resultado encontrado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="mt-auto py-3 text-center" style="border-top: 1px solid #282828;">
        <span class="text-muted small">© 2025 Expotify</span>
    </footer>

    <script src="js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>
