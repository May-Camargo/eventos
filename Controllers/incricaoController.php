<?php
require_once "C:\Turma2\xampp\htdocs\eventos\Models\incricao.php";
class InscricaoController {
    private $incricaoModel;
   
    public function __construct($pdo) {
        $this->incricaoModel = new InscricaoModel($pdo);

    }
    public function listar() {
        $incricoes = $this->incricaoModel->buscarTodos();
        include_once "C:\Turma2\xampp\htdocs\eventos\Views\incricao\listar.php";
        return;
    }

    public function buscarInscricao($id){
        $incricao = $this->incricaoModel->buscarInscricao($id);
        return $incricao;
    }

    public function cadastrar($nome, $email, $senha){
        $this->incricaoModel->cadastrar($nome, $email, $senha);
    }
    
    public function editar($nome,$email, $senha, $id){
        $this->incricaoModel->editar($nome, $email, $senha, $id);

    }

    public function deletar($id){
        $incricao = $this->incricaoModel->deletar($id);
        return $incricao;
    }

}


