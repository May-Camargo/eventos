<?php

require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/InscricaoController.php";


$InscricaoController = new InscricaoController($pdo);

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $inscricao = $InscricaoController->buscarInscricao($id);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Inscricao</title>
</head>
<body>
    <form method="post">
       <label for="nome">Nome:</label>
       <input type="text" name="nome" value="<?=$inscricao['nome'];?>" required><br> 
       
       <label for="evento">Evento:</label>
       <input type="evento" name="evento" value="<?=$inscricao['evento'];?>" required><br> 
       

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
    $email = $_POST['evento'];

    $InscricaoController->editar($nome, $evento, $id);

    header('Location: ../../index.php');
}

?>








