<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Libro</title>
</head>
<body>
    <form action="{{ route('books.update', $book->id) }}" method="post">
        @csrf
        @method('put')
        <input type="text" name="titulo" id="" value="{{ $book->title }}">
        <input type="number" name="precio" id="" value="{{ $book->price }}">
        <button type="submit">Guardar libro</button>
    </form>
    <br>
    <a href="{{ route('books.index') }}">Volver a la lista</a>
</body>
</html>
</html>