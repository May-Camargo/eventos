<?php
require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/ParticipanteController.php";
require_once "C:/Turma2/xampp/htdocs/evento/Models/Participante.php";

$participanteController = new ParticipanteController($pdo);
$participanteModel = new ParticipanteModel($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'], $_POST['email'], $_POST['idade'], $_POST['senha'])) {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $idade = (int) $_POST['idade'];
    $senha = $_POST['senha'];

    $participanteController->cadastrar($nome, $idade, $email, $senha);
    header('Location: index.php');
    exit;
}

$participantes = $participanteModel->buscarTodos();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participantes</title>
    <link rel="stylesheet" href="style.css">
    
</head>

<body>
    <nav>
        <a href="pagevento.php">Cadastrar Evento</a> <br>
         <a href="juntaos2.php">Cadastrar Junção</a> <br>
    </nav>

    <h1>Participante</h1>
    
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome completo" required>
        <input type="number" name="idade" placeholder="Idade" required min="0">
        <input type="text" name="email" placeholder="Email" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <br> 



       

 <button type="submit">➕ Cadastrar Participante</button>

 <br><br><br>

</form>

<?php if (!empty($participantes)): ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nome</th>
        <th>Idade</th>
            <th>Email</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($participantes as $participante): ?>
            <tr>
                <td><?= htmlspecialchars($participante['nome']) ?></td>
                <td><?= htmlspecialchars($participante['idade']) ?></td>
                <td><?= htmlspecialchars($participante['email']) ?></td>

                <td>
                    <form method="POST" action="../Views/participante/editar.php" style="display: inline;" onsubmit="return confirm('Editar?')">
                        <input type="hidden" name="action" value="editar_participante">
                        <input type="hidden" name="id" value="<?= $participante['id'] ?>">
                        <button type="submit">✏️</button>
                    </form>

                    <form method="POST" action="../Views/participante/deletar.php" style="display: inline;" onsubmit="return confirm('Excluir?')">
                        <input type="hidden" name="action" value="excluir_participante">
                        <input type="hidden" name="id" value="<?= $participante['id'] ?>">
                        <button type="submit">🗑️</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Nenhum participante cadastrado.</p>
<?php endif; ?>
</body>
</html>
