<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">🚚 Liste des Fournisseurs</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">

                <div class="flex justify-between items-center mb-4">
                    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
                        + Ajouter un fournisseur
                    </a>
                    <div class="flex items-center space-x-2">
                        <input type="text" id="searchInput" placeholder="Rechercher par nom ou email..." class="border border-gray-300 rounded px-3 py-2 w-64">
                        <button id="searchBtn" class="btn btn-secondary">Rechercher</button>
                    </div>
                </div>

                <div class="table-container">
                    <table class="data-table" id="suppliersTable">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Adresse</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suppliers as $supplier)
                                <tr>
                                    <td class="supplier-name">{{ $supplier->name }}</td>
                                    <td>{{ $supplier->email }}</td>
                                    <td>{{ $supplier->phone }}</td>
                                    <td>{{ $supplier->address ?? '—' }}</td>
                                    <td>
                                        <div class="action-group">
                                            <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-warning">Modifier</a>
                                            <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" onsubmit="return confirm('Supprimer ce fournisseur ?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">Aucun fournisseur trouvé.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.getElementById('searchBtn').addEventListener('click', function() {
            const term = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('#suppliersTable tbody tr').forEach(row => {
                const name = row.querySelector('.supplier-name')?.textContent.toLowerCase() || '';
                const email = row.cells[1]?.textContent.toLowerCase() || '';
                row.style.display = (name.includes(term) || email.includes(term)) ? '' : 'none';
            });
        });
        document.getElementById('searchInput').addEventListener('keyup', function(e) {
            if (e.key === 'Enter') document.getElementById('searchBtn').click();
        });
    </script>
</x-app-layout>
