<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        // Consultar todos los datos y retornarlos a una vista
        $books = Book::all();
        return view ('books_index')->with('books', $books);
    }

    public function store(Request $request)
    {
        // Crear un nuevo registro
        $book = new Book;
        $book->title = $request->title;
        $book->price = $request->price;
        $book->save();
        return redirect()->route('books.index');
    }

    public function destroy($id){
        // Elimina un registro buscándolo por id
        $book = Book::find($id);
        $book->delete();
        return redirect()->route('books.index');
    }

    public function edit($id){
        // consultar el registro a editar por ID y retornar una vista
        $book = Book::find($id);
        return view('books_edit')->with('book', $book);
    }
    public function update(Request $request, $id){
        // Busca por id con el modelo y lo actualiza
        $book = Book::find($id);
        $book->title = $request->titulo;
        $book->price = $request->precio;
        $book->save();
        return redirect()->route('books.index');
    }

    public function create(){
        // devolver la vista para el formulario de crear
        return view('books_create');
    }
}
