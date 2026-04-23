@extends('layouts.app')

@section('title', 'Resultado')

@section('contenido')
<div class="mx-auto max-w-2xl rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/50 dark:border-slate-700 dark:bg-slate-900 dark:shadow-none">
    <div class="mb-8">
        <p class="text-sm uppercase tracking-[0.28em] text-amber-500">Resultado</p>
        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">Perfil registrado</h2>
        <p class="mt-3 text-slate-600 dark:text-slate-400">Aquí está la información que enviaste.</p>
    </div>

    <div class="space-y-4 rounded-3xl bg-slate-50 p-6 dark:bg-slate-800">
        <p class="text-sm text-slate-600 dark:text-slate-400"><span class="font-semibold text-slate-900 dark:text-slate-100">Nombre:</span> {{ $nombre }}</p>
        <p class="text-sm text-slate-600 dark:text-slate-400"><span class="font-semibold text-slate-900 dark:text-slate-100">Edad:</span> {{ $edad }}</p>
        <p class="text-sm text-slate-600 dark:text-slate-400"><span class="font-semibold text-slate-900 dark:text-slate-100">Ocupación:</span> {{ $ocupacion }}</p>
        <p class="rounded-2xl bg-amber-100 px-4 py-3 text-sm font-medium text-amber-900 dark:bg-amber-500/15 dark:text-amber-100">{{ $mensaje }}</p>
    </div>

    <a href="/" class="mt-6 inline-flex rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800">
        Volver
    </a>
</div>
@endsection