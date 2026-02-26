@extends('admin.layout')

@section('title', 'Messages de contact')

@section('content')
    <div class="flex items-start justify-between gap-4 mb-6 flex-wrap">
        <div>
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900">
                Messages de contact
            </h2>
            <p class="text-sm text-slate-500">
                Messages reçus depuis la page Contact du portail.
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
    @php
        $counts = ['new' => 0, 'read' => 0, 'replied' => 0, 'archived' => 0];
        foreach (\App\Models\ContactMessage::selectRaw('status, count(*) as c')->groupBy('status')->get() as $r) {
            $counts[$r->status] = $r->c;
        }
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="rounded-2xl border border-red-100 bg-red-50/70 px-4 py-3">
            <p class="text-xs font-medium uppercase tracking-wide text-red-700">Nouveaux</p>
            <p class="text-2xl font-semibold text-red-900">{{ $counts['new'] }}</p>
        </div>
        <div class="rounded-2xl border border-sky-100 bg-sky-50/70 px-4 py-3">
            <p class="text-xs font-medium uppercase tracking-wide text-sky-700">Lus</p>
            <p class="text-2xl font-semibold text-sky-900">{{ $counts['read'] }}</p>
        </div>
        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 px-4 py-3">
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">Répondus</p>
            <p class="text-2xl font-semibold text-emerald-900">{{ $counts['replied'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-slate-50/70 px-4 py-3">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Archivés</p>
            <p class="text-2xl font-semibold text-slate-700">{{ $counts['archived'] }}</p>
        </div>
    </div>

    @if($messages->count() > 0)
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">#</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Expéditeur</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Sujet</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Statut</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($messages as $msg)
                        @php
                            $statusClasses = [
                                'new'      => 'bg-red-100 text-red-800',
                                'read'     => 'bg-sky-100 text-sky-800',
                                'replied'  => 'bg-emerald-100 text-emerald-800',
                                'archived' => 'bg-slate-100 text-slate-600',
                            ];
                            $statusLabels = [
                                'new'      => 'Nouveau',
                                'read'     => 'Lu',
                                'replied'  => 'Répondu',
                                'archived' => 'Archivé',
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/60 {{ $msg->status === 'new' ? 'font-medium' : '' }}">
                            <td class="px-4 py-3 text-xs text-slate-400">{{ $msg->id }}</td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-slate-900">{{ $msg->first_name }} {{ $msg->last_name }}</div>
                                <div class="text-xs text-slate-500">{{ $msg->email }}</div>
                                @if($msg->phone)
                                    <div class="text-xs text-slate-400">{{ $msg->phone }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 max-w-xs">
                                <div class="text-sm text-slate-800 truncate">{{ $msg->subject }}</div>
                                <div class="text-xs text-slate-400 truncate">{{ Str::limit($msg->message, 60) }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">
                                {{ $msg->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusClasses[$msg->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $statusLabels[$msg->status] ?? $msg->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.contact-messages.show', $msg->id) }}"
                                       class="inline-flex items-center rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:border-red-500/70 hover:text-red-700 hover:bg-red-50/40 transition-colors">
                                        Voir
                                    </a>
                                    <form action="{{ route('admin.contact-messages.destroy', $msg->id) }}" method="POST"
                                          onsubmit="return confirm('Supprimer ce message définitivement ?')">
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

        @if($messages->lastPage() > 1)
            <div class="mt-6 flex items-center justify-center gap-2 text-sm">
                @if($messages->currentPage() > 1)
                    <a href="{{ $messages->url($messages->currentPage() - 1) }}" class="px-3 py-1.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50">‹</a>
                @endif
                @for($p = 1; $p <= $messages->lastPage(); $p++)
                    @if($p == $messages->currentPage())
                        <span class="px-3 py-1.5 rounded-full bg-red-600 text-white font-medium">{{ $p }}</span>
                    @else
                        <a href="{{ $messages->url($p) }}" class="px-3 py-1.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50">{{ $p }}</a>
                    @endif
                @endfor
                @if($messages->currentPage() < $messages->lastPage())
                    <a href="{{ $messages->url($messages->currentPage() + 1) }}" class="px-3 py-1.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50">›</a>
                @endif
            </div>
        @endif
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/60 px-6 py-12 text-center">
            <p class="text-sm text-slate-500">Aucun message de contact reçu pour le moment.</p>
        </div>
    @endif
@endsection
