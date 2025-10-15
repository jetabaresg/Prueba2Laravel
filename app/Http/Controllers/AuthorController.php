<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    public function index(){//obtiene los datos
        $authors = Author::all();
        return view('authors_index')->with('authors',$authors);
    }
    public function store(Request $request){//guarda los datos
        $author = new Author();
        $author ->name=$request->name;
        $author ->nationality=$request->nationality;
        $author ->save();
        return redirect()->route('authors.index');
    }
    public function update(Request $request,$id){//recibe datos y los actualiza
        $author = Author :: find($id);
        $author ->name=$request->name;
        $author ->nationality=$request->nationality;
        $author ->save();
        return redirect()->route('authors.index');
    }
    public function edit($id){
        $author = Author::find($id);
        return view('authors_edit')->with('author', $author);
    }
    public function destroy($id){
        $author = Author::find($id);
        $author->delete();
        return redirect()->route('authors.index');
    }

}
