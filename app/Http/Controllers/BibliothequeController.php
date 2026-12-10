<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BibliothequeController extends Controller
{
    //Afficher la liste des livres disonibles dans la bibliotheque
    public function index() 
    {
        //Récupération des derniers livres avec pagination
        $books =Book::paginate(5);
        return view('acceuil',compact('books'));

      
    }
    // Création de la gestion des enregistrement à partir de l'identifiant du livre
    public function Reservation(Book $book) 
    {
    // enregistrement de la reservation en base de données en fonctiond de l'identifiant,de l'utilisateur et de la date de réservation et la date de retour
    $user = auth()->user();
        $borrow = $user->borrows()->create([
            'book_id' => $book->id,
            'borrow_date' => now(),
            'return_date' => now()->addDays(14),  
            ]); // Date de retour prévue dans
    // dd($book);
    }
}
