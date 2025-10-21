<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('author_books.store') }}" method="post">
            @csrf
            <div>
                <select name="author_id" id="">
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}">
                            {{ $author->id == $author_book->author_id?'selected':''}}
                            {{$author->name}}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="book_id" id="">
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}">
                            {{ $book->id == $author_book->author_id?'selected':''}}
                            {{ $book->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit">Guardar</button>
        </form>
</body>
</html>