

<?php
$mensagem = '';
$tipoMensagem = '';

$servidor = '127.0.0.1';
$usuarioBanco = 'root';
$senhaBanco = '';
$nomeBanco = 'exercicios_php';
$portaBanco = 3307;

mysqli_report(MYSQLI_REPORT_OFF);

try {
    $conexao = new mysqli($servidor, $usuarioBanco, $senhaBanco, '', $portaBanco);
} catch (mysqli_sql_exception $erro) {
    $conexao = null;
    $mensagem = 'Erro ao conectar ao MySQL: ' . $erro->getMessage();
    $tipoMensagem = 'erro';
}

if ($conexao === null) {
    // O erro de conexão já foi armazenado na variável $mensagem.
} elseif ($conexao->connect_error) {
    $mensagem = 'Erro ao conectar ao MySQL: ' . $conexao->connect_error;
    $tipoMensagem = 'erro';
} else {
    $conexao->set_charset('utf8mb4');

    if (!$conexao->query("CREATE DATABASE IF NOT EXISTS `$nomeBanco` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
        $mensagem = 'Erro ao criar o banco de dados: ' . $conexao->error;
        $tipoMensagem = 'erro';
    } elseif (!$conexao->select_db($nomeBanco)) {
        $mensagem = 'Erro ao selecionar o banco de dados: ' . $conexao->error;
        $tipoMensagem = 'erro';
    } else {
        $sqlCriarTabela = "CREATE TABLE IF NOT EXISTS usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL,
            telefone VARCHAR(30) NOT NULL
        )";

        if (!$conexao->query($sqlCriarTabela)) {
            $mensagem = 'Erro ao criar a tabela: ' . $conexao->error;
            $tipoMensagem = 'erro';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tipoMensagem !== 'erro') {
            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefone = trim($_POST['telefone'] ?? '');

            if ($nome === '' || $email === '' || $telefone === '') {
                $mensagem = 'Preencha todos os campos.';
                $tipoMensagem = 'erro';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $mensagem = 'Informe um e-mail válido.';
                $tipoMensagem = 'erro';
            } else {
                $comando = $conexao->prepare(
                    'INSERT INTO usuarios (nome, email, telefone) VALUES (?, ?, ?)'
                );

                if (!$comando) {
                    $mensagem = 'Erro ao preparar o cadastro: ' . $conexao->error;
                    $tipoMensagem = 'erro';
                } else {
                    $comando->bind_param('sss', $nome, $email, $telefone);

                    if ($comando->execute()) {
                        $mensagem = 'Usuário cadastrado com sucesso!';
                        $tipoMensagem = 'sucesso';
                    } else {
                        $mensagem = 'Erro ao inserir os dados: ' . $comando->error;
                        $tipoMensagem = 'erro';
                    }

                    $comando->close();
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de usuários</title>
</head>
<body>
    <h1>Cadastro de usuários</h1>

    <?php if ($mensagem !== ''): ?>
        <p><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>

        <br><br>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="telefone">Telefone:</label>
        <input type="text" id="telefone" name="telefone" required>

        <br><br>
        <button type="submit">Cadastrar</button>
    </form>

    <br>
    <a href="16.php">Ver usuários cadastrados</a>
</body>
</html>
