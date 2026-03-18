<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Participante</title>
</head>
<body>
    <form method="post">
       <label for="nome">Nome:</label>
       <input type="text" name="nome" required><br> 
       
       <label for="email">Email:</label>
       <input type="email" name="email" required><br> 
       
       <label for="idade">Idade:</label>
       <input type="number" name="idade" required><br> 

       <label for="senha">Senha:</label>
       <input type="password" name="senha" required><br> 

       <input type="submit">
    </form>
</body>
</html>

<?php

require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/ParticipanteController.php";



$ParticipanteController = new ParticipanteController($pdo);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $idade = (int) $_POST['idade'];
    $senha = $_POST['senha'];

    $ParticipanteController->cadastrar($nome, $idade, $email, $senha);
    header('Location: ../../index.php');
}










