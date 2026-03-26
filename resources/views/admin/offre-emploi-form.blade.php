@extends('admin.layout')

@section('title', isset($offre) ? 'Modifier une offre d\'emploi' : 'Créer une offre d\'emploi')

@section('content')
    <div class="flex items-start justify-between gap-4 mb-6 flex-wrap">
        <div>
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900">
                {{ isset($offre) ? 'Modifier une offre d\'emploi' : 'Créer une offre d\'emploi' }}
            </h2>
            <p class="text-sm text-slate-500">
                Les offres actives s'affichent sur la page Recrutement du site.
            </p>
        </div>
        <a href="{{ route('admin.offre-emplois.index') }}"
           class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
            ← Retour à la liste
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form action="{{ isset($offre) ? route('admin.offre-emplois.update', $offre->id) : route('admin.offre-emplois.store') }}"
              method="POST"
              class="space-y-6">
            @csrf
            @if (isset($offre))
                @method('PUT')
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Titre FR / EN --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Titre (français) *</label>
                    <input type="text" name="title"
                           value="{{ old('title', $offre->title ?? '') }}"
                           placeholder="Ingénieur Procédés"
                           required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Titre (anglais)</label>
                    <input type="text" name="title_en"
                           value="{{ old('title_en', $offre->title_en ?? '') }}"
                           placeholder="Process Engineer"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
            </div>

            {{-- Nombre de postes --}}
            <div class="w-48">
                <label class="block text-sm font-medium text-slate-800 mb-1.5">Nombre de postes disponibles *</label>
                <input type="number" name="positions_count" min="1"
                       value="{{ old('positions_count', $offre->positions_count ?? 1) }}"
                       required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
            </div>

            {{-- Description FR / EN --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Description (français) *</label>
                    <textarea name="description" rows="4" required
                              placeholder="Résumé du poste..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    >{{ old('description', $offre->description ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Description (anglais)</label>
                    <textarea name="description_en" rows="4"
                              placeholder="Job summary..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    >{{ old('description_en', $offre->description_en ?? '') }}</textarea>
                </div>
            </div>

            {{-- Missions FR / EN --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">
                        Missions principales (français)
                        <span class="text-xs font-normal text-slate-400 ml-1">— une mission par ligne</span>
                    </label>
                    <textarea name="missions" rows="7"
                              placeholder="Mettre en œuvre le plan de communication&#10;Coordonner les actions de visibilité&#10;..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    >{{ old('missions', isset($offre) ? implode("\n", $offre->missions ?? []) : '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">
                        Missions principales (anglais)
                        <span class="text-xs font-normal text-slate-400 ml-1">— one mission per line</span>
                    </label>
                    <textarea name="missions_en" rows="7"
                              placeholder="Implement the communication plan&#10;Coordinate visibility actions&#10;..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    >{{ old('missions_en', isset($offre) ? implode("\n", $offre->missions_en ?? []) : '') }}</textarea>
                </div>
            </div>

            {{-- Profil FR / EN --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">
                        Profil recherché (français)
                        <span class="text-xs font-normal text-slate-400 ml-1">— un critère par ligne</span>
                    </label>
                    <textarea name="profile" rows="7"
                              placeholder="Bac +4/5 en communication&#10;5 à 7 ans d'expérience&#10;Excellentes capacités rédactionnelles&#10;..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    >{{ old('profile', isset($offre) ? implode("\n", $offre->profile ?? []) : '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">
                        Profil recherché (anglais)
                        <span class="text-xs font-normal text-slate-400 ml-1">— one criterion per line</span>
                    </label>
                    <textarea name="profile_en" rows="7"
                              placeholder="Bachelor +4/5 in communication&#10;5 to 7 years experience&#10;Excellent writing skills&#10;..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    >{{ old('profile_en', isset($offre) ? implode("\n", $offre->profile_en ?? []) : '') }}</textarea>
                </div>
            </div>

            {{-- Type de contrat + Département --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Type de contrat *</label>
                    <input type="text" name="contract_type"
                           value="{{ old('contract_type', $offre->contract_type ?? '') }}"
                           placeholder="CDI, CDD, Temporaire..."
                           required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Département</label>
                    <input type="text" name="department"
                           value="{{ old('department', $offre->department ?? '') }}"
                           placeholder="Direction Technique, RH..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
            </div>

            {{-- Localisation + Date limite --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Localisation</label>
                    <input type="text" name="location"
                           value="{{ old('location', $offre->location ?? '') }}"
                           placeholder="Alger, Oran..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Date limite de candidature</label>
                    <input type="date" name="deadline"
                           value="{{ old('deadline', isset($offre) && $offre->deadline ? $offre->deadline->format('Y-m-d') : '') }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
            </div>

            {{-- Lien détail Odoo --}}
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1.5">Lien détail Odoo (bouton "Détails")</label>
                <input type="url" name="detail_url"
                       value="{{ old('detail_url', $offre->detail_url ?? '') }}"
                       placeholder="https://sar-sirh-....dev.odoo.com/fr/jobs/nom-du-poste-123"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
            </div>

            {{-- Statut --}}
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1.5">Statut *</label>
                <select name="status" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                    <option value="active" {{ old('status', $offre->status ?? 'active') === 'active' ? 'selected' : '' }}>Actif (visible sur le site)</option>
                    <option value="closed" {{ old('status', $offre->status ?? '') === 'closed' ? 'selected' : '' }}>Fermé (masqué du site)</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.offre-emplois.index') }}"
                   class="inline-flex items-center rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                    Annuler
                </a>
                <button type="submit"
                        class="inline-flex items-center rounded-full bg-red-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors">
                    {{ isset($offre) ? 'Mettre à jour' : 'Créer l\'offre' }}
                </button>
            </div>
        </form>
    </div>
@endsection
