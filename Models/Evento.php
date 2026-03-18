<?php
class EventoModel {
    private $pdo;
    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function buscarTodos(){
        $stmt = $this->pdo->query("SELECT * FROM eventos");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarEvento($id){
        $stmt = $this->pdo->query("SELECT * FROM eventos WHERE id = $id");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cadastrar($nome, $descricao, $data, $horario, $local, $maxparticipantes) {
        $sql = "INSERT INTO eventos (nome, descricao, data, horario, local, maxparticipantes) VALUES (:nome, :descricao, :data, :horario, :local, :maxparticipantes)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nome' => $nome,
            ':descricao' => $descricao,
            ':data' => $data,
            ':horario' => $horario,
            ':local' => $local,
            ':maxparticipantes' => $maxparticipantes
        ]);
    }
    public function editar($nome, $descricao, $data, $horario, $local, $maxparticipantes, $id) {
        $sql = "UPDATE eventos SET nome=?, descricao=?, data=?, horario=?, local=?, maxparticipantes=? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nome, $descricao, $data, $horario, $local, $maxparticipantes, $id]);
    }

    public function deletar($id) {
        $sql = "DELETE FROM eventos WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
    
}
