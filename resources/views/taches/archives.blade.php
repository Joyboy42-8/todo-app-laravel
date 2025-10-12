<x-app>
    <x-slot:title>Dashboard</x-slot:title>

    @session("success")
        <x-alert>{{ $value }}</x-alert>
    @endsession

    <section class="flex flex-col gap-5">
        @forelse ($taches as $tache)
            <article class="flex items-center justify-between p-3 rounded-lg shadow-lg">
                <div class="flex items-center gap-5">
                    <p>{{ $tache->titre }}</p>
                    @if($tache->priorite == "basse")
                        <span class="badge badge-soft text-pink-400">{{ $tache->priorite }}</span>
                    @elseif ($tache->priorite == "moyenne")
                        <span class="badge badge-soft text-amber-400">{{ $tache->priorite }}</span>
                    @elseif ($tache->priorite == "haute")
                        <span class="badge badge-soft text-red-600">{{ $tache->priorite }}</span>
                    @endif
                </div>
                <div class="flex gap-5 items-center">
                    <form action="{{ route("taches.restore", $tache->id) }}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-circle btn-success"><span class="fa-solid fa-recycle"></span></button>
                    </form>
                    <form action="{{ route("taches.delete", $tache->id) }}" method="post">
                        @csrf
                        @method("DELETE")
                        <button type="submit" class="btn btn-circle btn-error"><span class="fa-solid fa-ban"></span></button>
                    </form>
                </div>
            </article>
        @empty
            <aside class="flex flex-col gap-5 w-xl mx-auto">
                <p class="text-xl text-slate-400 italic">Aucune Tache !</p>
                <a href="{{ route("taches.create") }}" class="btn btn-accent">Ajouter</a>
            </aside>
        @endforelse
        <div>
            {{ $taches->links() }}
        </div>
    </section>
</x-app>