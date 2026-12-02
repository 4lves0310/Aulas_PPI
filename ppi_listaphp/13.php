<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operações com array</title>
</head>
<body>
    <h1>Calcular números de um array</h1>

    <form method="post">
        <label for="numeros">Informe os números separados por vírgula:</label>
        <br>
        <input
            type="text"
            id="numeros"
            name="numeros"
            placeholder="Ex.: 10, 25, 7, 42"
            value="<?= isset($_POST['numeros']) ? htmlspecialchars($_POST['numeros'], ENT_QUOTES, 'UTF-8') : '' ?>"
            required
        >
        <br><br>
        <button type="submit">Calcular</button>
    </form>

    <?php
    if (isset($_POST['numeros'])) {
        $textoNumeros = trim($_POST['numeros']);
        $valores = explode(',', $textoNumeros);
        $arrayNumeros = [];
        $numerosValidos = true;

        foreach ($valores as $valor) {
            $numero = filter_var(trim($valor), FILTER_VALIDATE_FLOAT);

            if ($numero === false) {
                $numerosValidos = false;
                break;
            }

            $arrayNumeros[] = $numero;
        }

        if ($numerosValidos && !empty($arrayNumeros)) {
            $soma = array_sum($arrayNumeros);
            $maior = max($arrayNumeros);
            $menor = min($arrayNumeros);

            echo '<h2>Resultados</h2>';
            echo '<p><strong>Array informado:</strong> [' . implode(', ', $arrayNumeros) . ']</p>';
            echo '<p><strong>Soma:</strong> ' . $soma . '</p>';
            echo '<p><strong>Maior número:</strong> ' . $maior . '</p>';
            echo '<p><strong>Menor número:</strong> ' . $menor . '</p>';
        } else {
            echo '<p>Informe apenas números válidos separados por vírgula.</p>';
        }
    }
    ?>
</body>
</html>
