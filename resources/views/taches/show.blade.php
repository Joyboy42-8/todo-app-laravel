<x-app>
    <x-slot:title>Tache n°{{ $tache->id }}</x-slot:title>

    <section class="max-w-3xl mx-auto ">
        <div class="card shadow-lg bg-base-100">
            <div class="card-body">
                <h2 class="card-title text-3xl font-bold text-accent mb-4">
                    {{ $tache->titre }}
                </h2>

                <div class="mb-4">
                    <label class="font-semibold text-accent-content">Description :</label>
                    <p class="mt-1 text-base-content">{{ $tache->description }}</p>
                </div>

                <div class="mb-4">
                    <label class="font-semibold text-accent-content">Statut :</label>
                    <div class="badge badge-accent text-accent-content">
                        {{ ucfirst($tache->statut) }}
                    </div>
                </div>

                <div class="mb-4">
                    <label class="font-semibold text-accent-content">Priorité :</label>
                    <div class="badge text-accent-content bg-accent">
                        {{ ucfirst($tache->priorite) }}
                    </div>
                </div>

                <div class="mb-4">
                    <label class="font-semibold text-accent-content">Créée le :</label>
                    <p class="mt-1 text-base-content">
                        {{ $tache->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                <div class="card-actions justify-end">
                    <a href="{{ route('taches.index') }}" class="btn btn-sm btn-accent text-accent-content">
                        Retour
                    </a>
                    <a href="{{ route('taches.edit', $tache) }}" class="btn btn-sm btn-outline btn-accent">
                        Modifier
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app>