<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do IMC</title>
</head>
<body>
    <?php
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $peso = isset($_POST['peso']) ? (float) $_POST['peso'] : 0;
    $altura = isset($_POST['altura']) ? (float) $_POST['altura'] : 0;

    if ($nome !== '' && $email !== '' && $peso > 0 && $altura > 0) {
        $imc = $peso / ($altura * $altura);
        ?>

        <h1>Resultado do cálculo do IMC</h1>
        <p><strong>Nome:</strong> <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>E-mail:</strong> <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Peso:</strong> <?= number_format($peso, 2, ',', '.') ?> kg</p>
        <p><strong>Altura:</strong> <?= number_format($altura, 2, ',', '.') ?> m</p>
        <p><strong>IMC:</strong> <?= number_format($imc, 2, ',', '.') ?></p>

        <?php
    } else {
        echo '<p>Dados inválidos. <a href="pagina1.php">Voltar ao início</a>.</p>';
    }
    ?>

    <br>
    <a href="pagina1.php">Calcular novamente</a>
</body>
</html>
