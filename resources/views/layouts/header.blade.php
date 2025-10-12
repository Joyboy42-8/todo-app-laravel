<header class="flex items-center justify-between text-center py-4 px-10">
    <h1 class="text-xl">
        Welcome back, 
        <span class="text-2xl text-accent font-extrabold">
            {{ $username == null ? "JOYBOY" : $username }} !
        </span>
    </h1>

    <form action="{{ route("taches.index") }}" method="get" class="flex gap-3 items-center">
        <input type="text" name="search" class="input" placeholder="Rechercher une tache...." value="{{ request("search") }}" />
        <button type="submit" class="btn btn-accent"><span class="fa-solid fa-search"></span></button>
    </form>
</header>