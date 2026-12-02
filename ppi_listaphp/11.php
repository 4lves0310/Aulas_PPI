<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exibir intervalo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        .numero {
            display: inline-block;
            margin: 5px;
            padding: 8px 12px;
            border: 1px solid #333;
            border-radius: 5px;
            background-color: #dbeafe;
        }
    </style>
</head>
<body>
    <h1>Exibir intervalo de números</h1>

    <form method="post">
        <label for="numeroInicial">Número inicial:</label>
        <input type="number" id="numeroInicial" name="numeroInicial" required
               value="<?= isset($_POST['numeroInicial']) ? htmlspecialchars($_POST['numeroInicial']) : '' ?>">
        <br><br>

        <label for="numeroFinal">Número final:</label>
        <input type="number" id="numeroFinal" name="numeroFinal" required
               value="<?= isset($_POST['numeroFinal']) ? htmlspecialchars($_POST['numeroFinal']) : '' ?>">
        <br><br>
        <button type="submit">Exibir números</button>
    </form>

    <?php
    if (isset($_POST['numeroInicial'], $_POST['numeroFinal'])) {
        $numeroInicial = filter_input(INPUT_POST, 'numeroInicial', FILTER_VALIDATE_INT);
        $numeroFinal = filter_input(INPUT_POST, 'numeroFinal', FILTER_VALIDATE_INT);

        if ($numeroInicial !== false && $numeroFinal !== false) {
            echo '<h2>Números do intervalo:</h2>';

            $incremento = $numeroInicial <= $numeroFinal ? 1 : -1;

            for ($numero = $numeroInicial; $numero !== $numeroFinal + $incremento; $numero += $incremento) {
                echo '<span class="numero">' . $numero . '</span>';
            }
        } else {
            echo '<p>Informe números inteiros válidos.</p>';
        }
    }
    ?>
</body>
</html>
