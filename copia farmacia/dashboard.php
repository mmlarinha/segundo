<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');  // Redireciona se não estiver logado
    exit;
}

$usuario = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h2>Bem-vindo, <?php echo $usuario['nome']; ?></h2>

    <?php if ($usuario['tipo'] == 'medico'): ?>
        <h3>Painel Médico</h3>
        <a href="enviar_receita.php">Enviar Receita</a><br>
        <a href="estoque.php">Gerenciar Estoque</a>
    <?php else: ?>
        <h3>Painel Paciente</h3>
        <a href="minhas_receitas.php">Minhas Receitas</a>
    <?php endif; ?>
    
    <a href="logout.php">Sair</a>
</body>
</html>
