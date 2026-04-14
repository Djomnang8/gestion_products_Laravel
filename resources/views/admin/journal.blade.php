<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">📜 Journal des Activités (Lecture seule)</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg overflow-x-auto">

                <div class="mb-4 flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Recherche par nom</label>
                        <input type="text" id="searchName" placeholder="Nom utilisateur..." class="border border-gray-300 rounded px-3 py-2 w-64">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date début</label>
                        <input type="date" id="searchDateStart" class="border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date fin</label>
                        <input type="date" id="searchDateEnd" class="border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div>
                        <button id="searchBtn" class="btn btn-secondary">Rechercher</button>
                        <button id="resetBtn" class="btn btn-primary ml-2">Réinitialiser</button>
                    </div>
                </div>

                <table class="data-table" id="journalTable">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 border border-gray-300">Date</th>
                            <th class="p-2 border border-gray-300">Utilisateur</th>
                            <th class="p-2 border border-gray-300">Action</th>
                            <th class="p-2 border border-gray-300">Détails</th>
                            <th class="p-2 border border-gray-300">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($journals as $journal)
                            <tr data-date="{{ $journal->created_at->format('Y-m-d') }}">
                                <td class="p-2 border border-gray-300">{{ $journal->created_at->format('d/m/Y H:i') }}</td>
                                <td class="p-2 border border-gray-300 user-name">{{ $journal->user->name ?? 'Système' }}</td>
                                <td class="p-2 border border-gray-300">{{ $journal->action }}</td>
                                <td class="p-2 border border-gray-300">
                                    @if($journal->details)
                                        <pre class="text-xs">{{ json_encode(json_decode($journal->details), JSON_PRETTY_PRINT) }}</pre>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="p-2 border border-gray-300">{{ $journal->ip_address }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500">Aucune entrée dans le journal.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if(method_exists($journals, 'links'))
                    <div class="mt-4">
                        {{ $journals->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function filterTable() {
            const nameTerm = document.getElementById('searchName').value.toLowerCase();
            const dateStart = document.getElementById('searchDateStart').value;
            const dateEnd = document.getElementById('searchDateEnd').value;

            document.querySelectorAll('#journalTable tbody tr').forEach(row => {
                const userName = row.querySelector('.user-name')?.textContent.toLowerCase() || '';
                const rowDate = row.getAttribute('data-date') || '';

                let show = true;
                if (nameTerm && !userName.includes(nameTerm)) show = false;
                if (dateStart && rowDate < dateStart) show = false;
                if (dateEnd && rowDate > dateEnd) show = false;

                row.style.display = show ? '' : 'none';
            });
        }

        document.getElementById('searchBtn').addEventListener('click', filterTable);
        document.getElementById('resetBtn').addEventListener('click', function() {
            document.getElementById('searchName').value = '';
            document.getElementById('searchDateStart').value = '';
            document.getElementById('searchDateEnd').value = '';
            filterTable();
        });
        document.getElementById('searchName').addEventListener('keyup', function(e) {
            if (e.key === 'Enter') filterTable();
        });
    </script>
</x-app-layout>
