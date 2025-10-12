<!-- Always remember that you are absolutely unique. Just like everyone else. - Margaret Mead -->
@props(["tache"])

<article class="flex items-center justify-between p-3 rounded-lg shadow-lg">
    <form action="{{ route("taches.done", $tache->id) }}" method="post">
        @csrf
        <button type="submit" class="btn btn-circle">
            <span class="fa-solid fa-check"></span>
        </button>
    </form>

    <div class="flex items-center gap-5">
        <p>{{ $tache->titre }}</p>
        @if($tache->priorite == "basse")
            <span class="badge badge-soft text-pink-400">{{ $tache->priorite }}</span>
        @elseif ($tache->priorite == "moyenne")
            <span class="badge badge-soft text-amber-400">{{ $tache->priorite }}</span>
        @elseif ($tache->priorite == "haute")
            <span class="badge badge-soft text-red-600">{{ $tache->priorite }}</span>
        @endif
        <p class="text-slate-400 italic hover:underline">{{ $tache->deadline }}</p>
    </div>

    <div class="flex items-center gap-3">
        <a href="{{ route("taches.show", $tache->id) }}" class="btn btn-circle btn-warning"><span class="fa-solid fa-info"></span></a>
        <a href="{{ route("taches.edit", $tache->id) }}" class="btn btn-circle btn-info"><span class="fa-solid fa-pen-to-square"></span></a>
        <form action="{{ route("taches.destroy", $tache->id) }}" method="post">
            @csrf
            @method("DELETE")
            <button type="submit" class="btn btn-circle btn-error"><span class="fa-solid fa-trash"></span></button>
        </form>
    </div>
</article>