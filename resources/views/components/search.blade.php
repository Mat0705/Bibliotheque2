<section class="global-search">
    <div class="global-search-label">
        <i class="fas fa-magnifying-glass"></i> Rechercher dans la bibliothèque
    </div>

    {{-- Formulaire vide : il sert juste de destination --}}
    <form id="form-recherche" action="{{ route('search') }}" method="GET">
         <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="search" name="q" form="form-recherche" placeholder="Titre, auteur, ISBN…" value="{{ request('q') }}">
            <button type="submit" form="form-recherche" aria-label="Rechercher">
                <i class="fas fa-arrow-right"></i>
            </button>
        </div>

    </form>

   

    <div class="search-hint">
        <i class="fas fa-circle"></i> 42 ouvrages disponibles · Tapez un titre ou un auteur pour filtrer
    </div>
</section>