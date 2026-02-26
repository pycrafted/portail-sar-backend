@extends('admin.layout')

@section('title', 'Demandes d\'agrément')

@section('content')
    <div class="flex items-start justify-between gap-4 mb-6 flex-wrap">
        <div>
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900">
                Demandes d'agrément fournisseur
            </h2>
            <p class="text-sm text-slate-500">
                Formulaires soumis depuis la page d'accueil.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-semibold">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Stats rapides --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        @php
            $all    = \App\Models\DemandeAgrement::query();
            $counts = ['pending'=>0,'reviewed'=>0,'approved'=>0,'rejected'=>0];
            foreach (\App\Models\DemandeAgrement::selectRaw('status, count(*) as c')->groupBy('status')->get() as $r) {
                $counts[$r->status] = $r->c;
            }
        @endphp
        <div class="rounded-2xl border border-amber-100 bg-amber-50/70 px-4 py-3">
            <p class="text-xs font-medium uppercase tracking-wide text-amber-700">En attente</p>
            <p class="text-2xl font-semibold text-amber-900">{{ $counts['pending'] }}</p>
        </div>
        <div class="rounded-2xl border border-sky-100 bg-sky-50/70 px-4 py-3">
            <p class="text-xs font-medium uppercase tracking-wide text-sky-700">En examen</p>
            <p class="text-2xl font-semibold text-sky-900">{{ $counts['reviewed'] }}</p>
        </div>
        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 px-4 py-3">
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">Approuvées</p>
            <p class="text-2xl font-semibold text-emerald-900">{{ $counts['approved'] }}</p>
        </div>
        <div class="rounded-2xl border border-red-100 bg-red-50/70 px-4 py-3">
            <p class="text-xs font-medium uppercase tracking-wide text-red-700">Rejetées</p>
            <p class="text-2xl font-semibold text-red-900">{{ $counts['rejected'] }}</p>
        </div>
    </div>

    @if($demandes->count() > 0)
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">#</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Entreprise</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Contact</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Statut</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($demandes as $demande)
                        @php
                            $color = $demande->status_color;
                            $colors = [
                                'amber'   => 'bg-amber-100 text-amber-800',
                                'sky'     => 'bg-sky-100 text-sky-800',
                                'emerald' => 'bg-emerald-100 text-emerald-800',
                                'red'     => 'bg-red-100 text-red-800',
                                'slate'   => 'bg-slate-100 text-slate-800',
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 text-xs text-slate-400">{{ $demande->id }}</td>
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-slate-900">{{ $demande->company_name }}</div>
                                <div class="text-xs text-slate-500">{{ $demande->raison_sociale }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-slate-700">{{ $demande->sig_nom }} {{ $demande->sig_prenom }}</div>
                                <div class="text-xs text-slate-500">{{ $demande->sig_email }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600">
                                {{ $demande->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $colors[$color] ?? $colors['slate'] }}">
                                    {{ $demande->status_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.demande-agrements.show', $demande->id) }}"
                                       class="inline-flex items-center rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:border-red-500/70 hover:text-red-700 hover:bg-red-50/40 transition-colors">
                                        Voir
                                    </a>
                                    <form action="{{ route('admin.demande-agrements.destroy', $demande->id) }}" method="POST"
                                          onsubmit="return confirm('Supprimer cette demande définitivement ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center rounded-full border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 transition-colors">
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

        @if($demandes->lastPage() > 1)
            <div class="mt-6 flex items-center justify-center gap-2 text-sm">
                @if($demandes->currentPage() > 1)
                    <a href="{{ $demandes->url($demandes->currentPage() - 1) }}" class="px-3 py-1.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50">‹</a>
                @endif
                @for($p = 1; $p <= $demandes->lastPage(); $p++)
                    @if($p == $demandes->currentPage())
                        <span class="px-3 py-1.5 rounded-full bg-red-600 text-white font-medium">{{ $p }}</span>
                    @else
                        <a href="{{ $demandes->url($p) }}" class="px-3 py-1.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50">{{ $p }}</a>
                    @endif
                @endfor
                @if($demandes->currentPage() < $demandes->lastPage())
                    <a href="{{ $demandes->url($demandes->currentPage() + 1) }}" class="px-3 py-1.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50">›</a>
                @endif
            </div>
        @endif
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/60 px-6 py-12 text-center">
            <p class="text-sm text-slate-500">Aucune demande d'agrément reçue pour le moment.</p>
        </div>
    @endif
@endsection
