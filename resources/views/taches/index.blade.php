<x-app>
    <x-slot:title>Dashboard</x-slot:title>

    @session("success")
        <x-alert>{{ $value }}</x-alert>
    @endsession

    <section class="flex flex-col gap-5">
        @forelse ($taches as $tache)
            <x-tache :$tache />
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