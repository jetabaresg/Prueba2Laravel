<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <h1>Lista de autores</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Nacionalidad</th>
                <th>Eliminar</th>
                <th>EDITAR</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($authors as $author)
                <tr>
                    <td>{{ $author->id }}</td>
                    <td>{{ $author->name }}</td>
                    <td>{{ $author->nationality }}</td>
                    <td>
                        <form action="{{ route('authors.destroy', $author->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este autor?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">X</button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('authors.edit', $author->id) }}" method="GET">
                            @csrf
                            @method('GET')
                            <button type="submit">X</button>
                        </form>
                    </td>   
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>