<?php
require_once 'RespostasService.php';

$service = new RespostasService();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_jogador = $_POST['id_jogador'] ?? null;
    $acertos = $_POST['acertos'] ?? null;
    $total = $_POST['total_perguntas'] ?? null;
    $musicaSelected = $_POST['musicaSelected'] ?? null;

    if ($id_jogador && $acertos !== null && $total !== null && $musicaSelected) {
        $ok = $service->registrarResposta($id_jogador, $acertos, $total, $musicaSelected);
        echo $ok ? "Resposta registrada com sucesso!" : "Erro ao registrar resposta.";
    }
}
?>