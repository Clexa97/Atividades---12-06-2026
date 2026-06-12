<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boletim Escolar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <section class="painel">
            <h1>Boletim Escolar</h1>
            <p>Preencha os dados do aluno e informe as quatro notas do ano letivo.</p>

            <form action="resultado.php" method="post">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" required>

                <label for="curso">Curso</label>
                <input type="text" id="curso" name="curso" required>

                <label for="ano">Ano</label>
                <input type="text" id="ano" name="ano" placeholder="Ex.: 2º ano" required>

                <div class="grade-notas">
                    <div>
                        <label for="nota1">Nota 1</label>
                        <input type="number" id="nota1" name="nota1" min="0" max="10" step="0.1" required>
                    </div>

                    <div>
                        <label for="nota2">Nota 2</label>
                        <input type="number" id="nota2" name="nota2" min="0" max="10" step="0.1" required>
                    </div>

                    <div>
                        <label for="nota3">Nota 3</label>
                        <input type="number" id="nota3" name="nota3" min="0" max="10" step="0.1" required>
                    </div>

                    <div>
                        <label for="nota4">Nota 4</label>
                        <input type="number" id="nota4" name="nota4" min="0" max="10" step="0.1" required>
                    </div>
                </div>

                <button type="submit">Gerar boletim</button>
            </form>
        </section>
    </main>
</body>
</html>
