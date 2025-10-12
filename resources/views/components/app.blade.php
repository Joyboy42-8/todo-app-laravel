<!-- It always seems impossible until it is done. - Nelson Mandela -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ? "$title - TODO" : "TODO-APP" }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://kit.fontawesome.com/7880d5522c.js" crossorigin="anonymous"></script>
    </head>
    <body class="flex flex-col h-screen relative">
        @auth
            @include("layouts.header")
        @endauth

        <main class="grow container mx-auto overflow-y-auto mb-16 p-10">
            {{ $slot }}
        </main>

        @auth
            @include("layouts.footer")
        @endauth

        @stack("script")
    </body>
</html>