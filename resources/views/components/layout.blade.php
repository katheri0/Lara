<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css'])
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> --}}
</head>

<body>
    <header
        class="bg-linear-to-r from-slate-950 via-indigo-950 to-slate-900 text-white shadow-lg shadow-indigo-950/20">
        <nav aria-label="Main navigation"
            class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="/"
                class="flex items-center gap-3 rounded-lg font-semibold tracking-tight text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-violet-300">
                <span
                    class="grid size-10 place-items-center rounded-xl bg-violet-500 text-lg shadow-lg shadow-violet-950/30">L</span>
                <span class="text-lg">Lara</span>
            </a>
            <div class="flex items-center gap-1 sm:gap-2">
                <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
                <x-nav-link href="/about" :active="request()->is('about')">About</x-nav-link>
                <x-nav-link href="/contact" :active="request()->is('contact')" type="a">Contact</x-nav-link>
                <x-nav-link href="/jobs" :active="request()->is('jobs')" type="a">jobs</x-nav-link>
            </div>
            <div class="flex items-center gap-1 sm:gap-2">
                @guest
                    <x-nav-link href="/login" :active="request()->is('login')" type="a">Login</x-nav-link>
                    <x-nav-link href="/register" :active="request()->is('register')" type="a">Register</x-nav-link>
                @endguest

                @auth
                    <form method="POST" action="/logout">
                        @csrf
                        <x-form-btn type="submit"
                            class="rounded-lg px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100">Logout</x-form-btn>
                    </form>
                @endauth

            </div>
        </nav>
        <h1>{{ $heading }}</h1>
    </header>
    {{ $slot }}
</body>

</html>
