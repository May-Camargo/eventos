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

    public function cadastrar($nome, $email, $telefone) {
        $sql = "INSERT INTO inscricoes (nome, email, telefone) VALUES (:nome, :email, :telefone)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nome' => $nome,
            ':email' => $email,
            ':telefone' => $telefone
        ]);
    }
    public function editar($nome, $email, $telefone, $id) {
        $sql = "UPDATE inscricoes SET nome=?, email=?, telefone=? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nome, $email, $telefone, $id]);
    }

    public function deletar($id) {
        $sql = "DELETE FROM inscricoes WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
    
}