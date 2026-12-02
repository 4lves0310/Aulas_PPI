<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classificação de triângulos</title>
</head>
<body>
    <h1>Classificador de triângulos</h1>

    <form method="post">
        <label for="ladoA">Primeiro lado:</label>
        <input type="number" id="ladoA" name="ladoA" step="any" min="0.01" required
               value="<?= isset($_POST['ladoA']) ? htmlspecialchars($_POST['ladoA']) : '' ?>">

        <br><br>

        <label for="ladoB">Segundo lado:</label>
        <input type="number" id="ladoB" name="ladoB" step="any" min="0.01" required
               value="<?= isset($_POST['ladoB']) ? htmlspecialchars($_POST['ladoB']) : '' ?>">

        <br><br>

        <label for="ladoC">Terceiro lado:</label>
        <input type="number" id="ladoC" name="ladoC" step="any" min="0.01" required
               value="<?= isset($_POST['ladoC']) ? htmlspecialchars($_POST['ladoC']) : '' ?>">

        <br><br>
        <button type="submit">Classificar</button>
    </form>

    <?php
    if (isset($_POST['ladoA'], $_POST['ladoB'], $_POST['ladoC'])) {
        $ladoA = filter_input(INPUT_POST, 'ladoA', FILTER_VALIDATE_FLOAT);
        $ladoB = filter_input(INPUT_POST, 'ladoB', FILTER_VALIDATE_FLOAT);
        $ladoC = filter_input(INPUT_POST, 'ladoC', FILTER_VALIDATE_FLOAT);

        if ($ladoA !== false && $ladoB !== false && $ladoC !== false &&
            $ladoA > 0 && $ladoB > 0 && $ladoC > 0) {

            if ($ladoA + $ladoB > $ladoC &&
                $ladoA + $ladoC > $ladoB &&
                $ladoB + $ladoC > $ladoA) {

                if ($ladoA == $ladoB && $ladoB == $ladoC) {
                    $classificacao = 'Equilátero';
                } elseif ($ladoA == $ladoB || $ladoA == $ladoC || $ladoB == $ladoC) {
                    $classificacao = 'Isósceles';
                } else {
                    $classificacao = 'Escaleno';
                }

                echo '<h2>Resultado: ' . $classificacao . '</h2>';
            } else {
                echo '<h2>Os valores informados não podem formar um triângulo.</h2>';
            }
        } else {
            echo '<h2>Informe três números positivos válidos.</h2>';
        }
    }
    ?>
</body>
</html>
