
<?php

require_once __DIR__ . '/../model/anotacao.php';

class AnotacaoController {

    private $anotacaoModel;

    public function __construct() {
        $this->anotacaoModel = new Anotacao();
    }

    public function cadastrar() {

        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }

        $titulo = trim($_POST['titulo'] ?? '');
        $conteudo = trim($_POST['conteudo'] ?? '');

        if ($titulo === '' || $conteudo === '') {
            $_SESSION['erro'] = "Preencha o título e o conteúdo.";
            header("Location: index.php?action=painel");
            exit;
        }

        $this->anotacaoModel->cadastrar(
            $_SESSION['id'],
            $titulo,
            $conteudo
        );

        header("Location: index.php?action=painel");
        exit;
    }

    public function editar() {

        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $titulo = trim($_POST['titulo'] ?? '');
        $conteudo = trim($_POST['conteudo'] ?? '');

        if ($id > 0 && $titulo !== '' && $conteudo !== '') {
            $this->anotacaoModel->editar(
                $id,
                $_SESSION['id'],
                $titulo,
                $conteudo
            );
        }

        header("Location: index.php?action=painel");
        exit;
    }

    public function excluir() {

        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {
            $this->anotacaoModel->excluir(
                $id,
                $_SESSION['id']
            );
        }

        header("Location: index.php?action=painel");
        exit;
    }
}
