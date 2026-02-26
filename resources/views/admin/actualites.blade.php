@extends('admin.layout')

@section('title', 'Actualités')

@section('content')
    <div class="flex items-start justify-between gap-4 mb-6 flex-wrap">
        <div>
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900">
                Gestion des actualités
            </h2>
            <p class="text-sm text-slate-500">
                Les actualités affichées sur la page d’accueil et la page entreprise.
            </p>
        </div>
        <a href="{{ route('admin.actualites.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors">
            <span class="text-base leading-none">＋</span>
            <span>Ajouter une actualité</span>
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-semibold">
                ✓
            </span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($actualites->count() > 0)
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                            Image
                        </th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                            Titre
                        </th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                            Date
                        </th>
                        <th class="px-4 sm:px-6 py-3 text-right text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach($actualites as $actualite)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 sm:px-6 py-3">
                                @if($actualite->image)
                                    <img
                                        src="{{ asset('media/' . $actualite->image) }}"
                                        alt="{{ $actualite->title }}"
                                        class="h-14 w-20 rounded-lg object-cover border border-slate-200"
                                    >
                                @else
                                    <div class="h-14 w-20 rounded-lg border border-dashed border-slate-300 bg-slate-50 flex items-center justify-center text-[11px] text-slate-400">
                                        Pas d'image
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 sm:px-6 py-3 align-top">
                                <div class="text-sm font-medium text-slate-900">
                                    {{ $actualite->title }}
                                </div>
                                <div class="mt-1 flex items-center gap-2 flex-wrap">
                                    <span class="text-xs text-slate-500">
                                        {{ $actualite->date ? $actualite->date->format('d/m/Y') : 'Date non définie' }}
                                    </span>
                                    @if($actualite->locally_edited)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-700 border border-amber-200">
                                            ✎ Édité localement — protégé
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 sm:px-6 py-3 text-sm text-slate-900">
                                {{ $actualite->date ? $actualite->date->format('d/m/Y') : 'Date non définie' }}
                            </td>
                            <td class="px-4 sm:px-6 py-3">
                                <div class="flex justify-end gap-2 flex-wrap">
                                    <a href="{{ route('admin.actualites.edit', $actualite->id) }}"
                                       class="inline-flex items-center rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:border-red-500/70 hover:text-red-700 hover:bg-red-50/40 transition-colors">
                                        Modifier
                                    </a>
                                    @if($actualite->locally_edited)
                                        <form action="{{ route('admin.actualites.unlock-sync', $actualite->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                    title="Permettre à LinkedIn de réécraser ce contenu"
                                                    class="inline-flex items-center rounded-full border border-amber-200 px-3 py-1.5 text-xs font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 hover:border-amber-300 transition-colors">
                                                ↺ Resync
                                            </button>
                                        </form>
                                    @endif
                                    <form
                                        action="{{ route('admin.actualites.destroy', $actualite->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette actualité ?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center rounded-full border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 hover:border-red-300 transition-colors"
                                        >
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @php
            $currentPage = $actualites->currentPage();
            $lastPage = $actualites->lastPage();
            $start = max(1, $currentPage - 1);
            $end = min($lastPage, $start + 2);
            if ($end - $start < 2) {
                $start = max(1, $end - 2);
            }
        @endphp

        @if ($lastPage > 1)
            <div class="mt-6 flex items-center justify-center gap-2 text-sm">
                {{-- Précédent --}}
                @if ($currentPage > 1)
                    <a href="{{ $actualites->url($currentPage - 1) }}"
                       class="px-3 py-1.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50">
                        ‹
                    </a>
                @else
                    <span class="px-3 py-1.5 rounded-full border border-slate-100 text-slate-300 cursor-default">
                        ‹
                    </span>
                @endif

                {{-- Pages (max 3) --}}
                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $currentPage)
                        <span class="px-3 py-1.5 rounded-full bg-red-600 text-white font-medium">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $actualites->url($page) }}"
                           class="px-3 py-1.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50">
                            {{ $page }}
                        </a>
                    @endif
                @endfor

                {{-- Suivant --}}
                @if ($currentPage < $lastPage)
                    <a href="{{ $actualites->url($currentPage + 1) }}"
                       class="px-3 py-1.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50">
                        ›
                    </a>
                @else
                    <span class="px-3 py-1.5 rounded-full border border-slate-100 text-slate-300 cursor-default">
                        ›
                    </span>
                @endif
            </div>
        @endif
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/60 px-6 py-10 text-center">
            <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-red-50 text-red-600">
                📰
            </div>
            <h3 class="text-base font-semibold text-slate-900 mb-1">
                Aucune actualité pour le moment
            </h3>
            <p class="text-sm text-slate-500 mb-4">
                Créez votre première actualité pour alimenter la page d’accueil et tenir vos visiteurs informés.
            </p>
            <a href="{{ route('admin.actualites.create') }}"
               class="inline-flex items-center gap-2 rounded-full bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors">
                <span class="text-base leading-none">＋</span>
                <span>Créer une actualité</span>
            </a>
        </div>
    @endif
@endsection
