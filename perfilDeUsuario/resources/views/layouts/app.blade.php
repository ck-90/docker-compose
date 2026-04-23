<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mini Perfil')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 selection:bg-amber-200 selection:text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    <div class="min-h-screen flex flex-col">
        <header class="border-b border-slate-200 bg-white/90 backdrop-blur-sm dark:border-slate-700 dark:bg-slate-900/90">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
                <div>
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-3 text-lg font-semibold text-slate-900 dark:text-slate-100">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-amber-400 text-slate-950 shadow-sm">P2</span>
                        Mini Perfil
                    </a>
                     
                </div>
                <nav class="flex items-center gap-3 text-sm">
                    <a href="{{ url('/') }}" class="rounded-full px-4 py-2 text-slate-700 transition hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">Inicio</a>
                    <a href="{{ url('/formulario') }}" class="rounded-full bg-amber-400 px-4 py-2 text-slate-950 transition hover:bg-amber-300">Formulario</a>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
                @yield('contenido')
            </div>
        </main>

        <footer class="border-t border-slate-200 bg-white/90 dark:border-slate-700 dark:bg-slate-900/90">
            <div class="mx-auto max-w-6xl px-4 py-5 text-center text-sm text-slate-500 dark:text-slate-400 sm:px-6">
                Práctica Laravel · Diseño con Tailwind CSS
            </div>
        </footer>
    </div>
</body>

</html>