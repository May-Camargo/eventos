<?php

require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/InscricaoController.php";


$InscricaoController = new InscricaoController($pdo);

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $inscricao = $InscricaoController->deletar($id);
    header('Location: ../../index.php');
} else {
    header('Location: ../../index.php');
}
?>