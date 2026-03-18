<?php

require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/EventoController.php";


$EventoController = new EventoController($pdo);

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $evento = $EventoController->buscarEvento($id);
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
       <label for="nome">Nome:</label>
       <input type="text" name="nome" value="<?=$evento['nome'];?>" required><br> 
       
       <label for="descricao">Descrição:</label>
       <input type="text" name="descricao" value="<?=$evento['descricao'];?>" required><br> 
       
       <label for="data">Data:</label>
       <input type="date" name="data" value="<?=$evento['data'];?>" required><br> 

       <label for="horario">Horário:</label>
       <input type="time" name="horario" value="<?=$evento['horario'];?>" required><br> 

       <label for="local">Local:</label>
       <input type="text" name="local" value="<?=$evento['local'];?>" required><br> 
       
       <label for="maxparticipante">Máximo de Participantes:</label>
       <input type="number" name="maxparticipante" value="<?=$evento['maxparticipante'];?>" required><br> 

       <input type="submit">
    </form>
</body>
</html>
<?php
} else {
    header('Location: listar.php');
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $data = $_POST['data'];
    $horario = $_POST['horario'];
    $local = $_POST['local'];
    $maxparticipante = $_POST['maxparticipante'];

    $EventoController->editar($nome, $descricao, $data, $horario, $local, $maxparticipante, $id);

    header('Location: ../../index.php');
}

?>








