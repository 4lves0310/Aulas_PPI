<?php
$servidor = '127.0.0.1';
$usuarioBanco = 'root';
$senhaBanco = '';
$nomeBanco = 'exercicios_php';
$portaBanco = 3307;

mysqli_report(MYSQLI_REPORT_OFF);

try {
    $conexao = new mysqli(
        $servidor,
        $usuarioBanco,
        $senhaBanco,
        $nomeBanco,
        $portaBanco
    );
} catch (mysqli_sql_exception $erro) {
    $conexao = null;
    $mensagemErro = 'Erro ao conectar ao MySQL: ' . $erro->getMessage();
}

$usuarios = [];

if ($conexao !== null && !$conexao->connect_error) {
    $conexao->set_charset('utf8mb4');

    $resultado = $conexao->query('SELECT id, nome, email, telefone FROM usuarios');

    if ($resultado) {
        while ($usuario = $resultado->fetch_assoc()) {
            $usuarios[] = $usuario;
        }
        $resultado->free();
    } else {
        $mensagemErro = 'Erro ao consultar os usuários: ' . $conexao->error;
    }

    $conexao->close();
} elseif (!isset($mensagemErro) && $conexao !== null) {
    $mensagemErro = 'Erro ao conectar ao MySQL: ' . $conexao->connect_error;
} elseif (!isset($mensagemErro)) {
    $mensagemErro = 'Não foi possível estabelecer conexão com o MySQL.';
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de usuários</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #e5e5e5;
        }
    </style>
</head>
<body>
    <h1>Usuários cadastrados</h1>

    <?php if (isset($mensagemErro)): ?>
        <p><?= htmlspecialchars($mensagemErro, ENT_QUOTES, 'UTF-8') ?></p>

    <?php elseif (empty($usuarios)): ?>
        <p>A tabela está vazia. Nenhum usuário cadastrado.</p>

    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?= htmlspecialchars($usuario['id'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($usuario['telefone'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <br>
    <a href="15.php">Cadastrar novo usuário</a>
</body>
</html>
