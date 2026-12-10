
<?php

require_once __DIR__ . '/../model/usuario.php';

class UsuarioController {

    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    public function index() {
        if (isset($_SESSION['id'])) {
            header("Location: index.php?action=painel");
            exit;
        }

        include __DIR__ . '/../view/login.php';
    }

    public function cadastro() {
        include __DIR__ . '/../view/cadastro.php';
    }

    public function salvarCadastro() {

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($nome === '' || $email === '' || $senha === '') {
            $erro = "Preencha todos os campos.";
            include __DIR__ . '/../view/cadastro.php';
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erro = "Digite um e-mail válido.";
            include __DIR__ . '/../view/cadastro.php';
            return;
        }

        if ($this->usuarioModel->buscarPorEmail($email)) {
            $erro = "Este e-mail já está cadastrado.";
            include __DIR__ . '/../view/cadastro.php';
            return;
        }

        if ($this->usuarioModel->cadastrar($nome, $email, $senha)) {
            header("Location: index.php");
            exit;
        }

        $erro = "Não foi possível realizar o cadastro.";
        include __DIR__ . '/../view/cadastro.php';
    }

    public function autenticar() {

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        $usuario = $this->usuarioModel->buscarPorEmail($email);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            session_regenerate_id(true);

            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];

            header("Location: index.php?action=painel");
            exit;
        }

        $erro = "E-mail ou senha incorretos.";
        include __DIR__ . '/../view/login.php';
    }

    public function painel() {

        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }

        include __DIR__ . '/../view/painel.php';
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();

        header("Location: index.php");
        exit;
    }
}
