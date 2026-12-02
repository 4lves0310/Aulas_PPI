<?php
session_start();

$usuarioDefinido = 'admin';
$senhaDefinida = '1234';
$mensagemErro = '';

if (isset($_POST['acao']) && $_POST['acao'] === 'sair') {
    session_unset();
    session_destroy();
    session_start();
}

if (isset($_POST['usuario'], $_POST['senha']) &&
    !isset($_SESSION['usuarioLogado'])) {
    $usuarioInformado = trim($_POST['usuario']);
    $senhaInformada = trim($_POST['senha']);

    if ($usuarioInformado === $usuarioDefinido && $senhaInformada === $senhaDefinida) {
        $_SESSION['usuarioLogado'] = $usuarioInformado;
    } else {
        $mensagemErro = 'Usuário ou senha incorretos.';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Login</title>
</head>
<body>
    <?php if (isset($_SESSION['usuarioLogado'])): ?>
        <h1>Tela Principal</h1>
        <p>O usuário <strong><?= htmlspecialchars($_SESSION['usuarioLogado'], ENT_QUOTES, 'UTF-8') ?></strong> está logado.</p>

        <form method="post">
            <button type="submit" name="acao" value="sair">Sair / Encerrar sessão</button>
        </form>

    <?php else: ?>
        <h1>Login</h1>

        <?php if ($mensagemErro !== ''): ?>
            <p><?= htmlspecialchars($mensagemErro, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post">
            <label for="usuario">Usuário:</label>
            <input type="text" id="usuario" name="usuario" required>

            <br><br>

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>

            <br><br>
            <button type="submit">Entrar</button>
        </form>
    <?php endif; ?>
</body>
</html>
