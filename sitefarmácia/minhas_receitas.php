<?php
session_start();
require_once 'config.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$usuario = $_SESSION['usuario']; // Detalhes do usuário logado

// Buscar receitas do médico (se for médico) ou do paciente (se for paciente)
if ($usuario['tipo'] == 'medico') {
    $sql = "SELECT * FROM receitas WHERE medico_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$usuario['id']]);
    $receitas = $stmt->fetchAll();
} else {
    $sql = "SELECT * FROM receitas WHERE nome_paciente = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$usuario['nome']]);
    $receitas = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Minhas Receitas</title>
</head>
<body>
    <h2>Minhas Receitas</h2>

    <table border="1">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Medicamento</th>
                <th>Dosagem</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($receitas) > 0): ?>
                <?php foreach ($receitas as $receita): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($receita['nome_paciente']); ?></td>
                        <td><?php echo htmlspecialchars($receita['medicamento']); ?></td>
                        <td><?php echo htmlspecialchars($receita['dosagem']); ?></td>
                        <td><?php echo htmlspecialchars($receita['data_criacao']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Nenhuma receita encontrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
