<x-app>
    <x-slot:title>Ajouter Tache</x-slot:title>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li class="alert alert-error toast toast-center toast-top" id="msg">{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route("taches.store") }}" method="post" class="absolute top-1/2 left-1/2 -translate-1/2 flex flex-col gap-5 w-xl">
        @csrf
        <label for="titre" class="floating-label">
            <span>Titre de la tache</span>
            <input type="text" name="titre" id="titre" class="input block w-full" />
        </label>

        <label for="description" class="floating-label">
            <span>Description de la tache</span>
            <textarea name="description" id="description" class="textarea block w-full"></textarea>
        </label>

        <select name="priorite" id="priorite" class="select block w-full">
            <option value="basse">Basse</option>
            <option value="moyenne">Moyenne</option>
            <option value="haute">Haute</option>
        </select>

        <label for="deadline" class="floating-label">
            <span>Deadline de la tache</span>
            <input type="date" name="deadline" id="deadline" class="input block w-full" />
        </label>

        <button type="submit" class="btn btn-accent w-1/2 mx-auto">Ajouter</button>
    </form>
</x-app>