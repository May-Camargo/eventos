<?php

require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/InscricaoController.php";


$InscricaoController = new InscricaoController($pdo);

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $inscricao = $InscricaoController->deletar($id);
    header('Location: ../../public/juntaos2.php');
} else {
    header('Location: ../../public/juntaos2.php');
}
if ($_POST['action'] == 'excluir_inscricao') {
    // código de exclusão
}
?>