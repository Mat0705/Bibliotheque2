<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{
    //un emprunt a une date d'emprunt et une date de retour
    protected $fillable = [
        'borrow_date',
        'return_date',
        'book_id',
        'user_id',
    ];
    // un emprunt appartient a un livre
    public function book(): \Illuminate\Database\Eloquent\Relations\BelongsTo   
    {
        return $this->belongsTo(Book::class);
    }
    // un emprunt appartient a un utilisateur
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);   
    }
}