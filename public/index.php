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
        <a href="pagevento.php">Cadastrar Evento</a>
    </nav>

    <h1>Participante</h1>
    
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome completo" required>
        <input type="number" name="telefone" placeholder="Telefone" required min="0">
        <input type="text" name="email" placeholder="Email" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <br> 

<h1>Selecione seu evento</h1>

        <input type="checkbox" id="evento1" name="evento1" value="teatro">
        <label for="evento1">Teatro</label><br>
        <input type="checkbox" id="evento2" name="evento2" value="leitura">
        <label for="evento2">Leitura</label><br>
        <input type="checkbox" id="evento3" name="evento3" value="cinema">
        <label for="evento3">Cinema</label>
        <input type="checkbox" id="evento4" name="evento4" value="musica">
        <label for="evento4">Música</label><br>
        <input type="checkbox" id="evento5" name="evento5" value="dança">
        <label for="evento5">Dança</label><br>
        <input type="checkbox" id="evento6" name="evento6" value="artes">
        <label for="evento6">Artes</label>
        <input type="checkbox" id="evento7" name="evento7" value="gastronomia">
        <label for="evento7">Gastronomia</label><br>
        <input type="checkbox" id="evento8" name="evento8" value="esportes">
        <label for="evento8">Esportes</label><br>
        <input type="checkbox" id="evento9" name="evento9" value="tecnologia">
        <label for="evento9">Tecnologia</label>

 <button type="submit">➕ Cadastrar Participante</button>

 <br><br><br>

</form>

<?php if (!empty($participantes)): ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nome</th>
            <th>Telefone</th>
            <th>Email</th>
            <th>Evento escolhido</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($participantes as $participante): ?>
            <tr>
                <td><?= htmlspecialchars($participante['nome']) ?></td>
                <td><?= htmlspecialchars($participante['idade']) ?></td>
                <td><?= htmlspecialchars($participante['email']) ?></td>
                <td><?= htmlspecialchars($participante['selecioneseuevento']) ?></td>

                <td>
                    <form method="POST" style="display: inline;" onsubmit="return confirm('Editar?')">
                        <input type="hidden" name="action" value="editar_participante">
                        <input type="hidden" name="id" value="<?= $participante['id'] ?>">
                        <button type="submit">✏️</button>
                    </form>

                    <form method="POST" style="display: inline;" onsubmit="return confirm('Excluir?')">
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
