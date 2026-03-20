<?php

require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/ParticipanteController.php";

$ParticipanteController = new ParticipanteController($pdo);

$id = $_POST['id'] ?? $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['nome'], $_POST['email'], $_POST['idade'], $_POST['senha'])
    && $id !== null) {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $idade = (int) $_POST['idade'];
    $senha = $_POST['senha'];

    $ParticipanteController->editar($nome, $idade, $email, $senha, $id);

    header('Location: ../../public/index.php');
    exit;
}

if ($id === null) {
    header('Location: ../../public/index.php');
    exit;
}

$participante = $ParticipanteController->buscarParticipante($id);
if (!$participante) {
    header('Location: ../../public/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Participante</title>
</head>
<body>
    <form method="post">
       <input type="hidden" name="id" value="<?= $participante['id']; ?>">
       <label for="nome">Nome:</label>
       <input type="text" name="nome" value="<?= htmlspecialchars($participante['nome']); ?>" required><br> 
       
       <label for="email">Email:</label>
       <input type="email" name="email" value="<?= htmlspecialchars($participante['email']); ?>" required><br> 

       <label for="idade">Idade:</label>
       <input type="number" name="idade" value="<?= (int) $participante['idade']; ?>" required min="0"><br> 

       <label for="senha">Senha:</label>
       <input type="password" name="senha" value="<?= htmlspecialchars($participante['senha']); ?>" required><br> 

       <input type="submit">
    </form>
</body>
</html>
