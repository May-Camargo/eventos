<?php

require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/ParticipanteController.php";


$ParticipanteController = new ParticipanteController($pdo);

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $participante = $ParticipanteController->deletar($id);
    header('Location: ../../index.php');
} else {
    header('Location: ../../index.php');
}
if ($_POST['action'] == 'excluir_participante') {
    // código de exclusão
}

?>