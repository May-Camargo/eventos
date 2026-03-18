<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Evento</title>
</head>
<body>
    <form method="post">
       <label for="nome">Nome:</label>
       <input type="text" name="nome" required><br> 
       
       <label for="descricao">Descrição:</label>
       <input type="text" name="descricao" required><br> 
       
       <label for="data">Data:</label>
       <input type="date" name="data" required><br> 

       <label for="horario">Horário:</label>
       <input type="text" name="horario" required><br> 
       
       <label for="local">Local:</label>
       <input type="text" name="local" required><br> 
       
       <label for="maxparticipantes">Máximo de Participantes:</label>
       <input type="number" name="maxparticipantes" required><br> 

       <input type="submit">
    </form>
</body>
</html>

<?php

require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/EventoController.php";

$EventoController = new EventoController($pdo);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $data = $_POST['data'];
    $horario = $_POST['horario'];
    $local = $_POST['local'];
    $maxparticipantes = $_POST['maxparticipantes'];

    $EventoController->cadastrar($nome, $descricao, $data, $horario, $local, $maxparticipantes);
    header('Location: ../../index.php');
}










