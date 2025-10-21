<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <div>
        <form action="{{ route('author_books.store') }}" method="post">
            @csrf
            <div>
                <select name="author_id" id="">
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}">
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="book_id" id="">
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}">
                            {{ $book->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit">Guardar</button>
        </form>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>libro</th>
                <th>Author</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($author_books as $author_book)
                <tr>
                    <td>{{ $author_book->id }}</td>
                    <td>{{ $author_book->author->name }}</td>
                    <td>{{ $author_book->book->title }}</td>
                    <td>
                        <a href="{{route(author_books.destroy),$author_book->id "method="post">
                            @csrf
                            @method('post')
                            <button type="submit">Borrar</button>
                        </a>    
                        <a href="{{route(author_books.edit),$author_book->id "method="get">
                            @csrf
                            @method('get')
                            <button type="submit">Editar</button>
                        </a>
                    </td>
                </tr>
            @endforeach 
        </tbody>
    </table>
</body>

</html>