<?php
session_start();
require_once 'config.php';

// Verifica se o usuário é médico
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'medico') {
    header('Location: login.php');
    exit;
}

$usuario = $_SESSION['usuario']; // Detalhes do médico logado

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Coleta os dados do formulário
    $nomePaciente = $_POST['nome_paciente'];
    $medicamento = $_POST['medicamento'];
    $dosagem = $_POST['dosagem'];

    // Insere a receita no banco de dados
    $sql = "INSERT INTO receitas (nome_paciente, medicamento, dosagem, medico_id) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$nomePaciente, $medicamento, $dosagem, $usuario['id']]);

    echo "Receita enviada com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Enviar Receita</title>
</head>
<body>
    <h2>Enviar Receita Médica</h2>

    <form method="POST">
        <label for="nome_paciente">Nome do Paciente:</label><br>
        <input type="text" id="nome_paciente" name="nome_paciente" required><br><br>

        <label for="medicamento">Medicamento:</label><br>
        <input type="text" id="medicamento" name="medicamento" required><br><br>

        <label for="dosagem">Dosagem:</label><br>
        <input type="text" id="dosagem" name="dosagem" required><br><br>

        <button type="submit">Enviar Receita</button>
    </form>

    <a href="dashboard.php">Voltar para o painel</a>
</body>
</html>
