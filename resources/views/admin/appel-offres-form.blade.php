@extends('admin.layout')

@section('title', isset($appelOffre) ? 'Modifier un appel d\'offres' : 'Créer un appel d\'offres')

@section('content')
    <div class="flex items-start justify-between gap-4 mb-6 flex-wrap">
        <div>
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900">
                {{ isset($appelOffre) ? 'Modifier un appel d\'offres' : 'Créer un appel d\'offres' }}
            </h2>
            <p class="text-sm text-slate-500">
                Gérez les appels d'offres publiés sur la page dédiée du site.
            </p>
        </div>
        <a href="{{ route('admin.appel-offres.index') }}"
           class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
            ← Retour à la liste
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form action="{{ isset($appelOffre) ? route('admin.appel-offres.update', $appelOffre->id) : route('admin.appel-offres.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf
            @if (isset($appelOffre))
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

            {{-- Référence (lecture seule, auto-générée) --}}
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 flex items-center gap-3">
                <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                </svg>
                <div>
                    <span class="text-xs font-medium text-slate-500 uppercase tracking-wide">Référence (auto)</span>
                    <p class="text-sm font-mono font-semibold text-slate-900 mt-0.5">
                        {{ isset($appelOffre) ? $appelOffre->reference : ($nextReference ?? 'AO-SAR-' . date('Y') . '-001') }}
                    </p>
                </div>
            </div>

            {{-- Catégorie --}}
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1.5">Catégorie *</label>
                <select name="category" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                    <option value="">-- Sélectionner --</option>
                    <option value="equipment" {{ old('category', $appelOffre->category ?? '') === 'equipment' ? 'selected' : '' }}>Équipements</option>
                    <option value="services"  {{ old('category', $appelOffre->category ?? '') === 'services'  ? 'selected' : '' }}>Services</option>
                    <option value="supplies"  {{ old('category', $appelOffre->category ?? '') === 'supplies'  ? 'selected' : '' }}>Fournitures</option>
                    <option value="works"     {{ old('category', $appelOffre->category ?? '') === 'works'     ? 'selected' : '' }}>Travaux</option>
                </select>
            </div>

            {{-- Titre FR / EN --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Titre (français) *</label>
                    <input type="text" name="title"
                           value="{{ old('title', $appelOffre->title ?? '') }}"
                           placeholder="Fourniture d'équipements de raffinage"
                           required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Titre (anglais)</label>
                    <input type="text" name="title_en"
                           value="{{ old('title_en', $appelOffre->title_en ?? '') }}"
                           placeholder="Supply of refining equipment"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
            </div>

            {{-- Description FR / EN --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Description (français) *</label>
                    <textarea name="description" rows="4" required
                              placeholder="Description détaillée de l'appel d'offres..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    >{{ old('description', $appelOffre->description ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Description (anglais)</label>
                    <textarea name="description_en" rows="4"
                              placeholder="Detailed tender description..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    >{{ old('description_en', $appelOffre->description_en ?? '') }}</textarea>
                </div>
            </div>

            {{-- Date limite + Statut --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Date limite de dépôt *</label>
                    <input type="date" name="deadline"
                           value="{{ old('deadline', isset($appelOffre) && $appelOffre->deadline ? $appelOffre->deadline->format('Y-m-d') : '') }}"
                           required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Statut *</label>
                    <select name="status" required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                        <option value="active" {{ old('status', $appelOffre->status ?? 'active') === 'active' ? 'selected' : '' }}>Actif</option>
                        <option value="closed" {{ old('status', $appelOffre->status ?? '') === 'closed' ? 'selected' : '' }}>Fermé</option>
                    </select>
                </div>
            </div>

            {{-- PDF actuel (édition) --}}
            @if (isset($appelOffre) && $appelOffre->documents && count($appelOffre->documents) > 0)
                @php $doc = $appelOffre->documents[0]; @endphp
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">PDF actuel</label>
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="flex items-center gap-2 min-w-0">
                            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm font-medium text-slate-900 truncate">{{ $doc['name'] }}</span>
                            <span class="text-xs text-slate-500 flex-shrink-0">({{ $doc['size'] }})</span>
                        </div>
                        <a href="{{ config('app.url') . '/storage/' . $doc['path'] }}"
                           target="_blank"
                           class="text-xs font-medium text-red-600 hover:text-red-700 flex-shrink-0 ml-3">
                            Voir le PDF
                        </a>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">Un nouveau fichier remplacera celui-ci.</p>
                </div>
            @endif

            {{-- Upload PDF --}}
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1.5">
                    @if (isset($appelOffre) && $appelOffre->documents && count($appelOffre->documents) > 0)
                        Remplacer le PDF (optionnel)
                    @else
                        Avis d'appel d'offres (PDF)
                    @endif
                </label>
                <input type="file" name="pdf" accept=".pdf"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                <p class="mt-1 text-xs text-slate-500">Format PDF uniquement · Max 20 Mo</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.appel-offres.index') }}"
                   class="inline-flex items-center rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                    Annuler
                </a>
                <button type="submit"
                        class="inline-flex items-center rounded-full bg-red-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors">
                    {{ isset($appelOffre) ? 'Mettre à jour' : 'Créer l\'appel d\'offres' }}
                </button>
            </div>
        </form>
    </div>
@endsection
