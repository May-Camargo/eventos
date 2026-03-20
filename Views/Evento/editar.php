<?php

require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/EventoController.php";


$EventoController = new EventoController($pdo);









$id = $_POST['id'] ?? $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['nome'], $_POST['descricao'], $_POST['data'], $_POST['horario'], $_POST['local'], $_POST['maxparticipantes'])
    && $id !== null) {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $data = trim($_POST['data']);
    $horario = trim($_POST['horario']);
    $local = trim($_POST['local']);
    $maxparticipantes = (int) $_POST['maxparticipantes'];

    $EventoController->editar($nome, $descricao, $data, $horario, $local, $maxparticipantes, $id);

    header('Location: ../../public/pagevento.php');
    exit;
}

if ($id === null) {
    header('Location: ../../public/pagevento.php');
    exit;
}

$evento = $EventoController->buscarEvento($id);
if (!$evento) {
    header('Location: ../../public/pagevento.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Evento</title>
</head>
<body>
    <form method="post">
       <input type="hidden" name="id" value="<?= $evento['id']; ?>">
       <label for="nome">Nome:</label>
       <input type="text" name="nome" value="<?= htmlspecialchars($evento['nome']); ?>" required><br> 
       
       <label for="descricao">Descrição:</label>
       <input type="text" name="descricao" value="<?= htmlspecialchars($evento['descricao']); ?>" required><br> 
       
       <label for="data">Data:</label>
       <input type="date" name="data" value="<?= htmlspecialchars($evento['data']); ?>" required><br> 

       <label for="horario">Horário:</label>
       <input type="time" name="horario" value="<?= htmlspecialchars($evento['horario']); ?>" required><br> 

       <label for="local">Local:</label>
       <input type="text" name="local" value="<?= htmlspecialchars($evento['local']); ?>" required><br> 
       
       <label for="maxparticipantes">Máximo de Participantes:</label>
       <input type="number" name="maxparticipantes" value="<?= (int) $evento['maxparticipantes']; ?>" required min="0"><br> 

       

       <input type="submit">
    </form>
</body>
</html>











