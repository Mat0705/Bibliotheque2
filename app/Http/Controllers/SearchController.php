<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        // Texte tapé dans la barre de recherche (champ name="q")
        $q = $request->input('q');

        // Livres dont le titre, l'auteur ou l'ISBN contient ce texte
        $books = Book::where('title', 'like', "%{$q}%")
            ->orWhere('author', 'like', "%{$q}%")
            ->orWhere('isbn', 'like', "%{$q}%")
            ->get();


        // Sinon : page avec la liste des résultats
        return view('acceuil', compact('books', 'q'));
    }
}