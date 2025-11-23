<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Filme</title>
</head>
<body>
    <h1>Cadastrar Filme</h1>

    <form action="{{ route('filmes.store') }}" method="POST">
        @csrf

        <label>Título:</label><br>
        <input type="text" name="titulo" required><br><br>

        <label>Gênero:</label><br>
        <input type="text" name="genero" required><br><br>

        <label>Ano de lançamento:</label><br>
        <input type="number" name="ano_lancamento" required><br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao"></textarea><br><br>

        <button type="submit">Salvar</button>
    </form>

</body>
</html>
