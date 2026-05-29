<?php
require_once "Conexao.php";

class PessoaDAO {
    private $conn; // Conexão com o banco

    // Construtor: obtém a conexão
    public function __construct() {
        $this->conn = Conexao::getConexao();
    }

    // CREATE - Insere uma Pessoa no banco
    public function create(Pessoa $p) {
        $sql = "INSERT INTO pessoa (nome, cpf, email, idade)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            $p->getNome(),     // nome
            $p->getCpf(),      // cpf
            $p->getEmail(),    // email
            $p->getIdade()     // idade
        ]);

        $p->setId($this->conn->lastInsertId()); // ID gerado
        return $p; // retorna o objeto com o ID preenchido
    }
}
?>