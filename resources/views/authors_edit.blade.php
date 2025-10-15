<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Autor</h1>

    <form action="{{ route('authors.update', $author->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nombre:</label><br>
        <input type="text" name="name" id="name" value="{{ $author->name }}">
        <br>
        <label for="nationality">Nacionalidad:</label><br>
        <input type="text" name="nationality" id="nationality" value="{{ $author->nationality }}" >

        <button type="submit">Guardar cambios</button>
    </form>

    <br>
    <a href="{{ route('authors.index') }}">Volver a la lista</a>
</body>
</html>