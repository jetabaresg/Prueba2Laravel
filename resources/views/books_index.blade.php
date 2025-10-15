<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Lista de libros</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Elimninar?</th>
            </tr>
        </thead>
        <tbody>
            <a href="{{ route('books.create') }}">Crear libro</a>           
            @foreach ($books as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->price }}</td>
                    <td>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este libro?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">X</button>
                        </form>
                    </td>
                </tr> 
            @endforeach
        </tbody> 
    </table>
</body>
</html>