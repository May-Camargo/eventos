<?php

require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/ParticipanteController.php";


$ParticipanteController = new ParticipanteController($pdo);

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $participante = $ParticipanteController->deletar($id);
    header('Location: ../../public/index.php');
} else {
    header('Location: ../../public/index.php');
}
if ($_POST['action'] == 'excluir_participante') {
    // código de exclusão
}

?>