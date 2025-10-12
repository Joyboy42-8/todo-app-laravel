<x-app>
    <x-slot:title>Modifier Tache</x-slot:title>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul class="list-disc pl-5 text-red-500 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route("taches.update", $tache->id) }}" method="post" class="absolute top-1/2 left-1/2 -translate-1/2 flex flex-col gap-5 w-xl">
        @csrf
        @method("PUT")
        <label for="titre" class="floating-label">
            <span>Titre de la tache</span>
            <input type="text" name="titre" id="titre" class="input block w-full" value="{{ old("titre", $tache->titre) }}" />
        </label>

        <label for="description" class="floating-label">
            <span>Description de la tache</span>
            <textarea name="description" id="description" class="textarea block w-full">
                {{ $tache->description }}
            </textarea>
        </label>

        <select name="priorite" id="priorite" class="select block w-full">
            <option value="basse" @selected($tache->priorite == "basse")>Basse</option>
            <option value="moyenne" @selected($tache->priorite == "moyenne")>Moyenne</option>
            <option value="haute" @selected($tache->priorite == "haute")>Haute</option>
        </select>

        <label for="deadline" class="floating-label">
            <span>Deadline de la tache</span>
            <input type="date" name="deadline" id="deadline" value="{{ old("deadline", $tache->deadline) }}" class="input block w-full" />
        </label>

        <button type="submit" class="btn btn-accent w-1/2 mx-auto">Modifier</button>
    </form>
</x-app>