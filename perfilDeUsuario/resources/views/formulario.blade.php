@extends('layouts.app')

@section('title', 'Formulario de Usuario')

@section('contenido')
<div class="mx-auto max-w-2xl rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/50 dark:border-slate-700 dark:bg-slate-900 dark:shadow-none">
    <div class="mb-8">
        <p class="text-sm uppercase tracking-[0.28em] text-amber-500">Datos del usuario</p>
        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">Completa tu mini perfil</h2>
        <p class="mt-3 text-slate-600 dark:text-slate-400">Ingresa tu nombre, edad y ocupación para ver un resumen claro y moderno.</p>
    </div>

    <form method="POST" action="/procesar" class="space-y-6">
        @csrf

        <label class="grid gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
            Nombre
            <input type="text" name="nombre" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-amber-400 focus:ring-4 focus:ring-amber-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:border-amber-400 dark:focus:ring-amber-500/20" />
        </label>

        <label class="grid gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
            Edad
            <input type="number" name="edad" required min="0" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-amber-400 focus:ring-4 focus:ring-amber-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:border-amber-400 dark:focus:ring-amber-500/20" />
        </label>

        <label class="grid gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
            Ocupación
            <select name="ocupacion" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-amber-400 focus:ring-4 focus:ring-amber-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:border-amber-400 dark:focus:ring-amber-500/20">
                <option value="estudiante">Estudiante</option>
                <option value="profesionista">Profesionista</option>
                <option value="otro">Otro</option>
            </select>
        </label>

        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-amber-400 to-orange-500 px-6 py-3 text-base font-semibold text-slate-950 transition hover:brightness-105">
            Enviar
        </button>
    </form>
</div>
@endsection