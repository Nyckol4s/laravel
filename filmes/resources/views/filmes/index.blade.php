<!DOCTYPE html>
<html>
<head>
    <title>Lista de Filmes</title>
</head>
<body>
    <h1>Lista de Filmes</h1>

    <a href="{{ route('filmes.create') }}">Cadastrar novo filme</a>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Gênero</th>
            <th>Ano</th>
            <th>Descrição</th>
        </tr>

        @foreach($filmes as $filme)
        <tr>
            <td>{{ $filme->id }}</td>
            <td>{{ $filme->titulo }}</td>
            <td>{{ $filme->genero }}</td>
            <td>{{ $filme->ano_lancamento }}</td>
            <td>{{ $filme->descricao }}</td>
        </tr>
        @endforeach

    </table>
</body>
</html>
