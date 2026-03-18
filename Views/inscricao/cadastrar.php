<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Inscricao</title>
</head>
<body>
    <form method="post">
       <label for="nome">Nome:</label>
       <input type="text" name="nome" required><br> 
       
       <label for="email">Email:</label>
       <input type="email" name="email" required><br> 
       
       <label for="telefone">Telefone:</label>
       <input type="text" name="telefone" required><br> 

       <input type="submit">
    </form>
</body>
</html>

<?php

require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/InscricaoController.php";



$InscricaoController = new InscricaoController($pdo);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];

    $InscricaoController->cadastrar($nome, $email, $telefone);
    header('Location: ../../index.php');
}










