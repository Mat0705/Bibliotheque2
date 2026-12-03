<?php

namespace App\Models;

use App\Models\Borrow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    //un livre possede un titre un auteur une date de publication et un ISBN
    protected $fillable = [
        'title',
        'author',
        'publication_date',
        'isbn',
    ];
    // un livre peut etre emprunte par un ou plusieurs utilisateurs
    public function borrows():HasMany
    {
        return $this->hasMany(Borrow::class);
    }
}
