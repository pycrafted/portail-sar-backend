@extends('admin.layout')

@section('title', 'Demande #' . $demande->id)

@section('content')
    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('admin.demande-agrements.index') }}"
           class="text-sm text-slate-500 hover:text-slate-700">← Retour à la liste</a>
        <span class="text-slate-300">/</span>
        <span class="text-sm font-medium text-slate-700">Demande #{{ $demande->id }} — {{ $demande->company_name }}</span>
    </div>

    @if(session('success'))
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-semibold">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Colonne principale --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- En-tête & Contacts --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">En-tête & Contacts</h3>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-slate-500">Entreprise</span><p class="font-medium text-slate-900">{{ $demande->company_name }}</p></div>
                    <div><span class="text-slate-500">Activité principale</span><p class="font-medium text-slate-900">{{ $demande->activite_principale ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Activité concernée</span><p class="font-medium text-slate-900">{{ $demande->activite_concernee ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Marques représentées</span><p class="font-medium text-slate-900">{{ $demande->marques_rep ?: '—' }}</p></div>
                </div>
                @if($demande->domaines)
                    <div class="mt-3">
                        <span class="text-xs text-slate-500">Domaines</span>
                        <div class="flex flex-wrap gap-1.5 mt-1">
                            @foreach($demande->domaines as $d)
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs">{{ $d }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($demande->contacts)
                    <div class="mt-4">
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Contacts</span>
                        <div class="mt-2 overflow-x-auto">
                            <table class="min-w-full text-xs">
                                <thead><tr class="text-slate-400">
                                    <th class="py-1 pr-3 text-left font-medium">Rôle</th>
                                    <th class="py-1 pr-3 text-left font-medium">Nom</th>
                                    <th class="py-1 pr-3 text-left font-medium">Téléphone</th>
                                    <th class="py-1 text-left font-medium">Email</th>
                                </tr></thead>
                                <tbody>
                                    @foreach($demande->contacts as $i => $c)
                                        <tr class="border-t border-slate-100">
                                            <td class="py-1 pr-3 text-slate-500">{{ ['Directeur','Resp. Commercial','Resp. Technique','Resp. Qualité / Sécurité'][$i] ?? '' }}</td>
                                            <td class="py-1 pr-3 text-slate-800">{{ $c['nom'] ?? '' }} {{ $c['prenom'] ?? '' }}</td>
                                            <td class="py-1 pr-3 text-slate-800">{{ $c['telephone'] ?? '—' }}</td>
                                            <td class="py-1 text-slate-800">{{ $c['email'] ?? '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <div class="mt-4 grid grid-cols-2 gap-3 text-sm border-t border-slate-100 pt-3">
                    <div><span class="text-slate-500">Signataire</span><p class="font-medium text-slate-900">{{ $demande->sig_nom }} {{ $demande->sig_prenom }}</p></div>
                    <div><span class="text-slate-500">Fonction</span><p class="font-medium text-slate-900">{{ $demande->sig_fonction ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Tél signataire</span><p class="font-medium text-slate-900">{{ $demande->sig_tel ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Email signataire</span><p class="font-medium text-slate-900">{{ $demande->sig_email }}</p></div>
                    <div><span class="text-slate-500">Date signature</span><p class="font-medium text-slate-900">{{ $demande->sig_date?->format('d/m/Y') ?: '—' }}</p></div>
                </div>
            </div>

            {{-- Informations Générales --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Informations Générales</h3>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-slate-500">Raison sociale</span><p class="font-medium text-slate-900">{{ $demande->raison_sociale }}</p></div>
                    <div><span class="text-slate-500">Statut juridique</span><p class="font-medium text-slate-900">{{ $demande->statut_juridique }}</p></div>
                    <div class="col-span-2"><span class="text-slate-500">Adresse</span><p class="font-medium text-slate-900">{{ $demande->adresse }}</p></div>
                    <div><span class="text-slate-500">Ville</span><p class="font-medium text-slate-900">{{ $demande->ville ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Pays</span><p class="font-medium text-slate-900">{{ $demande->pays ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Téléphone</span><p class="font-medium text-slate-900">{{ $demande->telephone }}</p></div>
                    <div><span class="text-slate-500">Site web</span><p class="font-medium text-slate-900">{{ $demande->site_web ?: '—' }}</p></div>
                    <div><span class="text-slate-500">RC</span><p class="font-medium text-slate-900">{{ $demande->num_rc ?: '—' }}</p></div>
                    <div><span class="text-slate-500">NINEA</span><p class="font-medium text-slate-900">{{ $demande->ninea ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Capital (F CFA)</span><p class="font-medium text-slate-900">{{ $demande->capital ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Groupe</span><p class="font-medium text-slate-900">{{ $demande->appartient_groupe === 'oui' ? 'Oui — ' . $demande->nom_groupe : 'Non' }}</p></div>
                </div>
            </div>

            {{-- Activités & RH --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Activités & RH</h3>

                @if($demande->fournisseurs)
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Principaux fournisseurs</p>
                    <div class="overflow-x-auto mb-4">
                        <table class="min-w-full text-xs">
                            <thead><tr class="text-slate-400">
                                <th class="py-1 pr-3 text-left font-medium">Fournisseur</th>
                                <th class="py-1 pr-3 text-left font-medium">N (%)</th>
                                <th class="py-1 pr-3 text-left font-medium">N-1 (%)</th>
                                <th class="py-1 text-left font-medium">N-2 (%)</th>
                            </tr></thead>
                            <tbody>
                                @foreach($demande->fournisseurs as $f)
                                    @if($f['nom'] ?? false)
                                    <tr class="border-t border-slate-100">
                                        <td class="py-1 pr-3 text-slate-800">{{ $f['nom'] }}</td>
                                        <td class="py-1 pr-3 text-slate-800">{{ $f['pctN1'] ?? '—' }}</td>
                                        <td class="py-1 pr-3 text-slate-800">{{ $f['pctN2'] ?? '—' }}</td>
                                        <td class="py-1 text-slate-800">{{ $f['pctN3'] ?? '—' }}</td>
                                    </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                @if($demande->rh)
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Ressources Humaines</p>
                    <div class="grid grid-cols-3 gap-2 text-xs mb-4">
                        @php $rh = $demande->rh; @endphp
                        <div class="rounded-lg border border-slate-100 p-2 text-center">
                            <p class="text-slate-500">Salariés Cadres</p>
                            <p class="font-semibold text-slate-800">{{ $rh['salariesCadres'] ?? '—' }}</p>
                        </div>
                        <div class="rounded-lg border border-slate-100 p-2 text-center">
                            <p class="text-slate-500">Salariés AM</p>
                            <p class="font-semibold text-slate-800">{{ $rh['salariesAM'] ?? '—' }}</p>
                        </div>
                        <div class="rounded-lg border border-slate-100 p-2 text-center">
                            <p class="text-slate-500">Salariés Ouvriers</p>
                            <p class="font-semibold text-slate-800">{{ $rh['salariesOuvriers'] ?? '—' }}</p>
                        </div>
                        <div class="rounded-lg border border-slate-100 p-2 text-center">
                            <p class="text-slate-500">Intérim Cadres</p>
                            <p class="font-semibold text-slate-800">{{ $rh['interimCadres'] ?? '—' }}</p>
                        </div>
                        <div class="rounded-lg border border-slate-100 p-2 text-center">
                            <p class="text-slate-500">Intérim AM</p>
                            <p class="font-semibold text-slate-800">{{ $rh['interimAM'] ?? '—' }}</p>
                        </div>
                        <div class="rounded-lg border border-slate-100 p-2 text-center">
                            <p class="text-slate-500">Intérim Ouvriers</p>
                            <p class="font-semibold text-slate-800">{{ $rh['interimOuvriers'] ?? '—' }}</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Maintenance --}}
            @if($demande->experiences)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Maintenance & Expériences</h3>
                <div class="overflow-x-auto mb-4">
                    <table class="min-w-full text-xs">
                        <thead><tr class="text-slate-400">
                            <th class="py-1 pr-3 text-left font-medium">Société</th>
                            <th class="py-1 text-left font-medium">Descriptif de la mission</th>
                        </tr></thead>
                        <tbody>
                            @foreach($demande->experiences as $e)
                                @if($e['societe'] ?? false)
                                <tr class="border-t border-slate-100">
                                    <td class="py-1 pr-3 text-slate-800">{{ $e['societe'] }}</td>
                                    <td class="py-1 text-slate-800">{{ $e['descriptif'] ?? '—' }}</td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-slate-500">Supervision organisée</span><p class="font-medium text-slate-900">{{ $demande->supervision_org ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Superviseur présent sur site</span><p class="font-medium text-slate-900">{{ $demande->supervision_presence ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Rapports accidents disponibles</span><p class="font-medium text-slate-900">{{ $demande->accidents_rapports ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Système prévention risques</span><p class="font-medium text-slate-900">{{ $demande->qualif_prevention ?: '—' }}</p></div>
                    <div><span class="text-slate-500">EPI adéquats</span><p class="font-medium text-slate-900">{{ $demande->epi_adequats ?: '—' }}</p></div>
                </div>
            </div>
            @endif

            {{-- Qualité & Environnement --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Qualité & Environnement</h3>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-slate-500">Référentiel reconnu</span><p class="font-medium text-slate-900">{{ $demande->referentiel_reconnu ?: '—' }}{{ $demande->referentiel_lequel ? ' — ' . $demande->referentiel_lequel : '' }}</p></div>
                    <div><span class="text-slate-500">ISO 14001</span><p class="font-medium text-slate-900">{{ $demande->iso14001 ?: '—' }}</p></div>
                    <div><span class="text-slate-500">SIES/ISRS</span><p class="font-medium text-slate-900">{{ $demande->sies_isrs ?: '—' }}</p></div>
                    <div><span class="text-slate-500">MASE</span><p class="font-medium text-slate-900">{{ $demande->mase ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Autre système</span><p class="font-medium text-slate-900">{{ $demande->autre_systeme ?: '—' }}{{ $demande->autre_systeme_prec ? ' — ' . $demande->autre_systeme_prec : '' }}</p></div>
                    <div><span class="text-slate-500">Politique sécurité</span><p class="font-medium text-slate-900">{{ $demande->politique_secu ?: '—' }}</p></div>
                    <div><span class="text-slate-500">Carnets accidents CSS</span><p class="font-medium text-slate-900">{{ $demande->carnets_accidents ?: '—' }}{{ $demande->carnets_numeros ? ' — ' . $demande->carnets_numeros : '' }}</p></div>
                </div>
            </div>

            {{-- Pièces jointes --}}
            @php $files = $demande->getUploadedFiles(); @endphp
            @if(count($files) > 0)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Pièces jointes ({{ count($files) }})</h3>
                <div class="space-y-2">
                    @foreach($files as $file)
                        <div class="flex items-center justify-between py-2 px-3 rounded-xl border border-slate-100 bg-slate-50/50">
                            <span class="text-sm text-slate-700">{{ $file['label'] }}</span>
                            <a href="{{ config('app.url') . '/storage/' . $file['path'] }}"
                               target="_blank"
                               class="text-xs font-medium text-red-600 hover:text-red-700 hover:underline">
                                Télécharger
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

        {{-- Colonne latérale — Statut & Actions --}}
        <div class="space-y-5">
            {{-- Statut actuel --}}
            @php
                $color = $demande->status_color;
                $bgMap = ['amber'=>'bg-amber-100 text-amber-800','sky'=>'bg-sky-100 text-sky-800','emerald'=>'bg-emerald-100 text-emerald-800','red'=>'bg-red-100 text-red-800'];
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">Statut actuel</p>
                <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold {{ $bgMap[$color] ?? 'bg-slate-100 text-slate-800' }}">
                    {{ $demande->status_label }}
                </span>
                <p class="text-xs text-slate-400 mt-2">Soumise le {{ $demande->created_at->format('d/m/Y à H:i') }}</p>
            </div>

            {{-- Changer le statut --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-3">Mettre à jour le statut</h3>
                <form action="{{ route('admin.demande-agrements.update-status', $demande->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <select name="status"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 focus:border-red-500 focus:outline-none">
                        <option value="pending"  {{ $demande->status === 'pending'  ? 'selected' : '' }}>En attente</option>
                        <option value="reviewed" {{ $demande->status === 'reviewed' ? 'selected' : '' }}>En cours d'examen</option>
                        <option value="approved" {{ $demande->status === 'approved' ? 'selected' : '' }}>Approuvée</option>
                        <option value="rejected" {{ $demande->status === 'rejected' ? 'selected' : '' }}>Rejetée</option>
                    </select>
                    <textarea name="admin_notes" rows="4"
                              placeholder="Notes internes (facultatif)…"
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 focus:border-red-500 focus:outline-none resize-none">{{ $demande->admin_notes }}</textarea>
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center rounded-full bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition-colors">
                        Enregistrer
                    </button>
                </form>
            </div>

            {{-- Supprimer --}}
            <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-2">Zone dangereuse</h3>
                <form action="{{ route('admin.demande-agrements.destroy', $demande->id) }}" method="POST"
                      onsubmit="return confirm('Supprimer définitivement cette demande et tous ses fichiers ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center rounded-full border border-red-200 px-4 py-2 text-sm font-medium text-red-700 bg-red-50 hover:bg-red-100 transition-colors">
                        Supprimer la demande
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
