<footer class="dock">
    <x-link :url="route('taches.index')" :active='request()->routeIs("taches.index")'>
        <span class="fa-solid fa-home"></span>
        <span class="dock-label">Home</span>
    </x-link>

    <x-link :url='route("taches.create")' :active='request()->routeIs("taches.create")'>
        <span class="fa-solid fa-plus"></span>
        <span class="dock-label">Ajouter</span>
    </x-link>

    <x-link :url='route("taches.stats")' :active='request()->routeIs("taches.stats")'>
        <span class="fa-solid fa-chart-simple"></span>
        <span class="dock-label">Statistiques</span>
    </x-link>

    <button type="button" id="btn">
        <span class="fa-solid fa-moon" id="icon"></span>
        <span class="dock-label">Mode</span>
    </button>

    <x-link :url="route('taches.corbeille')" :active='request()->routeIs("taches.corbeille")'>
        <div class="indicator">
            <span class="indicator-item badge badge-xs badge-secondary">{{ $trashedTasks }}</span>
            <span class="fa-solid fa-trash"></span>
        </div>
        <span class="dock-label">Corbeille</span>
    </x-link>

    <form action="{{ route("logout") }}" method="POST">
        @csrf
        <span class="fa-solid fa-power-off"></span>
        <button type="submit" class="dock-label">Quitter</button>
    </form>
</footer>