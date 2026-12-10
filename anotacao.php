
<?php

require_once __DIR__ . '/../config/database.php';

class Anotacao {

    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conectar();
    }

    public function listarPorUsuario($usuario_id) {

        $sql = "SELECT * FROM anotacoes WHERE usuario_id = ? ORDER BY criado_em DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function cadastrar($usuario_id, $titulo, $conteudo) {

        $sql = "INSERT INTO anotacoes (usuario_id, titulo, conteudo) VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iss", $usuario_id, $titulo, $conteudo);

        return $stmt->execute();
    }

    public function buscarPorId($id, $usuario_id) {

        $sql = "SELECT * FROM anotacoes WHERE id = ? AND usuario_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $id, $usuario_id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function editar($id, $usuario_id, $titulo, $conteudo) {

        $sql = "UPDATE anotacoes SET titulo = ?, conteudo = ? WHERE id = ? AND usuario_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssii", $titulo, $conteudo, $id, $usuario_id);

        return $stmt->execute();
    }

    public function excluir($id, $usuario_id) {

        $sql = "DELETE FROM anotacoes WHERE id = ? AND usuario_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $id, $usuario_id);

        return $stmt->execute();
    }
}
