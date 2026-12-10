
<?php

session_start();

require_once __DIR__ . '/app/controller/usuarioController.php';
require_once __DIR__ . '/app/controller/anotacaoController.php';

$usuarioController = new UsuarioController();
$anotacaoController = new AnotacaoController();

$action = $_GET['action'] ?? 'index';

switch ($action) {

    case 'cadastro':
        $usuarioController->cadastro();
        break;

    case 'salvarCadastro':
        $usuarioController->salvarCadastro();
        break;

    case 'autenticar':
        $usuarioController->autenticar();
        break;

    case 'painel':
        $usuarioController->painel();
        break;

    case 'logout':
        $usuarioController->logout();
        break;

    case 'cadastrarAnotacao':
        $anotacaoController->cadastrar();
        break;

    case 'editarAnotacao':
        $anotacaoController->editar();
        break;

    case 'excluirAnotacao':
        $anotacaoController->excluir();
        break;

    default:
        $usuarioController->index();
        break;
}
