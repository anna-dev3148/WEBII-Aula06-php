<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receitas Cadastradas</title>
</head>
<body>
    <h2>Receitas Cadastradas</h2>
    <a href="index.html">Cadastrar nova receita</a>
    <hr>

    <?php
    if (file_exists("receitas.md")) {
        $aberto = fopen("receitas.md", "r");

        while (!feof($aberto)) {
            $linha = fgets($aberto);

            if (str_starts_with($linha, 'n: ')) {
                echo "<h3>" . substr($linha, 3) . "</h3>";
            }
            if (str_starts_with($linha, 'f: ')) {
                $caminho = trim(substr($linha, 3));
                echo "<img src='$caminho' width='250px'><br>";
            }
            if (str_starts_with($linha, 'i: ')) {
                echo "<p><strong>Ingredientes:</strong><br>" . substr($linha, 3) . "</p>";
            }
            if (str_starts_with($linha, 'm: ')) {
                echo "<p><strong>Modo de preparo:</strong><br>" . substr($linha, 3) . "</p><hr>";
            }
        }
        fclose($aberto);
    } else {
        echo "<p>Nenhuma receita cadastrada ainda.</p>";
    }
    ?>
</body>
</html>