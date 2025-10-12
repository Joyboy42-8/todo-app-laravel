<x-app>
    <x-slot:title>Login</x-slot:title>

    @session("success")
        <x-alert>{{ $value }}</x-alert>
    @endsession

    <form action="{{ route("login") }}" method="post" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 flex flex-col gap-3 w-xl mx-auto">
        @csrf

        <h1 class="text-3xl text-center">Connexion <span class="text-accent font-bold">TODO-APP</span></h1>

        <label for="email" class="floating-label my-5">
            <span>Email</span>
            <input type="email" name="email" id="email" placeholder="user@example.xx" class="input block w-full" />
        </label>
        <label for="password" class="floating-label my-5">
            <span>Password</span>
            <input type="password" name="password" id="password" placeholder="********" class="input block w-full" />
        </label>
        <button type="submit" class="btn btn-accent w-1/2 mx-auto">Se Connecter</button>
    </form>
</x-app>