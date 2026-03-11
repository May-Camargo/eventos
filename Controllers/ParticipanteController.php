<?php
require_once "C:\Turma2\xampp\htdocs\eventos\Models\Participante.php";
class ParticipanteController {
    private $participanteModel;
   
    public function __construct($pdo) {
        $this->participanteModel = new ParticipanteModel($pdo);

    }
    public function listar() {
        $participantes = $this->participanteModel->buscarTodos();
        include_once "C:\Turma2\xampp\htdocs\eventos\Views\Participante\listar.php";
        return;
    }

    public function buscarParticipante($id){
        $participante = $this->participanteModel->buscarParticipante($id);
        return $participante;
    }

    public function cadastrar($nome, $email, $senha){
        $this->participanteModel->cadastrar($nome, $email, $senha);
    }
    
    public function editar($nome,$email, $senha, $id){
        $this->participanteModel->editar($nome, $email, $senha, $id);

    }

    public function deletar($id){
        $participante = $this->participanteModel->deletar($id);
        return $participante;
    }

}


