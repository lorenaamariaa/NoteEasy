
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NoteEasy</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>NoteEasy</h1>
    <h2>Entre na sua conta</h2>

    <?php if (isset($erro)): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($erro); ?>
        </p>
    <?php endif; ?>

    <form action="index.php?action=autenticar" method="POST">

        <label>E-mail:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Senha:</label>
        <input type="password" name="senha" required>

        <br><br>

        <button type="submit">Entrar</button>

    </form>

    <p>
        Ainda não tem conta?
        <a href="index.php?action=cadastro">Cadastre-se</a>
    </p>

</body>
</html>

