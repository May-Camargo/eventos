<?php
require_once "C:\Turma2\xampp\htdocs\eventos\Models\Evento.php";
class EventoController {
    private $eventoModel;
   
    public function __construct($pdo) {
        $this->eventoModel = new EventoModel($pdo);

    }
    public function listar() {
        $eventos = $this->eventoModel->buscarTodos();
        include_once "C:\Turma2\xampp\htdocs\eventos\Views\Evento\listar.php";
        return;
    }

    public function buscarEvento($id){
        $evento = $this->eventoModel->buscarEvento($id);
        return $evento;
    }

    public function cadastrar($nome, $email, $senha){
        $this->eventoModel->cadastrar($nome, $email, $senha);
    }
    
    public function editar($nome,$email, $senha, $id){
        $this->eventoModel->editar($nome, $email, $senha, $id);

    }

    public function deletar($id){
        $evento = $this->eventoModel->deletar($id);
        return $evento;
    }

}


