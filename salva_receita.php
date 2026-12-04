<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salvando Receita</title>
</head>
<body>
    <?php
    if (!is_dir('imagens')) {
        mkdir('imagens');
    }

    $nome_original = $_FILES['foto']['name'];
    $destino = 'imagens/' . $nome_original;
    $nome_tmp = $_FILES['foto']['tmp_name'];

    $resultado = move_uploaded_file($nome_tmp, $destino);

    if ($resultado) {
        $nome = 'n: ' . trim($_POST['nome']) . "\n";
        $foto = 'f: ' . $destino . "\n";
        $ingredientes = 'i: ' . str_replace(["\r\n", "\r", "\n"], "<br>", trim($_POST['ingredientes'])) . "\n";
        $preparo = 'm: ' . str_replace(["\r\n", "\r", "\n"], "<br>", trim($_POST['preparo'])) . "\n";

        $aberto = fopen("receitas.md", "a");
        fwrite($aberto, $nome);
        fwrite($aberto, $foto);
        fwrite($aberto, $ingredientes);
        fwrite($aberto, $preparo);
        fclose($aberto);

        echo "Receita salva com sucesso!<br><br>";
        echo "<a href='mostra_receitas.php'>Ver receitas</a> | ";
        echo "<a href='index.html'>Cadastrar outra receita</a>";
    } else {
        echo "Erro ao fazer upload da imagem.<br><br>";
        echo "<a href='index.html'>Tentar novamente</a>";
    }
    ?>
</body>
</html>