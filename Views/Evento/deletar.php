<?php

require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/EventoController.php";


$EventoController = new EventoController($pdo);

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $evento = $EventoController->deletar($id);
    header('Location: ../../public/pagevento.php');
} else {
    header('Location: ../../public/pagevento.php');
}
if ($_POST['action'] == 'excluir_pagevento') {
    // código de exclusão
}

?>