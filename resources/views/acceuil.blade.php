@extends('layouts.bibliotheque')
   
@section('content')
    <div class="card-header">
        <h2>Tous les livres</h2>
        <div class="badge-count">42 ouvrages</div>
    </div>
    <x-category/>
    
    
<div class="catalog-list">
{{-- affichage de la liste des livres disponible --}}
    <x-book-item/>

</div>

@endsection