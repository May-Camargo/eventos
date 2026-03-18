<?php
require_once "C:/Turma2/xampp/htdocs/evento/Models/Inscricao.php";
class InscricaoController {
    private $incricaoModel;
   
    public function __construct($pdo) {
        $this->incricaoModel = new InscricaoModel($pdo);

    }
    public function listar() {
        $incricoes = $this->incricaoModel->buscarTodos();
        include_once "C:/Turma2/xampp/htdocs/evento/Views/inscricao/listar.php";
        return;
    }

    public function buscarInscricao($id){
        $incricao = $this->incricaoModel->buscarInscricao($id);
        return $incricao;
    }

    public function cadastrar($nome, $email, $telefone){
        $this->incricaoModel->cadastrar($nome, $email, $telefone);
    }

    public function editar($nome, $email, $telefone, $id){
        $this->incricaoModel->editar($nome, $email, $telefone, $id);

    }

    public function deletar($id){
        $incricao = $this->incricaoModel->deletar($id);
        return $incricao;
    }

}


