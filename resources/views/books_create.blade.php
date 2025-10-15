<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear libro</title>
</head>
<body>

    <h1>Agregar nuevo libro</h1>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <label for="id">ID:</label><br>
        <input type="text" name="id" id="id" required><br><br>

        <label for="title">Título:</label><br>
        <input type="text" name="title" id="title" required><br><br>

        <label for="precio">Precio:</label><br>
        <input type="number" name="price" id="price" required><br><br>

        <button type="submit">Guardar</button>
    </form>

    <br>
    <a href="{{ route('books.index') }}">Volver a la lista</a>

</body>
</html>
