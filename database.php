
<?php

class Database {

    private $localhost = "localhost";
    private $username = "root";
    private $senha = "";
    private $banco = "noteasy";

    public $conn;

    public function conectar() {

        $this->conn = new mysqli(
            $this->localhost,
            $this->username,
            $this->senha,
            $this->banco
        );

        if ($this->conn->connect_error) {
            die("Erro na conexão: " . $this->conn->connect_error);
        }

        return $this->conn;
    }
}
