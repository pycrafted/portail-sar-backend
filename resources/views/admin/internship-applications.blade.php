@extends('admin.layout')

@section('title', 'Demandes de stage')

@section('content')
    <div class="flex items-start justify-between gap-4 mb-6 flex-wrap">
        <div>
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900">
                Demandes de stage
            </h2>
            <p class="text-sm text-slate-500">
                Liste des candidatures reçues via le site.
            </p>
        </div>
    </div>

    @if ($applications->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/60 px-6 py-10 text-center">
            <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-red-50 text-red-600">
                🎓
            </div>
            <h3 class="text-base font-semibold text-slate-900 mb-1">
                Aucune demande de stage pour le moment
            </h3>
            <p class="text-sm text-slate-500">
                Les candidatures apparaîtront ici dès qu’un formulaire de demande de stage sera soumis depuis le site.
            </p>
        </div>
    @else
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                            Date
                        </th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                            Locale
                        </th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                            CV
                        </th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                            Lettre de motivation
                        </th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                            IP
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @foreach ($applications as $application)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 sm:px-6 py-3 whitespace-nowrap text-sm text-slate-900">
                                {{ $application->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 sm:px-6 py-3 text-sm text-slate-900">
                                {{ $application->locale ?? '-' }}
                            </td>
                            <td class="px-4 sm:px-6 py-3 text-sm text-red-700">
                                <a href="{{ url('/storage/' . $application->cv_path) }}"
                                   target="_blank"
                                   class="hover:underline break-all">
                                    {{ $application->cv_original_name }}
                                </a>
                            </td>
                            <td class="px-4 sm:px-6 py-3 text-sm text-red-700">
                                <a href="{{ url('/storage/' . $application->cover_letter_path) }}"
                                   target="_blank"
                                   class="hover:underline break-all">
                                    {{ $application->cover_letter_original_name }}
                                </a>
                            </td>
                            <td class="px-4 sm:px-6 py-3 text-sm text-slate-700">
                                {{ $application->ip_address ?? '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $applications->links() }}
        </div>
    @endif
@endsection

