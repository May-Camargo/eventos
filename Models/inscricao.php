<?php
class InscricaoModel {
    private $pdo;
    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function buscarTodos(){
        $stmt = $this->pdo->query("SELECT * FROM inscricoes");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function buscarInscricao($id){
        $stmt = $this->pdo->query("SELECT * FROM inscricoes WHERE id = $id");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cadastrar($nome, $evento) {
        $sql = "INSERT INTO inscricoes (nome, evento) VALUES (:nome, :evento)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nome' => $nome,
            ':evento' => $evento
        ]);
    }
    public function editar($nome, $evento, $id) {
        $sql = "UPDATE inscricoes SET nome=?, evento=? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nome, $evento, $id]);
    }

    public function deletar($id) {
        $sql = "DELETE FROM inscricoes WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
    
}