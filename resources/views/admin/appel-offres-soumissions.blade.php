<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soumissions - {{ $appelOffre->reference }} - Admin SAR</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            Soumissions pour {{ $appelOffre->reference }}
                        </h1>
                        <p class="text-sm text-gray-600">
                            {{ $appelOffre->title }}
                        </p>
                    </div>
                    <a href="{{ route('admin.appel-offres.index') }}" 
                       class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-medium transition-colors">
                        ← Retour aux appels d'offres
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if ($soumissions->isEmpty())
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
                    Aucune soumission pour cet appel d'offres pour le moment.
                </div>
            @else
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entreprise / Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Documents</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($soumissions as $soumission)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $soumission->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <div class="font-medium">
                                            {{ $soumission->company_name ?: '-' }}
                                        </div>
                                        <div class="text-gray-500">
                                            {{ $soumission->contact_name ?: '' }}
                                            @if ($soumission->email)
                                                · <a href="mailto:{{ $soumission->email }}" class="text-blue-600 hover:underline">
                                                    {{ $soumission->email }}
                                                </a>
                                            @endif
                                            @if ($soumission->phone)
                                                · {{ $soumission->phone }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ Str::limit($soumission->message, 120) ?: '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        @if ($soumission->documents)
                                            <ul class="space-y-1">
                                                @foreach ($soumission->documents as $doc)
                                                    <li>
                                                        <a href="{{ url('/storage/' . ($doc['path'] ?? '')) }}" 
                                                           target="_blank"
                                                           class="text-blue-600 hover:underline">
                                                            {{ $doc['name'] ?? 'Document' }}
                                                        </a>
                                                        @if (!empty($doc['size']))
                                                            <span class="text-xs text-gray-500">
                                                                ({{ $doc['size'] }})
                                                            </span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-gray-400 text-sm">Aucun document</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $soumissions->links() }}
                </div>
            @endif
        </main>
    </div>
</body>
</html>

