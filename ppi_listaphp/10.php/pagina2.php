<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de IMC - Medidas</title>
</head>
<body>
    <?php
    $nome = isset($_GET['nome']) ? htmlspecialchars(trim($_GET['nome']), ENT_QUOTES, 'UTF-8') : '';
    $email = isset($_GET['email']) ? htmlspecialchars(trim($_GET['email']), ENT_QUOTES, 'UTF-8') : '';
    ?>

    <h1>Informe seu peso e altura</h1>
    <p>Nome: <?= $nome ?></p>

    <form action="pagina3.php" method="post">
        <input type="hidden" name="nome" value="<?= $nome ?>">
        <input type="hidden" name="email" value="<?= $email ?>">

        <label for="peso">Peso (kg):</label>
        <input type="number" id="peso" name="peso" step="0.01" min="1" required>

        <br><br>

        <label for="altura">Altura (m):</label>
        <input type="number" id="altura" name="altura" step="0.01" min="0.1" required>

        <br><br>

        <button type="submit">Calcular IMC</button>
    </form>
</body>
</html>
