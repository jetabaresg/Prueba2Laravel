<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    // Relación con la tabla pivote AuthorBook
    public function authorBooks()
    {
        return $this->hasMany(AuthorBook::class);
    }
}
