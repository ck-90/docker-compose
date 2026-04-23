@extends('layouts.app')

@section('title', 'Bienvenido')

@section('contenido')
<div class="mx-auto max-w-5xl space-y-10">
    <section class="grid gap-8 rounded-[2rem] border border-slate-200 bg-white p-10 shadow-xl shadow-slate-200/40 dark:border-slate-700 dark:bg-slate-900 dark:shadow-none">
        <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
            <div class="space-y-6">
                <p class="text-sm uppercase tracking-[0.28em] text-amber-500">Mini Perfil</p>
                <h1 class="text-4xl font-semibold tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl">Bienvenido a tu formulario de usuario</h1>
                <p class="max-w-2xl text-slate-600 dark:text-slate-400">Completa los datos básicos de tu perfil para ver un resumen con un diseño moderno y accesible.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="/formulario" class="inline-flex items-center justify-center rounded-2xl bg-amber-400 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-amber-300">
                        Iniciar formulario
                    </a>
                </div>
            </div>
            <div class="overflow-hidden rounded-[1.75rem] bg-amber-50 p-6 dark:bg-slate-950/70">
                <div class="rounded-[1.5rem] bg-white p-6 shadow-xl shadow-slate-200/50 dark:bg-slate-900 dark:shadow-none">
                    <p class="text-sm font-semibold uppercase tracking-[0.28em] text-amber-500">¿Qué puedes hacer?</p>
                    <ul class="mt-6 space-y-4 text-slate-600 dark:text-slate-400">
                        <li class="flex gap-3">
                            <span class="mt-1 inline-flex h-3.5 w-3.5 rounded-full bg-amber-400"></span>
                            Completa tus datos personales.
                        </li>
                        <li class="flex gap-3">
                            <span class="mt-1 inline-flex h-3.5 w-3.5 rounded-full bg-amber-400"></span>
                            Revisa tu perfil en una vista limpia.
                        </li>
                        <li class="flex gap-3">
                            <span class="mt-1 inline-flex h-3.5 w-3.5 rounded-full bg-amber-400"></span>
                            Vuelve al inicio con un solo clic.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-3">
        <article class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/40 dark:border-slate-700 dark:bg-slate-900 dark:shadow-none">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Interfaz responsive</h2>
            <p class="mt-3 text-slate-600 dark:text-slate-400">Todas las vistas usan Tailwind para verse bien en móviles, tablets y escritorio.</p>
        </article>
        <article class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/40 dark:border-slate-700 dark:bg-slate-900 dark:shadow-none">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Campos claros</h2>
            <p class="mt-3 text-slate-600 dark:text-slate-400">Los formularios tienen campos accesibles y foco visible.</p>
        </article>
        <article class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/40 dark:border-slate-700 dark:bg-slate-900 dark:shadow-none">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Vistas uniformes</h2>
            <p class="mt-3 text-slate-600 dark:text-slate-400">La estructura es consistente para la bienvenida, el formulario y el resultado.</p>
        </article>
    </section>
</div>
@endsection
