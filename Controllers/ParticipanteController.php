<?php
require_once "C:/Turma2/xampp/htdocs/evento/Models/Participante.php";
class ParticipanteController {
    private $participanteModel;
   
    public function __construct($pdo) {
        $this->participanteModel = new ParticipanteModel($pdo);

    }
    public function listar() {
        $participantes = $this->participanteModel->buscarTodos();
        include_once "C:/Turma2/xampp/htdocs/evento/Views/participante/listar.php";
        return;
    }

    public function buscarParticipante($id){
        $participante = $this->participanteModel->buscarParticipante($id);
        return $participante;
    }

    public function cadastrar($nome, $idade, $email, $senha){
        $this->participanteModel->cadastrar($nome, $idade, $email, $senha);
    }

    public function editar($nome, $idade, $email, $senha, $id){
        $this->participanteModel->editar($nome, $idade, $email, $senha, $id);

    }

    public function deletar($id){
        $participante = $this->participanteModel->deletar($id);
        return $participante;
    }

}


