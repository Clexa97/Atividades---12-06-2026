<?php
require_once 'funcoes.php';

$nome = limparTexto($_POST['nome'] ?? '');
$curso = limparTexto($_POST['curso'] ?? '');
$ano = limparTexto($_POST['ano'] ?? '');

$nota1 = (float) ($_POST['nota1'] ?? 0);
$nota2 = (float) ($_POST['nota2'] ?? 0);
$nota3 = (float) ($_POST['nota3'] ?? 0);
$nota4 = (float) ($_POST['nota4'] ?? 0);

$media = calcularMedia($nota1, $nota2, $nota3, $nota4);
$situacao = definirSituacao($media);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do Boletim</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <section class="painel">
            <h1>Resultado do Boletim</h1>

            <div class="boletim">
                <p><strong>Nome:</strong> <?php echo $nome; ?></p>
                <p><strong>Curso:</strong> <?php echo $curso; ?></p>
                <p><strong>Ano:</strong> <?php echo $ano; ?></p>
                <p><strong>Nota 1:</strong> <?php echo number_format($nota1, 1, ',', '.'); ?></p>
                <p><strong>Nota 2:</strong> <?php echo number_format($nota2, 1, ',', '.'); ?></p>
                <p><strong>Nota 3:</strong> <?php echo number_format($nota3, 1, ',', '.'); ?></p>
                <p><strong>Nota 4:</strong> <?php echo number_format($nota4, 1, ',', '.'); ?></p>
                <p class="media"><strong>Media final:</strong> <?php echo number_format($media, 1, ',', '.'); ?></p>
                <p class="situacao"><strong>Situacao:</strong> <?php echo $situacao; ?></p>
            </div>

            <a class="voltar" href="index.php">Preencher novamente</a>
        </section>
    </main>
</body>
</html>
