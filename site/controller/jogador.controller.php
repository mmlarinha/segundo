<?php
require_once 'jogador.service.php';

$service = new JogadorService();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome_jogador'] ?? '';

    if (!empty($nome)) {
        $id = $service->cadastrarJogador($nome);
        if ($id) {
            echo "Jogador cadastrado com sucesso! ID: $id";
        } else {
            echo "Erro ao cadastrar jogador.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['ranking'])) {
    $ranking = $service->listarRanking();
    foreach ($ranking as $jogador) {
        echo "{$jogador['nome_jogador']} - Acertos: {$jogador['total_acertos']}<br>";
    }
}
?>