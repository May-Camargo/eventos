<?php
require_once "C:/Turma2/xampp/htdocs/evento/Models/Evento.php";
class EventoController {
    private $eventoModel;
   
    public function __construct($pdo) {
        $this->eventoModel = new EventoModel($pdo);

    }
    public function listar() {
        $eventos = $this->eventoModel->buscarTodos();
        include_once "C:/Turma2/xampp/htdocs/evento/Views/Evento/listar.php";
        return;
    }

    public function buscarEvento($id){
        $evento = $this->eventoModel->buscarEvento($id);
        return $evento;
    }

    public function cadastrar($nome, $descricao, $data, $horario, $local, $maxparticipantes){
        $this->eventoModel->cadastrar($nome, $descricao, $data, $horario, $local, $maxparticipantes);
    }

    public function editar($nome, $descricao, $data, $horario, $local, $maxparticipantes, $id){
        $this->eventoModel->editar($nome, $descricao, $data, $horario, $local, $maxparticipantes, $id);

    }

    public function deletar($id){
        $evento = $this->eventoModel->deletar($id);
        return $evento;
    }

}


