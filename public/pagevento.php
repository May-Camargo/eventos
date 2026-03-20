<?php
require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/EventoController.php";
require_once "C:/Turma2/xampp/htdocs/evento/Models/Evento.php";

$eventoController = new EventoController($pdo);
$eventoModel = new EventoModel($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'], $_POST['descricao'], $_POST['data'], $_POST['local'], $_POST['maxparticipantes'])) {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $local = trim($_POST['local']);
    $maxparticipantes = (int) $_POST['maxparticipantes'];

    $dataInput = $_POST['data'];
    $data = '';
    $horario = '';

    if ($dataInput !== '') {
        $dateTime = DateTime::createFromFormat('Y-m-d\TH:i', $dataInput);

        if (!$dateTime) {
            $dateTime = DateTime::createFromFormat('Y-m-d\TH:i:s', $dataInput);
        }

        if (!$dateTime) {
            $timestamp = strtotime($dataInput);
            if ($timestamp !== false) {
                $dateTime = new DateTime();
                $dateTime->setTimestamp($timestamp);
            }
        }

        if ($dateTime) {
            $data = $dateTime->format('Y-m-d');
            $horario = $dateTime->format('H:i:s');
        }
    }

    $eventoController->cadastrar($nome, $descricao, $data, $horario, $local, $maxparticipantes);
    header('Location: pagevento.php');
    exit;
}

$eventos = $eventoModel->buscarTodos();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <nav>
        <a href="juntaos2.php">Cadastrar Junção</a> <br>
         <a href="index.php">Cadastrar Participante</a> <br><br>
    </nav>

    <h1>Eventos</h1>
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome do Evento" required>
        <input type="text" name="descricao" placeholder="Descrição" required>
        <input type="datetime-local" name="data" required>
        <input type="text" name="local" placeholder="Local" required>
        <input type="number" name="maxparticipantes" placeholder="Máximo de Participantes" required>
        <button type="submit">➕ Cadastrar Evento</button>
    </form>

    <?php if (!empty($eventos)): ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Data</th>
                <th>Horário</th>
                <th>Local</th>
                <th>Máximo</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($eventos as $evento): ?>
                <tr>
                    <td><?= htmlspecialchars($evento['nome']) ?></td>
                    <td><?= htmlspecialchars($evento['descricao']) ?></td>
                    <td><?= htmlspecialchars($evento['data']) ?></td>
                    <td><?= htmlspecialchars($evento['horario']) ?></td>
                    <td><?= htmlspecialchars($evento['local']) ?></td>
                    <td><?= htmlspecialchars($evento['maxparticipantes']) ?></td>
                <td>

                <form method="POST" action="../Views/Evento/editar.php" style="display: inline;" onsubmit="return confirm('Editar?')">
                                <input type="hidden" name="action" value="editar_evento">
                                <input type="hidden" name="id" value="<?= $evento['id'] ?>">
                                <button type="submit" >✏️</button>
                            </form>
                            
                            <form method="POST" action="../Views/Evento/deletar.php" style="display: inline;" onsubmit="return confirm('Excluir?')">
                                <input type="hidden" name="action" value="excluir_evento">
                                <input type="hidden" name="id" value="<?= $evento['id'] ?>">
                                <button type="submit" >🗑️</button>
 
                                 </form>
                </td>
                </tr>               
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Nenhum evento cadastrado.</p>
    <?php endif; ?>
</body>
</html>
