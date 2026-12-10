
<?php
require_once __DIR__ . '/../model/anotacao.php';

$model = new Anotacao();
$anotacoes = $model->listarPorUsuario($_SESSION['id']);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - NoteEasy</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>NoteEasy</h1>

    <h2>Bem-vindo(a),
        <?php echo htmlspecialchars($_SESSION['nome']); ?>!
    </h2>

    <a href="index.php?action=logout">Sair da conta</a>

    <hr>

    <h2>Nova anotação</h2>

    <?php if (isset($_SESSION['erro'])): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($_SESSION['erro']); ?>
        </p>
        <?php unset($_SESSION['erro']); ?>
    <?php endif; ?>

    <form action="index.php?action=cadastrarAnotacao" method="POST">

        <label>Título:</label>
        <input type="text" name="titulo" required>

        <br><br>

        <label>Conteúdo:</label>
        <textarea name="conteudo" required></textarea>

        <br><br>

        <button type="submit">Salvar anotação</button>

    </form>

    <hr>

    <h2>Minhas anotações</h2>

    <?php while ($anotacao = $anotacoes->fetch_assoc()): ?>

        <div>

            <h3>
                <?php echo htmlspecialchars($anotacao['titulo']); ?>
            </h3>

            <p>
                <?php echo nl2br(htmlspecialchars($anotacao['conteudo'])); ?>
            </p>

            <form action="index.php?action=editarAnotacao" method="POST">

                <input type="hidden" name="id"
                    value="<?php echo $anotacao['id']; ?>">

                <label>Editar título:</label>
                <input type="text" name="titulo"
                    value="<?php echo htmlspecialchars($anotacao['titulo']); ?>"
                    required>

                <label>Editar conteúdo:</label>
                <textarea name="conteudo" required><?php
                    echo htmlspecialchars($anotacao['conteudo']);
                ?></textarea>

                <button type="submit">Editar</button>

            </form>

            <form action="index.php?action=excluirAnotacao" method="POST">

                <input type="hidden" name="id"
                    value="<?php echo $anotacao['id']; ?>">

                <button type="submit">Excluir</button>

            </form>

        </div>

        <hr>

    <?php endwhile; ?>

</body>
</html>
