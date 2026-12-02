<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análise de String</title>
</head>
<body>
    <h1>Análise de String</h1>

    <form method="post">
        <label for="texto">Informe uma string:</label>
        <input
            type="text"
            id="texto"
            name="texto"
            value="<?= isset($_POST['texto']) ? htmlspecialchars($_POST['texto'], ENT_QUOTES, 'UTF-8') : '' ?>"
            required
        >
        <button type="submit">Analisar</button>
    </form>

    <?php
    if (isset($_POST['texto']) && $_POST['texto'] !== '') {
        $textoDigitado = trim($_POST['texto']);

        $tamanhoDaString = function_exists('mb_strlen')
            ? mb_strlen($textoDigitado, 'UTF-8')
            : strlen($textoDigitado);

        $textoEmMinusculas = function_exists('mb_strtolower')
            ? mb_strtolower($textoDigitado, 'UTF-8')
            : strtolower($textoDigitado);

        $textoSemAcento = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $textoEmMinusculas);
        if ($textoSemAcento === false) {
            $textoSemAcento = $textoEmMinusculas;
        }
        $letrasEncontradas = preg_replace('/[^a-z]/', '', $textoSemAcento);
        $quantidadeDeVogais = preg_match_all('/[aeiou]/', $letrasEncontradas);
        $quantidadeDeConsoantes = preg_match_all('/[bcdfghjklmnpqrstvwxyz]/', $letrasEncontradas);

        $resultadoPalindromo = ($letrasEncontradas !== '' && $letrasEncontradas === strrev($letrasEncontradas))
            ? 'Simmmmm'
            : 'Nãooooo';

        echo '<h2>Resultado</h2>'; 
        echo '<p>Tamanho da string: ' . $tamanhoDaString . ' caracteres</p>';
        echo '<p>É um palíndromo: ' . $resultadoPalindromo . '</p>';
        echo '<p>Número de vogais: ' . $quantidadeDeVogais . '</p>';
        echo '<p>Número de consoantes: ' . $quantidadeDeConsoantes . '</p>';
    }
    ?>
</body>
</html>