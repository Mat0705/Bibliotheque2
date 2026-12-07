<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BibliothequeController extends Controller
{
    //Afficher la liste des livres disonibles dans la bibliotheque
    public function index() {
        return view('acceuil');
        
    }
}
