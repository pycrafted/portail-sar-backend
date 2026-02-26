@extends('admin.layout')

@section('title', 'Offres d\'emploi')

@section('content')
    <div class="flex items-start justify-between gap-4 mb-6 flex-wrap">
        <div>
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900">
                Gestion des offres d'emploi
            </h2>
            <p class="text-sm text-slate-500">
                Les offres publiées sur la page Recrutement du site.
            </p>
        </div>
        <a href="{{ route('admin.offre-emplois.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors">
            <span class="text-base leading-none">＋</span>
            <span>Nouvelle offre</span>
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-semibold">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mb-8">
        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 px-4 py-5 flex flex-col gap-1.5">
            <span class="text-xs font-medium uppercase tracking-wide text-emerald-700">Offres actives</span>
            <span class="text-2xl sm:text-3xl font-semibold text-emerald-900">
                {{ $offres->where('status', 'active')->count() }}
            </span>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white px-4 py-5 flex flex-col gap-1.5">
            <span class="text-xs font-medium uppercase tracking-wide text-slate-500">Offres clôturées</span>
            <span class="text-2xl sm:text-3xl font-semibold text-slate-900">
                {{ $offres->where('status', 'closed')->count() }}
            </span>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Titre</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Contrat</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Département</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Date limite</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Statut</th>
                    <th class="px-4 sm:px-6 py-3 text-right text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($offres as $offre)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 sm:px-6 py-3">
                            <div class="text-sm font-medium text-slate-900">{{ $offre->title }}</div>
                            @if ($offre->location)
                                <div class="mt-0.5 text-xs text-slate-500">{{ $offre->location }}</div>
                            @endif
                        </td>
                        <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">
                                {{ $offre->contract_type }}
                            </span>
                        </td>
                        <td class="px-4 sm:px-6 py-3 text-sm text-slate-700 whitespace-nowrap">
                            {{ $offre->department ?? '—' }}
                        </td>
                        <td class="px-4 sm:px-6 py-3 whitespace-nowrap text-sm text-slate-700">
                            {{ $offre->deadline ? $offre->deadline->format('d/m/Y') : '—' }}
                        </td>
                        <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                            @if ($offre->status === 'active')
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Actif</span>
                            @else
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">Fermé</span>
                            @endif
                        </td>
                        <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                            <div class="flex justify-end gap-3 text-xs font-medium">
                                <a href="{{ route('admin.offre-emplois.edit', $offre->id) }}"
                                   class="text-sky-600 hover:text-sky-900">Modifier</a>
                                <form
                                    action="{{ route('admin.offre-emplois.destroy', $offre->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Supprimer cette offre d\'emploi ?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 sm:px-6 py-12 text-center text-sm text-slate-500">
                            Aucune offre d'emploi. Créez-en une pour commencer.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $offres->links() }}
    </div>
@endsection
